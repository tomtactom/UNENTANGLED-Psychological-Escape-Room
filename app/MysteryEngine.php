<?php
declare(strict_types=1);
namespace Unentangled;

/** Separate, event-driven adventure. All actions and secrets are authoritative on the server. */
final class MysteryEngine {
    private array $data;
    private array $profiles;
    private PsychologyEngine $psychology;
    public function __construct(?array $data=null) {
        $this->data=$data??require __DIR__.'/../content/mystery.php';
        $this->profiles=require __DIR__.'/../content/characters.php';
        $this->psychology=new PsychologyEngine();
    }
    private static function need(bool $ok,string $why): void {if(!$ok)throw new \LogicException('Mystery: '.$why);}
    private static function validId(mixed $v): bool {return is_string($v)&&preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$v)===1&&!in_array($v,['constructor','prototype'],true);}
    private static function txt(mixed $v): bool {return is_string($v)&&trim($v)!==''&&strlen($v)<=4000;}
    private static function map(mixed $v,int $min=0,int $max=64): array {
        self::need(is_array($v)&&count($v)>=$min&&count($v)<=$max,'invalid map');
        foreach($v as $id=>$x)self::need(self::validId($id)&&is_array($x),'invalid map entry');return $v;
    }
    private static function refs(mixed $list,array $map): void {
        self::need(is_array($list)&&array_is_list($list)&&count($list)<=32,'invalid reference list');
        foreach($list as $id)self::need(is_string($id)&&isset($map[$id]),'unknown reference');
    }
    private static function flags(mixed $list): void {
        self::need(is_array($list)&&array_is_list($list)&&count($list)<=24,'invalid flags');
        foreach($list as $id)self::need(self::validId($id),'invalid flag ID');
    }
    private static function asset(mixed $v): bool {return is_string($v)&&preg_match('~^assets/svg/[a-zA-Z0-9_-]+\.svg$~D',$v)===1&&is_file(dirname(__DIR__).'/'.$v);}
    public static function validate(array $d): void {
        if(!$d)return;
        self::need(($d['version']??null)===1&&self::txt($d['title']??null)&&self::txt($d['intro']??null),'invalid story');
        $rooms=self::map($d['rooms']??null,5,16);$items=self::map($d['items']??null,5,32);$evidence=self::map($d['evidence']??null,7,32);
        $objects=self::map($d['objects']??null,8,64);$actors=self::map($d['actors']??null,3,3);
        foreach(['hall','office','workshop','cafe','gallery'] as $id)self::need(isset($rooms[$id]),'required room '.$id);
        foreach(['key','drawing','film','filter','frame'] as $id)self::need(isset($items[$id]),'required item '.$id);
        foreach(['photo','projection'] as $id)self::need(isset($evidence[$id]),'required evidence '.$id);
        foreach(['drawer','projector','wall','display'] as $id)self::need(isset($objects[$id]),'required object '.$id);
        $profiles=require __DIR__.'/../content/characters.php';
        self::need(!array_diff_key($actors,$profiles)&&!array_diff_key($profiles,$actors),'required cast');
        foreach($rooms as $id=>$r){
            self::need(self::txt($r['name']??null)&&self::txt($r['description']??null)&&self::asset($r['scene']??null),'invalid room');
            self::refs($r['links']??null,$rooms);
            foreach($r['links'] as $link)self::need(in_array($id,$rooms[$link]['links']??[],true)&&$link!==$id,'links must be reciprocal');
        }
        $seen=['hall'=>true];$q=['hall'];while($q){foreach($rooms[array_shift($q)]['links'] as $id)if(!isset($seen[$id])){$seen[$id]=true;$q[]=$id;}}
        self::need(count($seen)===count($rooms),'disconnected room');
        foreach($items as $i)foreach(['name','description','icon'] as $k)self::need(self::txt($i[$k]??null),'invalid item');
        foreach($evidence as $e)foreach(['name','text','source'] as $k)self::need(self::txt($e[$k]??null),'invalid evidence');
        $effects=function($a)use($items,$evidence){
            foreach(['give','consume'] as $k)self::refs($a[$k]??[],$items);
            foreach(['flags','requiresAbsent'] as $k)self::flags($a[$k]??[]);
            if(isset($a['once']))self::need(self::validId($a['once']),'invalid once flag');
            if(isset($a['evidence']))self::need(is_string($a['evidence'])&&isset($evidence[$a['evidence']]),'unknown evidence');
        };
        foreach($objects as $o){
            self::need(is_string($o['room']??null)&&isset($rooms[$o['room']])&&self::txt($o['label']??null)&&self::txt($o['text']??null),'invalid object');
            foreach(['x','y'] as $k)self::need(is_int($o[$k]??null)&&$o[$k]>=5&&$o[$k]<=95,'object coordinate');
            if(isset($o['take']))self::need(is_string($o['take'])&&isset($items[$o['take']]),'unknown take item');
            if(isset($o['visibleWhen']))self::need(self::validId($o['visibleWhen']),'invalid visibility flag');
            if(isset($o['toggle']))self::need(self::validId($o['toggle']),'invalid toggle');
            if(isset($o['after']))self::need(is_array($o['after'])&&self::validId($o['after']['flag']??null)&&self::txt($o['after']['text']??null),'invalid changed object');
            self::flags($o['requires']['flagsAbsent']??[]);$effects($o);
            foreach(self::map($o['use']??[]) as $item=>$u){self::need(isset($items[$item])&&self::txt($u['text']??null),'invalid item use');$effects($u);}
        }
        foreach($actors as $id=>$a){
            self::need(self::txt($a['name']??null)&&self::asset($a['asset']??null)&&is_string($a['home']??null)&&isset($rooms[$a['home']]),'invalid actor');
            foreach($a['positions']??[] as $room=>$p)self::need(isset($rooms[$room])&&is_array($p)&&count($p)===2&&isset($p[0],$p[1])&&is_int($p[0])&&is_int($p[1])&&min($p)>=5&&max($p)<=95,'invalid actor position');
            $tasks=$a['tasks']??null;self::need(is_array($tasks)&&array_is_list($tasks)&&count($tasks)>=2&&count($tasks)<=12,'invalid tasks');
            $ids=[];$fallback=false;
            $featureKeys=array_keys(UtilityEngine::features((new PsychologyEngine())->initial($profiles[$id],['line'=>'','defaultStrategy'=>'clarify'],null,'validate'),$profiles[$id]));
            foreach($tasks as $task){
                self::need(is_array($task)&&self::validId($task['id']??null)&&!isset($ids[$task['id']])&&is_string($task['room']??null)&&isset($rooms[$task['room']],$a['positions'][$task['room']])&&self::txt($task['label']??null),'invalid task');
                self::need(is_int($task['base']??null)&&abs($task['base'])<=100,'task base');
                foreach($task['weights']??[] as $key=>$v)self::need(in_array($key,$featureKeys,true)&&is_int($v)&&abs($v)<=40,'task weight');
                self::refs($task['requiresKnowledge']??[],$evidence);
                if(isset($task['once']))self::need(self::validId($task['once']),'task flag');elseif(empty($task['requiresKnowledge']))$fallback=true;
                $ids[$task['id']]=true;
            }self::need($fallback,'actor needs an ongoing activity');
            if(isset($a['perception'])){foreach(['observation','initial','uncertain','revised'] as $k)self::need(self::txt($a['perception'][$k]??null),'invalid perception');self::refs($a['perception']['revisesOn']??null,$evidence);}
            $topics=self::map($a['topics']??null,2,16);self::need(isset($topics['memory']['evidence']),'memory topic required');
            foreach($topics as $topic){
                self::need(self::txt($topic['label']??null)&&is_array($topic['lines']??null)&&count($topic['lines'])===2&&self::txt($topic['lines'][0]??null)&&self::txt($topic['lines'][1]??null),'invalid topic');
                if(isset($topic['requiresItem']))self::need(is_string($topic['requiresItem'])&&isset($items[$topic['requiresItem']]),'topic item');
                $effects($topic);
                $signal=$topic['signal']??[];self::need(is_array($signal),'invalid signal');
                self::flags($signal['tags']??[]);
                foreach($signal['motives']??[] as $key=>$v)self::need(in_array($key,MotiveEngine::IDS,true)&&is_int($v)&&abs($v)<=30,'invalid signal motive');
                foreach($signal as $k=>$v)if(!in_array($k,['tags','motives'],true))self::need(in_array($k,['tension','trust','frustration','credit','exchange'],true)&&is_int($v)&&abs($v)<=30,'invalid signal');
            }
        }
        foreach($d['peerScenes']??[] as $pair=>$scene){$ids=explode(':',$pair);self::need(count($ids)===2&&$ids[0]!==$ids[1]&&isset($actors[$ids[0]],$actors[$ids[1]])&&is_array($scene['lines']??null)&&count($scene['lines'])>=2&&count($scene['lines'])<=6,'invalid peer scene');foreach($scene['lines'] as $line)self::need(is_array($line)&&count($line)===2&&in_array($line[0],$ids,true)&&self::txt($line[1]??null),'invalid peer line');self::need(isset($evidence[$scene['evidence']??'']),'unknown peer evidence');}
        $o=$d['optics']??[];self::need(self::txt($o['hint']??null)&&self::txt($o['text']??null),'invalid optics');
        $h=$d['hypothesis']??[];self::need(self::txt($h['prompt']??null)&&self::txt($h['feedback']??null)&&is_array($h['options']??null)&&count($h['options'])>=2&&count($h['options'])<=6,'invalid hypothesis');
        foreach($h['options'] as $id=>$v)self::need(self::validId($id)&&self::txt($v),'invalid hypothesis option');
        self::need(is_string($h['answer']??null)&&isset($h['options'][$h['answer']]),'invalid hypothesis answer');
        self::refs($h['required']??null,$evidence);self::refs($h['alternatives']??null,$evidence);
        self::need(count($h['required'])===2&&count(array_unique($h['required']))===2&&count($h['alternatives'])>=1&&!array_intersect($h['required'],$h['alternatives']),'invalid proof structure');
        $ends=self::map($d['endings']??null,3,3);foreach(['exhibit','observe','leave'] as $id)self::need(self::txt($ends[$id]['label']??null)&&self::txt($ends[$id]['text']??null),'invalid ending');
        // Fixed interaction contract for the vertical slice: verify key quest edges remain present.
        foreach([['drawer','key','drawing','drawer_open'],['projector','filter',null,'optics_ready'],['wall','frame',null,'frame_installed'],['display','drawing',null,'art_installed']] as [$obj,$item,$give,$flag]){
            $u=$objects[$obj]['use'][$item]??[];self::need(in_array($flag,$u['flags']??[],true)&&(!$give||in_array($give,$u['give']??[],true)),'quest interaction missing '.$obj);
        }
    }
    private function flag(array $s,string $id): bool {return ($s['flags'][$id]??false)===true;}
    private function add(array &$s,string $id): void {if(!in_array($id,$s['inventory'],true))$s['inventory'][]=$id;}
    private function evidence(array &$s,string $id): void {if(!in_array($id,$s['evidence'],true))$s['evidence'][]=$id;}
    private function log(array &$s,string $text): void {$s['events'][]=['tick'=>$s['tick'],'text'=>$text];$s['events']=array_slice($s['events'],-40);}
    private function apply(array &$s,array $effect): void {
        foreach($effect['give']??[] as $id)$this->add($s,$id);
        $s['inventory']=array_values(array_diff($s['inventory'],$effect['consume']??[]));
        foreach($effect['flags']??[] as $id)$s['flags'][$id]=true;
        if(isset($effect['evidence']))$this->evidence($s,$effect['evidence']);
    }
    private function node(string $line,string $alternate): array {
        return ['line'=>$line,'defaultStrategy'=>'clarify','variants'=>['restate'=>['line'=>$alternate],'reflect'=>['line'=>$line]],
            'utility'=>['noise'=>1,'allowPause'=>true,'candidates'=>[
                'clarify'=>['base'=>55,'weights'=>['trust'=>12,'tension'=>-10]],
                'restate'=>['base'=>45,'weights'=>['tension'=>32,'pressure'=>16]],
                'reflect'=>['base'=>40,'weights'=>['paused'=>35,'motive.autonomy.need'=>10]]
            ]]];
    }
    public function start(int $revision=0,?string $seed=null): array {
        $seed??=bin2hex(random_bytes(16));
        $s=['version'=>1,'mode'=>'mystery','revision'=>$revision,'seed'=>$seed,'room'=>'hall','tick'=>0,'inventory'=>[],'evidence'=>[],'flags'=>[],'seen'=>[],'taken'=>[],'actors'=>[],'angles'=>[0,0,0,0,0,0],'peers'=>[],'sceneTalk'=>[],'ending'=>null,'notice'=>$this->data['intro'],'events'=>[],'talk'=>null,'attempts'=>['optics'=>0,'hypothesis'=>0]];
        foreach($this->data['actors'] as $id=>$a)$s['actors'][$id]=['room'=>$a['home'],'task'=>null,'since'=>0,'lastTasks'=>[],'knowledge'=>[],'psych'=>$this->psychology->initial($this->profiles[$id],$this->node('','Noch einen Moment.'),null,hash('sha256',$seed.$id))];
        $this->advance($s,null,false);
        return $s;
    }
    public function migrate(?array $unused=null): array {return $this->start();}
    /** Own goals compete via the existing fictional motive/affect features. One logical turn, no wall clock. */
    private function advance(array &$s,string|array|null $hold=null,bool $tick=true): void {
        if($tick)$s['tick']++;
        foreach($this->data['actors'] as $id=>$a){
            if($id===$hold||(is_array($hold)&&in_array($id,$hold,true)))continue;
            $state=&$s['actors'][$id];
            $previous=$state['task'];
            // Complete a task after two logical steps; world state changes, rather than only dialogue.
            foreach($a['tasks'] as $task)if($task['id']===$previous&&isset($task['once'])&&$s['tick']-$state['since']>=2&&!$this->flag($s,$task['once'])){
                $s['flags'][$task['once']]=true;if($task['once']==='lighting_corrected')$s['flags']['soft_light']=true;$this->log($s,$a['name'].' hat eine Vorbereitung abgeschlossen: '.$task['label'].'.');
            }
            $features=UtilityEngine::features($state['psych'],$this->profiles[$id]);$rank=[];
            foreach($a['tasks'] as $task){
                if(isset($task['once'])&&$this->flag($s,$task['once']))continue;
                if(array_diff($task['requiresKnowledge']??[],$state['knowledge']??[]))continue;
                $score=$task['base'];foreach($task['weights']??[] as $key=>$w)$score+=$w*$features[$key]/100;
                if($task['id']===$previous&&$s['tick']-$state['since']<2)$score+=1000;
                elseif($task['id']===$previous)$score-=min(60,12*($s['tick']-$state['since']));
                $recent=$state['lastTasks']??[];if($task['id']!==$previous&&isset($recent[$task['id']]))$score-=max(0,20-5*($s['tick']-$recent[$task['id']]));
                $rank[$task['id']]=$score;
            }
            uksort($rank,fn($x,$y)=>($rank[$y]<=>$rank[$x])?:strcmp($x,$y));
            $winner=array_key_first($rank);
            foreach($a['tasks'] as $task)if($task['id']===$winner){
                if($previous!==$winner){if($previous!==null)$state['lastTasks'][$previous]=$s['tick'];$state['task']=$winner;$state['since']=$s['tick'];$state['room']=$task['room'];if($tick)$this->log($s,$a['name'].' '.$task['label'].' ('.$this->data['rooms'][$task['room']]['name'].').');}
                break;
            }
            unset($state);
        }
        if($tick)$this->peerEvents($s);
    }
    private function peerEvents(array &$s): void {
        $ids=array_keys($s['actors']);for($i=0;$i<count($ids);$i++)for($j=$i+1;$j<count($ids);$j++){
            $a=$ids[$i];$b=$ids[$j];$room=$s['actors'][$a]['room'];if($room!==$s['actors'][$b]['room'])continue;
            $key=$a.':'.$b;$last=$s['peers'][$key]??['last'=>-10,'count'=>0];if($s['tick']-$last['last']<4)continue;
            $s['peers'][$key]=['last'=>$s['tick'],'count'=>$last['count']+1];
            // Share documentary evidence encountered in the world; interpretations stay distinct.
            $shared=array_values(array_unique(array_merge($s['actors'][$a]['knowledge']??[],$s['actors'][$b]['knowledge']??[])));
            $s['actors'][$a]['knowledge']=$shared;$s['actors'][$b]['knowledge']=$shared;
            if(isset($this->data['peerScenes'][$key]))$s['sceneTalk'][$room]=['pair'=>$key,'tick'=>$s['tick'],'heard'=>false];
            $this->log($s,$this->data['actors'][$a]['name'].' und '.$this->data['actors'][$b]['name'].' tauschen sich in '.$this->data['rooms'][$room]['name'].' über die Vorbereitungen aus.');
            if($room==='cafe'&&in_array('sam',[$a,$b],true)&&in_array('noor',[$a,$b],true)&&!$this->flag($s,'shared_cafe')){$s['flags']['shared_cafe']=true;$this->log($s,'Sam und Noor stellen zwei Tassen an den ruhigen Fensterplatz.');}
        }
    }
    private function visible(array $s,array $o): bool {return !isset($o['visibleWhen'])||$this->flag($s,$o['visibleWhen']);}
    private function object(array $s,string $id): array {
        $o=$this->data['objects'][$id]??null;
        if(!$o||$o['room']!==$s['room']||!$this->visible($s,$o))throw new \DomainException('Dieser Gegenstand ist hier nicht erreichbar.');
        return $o;
    }
    private function person(array $s,string $id): array {
        if(!isset($s['actors'][$id])||$s['actors'][$id]['room']!==$s['room'])throw new \DomainException('Die Person befindet sich inzwischen in einem anderen Raum.');
        return $this->data['actors'][$id];
    }
    private function topicAvailable(array $s,array $t): bool {
        if(isset($t['requiresItem'])&&!in_array($t['requiresItem'],$s['inventory'],true))return false;
        foreach($t['requiresAbsent']??[] as $flag)if($this->flag($s,$flag))return false;
        return true;
    }
    private function speak(array &$s,string $actor,array $topic): void {
        $node=$this->node($topic['lines'][0],$topic['lines'][1]);$p=&$s['actors'][$actor]['psych'];
        $p=$this->psychology->transition($p,$this->profiles[$actor],$topic['signal']??[],$node);
        $line=$this->psychology->presentation($p,$node)['line'];$this->apply($s,$topic);
        $s['talk']=['actor'=>$actor,'line'=>$line];$s['notice']=$this->data['actors'][$actor]['name'].': „'.$line.'“';
        $this->advance($s,$actor);
    }
    private function currentPeer(array $s): ?array {
        $record=$s['sceneTalk'][$s['room']]??null;if(!$record)return null;
        $pair=explode(':',$record['pair']);foreach($pair as $actor)if($s['actors'][$actor]['room']!==$s['room'])return null;
        $scene=$this->data['peerScenes'][$record['pair']]??null;if(!$scene)return null;
        return ['record'=>$record,'scene'=>$scene,'people'=>array_map(fn($id)=>$this->data['actors'][$id]['name'],$pair)];
    }
    private function perception(array $s,string $actor): ?array {
        $p=$this->data['actors'][$actor]['perception']??null;if(!$p)return null;
        $state=$s['actors'][$actor];$features=UtilityEngine::features($state['psych'],$this->profiles[$actor]);
        $revised=(bool)array_intersect($p['revisesOn'],$state['knowledge']??[]);
        // Activated fictional schemas bias initial interpretation; documented evidence can revise it.
        $inference=$revised?$p['revised']:(($features['schemaPeak']>=40||$features['tension']>=45)?$p['initial']:$p['uncertain']);
        return ['observation'=>$p['observation'],'interpretation'=>$inference,'revised'=>$revised];
    }
    public function dispatch(array $s,string $type,string $id=''): array {
        if($type==='reset')return $this->start($s['revision']+1);
        if($s['ending']!==null&&$type!=='continue')throw new \DomainException('Die Begegnung ist abgeschlossen. Du kannst sie fortsetzen.');
        if($type!=='talk'&&$type!=='present')$s['talk']=null;
        switch($type){
            case 'continue':if($s['ending']===null)throw new \DomainException('Das Spiel ist bereits offen.');$s['ending']=null;$s['notice']='Du bist wieder im Haus.';break;
            case 'move':
                if(!in_array($id,$this->data['rooms'][$s['room']]['links'],true))throw new \DomainException('Dieser Weg ist hier nicht erreichbar.');
                $s['room']=$id;$s['notice']=$this->data['rooms'][$id]['description'];$hold=array_keys(array_filter($s['actors'],fn($a)=>$a['room']===$id));$this->advance($s,$hold);break;
            case 'inspect':
                $o=$this->object($s,$id);if(!in_array($id,$s['seen'],true))$s['seen'][]=$id;
                if(isset($o['evidence']))$this->evidence($s,$o['evidence']);
                $s['notice']=$this->objectText($s,$o);
                if($id==='photo')$s['notice'].=' '.$this->data['optics']['hint'];
                break;
            case 'take':
                $o=$this->object($s,$id);$item=$o['take']??null;
                if(!$item||!$this->canTake($s,$id,$o))throw new \DomainException('Dieser Gegenstand ist nicht verfügbar.');
                $this->add($s,$item);$s['taken'][]=$id;if($item==='key')$s['flags']['key_received']=true;
                $s['notice']=$this->data['items'][$item]['name'].' liegt jetzt im Inventar.';break;
            case 'use':
                $parts=explode(':',$id);if(count($parts)!==2)throw new \DomainException('Wähle Gegenstand und Ziel.');
                [$item,$target]=$parts;$o=$this->object($s,$target);
                if(!in_array($item,$s['inventory'],true))throw new \DomainException('Dieser Gegenstand liegt nicht im Inventar.');
                $u=$o['use'][$item]??null;
                if(!$u){$s['notice']='Hier passt der Gegenstand nicht. Du behältst ihn.';break;}
                if(isset($u['once'])&&$this->flag($s,$u['once'])){$s['notice']='Das wurde bereits erledigt.';break;}
                $this->apply($s,$u);$s['notice']=$u['text'];$this->advance($s);break;
            case 'toggle':
                $o=$this->object($s,$id);if(!isset($o['toggle']))throw new \DomainException('Hier gibt es keinen Schalter.');
                $flag=$o['toggle'];$s['flags'][$flag]=!$this->flag($s,$flag);$s['notice']=$this->objectText($s,$o);break;
            case 'talk':
                $parts=explode(':',$id);if(count($parts)!==2)throw new \DomainException('Wähle ein Gesprächsthema.');
                [$actor,$topic]=$parts;$a=$this->person($s,$actor);$t=$a['topics'][$topic]??null;
                if(!$t||!$this->topicAvailable($s,$t))throw new \DomainException('Dieses Thema ist noch nicht verfügbar.');
                if($topic==='memory'&&($p=$this->perception($s,$actor))){$t['lines']=[$t['lines'][0].' '.$p['interpretation'],$t['lines'][1].' '.$p['interpretation']];}
                $this->speak($s,$actor,$t);break;
            case 'present':
                $parts=explode(':',$id);if(count($parts)!==2)throw new \DomainException('Wähle eine Spur.');
                [$actor,$e]=$parts;$a=$this->person($s,$actor);
                if(!in_array($e,$s['evidence'],true))throw new \DomainException('Diese Spur wurde noch nicht entdeckt.');
                $s['actors'][$actor]['knowledge']=array_values(array_unique([...($s['actors'][$actor]['knowledge']??[]),$e]));
                $memory=$a['topics']['memory'];
                $line=match($e){
                    'manifest'=>'Der Eintrag dokumentiert den Transport. Meine eigene Erinnerung ist nur ein Ausschnitt.',
                    'photo'=>'Auf dem Foto sieht man tatsächlich den hellen Reflex. Das erklärt mehr als mein erster Eindruck.',
                    'receipt'=>'Der Zettel beschreibt eine Reparatur. Über die Absicht dahinter sagt er noch nicht alles.',
                    'projection'=>'Das erklärt die spiegelnde Rückwand. Ich hatte mir etwas anderes vorgestellt.',
                    default=>'Das ist eine andere Erinnerung an denselben Nachmittag. Ich kann nur erzählen, was ich selbst gesehen habe.'
                };
                if($p=$this->perception($s,$actor))$line.=' '.$p['interpretation'];
                $this->speak($s,$actor,['lines'=>[$line,$line],'evidence'=>$memory['evidence'],'signal'=>['tags'=>['clear_information','acknowledgment'],'motives'=>['reliability'=>6],'tension'=>-5]]);break;
            case 'listen':
                $peer=$this->currentPeer($s);if(!$peer||$peer['record']['heard'])throw new \DomainException('Hier findet gerade kein neues Gespräch statt.');
                $s['sceneTalk'][$s['room']]['heard']=true;$this->evidence($s,$peer['scene']['evidence']);
                $s['notice']=implode(' · ',array_map(fn($l)=>$this->data['actors'][$l[0]]['name'].': „'.$l[1].'“',$peer['scene']['lines']));break;
            case 'wait':
                $this->advance($s);$s['notice']='Ein Moment vergeht. Die Figuren gehen ihren eigenen Vorbereitungen nach.';break;
            case 'rotate':
                if($s['room']!=='workshop'||!$this->flag($s,'optics_ready')||$this->flag($s,'optics_solved')||!in_array($id,['0','1','2','3','4','5'],true))throw new \DomainException('Der Lichttisch ist noch nicht bereit.');
                $i=(int)$id;$s['angles'][$i]=($s['angles'][$i]+1)%4;$s['notice']='Das Glas dreht sich um 90 Grad.';break;
            case 'test_optics':
                if($s['room']!=='workshop'||!$this->flag($s,'optics_ready')||$this->flag($s,'optics_solved'))throw new \DomainException('Der Lichttisch ist nicht verfügbar.');
                $s['attempts']['optics']++;
                if(!$this->beam($s['angles'])['complete']){$s['notice']='Der Lichtweg erreicht den Ausgang noch nicht über alle sechs Elemente. Die bereits verbundenen Felder leuchten auf.';break;}
                $s['flags']['optics_solved']=true;$this->add($s,'frame');$this->evidence($s,'projection');$s['notice']=$this->data['optics']['text'];$this->advance($s);break;
            case 'hypothesis':
                if($this->flag($s,'hypothesis_solved'))throw new \DomainException('Diese Erklärung ist bereits belegt.');
                try{$a=json_decode($id,true,8,JSON_THROW_ON_ERROR);}catch(\JsonException $e){throw new \DomainException('Ungültige Verbindung.');}
                if(!is_array($a)||!is_string($a['option']??null)||!isset($this->data['hypothesis']['options'][$a['option']])||!is_array($a['evidence']??null)||!array_is_list($a['evidence'])||count($a['evidence'])!==3)throw new \DomainException('Wähle eine Erklärung und drei Belege.');
                foreach($a['evidence'] as $e)if(!is_string($e)||!in_array($e,$s['evidence'],true))throw new \DomainException('Unbekannter Beleg.');
                if(count(array_unique($a['evidence']))!==3)throw new \DomainException('Wähle drei unterschiedliche Belege.');
                $h=$this->data['hypothesis'];$s['attempts']['hypothesis']++;
                if($a['option']!==$h['answer']||array_diff($h['required'],$a['evidence'])||!array_intersect($h['alternatives'],$a['evidence'])){$s['notice']=$h['feedback'];break;}
                $s['flags']['hypothesis_solved']=true;$s['notice']='Die Transportliste, der Reparaturauftrag und eine Lichtbeobachtung ergeben einen Zusammenhang. Der Rahmen wurde wegen der Spiegelung in die Werkstatt gebracht.';break;
            case 'finish':
                if(!isset($this->data['endings'][$id]))throw new \DomainException('Unbekannter Ausgang.');
                if($id==='exhibit'&&(!$this->flag($s,'art_installed')||!$this->flag($s,'frame_installed')||!$this->flag($s,'hypothesis_solved')||$s['room']!=='gallery'))throw new \DomainException('Die eigene Zeichnung, der Rahmen und die Untersuchung sind noch nicht vollständig.');
                if($id==='observe'&&$s['room']!=='gallery')throw new \DomainException('Die Ausstellung ist in der Galerie.');
                $s['ending']=$id;$s['notice']=$this->data['endings'][$id]['text'];break;
            default:throw new \DomainException('Unbekannte Handlung.');
        }
        $s['revision']++;return $s;
    }
    /** Trace a ray through six elbow elements (N/E/S/W = 0/1/2/3). No authored answer sequence. */
    public function beam(array $angles): array {
        $ports=static fn(int $a)=>[$a%4,($a+1)%4];$i=0;$incoming=3;$seen=[];
        for($step=0;$step<6;$step++){
            if(isset($seen[$i])||!isset($angles[$i]))break;
            $p=$ports($angles[$i]);if(!in_array($incoming,$p,true))break;
            $seen[$i]=true;$out=$p[0]===$incoming?$p[1]:$p[0];$x=$i%3;$y=intdiv($i,3);
            if($out===1&&$x===2&&$y===1)return ['lit'=>array_keys($seen),'complete'=>count($seen)===6];
            $nx=$x+[0,1,0,-1][$out];$ny=$y+[-1,0,1,0][$out];if($nx<0||$nx>2||$ny<0||$ny>1)break;
            $i=$ny*3+$nx;$incoming=($out+2)%4;
        }
        return ['lit'=>array_keys($seen),'complete'=>false];
    }
    private function canTake(array $s,string $id,array $o): bool {
        if(!isset($o['take'])||in_array($id,$s['taken'],true)||in_array($o['take'],$s['inventory'],true))return false;
        foreach($o['requires']['flagsAbsent']??[] as $flag)if($this->flag($s,$flag))return false;
        return true;
    }
    private function objectText(array $s,array $o): string {return isset($o['after'])&&$this->flag($s,$o['after']['flag'])?$o['after']['text']:$o['text'];}
    public function view(array $s): array {
        $r=$this->data['rooms'][$s['room']];$actors=[];$locations=[];$objects=[];$inventory=[];$evidence=[];
        foreach($s['inventory'] as $id)$inventory[]=['id'=>$id]+$this->data['items'][$id];
        foreach($s['evidence'] as $id)$evidence[]=['id'=>$id]+$this->data['evidence'][$id];
        foreach($this->data['objects'] as $id=>$o)if($o['room']===$s['room']&&$this->visible($s,$o)){
            $objects[]=['id'=>$id,'label'=>$o['label'],'x'=>$o['x'],'y'=>$o['y'],'seen'=>in_array($id,$s['seen'],true),'canTake'=>$this->canTake($s,$id,$o),'canToggle'=>isset($o['toggle']),
                'changed'=>isset($o['after'])&&$this->flag($s,$o['after']['flag']),'text'=>in_array($id,$s['seen'],true)?$this->objectText($s,$o):null];
        }
        foreach($this->data['actors'] as $id=>$a){
            $st=$s['actors'][$id];$task='';foreach($a['tasks'] as $t)if($t['id']===$st['task'])$task=$t['label'];
            $locations[]=['name'=>$a['name'],'room'=>$this->data['rooms'][$st['room']]['name'],'task'=>$task];
            if($st['room']!==$s['room'])continue;$topics=[];
            foreach($a['topics'] as $key=>$t)if($this->topicAvailable($s,$t))$topics[]=['id'=>$id.':'.$key,'label'=>$t['label']];
            [$x,$y]=$a['positions'][$st['room']]??[70,75];
            $asset=$a['asset'];if($st['psych']['tension']>=65&&is_file(dirname(__DIR__).'/assets/svg/'.$id.'-tense.svg'))$asset='assets/svg/'.$id.'-tense.svg';
            $actors[]=['id'=>$id,'name'=>$a['name'],'asset'=>$asset,'x'=>$x,'y'=>$y,'task'=>$task,'topics'=>$topics,'perception'=>in_array($a['topics']['memory']['evidence'],$s['evidence'],true)?$this->perception($s,$id):null];
        }
        $map=[];foreach($this->data['rooms'] as $id=>$room)$map[]=['id'=>$id,'name'=>$room['name'],'current'=>$id===$s['room'],'reachable'=>in_array($id,$r['links'],true)];
        $goals=['drawing'=>$this->flag($s,'art_installed'),'mystery'=>$this->flag($s,'hypothesis_solved'),'frame'=>$this->flag($s,'frame_installed')];
        $optics=$s['room']==='workshop'&&$this->flag($s,'optics_ready')?['angles'=>$s['angles'],'lit'=>$this->beam($s['angles'])['lit'],'solved'=>$this->flag($s,'optics_solved'),'hint'=>in_array('photo',$s['evidence'],true)?$this->data['optics']['hint']:null]:null;
        $h=$this->data['hypothesis'];$hyp=['prompt'=>$h['prompt'],'options'=>$h['options'],'solved'=>$goals['mystery']];
        $peer=$this->currentPeer($s);$peerView=$peer?['people'=>$peer['people'],'heard'=>$peer['record']['heard'],'lines'=>$peer['record']['heard']?array_map(fn($l)=>['name'=>$this->data['actors'][$l[0]]['name'],'text'=>$l[1]],$peer['scene']['lines']):[]]:null;
        return ['peerTalk'=>$peerView,'mode'=>'mystery','revision'=>$s['revision'],'title'=>$this->data['title'],'intro'=>$this->data['intro'],'roomId'=>$s['room'],'room'=>$r['name'],'description'=>$r['description'],'scene'=>$r['scene'],'tick'=>$s['tick'],'objects'=>$objects,'actors'=>$actors,'locations'=>$locations,'map'=>$map,'inventory'=>$inventory,'evidence'=>$evidence,'goals'=>$goals,'optics'=>$optics,'hypothesis'=>$hyp,'notice'=>$s['notice'],'talk'=>$s['talk'],'events'=>array_reverse($s['events']),'softLight'=>$this->flag($s,'soft_light'),'ending'=>$s['ending']!==null?$this->data['endings'][$s['ending']]:null,
            'finish'=>array_values(array_filter(array_map(fn($id)=>['id'=>$id,'label'=>$this->data['endings'][$id]['label']],array_keys($this->data['endings'])),fn($e)=>$e['id']==='leave'||($s['room']==='gallery'&&($e['id']==='observe'||!in_array(false,$goals,true)))))];
    }
}
