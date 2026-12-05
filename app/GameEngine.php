<?php
declare(strict_types=1);
namespace Unentangled;
final class GameEngine {
    public function __construct(private array $level, private PsychologyEngine $psychology = new PsychologyEngine()) {}
    public function start(int $revision = 0, ?array $relationship = null, ?string $seed = null, array $learning = []): array {
        return [
            'schemaVersion'=>2, 'level'=>$this->level['id'], 'revision'=>$revision,
            'node'=>$this->level['start'], 'clues'=>[], 'solved'=>[],
            'npc'=>$this->psychology->initial($this->level['npc'],$this->level['nodes'][$this->level['start']],$relationship,$seed,$learning), 'events'=>[],
            'notice'=>''
        ];
    }
    /** Preserve old room progress; prior psychological events cannot be inferred reliably. */
    public function migrate(array $state): array {
        if (($state['schemaVersion'] ?? 0) === 2) return $state;
        if (($state['schemaVersion'] ?? 0) !== 1 || ($state['level'] ?? '') !== $this->level['id'] || !isset($this->level['nodes'][$state['node'] ?? ''])) return $this->start(($state['revision'] ?? 0)+1);
        $fresh=$this->psychology->initial($this->level['npc'],$this->level['nodes'][$state['node']]);
        foreach (['tension','trust','frustration'] as $key) $fresh[$key]=MotiveEngine::clamp($state['npc'][$key] ?? $fresh[$key]);
        $fresh['relationship']['trust']=$fresh['trust'];
        // No historical strategy is assigned to a legacy encounter retroactively.
        $fresh['history']=[];
        $state['npc']=$fresh; $state['schemaVersion']=2; $state['revision']++;
        return $state;
    }
    private function has(array $state, array $requires): bool {
        return count(array_diff($requires, $state['clues'])) === 0;
    }
    private function choices(array $state,array $node): array {
        $choices=$node['choices']??[];
        $labels=$node['variants'][$state['npc']['strategy']??'']['choiceLabels']??[];
        foreach($labels as $key=>$label)if(isset($choices[$key]))$choices[$key]['label']=$label;
        $offer=$node['utility']['candidates'][$state['npc']['strategy']??'']['offer']??null;
        if($offer!==null&&!isset($node['ending']))$choices['npc_offer']=$offer;
        return $choices;
    }
    public function dispatch(array $state, string $type, string $id = ''): array {
        if ($type === 'reset') { return $this->start($state['revision'] + 1,null,$state['npc']['seed']??null); }
        $node = $this->level['nodes'][$state['node']];
        $ended=isset($node['ending']);
        if($type==='explore'){
            if(!$ended||!isset($this->level['investigation']))throw new \DomainException('Die freie Erkundung ist hier nicht verfügbar.');
            $state['exploring']=!($state['exploring']??false);
        }elseif($ended&&(!($state['exploring']??false)||!in_array($type,['inspect','compare','solve','combine'],true)))throw new \DomainException('Der Raum ist abgeschlossen.');
        $state['notice'] = '';
        switch ($type) {
            case 'explore': break;
            case 'inspect':
                $obj = $this->level['objects'][$id] ?? null;
                if (!$obj) { throw new \DomainException('Unbekannter Gegenstand.'); }
                $this->discover($state, $obj['clue']);
                $state['notice'] = $this->level['clues'][$obj['clue']]['text'];
                break;
            case 'compare':
                $state['notice']=InvestigationEngine::comparison($this->level,$state,$id);
                $pair=explode(':',$id);sort($pair);$key=implode(':',$pair);
                $state['connections']??=[];
                if(!in_array($key,$state['connections'],true))$state['connections'][]=$key;
                $state['connections']=array_slice($state['connections'],-60);
                break;
            case 'solve':
                $input=InvestigationEngine::decode($id);
                $pid=$input['puzzle'];$p=$this->level['puzzles'][$pid]??null;
                if(!$p||!isset($p['challenge'])||!$this->has($state,$p['requires'])||in_array($pid,$state['solved'],true))throw new \DomainException('Diese Untersuchung ist noch nicht verfügbar.');
                if(!InvestigationEngine::matches($p['challenge'],$input['answer'])){
                    $state['notice']=$p['challenge']['feedback'];
                    break;
                }
                $state['solved'][]=$pid;
                $this->discover($state,$p['reward']);
                $state['notice']=$this->level['clues'][$p['reward']]['text'];
                break;
            case 'combine':
                $p = $this->level['puzzles'][$id] ?? null;
                if (!$p || isset($p['challenge']) || !$this->has($state, $p['requires'])) { throw new \DomainException('Diese Verbindung ist noch nicht verfügbar.'); }
                if (!in_array($id, $state['solved'], true)) { $state['solved'][] = $id; }
                $this->discover($state, $p['reward']);
                $state['notice'] = $this->level['clues'][$p['reward']]['text'];
                break;
            case 'pause':
                if(!($node['utility']['allowPause']??false)||($state['npc']['pauseCount']??0)>=2)throw new \DomainException('Eine weitere Gesprächspause ist hier nicht verfügbar.');
                $state['npc']=$this->psychology->pause($state['npc'],$this->level['npc'],$node);
                break;
            case 'choose':
                $choice = $this->choices($state,$node)[$id] ?? null;
                if (!$choice || !$this->has($state, $choice['requires'] ?? [])) { throw new \DomainException('Diese Handlung ist nicht verfügbar.'); }
                $state['npc'] = $this->psychology->transition($state['npc'], $this->level['npc'], $choice['signal'] ?? [], $this->level['nodes'][$choice['next']]);
                $state['node'] = $choice['next'];
                break;
            case 'leave':
                $state['npc']=$this->psychology->transition($state['npc'],$this->level['npc'],['tags'=>['interaction_ended']],$this->level['nodes'][$this->level['exit']]);
                $state['node'] = $this->level['exit'];
                break;
            default:
                throw new \DomainException('Unbekannte Handlung.');
        }
        $state['revision']++;
        $state['events'][] = ['revision'=>$state['revision'], 'type'=>$type, 'id'=>$id, 'node'=>$state['node']];
        $state['events'] = array_slice($state['events'], -100);
        return $state;
    }
    private function discover(array &$state, string $clue): void {
        if (!in_array($clue, $state['clues'], true)) { $state['clues'][] = $clue; }
    }
    public function view(array $state): array {
        $node = $this->level['nodes'][$state['node']];
        $ended = isset($node['ending']);
        $exploring=$ended&&($state['exploring']??false);
        $render=$this->psychology->presentation($state['npc'],$node);
        $debrief=null;
        if($ended) {
            $source=$this->level['debrief'];
            $history=array_unique(array_column($state['npc']['history'],'strategy'));
            $debrief=['intro'=>$source['intro'],'motives'=>$source['motives'],'schemas'=>$source['schemas'],'relationship'=>$source['relationship'],'strategies'=>[]];
            foreach($history as $id) if(isset($source['strategies'][$id])) $debrief['strategies'][]=$source['strategies'][$id];
        }
        $choices = [];
        foreach ($this->choices($state,$node) as $id => $choice) {
            if ($this->has($state, $choice['requires'] ?? [])) {
                $choices[] = ['id'=>$id, 'label'=>$choice['label']];
            }
        }
        $objects = [];
        if (!$ended||$exploring) {
            foreach ($this->level['objects'] as $id => $o) {
                $objects[] = ['id'=>$id, 'label'=>$o['label'], 'x'=>$o['x'], 'y'=>$o['y'], 'kind'=>$o['kind'] ?? 'document', 'found'=>in_array($o['clue'], $state['clues'], true)];
            }
        }
        $clues = [];
        foreach ($state['clues'] as $id) { $clues[] = ['id'=>$id] + $this->level['clues'][$id]; }
        $puzzles = [];
        if (!$ended||$exploring) {
            foreach ($this->level['puzzles'] as $id => $p) {
                if ($this->has($state, $p['requires']) && !in_array($id, $state['solved'], true)) {
                    $puzzles[] = ['id'=>$id, 'label'=>$p['label']] + (isset($p['challenge'])?['challenge'=>InvestigationEngine::view($p['challenge'])]:[]);
                }
            }
        }
        $connections=[];
        foreach($state['connections']??[] as $pair){
            [$a,$b]=explode(':',$pair,2);
            if(!isset($this->level['clues'][$a],$this->level['clues'][$b])||!$this->has($state,[$a,$b]))continue;
            $connections[]=['id'=>$pair,'title'=>$this->level['clues'][$a]['title'].' ↔ '.$this->level['clues'][$b]['title'],'text'=>InvestigationEngine::comparison($this->level,$state,$pair)];
        }
        $investigation=null;
        if(isset($this->level['investigation'])){
            $i=$this->level['investigation'];$p=$this->level['puzzles'][$i['puzzle']];
            $investigation=['objective'=>$i['objective'],'found'=>count(array_intersect($state['clues'],$p['requires'])),'total'=>count($p['requires']),'solved'=>in_array($i['puzzle'],$state['solved'],true)];
        }
        return [
            'connections'=>$connections,'investigation'=>$investigation,'exploring'=>$exploring,'canExplore'=>$ended&&$investigation!==null,
            'revision'=>$state['revision'], 'title'=>$this->level['title'],
            'subtitle'=>$this->level['subtitle'], 'scene'=>$this->level['scene'],
            'speaker'=>$node['speaker'] ?? 'Ausgang', 'line'=>$render['line'],
            'ending'=>$node['ending'] ?? null, 'feedback'=>$node['feedback'] ?? '',
            'choices'=>$choices, 'objects'=>$objects, 'clues'=>$clues, 'puzzles'=>$puzzles,
            'presentation'=>array_merge($this->level['presentation'] ?? [], ['cue'=>$render['cue']]),
            'canPause'=>!$ended&&($node['utility']['allowPause']??false)&&($state['npc']['pauseCount']??0)<2,
            'debrief'=>$debrief, 'notice'=>$state['notice'], 'atmosphere'=>$this->psychology->atmosphere($state['npc'])
        ];
    }
}
