<?php
declare(strict_types=1);
namespace Unentangled;

/** Owns global revision, room snapshots and first-completion relationship ledger. */
final class CampaignEngine {
    private LivingWorldEngine $living;
    private NarrativeEngine $narrative;
    public function __construct(private ContentRepository $content=new ContentRepository()) {$this->living=new LivingWorldEngine($content->living());$this->narrative=new NarrativeEngine($content->narrative());}
    public function start(int $revision=0,?string $seed=null): array {
        return ['version'=>1,'seed'=>$seed??bin2hex(random_bytes(16)),'revision'=>$revision,'active'=>null,'rooms'=>[],'completed'=>[],'relationships'=>[],'discoveries'=>[],'endings'=>[]];
    }
    public function migrate(?array $legacy): array {
        $s=$this->start(($legacy['revision'] ?? -1)+1);
        if($legacy===null||($legacy['level'] ?? '')!=='office')return $s;
        $l=$this->content->level('office');$e=new GameEngine($l);
        $room=$e->migrate($legacy);
        $s['active']='office';$s['rooms']['office']=['state'=>$room,'baseline'=>(new RelationshipEngine())->initial($l['npc']),'learningBaseline'=>[]];
        $this->record($s,'office');
        return $s;
    }
    private function unlocked(array $s,string $id): bool {
        $w=$this->content->world();
        return isset($w[$id]) && count(array_diff($w[$id]['requires'],array_keys($s['completed'])))===0;
    }
    private function createRoom(array $s,string $id): array {
        $l=$this->content->level($id);
        $rel=$s['relationships'][$l['npcId']]['state'] ?? (new RelationshipEngine())->initial($l['npc']);
        $learn=$s['relationships'][$l['npcId']]['learning']??[];
        $seed=hash('sha256',($s['seed']??'legacy').'|'.$id);
        return ['state'=>(new GameEngine($l))->start(0,$rel,$seed,$learn),'baseline'=>$rel,'learningBaseline'=>$learn];
    }
    public function dispatch(array $s,string $type,string $id=''): array {
        $s['living']=$this->living->synchronize($s);
        $advance=false;
        switch($type){
            case 'solve_finale':
            case 'choose_epilogue':
                $s['narrative']=$this->narrative->action($s,$type,$id);
                break;
            case 'advance_world':
            case 'read_world':
            case 'reply_world':
                $s['living']=$this->living->action($s,$type,$id);
                break;
            case 'enter':
                if(!$this->unlocked($s,$id))throw new \DomainException('Dieser Raum ist noch nicht verfügbar.');
                $advance=!isset($s['rooms'][$id]);
                $s['rooms'][$id] ??= $this->createRoom($s,$id);
                $s['active']=$id;
                break;
            case 'lobby':
                $s['active']=null;
                break;
            case 'solve_archive':
                $archive=$this->archive($s);
                if($s['active']!==null||!($archive['available']??false)||($s['archiveSolved']??false))throw new \DomainException('Das Archiv ist noch nicht verfügbar.');
                $input=InvestigationEngine::decode($id);
                if($input['puzzle']!=='archive')throw new \DomainException('Unbekannte Untersuchung.');
                $s['archiveSolved']=InvestigationEngine::matches($archive['challenge'],$input['answer']);
                $s['archiveNotice']=$s['archiveSolved']?'Die drei Zusammenhänge sind verbunden. Das Archiv ist entschlüsselt.':'Einige Spuren passen noch nicht zu den Fragen. Lies die Fundstücke erneut.';
                break;
            case 'restart_campaign':
                return $this->start($s['revision']+1);
            default:
                $room=$s['active'];
                if($room===null)throw new \DomainException('Wähle zuerst einen Raum.');
                if($type==='reset'){
                    $s['rooms'][$room]=$this->createRoom($s,$room);
                }else{
                    $e=new GameEngine($this->content->level($room));
                    $s['rooms'][$room]['state']=$e->dispatch($s['rooms'][$room]['state'],$type,$id);
                    $wasComplete=isset($s['completed'][$room]);
                    $this->record($s,$room);
                    $advance=!$wasComplete&&isset($s['completed'][$room]);
                }
        }
        $s['living']=$this->living->synchronize($s,$advance);
        $s['revision']++;
        return $s;
    }
    private function record(array &$s,string $id): void {
        $entry=$s['rooms'][$id];$state=$entry['state'];$l=$this->content->level($id);
        $s['discoveries'][$id]=array_values(array_unique(array_merge($s['discoveries'][$id] ?? [],$state['clues'])));
        $node=$l['nodes'][$state['node']];
        if(!isset($node['ending']))return;
        $s['endings'][$id][$state['node']]=$node['ending'];
        if(isset($s['completed'][$id]))return; // Replays never farm credit or alter the first story.
        $s['completed'][$id]=['label'=>$node['ending'],'node'=>$state['node']];
        $actor=$l['npcId'];$before=$entry['baseline'];$after=$state['npc']['relationship'];
        $ledger=$s['relationships'][$actor] ?? ['state'=>$before,'rooms'=>[]];
        // Merge a delta, so suspended rooms cannot overwrite another room's changes.
        foreach(['credit','trust','reciprocity'] as $key){
            $ledger['state'][$key]=MotiveEngine::clamp($ledger['state'][$key]+$after[$key]-$before[$key],$key==='reciprocity'?-100:0,100);
        }
        $ledger['state']['encounters']+=max(0,$after['encounters']-$before['encounters']);
        // Merge only the learning gained during this encounter. Replays are excluded above.
        $ledger['learning']??=[];
        foreach($state['npc']['learning']??[] as $strategy=>$observed){
            $baseline=$entry['learningBaseline'][$strategy]??['value'=>0,'uses'=>0];
            $added=max(0,$observed['uses']-$baseline['uses']);
            if(!$added)continue;
            $prior=$ledger['learning'][$strategy]??['value'=>0,'uses'=>0];
            $ledger['learning'][$strategy]=['value'=>MotiveEngine::clamp($prior['value']+$observed['value']-$baseline['value'],-100,100),'uses'=>min(1000,$prior['uses']+$added)];
        }
        $ledger['rooms'][]=$id;$s['relationships'][$actor]=$ledger;
    }
    private function archive(array $s): ?array {
        $items=[];$answer=[];$found=0;$total=0;$finished=true;
        foreach($this->content->world() as $id=>$w){
            $l=$this->content->level($id);$i=$l['investigation']??null;
            if(!$i)continue;
            $total++;$reward=$l['puzzles'][$i['puzzle']]['reward'];
            if(!isset($s['completed'][$id]))$finished=false;
            if(!in_array($reward,$s['discoveries'][$id]??[],true))continue;
            $found++;$items[$id]=$w['room'].': '.$l['clues'][$reward]['text'];$answer[$id]=$i['category'];
        }
        if(!$total)return null;
        return ['found'=>$found,'total'=>$total,'available'=>$found===$total&&$finished,'solved'=>$s['archiveSolved']??false,
            'notice'=>$s['archiveNotice']??'',
            'challenge'=>['type'=>'classify','prompt'=>'Ordne die Spuren der Frage zu, die sie am direktesten beantworten.','hint'=>'Vereinbarungen, Beiträge und Sichtweisen sind drei unterschiedliche Informationsarten.','items'=>$items,'options'=>InvestigationEngine::CATEGORIES,'answer'=>$answer]];
    }
    public function view(array $s): array {
        $rooms=[];$world=$this->content->world();
        $living=$this->living->view($s);
        $archive=$this->archive($s);
        if($archive!==null)$archive['challenge']=$archive['available']&&!$archive['solved']?InvestigationEngine::view($archive['challenge']):null;
        foreach($world as $id=>$w){
            $entry=$s['rooms'][$id]['state'] ?? null;
            $unlocked=$this->unlocked($s,$id);
            $status=!$unlocked?'locked':(isset($s['completed'][$id])?'completed':($entry!==null?'in_progress':'available'));
            $level=$this->content->level($id);$i=$level['investigation']??null;
            $trace=$i?in_array($level['puzzles'][$i['puzzle']]['reward'],$s['discoveries'][$id]??[],true):null;
            $rooms[]=['worldChanges'=>count($living['updates'][$id]??[]),'trace'=>$trace,'id'=>$id,'title'=>$w['title'],'room'=>$w['room'],'chapter'=>$w['chapter'],'theme'=>$w['theme'],'summary'=>$w['summary'],
                'actor'=>ucfirst($w['actor']),'status'=>$status,'requires'=>array_map(fn($r)=>$world[$r]['room'],$w['requires']),
                'ending'=>$s['completed'][$id]['label'] ?? null,'endings'=>array_values($s['endings'][$id] ?? []),'discoveries'=>count($s['discoveries'][$id] ?? []),
                'scene'=>$this->content->level($id)['scene']];
        }
        $relationships=[];
        foreach($s['relationships'] as $actor=>$ledger){
            $relationships[]=['name'=>ucfirst($actor),'encounters'=>array_map(fn($id)=>['room'=>$world[$id]['room'],'ending'=>$s['completed'][$id]['label']],$ledger['rooms'])];
        }
        $campaign=['narrative'=>$this->narrative->view($s,$world),'living'=>$living,'archive'=>$archive,'rooms'=>$rooms,'completed'=>count($s['completed']),'total'=>count($world),'discoveries'=>array_sum(array_map('count',$s['discoveries'])),
            'endings'=>array_sum(array_map('count',$s['endings'])),'relationships'=>$relationships,'finished'=>count($s['completed'])===count($world)];
        $active=$s['active'];
        if($active===null)return ['mode'=>'lobby','revision'=>$s['revision'],'title'=>'Das Haus der Begegnungen','subtitle'=>'Wähle eine Tür und entdecke deinen eigenen Weg.','campaign'=>$campaign,'clues'=>[],'notice'=>''];
        $l=$this->content->level($active);$v=(new GameEngine($l))->view($s['rooms'][$active]['state']);
        $previous=[];
        foreach($s['relationships'][$l['npcId']]['rooms'] ?? [] as $id)if($id!==$active)$previous[]=['room'=>$world[$id]['room'],'ending'=>$s['completed'][$id]['label']];
        return array_merge($v,['worldUpdates'=>$living['updates'][$active]??[],'mode'=>'room','roomId'=>$active,'revision'=>$s['revision'],'campaign'=>$campaign,'previousEncounters'=>$previous,'replay'=>isset($s['completed'][$active]) && $v['ending']===null]);
    }
}
