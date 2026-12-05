<?php
declare(strict_types=1);
namespace Unentangled;
final class ContentRepository {
    private array $cache=[];
    private ?array $manifest=null;
    public function __construct(private ?array $bundle=null) {
        $file=getenv('UNENTANGLED_CONTENT_BUNDLE');
        if($this->bundle===null&&$file!==false&&$file!==''){
            $raw=file_get_contents($file,false,null,0,1000001);
            if(!is_string($raw)||strlen($raw)>1000000)throw new \RuntimeException('Content bundle unavailable or too large');
            $this->bundle=json_decode($raw,true,128,JSON_THROW_ON_ERROR);
            if(($this->bundle['version']??null)!==1)throw new \RuntimeException('Unsupported content bundle');
        }
    }
    public function bundle(): array {
        if($this->bundle!==null)return $this->bundle;
        $world=array_values($this->world());$levels=[];
        foreach($world as $room)$levels[$room['id']]=require __DIR__.'/../content/'.$room['id'].'.php';
        return ['version'=>1,'world'=>$world,'characters'=>require __DIR__.'/../content/characters.php','levels'=>$levels,'living'=>$this->living(),'narrative'=>$this->narrative(),'mystery'=>$this->mystery()];
    }
    public function mystery(): array {return $this->bundle['mystery']??require __DIR__.'/../content/mystery.php';}
    public function narrative(): array {return $this->bundle!==null?($this->bundle['narrative']??[]):require __DIR__.'/../content/narrative.php';}
    public function living(): array {return $this->bundle!==null?($this->bundle['living']??[]):require __DIR__.'/../content/living.php';}
    public function world(): array {
        if($this->manifest!==null)return $this->manifest;
        $list=$this->bundle!==null?$this->bundle['world']:require __DIR__.'/../content/world.php';
        $seen=[];
        foreach($list as $room){
            $id=$room['id'];
            if(!preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$id)||isset($seen[$id]))throw new \LogicException('Invalid campaign room');
            foreach($room['requires'] as $required)if(!isset($seen[$required]))throw new \LogicException('Invalid campaign dependency');
            $seen[$id]=$room;
        }
        return $this->manifest=$seen;
    }
    public function level(string $id): array {
        if(isset($this->cache[$id]))return $this->cache[$id];
        $world=$this->world();
        if(!isset($world[$id]))throw new \DomainException('Unbekannter Raum.');
        $level=$this->bundle!==null?$this->bundle['levels'][$id]:require __DIR__.'/../content/'.$id.'.php';
        $characters=$this->bundle!==null?$this->bundle['characters']:require __DIR__.'/../content/characters.php';
        $actor=$level['npcId'];
        if($level['id']!==$id||$world[$id]['actor']!==$actor||!isset($characters[$actor])||$level['presentation']['actor']['id']!==$actor)throw new \LogicException('Invalid shared character reference');
        $level['npc']=$characters[$actor];
        $this->validate($level);
        return $this->cache[$id]=$level;
    }
    public function validate(array $level): void {
        $this->validatePsychology($level);
        InvestigationEngine::validateLevel($level);
        $nodes = $level['nodes'];
        if (!isset($nodes[$level['start']], $nodes[$level['exit']])) {
            throw new \LogicException('Invalid start or exit');
        }
        foreach ($nodes as $id => $node) {
            if (isset($node['ending'])) { continue; }
            foreach ($node['choices'] as $choice) {
                if (!isset($nodes[$choice['next']])) { throw new \LogicException('Invalid dialogue edge: '.$id); }
                foreach ($choice['requires'] ?? [] as $clue) {
                    if (!isset($level['clues'][$clue])) { throw new \LogicException('Unknown clue'); }
                }
            }
        }
        foreach ($level['objects'] as $object) {
            foreach (['x','y'] as $axis) {
                if (!is_numeric($object[$axis] ?? null) || $object[$axis] < 0 || $object[$axis] > 100) { throw new \LogicException('Invalid hotspot position'); }
            }
            if (!isset($level['clues'][$object['clue']])) { throw new \LogicException('Unknown object clue'); }
        }
        $actor = $level['presentation']['actor'] ?? null;
        if ($actor !== null) {
            if (!preg_match('~^assets/svg/[a-zA-Z0-9_-]+\.svg$~D', $actor['asset'] ?? '')) { throw new \LogicException('Invalid actor asset'); }
            foreach ($actor['variants'] ?? [] as $asset) {
                if (!preg_match('~^assets/svg/[a-zA-Z0-9_-]+\.svg$~D', $asset)) { throw new \LogicException('Invalid actor variant'); }
            }
            foreach (['x','y','width'] as $axis) {
                if (!is_numeric($actor[$axis] ?? null) || $actor[$axis] < 0 || $actor[$axis] > 100) { throw new \LogicException('Invalid actor geometry'); }
            }
        }
        foreach ($level['puzzles'] as $puzzle) {
            if (!isset($level['clues'][$puzzle['reward']])) { throw new \LogicException('Unknown puzzle reward'); }
            foreach ($puzzle['requires'] as $clue) {
                if (!isset($level['clues'][$clue])) { throw new \LogicException('Unknown puzzle requirement'); }
            }
        }
    }
    private function validatePsychology(array $level): void {
        $p=$level['npc'];
        $range=static function($v,int $min=0,int $max=100): void {
            if(!is_int($v)||$v<$min||$v>$max)throw new \LogicException('Invalid psychological parameter');
        };
        foreach(['motives','initialActivation','initialSatisfaction'] as $key) {
            if(count($p[$key])!==count(MotiveEngine::IDS))throw new \LogicException('Invalid motive map');
            foreach(MotiveEngine::IDS as $id)$range($p[$key][$id] ?? null);
        }
        foreach(['tension','trust','frustration'] as $id)$range($p['initialState'][$id] ?? null);
        $range($p['relationship']['credit'] ?? null);
        foreach($p['schemas'] as $schema) {
            if(!in_array($schema['type'],['self','relationship'],true)||!is_array($schema['triggers']))throw new \LogicException('Invalid schema');
            $range($schema['sensitivity']);$range($schema['initial']);
        }
        foreach(['norms'=>'self','rules'=>'relationship'] as $key=>$type)foreach($p[$key] as $item) {
            if(($p['schemas'][$item['schema']]['type'] ?? null)!==$type||!is_array($item['triggers']))throw new \LogicException('Invalid compensation link');
            $range($item['rigidity']);
        }
        foreach($p['strategies'] as $item)if(!in_array($item['mode'],['authentic','compensatory'],true))throw new \LogicException('Invalid strategy mode');
        foreach($level['nodes'] as $node) {
            UtilityEngine::validate($node,$p);
            if(!isset($p['strategies'][$node['defaultStrategy'] ?? '']))throw new \LogicException('Invalid default strategy');
            foreach($node['reactions'] ?? [] as $reaction) {
                if(!isset($p['strategies'][$reaction['strategy']]))throw new \LogicException('Invalid reaction strategy');
                foreach($reaction['when'] as $key=>$bounds) {
                    $known=['tension','pressure','credit','trust','schemaPeak','reciprocity'];
                    foreach(MotiveEngine::IDS as $id) { $known[]='motive.'.$id.'.activation'; $known[]='motive.'.$id.'.satisfaction'; }
                    if(!in_array($key,$known,true))throw new \LogicException('Invalid reaction condition');
                    foreach($bounds as $b=>$v){if(!in_array($b,['min','max'],true))throw new \LogicException('Invalid condition bound');$range($v,$key==='reciprocity'?-100:0);}
                    if(($bounds['min'] ?? -100)>($bounds['max'] ?? 100))throw new \LogicException('Inverted bounds');
                }
            }
            foreach($node['variants'] ?? [] as $id=>$variant)if(!isset($p['strategies'][$id])||!is_string($variant['line'] ?? null))throw new \LogicException('Invalid variant');
            foreach($node['variants']??[] as $variant)foreach($variant['choiceLabels']??[] as $key=>$label){
                if(!isset($node['choices'][$key])||!is_string($label)||trim($label)==='')throw new \LogicException('Invalid contextual choice label');
            }
            $choices=$node['choices']??[];
            if(isset($choices['npc_offer']))throw new \LogicException('Reserved NPC offer ID');
            foreach($node['utility']['candidates']??[] as $candidate)if(isset($candidate['offer'])){
                $offer=$candidate['offer'];
                if(!isset($level['nodes'][$offer['next']])||isset($offer['requires']))throw new \LogicException('Invalid NPC offer target or prerequisite');
                $choices[]=$offer;
            }
            foreach($choices as $choice) {
                $sig=$choice['signal'] ?? null;
                if(!is_array($sig)||!is_array($sig['tags'] ?? null))throw new \LogicException('Missing interaction signal');
                foreach($sig['motives'] ?? [] as $id=>$v){if(!in_array($id,MotiveEngine::IDS,true))throw new \LogicException('Unknown motive');$range($v,-100,100);}
                foreach(['credit','trust','exchange','tension','frustration'] as $key)if(isset($sig[$key]))$range($sig[$key],-100,100);
            }
        }
    }
}
