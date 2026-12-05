<?php
declare(strict_types=1);
namespace Unentangled;

/** Validate a data-only bundle before running any game engine with it. */
final class StudioValidator {
    public const MAX_BYTES=1000000;
    public function assets(): array {
        return array_map(fn($p)=>'assets/svg/'.basename($p),glob(dirname(__DIR__).'/assets/svg/*.svg') ?: []);
    }
    private function need(bool $ok,string $message): void {if(!$ok)throw new \DomainException($message);}
    private function map(mixed $v,string $p,int $max=160): array {
        $this->need(is_array($v)&&count($v)<=$max,$p.': ungültige Sammlung');
        foreach($v as $id=>$item)$this->need(is_string($id)&&preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$id)===1&&!in_array($id,['constructor','prototype'],true),$p.': ungültige ID');
        return $v;
    }
    private function str(mixed $v,string $p): void {$this->need(is_string($v)&&strlen($v)<=16000&&trim($v)!=='',$p.': Text fehlt oder ist zu lang');}
    private function fields(array $v,array $keys,string $p): void {foreach($keys as $k)$this->str($v[$k]??null,$p.'.'.$k);}
    private function list(mixed $v,string $p): array {$this->need(is_array($v)&&array_is_list($v)&&count($v)<=160,$p.': Liste erwartet');return $v;}
    private function asset(mixed $v,string $p): void {$this->need(is_string($v)&&in_array($v,$this->assets(),true),$p.': unbekannte SVG-Datei');}
    private function point(mixed $v,string $p,array $axes=['x','y']): void {
        $this->need(is_array($v),$p.': Position fehlt');
        foreach($axes as $k)$this->need(isset($v[$k])&&is_numeric($v[$k])&&$v[$k]>=0&&$v[$k]<=100,$p.'.'.$k.': 0–100 erwartet');
    }
    public function validate(array $b): array {
        $errors=[];$warnings=[];$stats=['rooms'=>0,'nodes'=>0,'endings'=>0,'objects'=>0,'characters'=>0];
        try{
            $this->need(($b['version']??null)===1,'Unbekannte Bundle-Version');
            $this->need(strlen(json_encode($b,JSON_THROW_ON_ERROR))<=self::MAX_BYTES,'Bundle zu groß');
            $world=$this->list($b['world']??null,'world');$this->need(count($world)>0&&count($world)<=32,'1–32 Räume erwartet');
            $levels=$this->map($b['levels']??null,'levels',32);$characters=$this->map($b['characters']??null,'characters',32);
            $stats['characters']=count($characters);
            $seen=[];
            foreach($world as $w){
                $this->need(is_array($w),'Ungültiger Raumeintrag');$this->fields($w,['id','title','room','chapter','theme','summary','actor'],'world');
                $id=$w['id'];$this->need(!isset($seen[$id])&&isset($levels[$id],$characters[$w['actor']]),'Raum-/Figurenreferenz ungültig: '.$id);
                foreach($this->list($w['requires']??null,$id.'.requires') as $r)$this->need(is_string($r)&&isset($seen[$r]),$id.': Freischaltung verweist auf späteren oder unbekannten Raum');
                $seen[$id]=true;
            }
            $this->need(count($seen)===count($levels),'Nicht registrierte Räume');
            foreach($characters as $id=>$p){$this->need(is_array($p)&&($p['id']??null)===$id,'Figuren-ID: '.$id);foreach(['schemas','norms','rules','strategies'] as $k)$this->map($p[$k]??null,$id.'.'.$k);}
            LivingWorldEngine::validate($b['living']??[],$levels,$characters);
            NarrativeEngine::validate($b['narrative']??[],$levels,$characters);
            if(isset($b['mystery'])){ $this->need(is_array($b['mystery'])&&$b['mystery']!==[],'Mystery-Inhalte fehlen'); MysteryEngine::validate($b['mystery']); }
            $repo=new ContentRepository($b);
            foreach($world as $w){
                $id=$w['id'];$l=$levels[$id];
                try{
                    $this->need(is_array($l),$id.': Raumdaten fehlen');$this->fields($l,['id','title','subtitle','scene','npcId','start','exit'],$id);
                    $this->need($l['id']===$id&&$l['npcId']===$w['actor']&&$l['title']===$w['title'],$id.': Register und Raumdaten widersprechen sich');
                    $this->asset($l['scene'],$id.'.scene');
                    $p=$l['presentation']??[];$this->need(is_array($p),$id.': Präsentation fehlt');
                    $a=$p['actor']??[];$this->fields($a,['id','name'],$id.'.actor');
                    $this->need($a['id']===$w['actor'],$id.': Figurenreferenz');
                    $this->asset($a['asset']??null,$id.'.actor.asset');$this->point($a,$id.'.actor',['x','y','width']);
                    $this->need($a['width']>0,$id.': Figurenbreite');
                    foreach($a['variants']??[] as $asset)$this->asset($asset,$id.'.variant');
                    $this->point($a['interaction']??null,$id.'.interaction');$this->point($p['exit']??null,$id.'.exit');
                    $nodes=$this->map($l['nodes']??null,$id.'.nodes');$clues=$this->map($l['clues']??null,$id.'.clues');$objects=$this->map($l['objects']??null,$id.'.objects');$puzzles=$this->map($l['puzzles']??null,$id.'.puzzles');
                    $this->need(isset($nodes[$l['start']],$nodes[$l['exit']]['ending'])&&!isset($nodes[$l['start']]['ending']),$id.': Start oder Ausgang ungültig');
                    foreach($clues as $cid=>$clue){$this->fields($clue,['title','text'],$id.'.'.$cid);foreach($clue['detail']??[] as $detail)$this->fields($detail,['label','value'],$id.'.detail');}
                    $available=[];
                    foreach($objects as $oid=>$o){$this->fields($o,['label','clue'],$id.'.'.$oid);$this->point($o,$id.'.'.$oid);$this->need(isset($clues[$o['clue']]),$id.': unbekannter Hinweis');$available[$o['clue']]=true;}
                    foreach($puzzles as $pid=>$puzzle){$this->fields($puzzle,['label','reward'],$id.'.'.$pid);$this->need(isset($clues[$puzzle['reward']]),$id.': Rätselbelohnung fehlt');foreach($this->list($puzzle['requires']??null,$id.'.'.$pid) as $r)$this->need(is_string($r)&&isset($clues[$r]),$id.': Rätselhinweis fehlt');}
                    // Monotone clue closure detects circular dependencies and unreachable rewards.
                    do{$before=count($available);foreach($puzzles as $puzzle)if(!array_diff($puzzle['requires'],array_keys($available)))$available[$puzzle['reward']]=true;}while(count($available)>$before);
                    foreach($puzzles as $pid=>$puzzle)$this->need(!array_diff($puzzle['requires'],array_keys($available)),$id.': blockiertes oder zyklisches Rätsel '.$pid);
                    foreach($clues as $cid=>$clue)if(!isset($available[$cid]))$warnings[]=$id.': nicht auffindbarer Hinweis '.$cid;
                    foreach($nodes as $nid=>$n){
                        $this->fields($n,['line','defaultStrategy'],$id.'.'.$nid);
                        if(isset($n['ending'])){$this->fields($n,['ending','feedback'],$id.'.'.$nid);$this->need(empty($n['choices']),$id.': Endknoten mit weiteren Optionen');continue;}
                        $this->fields($n,['speaker'],$id.'.'.$nid);
                        $choices=$this->map($n['choices']??null,$id.'.'.$nid.'.choices',80);
                        $this->need(count($choices)>0,$id.': leerer Dialogknoten '.$nid);
                        foreach($choices as $cid=>$c){
                            $this->fields($c,['label','next'],$id.'.'.$nid.'.'.$cid);
                            $this->need(isset($nodes[$c['next']]),$id.': Dialogziel fehlt '.$c['next']);
                            foreach($this->list($c['requires']??[],$id.'.'.$cid) as $r)$this->need(is_string($r)&&isset($available[$r]),$id.': unerreichbare Voraussetzung '.$cid);
                        }
                    }
                    $visited=[];$queue=[$l['start'],$l['exit']];
                    while($queue){$nid=array_shift($queue);if(isset($visited[$nid]))continue;$visited[$nid]=true;foreach($nodes[$nid]['choices']??[] as $c)$queue[]=$c['next'];}
                    foreach($nodes as $nid=>$n)$this->need(isset($visited[$nid]),$id.': unerreichbarer Dialogknoten '.$nid);
                    // Cycles are allowed (conversation loops), but each node can reach the global exit.
                    $this->fields($l['debrief']??[],['intro','motives','schemas','relationship'],$id.'.debrief');
                    $this->need(is_array($l['debrief']['strategies']??null),$id.': Strategieauswertung fehlt');
                    $level=$repo->level($id);$engine=new GameEngine($level);
                    $state=$engine->start();$engine->view($state);
                    foreach($objects as $oid=>$o)$state=$engine->dispatch($state,'inspect',$oid);
                    do{$before=count($state['solved']);foreach($engine->view($state)['puzzles'] as $puzzle)$state=isset($puzzle['challenge'])?$engine->dispatch($state,'solve',json_encode(['puzzle'=>$puzzle['id'],'answer'=>$level['puzzles'][$puzzle['id']]['challenge']['answer']],JSON_THROW_ON_ERROR)):$engine->dispatch($state,'combine',$puzzle['id']);}while(count($state['solved'])>$before);
                    $queue=[$state];$tested=[];
                    while($queue){$s=array_shift($queue);if(isset($tested[$s['node']]))continue;$tested[$s['node']]=true;$view=$engine->view($s);foreach($view['choices'] as $c)$queue[]=$engine->dispatch($s,'choose',$c['id']);if($view['ending']===null)$queue[]=$engine->dispatch($s,'leave');}
                    $this->need(count($tested)===count($nodes),$id.': nicht alle Dialoge im Spiel erreichbar');
                    $stats['rooms']++;$stats['nodes']+=count($nodes);$stats['endings']+=count(array_filter($nodes,fn($n)=>isset($n['ending'])));$stats['objects']+=count($objects);
                }catch(\Throwable $e){$errors[]=$id.': '.$e->getMessage();}
            }
        }catch(\Throwable $e){$errors[]=$e->getMessage();}
        return ['valid'=>!$errors,'errors'=>$errors,'warnings'=>$warnings,'stats'=>$stats];
    }
}
