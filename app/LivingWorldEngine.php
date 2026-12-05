<?php
declare(strict_types=1);
namespace Unentangled;

/** Event-driven fictional world, separate from player/NPC clinical-style state. */
final class LivingWorldEngine {
    public function __construct(private array $catalog) {}
    private static function need(bool $ok,string $why): void {if(!$ok)throw new \LogicException('Living world: '.$why);}
    private static function text(mixed $v): bool {return is_string($v)&&trim($v)!==''&&strlen($v)<=4000;}
    private static function id(mixed $v): bool {return is_string($v)&&preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$v)===1&&!in_array($v,['constructor','prototype'],true);}
    public static function validate(array $catalog,array $levels,array $characters): void {
        self::need(count($catalog)<=64,'too many events');
        $scene=function($s)use($levels){
            self::need(is_array($s)&&is_string($s['room']??null)&&isset($levels[$s['room']]),'unknown scene room');
            foreach(['label','text'] as $k)self::need(self::text($s[$k]??null),'missing scene '.$k);
            self::need(in_array($s['kind']??null,['note','document','schedule','object'],true),'invalid scene kind');
            foreach(['x','y'] as $k)self::need(is_int($s[$k]??null)&&$s[$k]>=8&&$s[$k]<=92,'invalid scene coordinate');
        };
        $validateDelta=function($delta,$cast){self::need(is_array($delta)&&(!$delta||count($cast)===2),'peer effects need two actors');foreach($delta as $k=>$n)self::need(in_array($k,['rapport','coordination'],true)&&is_int($n)&&$n>=-20&&$n<=20,'invalid peer effect');};
        $variant=function($v,$cast)use($scene,$validateDelta){
            self::need(is_array($v)&&self::text($v['message']??null),'missing message');
            self::need(is_array($v['dialogue']??null)&&array_is_list($v['dialogue'])&&count($v['dialogue'])>=1&&count($v['dialogue'])<=8,'invalid dialogue');
            foreach($v['dialogue'] as $line)self::need(is_array($line)&&in_array($line['actor']??null,$cast,true)&&self::text($line['text']??null),'invalid dialogue line');
            $scene($v['scene']??null);$validateDelta($v['linkDelta']??[],$cast);
            $choices=$v['choices']??[];
            self::need(is_array($choices)&&count($choices)<=4,'invalid follow-up choices');
            foreach($choices as $key=>$c){self::need(self::id($key)&&is_array($c)&&self::text($c['label']??null)&&self::text($c['reply']??null),'invalid follow-up choice');if(isset($c['scene']))$scene($c['scene']);}
        };
        foreach($catalog as $id=>$e){
            self::need(self::id($id)&&is_array($e)&&self::text($e['title']??null),'invalid event ID/title');
            $after=$e['after']??null;self::need(is_array($after)&&array_is_list($after)&&count($after)<=32,'invalid prerequisites');
            foreach($after as $room)self::need(is_string($room)&&isset($levels[$room]),'unknown prerequisite room');
            self::need(count(array_unique($after))===count($after),'duplicate prerequisite');
            $cast=$e['cast']??null;self::need(is_array($cast)&&array_is_list($cast)&&count($cast)>=1&&count($cast)<=2,'invalid cast');
            foreach($cast as $actor)self::need(is_string($actor)&&isset($characters[$actor]),'unknown actor');
            self::need(count(array_unique($cast))===count($cast),'duplicate actor');
            self::need(is_int($e['delay']??null)&&$e['delay']>=1&&$e['delay']<=4,'delay 1–4 expected');
            $variants=$e['variants']??null;self::need(is_array($variants)&&count($variants)>0&&count($variants)<=32,'invalid variants');
            if(isset($e['source'])){
                $source=$e['source'];self::need(is_string($source)&&in_array($source,$after,true),'source requires completed room');
                $ends=array_filter($levels[$source]['nodes'],fn($n)=>isset($n['ending']));
                self::need(!array_diff_key($ends,$variants)&&!array_diff_key($variants,$ends),'every ending needs exactly one consequence');
            }else{
                self::need(isset($variants['default'])&&!array_diff(array_keys($variants),['default','linked']),'invalid autonomous variants');
            }
            if(isset($variants['linked']))self::need(count($cast)===2&&is_int($e['linkThreshold']??null)&&$e['linkThreshold']>=0&&$e['linkThreshold']<=100,'invalid link threshold');
            foreach($variants as $v)$variant($v,$cast);
            $delta=$e['linkDelta']??[];
            self::need(is_array($delta)&&(!$delta||count($cast)===2),'peer effects need two actors');
            foreach($delta as $k=>$n)self::need(in_array($k,['rapport','coordination'],true)&&is_int($n)&&$n>=-20&&$n<=20,'invalid peer effect');
        }
    }
    private function pair(array $cast): string {sort($cast,SORT_STRING);return implode(':',$cast);}
    private function initial(): array {return ['clock'=>0,'pending'=>[],'occurred'=>[],'links'=>[]];}
    /** Stable projection on GET and old saves; no wall clock or external side effects. */
    public function synchronize(array $campaign,bool $advance=false): array {
        $w=$campaign['living']??$this->initial();
        if($advance)$w['clock']++;
        foreach($this->catalog as $id=>$event){
            if(isset($w['occurred'][$id])||isset($w['pending'][$id]))continue;
            if(array_diff($event['after'],array_keys($campaign['completed'])))continue;
            $w['pending'][$id]=$w['clock']+$event['delay'];
        }
        // Chronological, then catalog order. Multiple due events see earlier peer effects.
        foreach($this->catalog as $id=>$event){
            if(!isset($w['pending'][$id])||$w['pending'][$id]>$w['clock'])continue;
            $key='default';$cast=$event['cast'];$pair=$this->pair($cast);
            if(isset($event['source']))$key=$campaign['completed'][$event['source']]['node'];
            elseif(isset($event['variants']['linked'])&&($w['links'][$pair]['coordination']??50)>=$event['linkThreshold'])$key='linked';
            if(!isset($event['variants'][$key]))throw new \LogicException('Unknown living event outcome');
            $w['occurred'][$id]=['variant'=>$key,'tick'=>$w['clock'],'read'=>false,'reply'=>null];
            unset($w['pending'][$id]);
            if(count($cast)===2){
                $link=$w['links'][$pair]??['rapport'=>50,'coordination'=>50,'encounters'=>0];
                foreach($event['variants'][$key]['linkDelta']??$event['linkDelta']??[] as $k=>$n)$link[$k]=MotiveEngine::clamp($link[$k]+$n);
                $link['encounters']++;$w['links'][$pair]=$link;
            }
        }
        return $w;
    }
    public function action(array $campaign,string $type,string $id): array {
        if(!$this->catalog)throw new \DomainException('Hier gibt es keine Folgeereignisse.');
        $w=$this->synchronize($campaign);
        if($type==='advance_world'){
            if($campaign['active']!==null||!$w['pending'])throw new \DomainException('Zurzeit gibt es hier nichts abzuwarten.');
            $campaign['living']=$w;return $this->synchronize($campaign,true);
        }
        if($type==='reply_world'){
            if($campaign['active']!==null)throw new \DomainException('Die Folgebegegnung ist in der Lobby verfügbar.');
            $parts=explode(':',$id);if(count($parts)!==2)throw new \DomainException('Unbekannte Antwort.');
            [$id,$reply]=$parts;
        }
        if(!isset($w['occurred'][$id],$this->catalog[$id]))throw new \DomainException('Diese Nachricht ist noch nicht verfügbar.');
        $record=$w['occurred'][$id];
        if($type==='reply_world'){
            $choices=$this->catalog[$id]['variants'][$record['variant']]['choices']??[];
            if(!$record['read']||$record['reply']!==null||!isset($choices[$reply]))throw new \DomainException('Diese Antwort ist nicht verfügbar.');
            $w['occurred'][$id]['reply']=$reply;
        }elseif($type!=='read_world')throw new \DomainException('Unbekannte Welthandlung.');
        $w['occurred'][$id]['read']=true;
        return $w;
    }
    public function view(array $campaign): ?array {
        if(!$this->catalog)return null;
        $w=$this->synchronize($campaign);$events=[];$updates=[];$links=[];$unread=0;
        foreach($w['occurred'] as $id=>$r){
            $e=$this->catalog[$id]??null;if(!$e)continue;
            $v=$e['variants'][$r['variant']]??null;if(!$v)continue;
            $reply=$r['reply']!==null?($v['choices'][$r['reply']]??null):null;
            $scene=$reply['scene']??$v['scene'];
            // Keep each independent event's current physical trace; no original puzzle data is overwritten.
            $updates[$scene['room']][]=['id'=>$id,'label'=>$scene['label'],'text'=>$scene['text'],'kind'=>$scene['kind'],'x'=>$scene['x'],'y'=>$scene['y']];
            $choices=[];if($r['read']&&$r['reply']===null)foreach($v['choices']??[] as $key=>$choice)$choices[]=['id'=>$id.':'.$key,'label'=>$choice['label']];
            if(!$r['read'])$unread++;
            $events[]=['id'=>$id,'title'=>$e['title'],'cast'=>array_map('ucfirst',$e['cast']),'tick'=>$r['tick'],'read'=>$r['read'],'message'=>$r['read']?$v['message']:null,
                'dialogue'=>$r['read']?array_map(fn($l)=>['actor'=>ucfirst($l['actor']),'text'=>$l['text']],$v['dialogue']):[],
                'reply'=>$reply?['label'=>$reply['label'],'text'=>$reply['reply']]:null,'choices'=>$choices,'room'=>$scene['room']];
        }
        foreach($w['links'] as $pair=>$link){
            $links[]=['people'=>array_map('ucfirst',explode(':',$pair)),'description'=>$link['coordination']>=65?'Stimmen gemeinsame Vorhaben zunehmend ab.':($link['rapport']<45?'Haben unterschiedliche Vorstellungen.':'Stehen miteinander im Austausch.'),'encounters'=>$link['encounters']];
        }
        return ['clock'=>$w['clock'],'pending'=>count($w['pending']),'unread'=>$unread,'events'=>array_reverse($events),'updates'=>$updates,'links'=>$links,'canAdvance'=>$campaign['active']===null&&count($w['pending'])>0];
    }
}
