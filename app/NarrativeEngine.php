<?php
declare(strict_types=1);
namespace Unentangled;

/** Authored mystery, gated by evidence rather than by a preferred social outcome. */
final class NarrativeEngine {
    public function __construct(private array $story) {}
    private static function need(bool $ok,string $why): void {if(!$ok)throw new \LogicException('Narrative: '.$why);}
    private static function text(mixed $v): bool {return is_string($v)&&trim($v)!==''&&strlen($v)<=4000;}
    private static function id(mixed $v): bool {return is_string($v)&&preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$v)===1&&!in_array($v,['constructor','prototype'],true);}
    public static function validate(array $story,array $levels,array $characters): void {
        if(!$story)return;
        foreach(['title','intro','question','reveal','epilogue'] as $k)self::need(self::text($story[$k]??null),'missing '.$k);
        $bios=$story['characters']??null;self::need(is_array($bios)&&count($bios)>0,'missing biographies');
        foreach($bios as $id=>$bio){
            self::need(isset($characters[$id])&&is_array($bio),'unknown character');
            foreach(['role','bio','detail'] as $k)self::need(self::text($bio[$k]??null),'missing biography '.$k);
        }
        $fragments=$story['fragments']??null;
        self::need(is_array($fragments)&&count($fragments)>=2&&count($fragments)<=16,'invalid fragments');
        foreach($fragments as $id=>$v){
            self::need(self::id($id)&&is_array($v)&&is_string($v['room']??null)&&isset($levels[$v['room']]),'invalid fragment room');
            $level=$levels[$v['room']];$clue=$v['clue']??null;
            self::need(is_string($clue)&&isset($level['clues'][$clue]),'unknown fragment clue');
            // Archive reward is reachable in both the normal and post-ending exploration modes.
            $pid=$level['investigation']['puzzle']??'';
            self::need(($level['puzzles'][$pid]['reward']??null)===$clue,'fragment must use an investigation reward');
            foreach(['title','text','arrival'] as $k)self::need(self::text($v[$k]??null),'missing fragment '.$k);
        }
        $challenge=$story['challenge']??null;self::need(is_array($challenge),'missing finale challenge');
        InvestigationEngine::validate($challenge);
        self::need(!array_diff_key($fragments,$challenge['items'])&&!array_diff_key($challenge['items'],$fragments),'finale fragment references');
        foreach($fragments as $id=>$v)self::need($challenge['items'][$id]===$v['text'],'finale evidence differs from fragment');
        $choices=$story['choices']??null;self::need(is_array($choices)&&count($choices)>=2&&count($choices)<=6,'invalid epilogue choices');
        foreach($choices as $id=>$c)self::need(self::id($id)&&is_array($c)&&self::text($c['label']??null)&&self::text($c['text']??null),'invalid epilogue choice');
    }
    private function fragments(array $campaign): array {
        return array_filter($this->story['fragments']??[],fn($f)=>in_array($f['clue'],$campaign['discoveries'][$f['room']]??[],true));
    }
    private function available(array $campaign): bool {
        return ($campaign['archiveSolved']??false)&&count($this->fragments($campaign))===count($this->story['fragments']);
    }
    public function action(array $campaign,string $type,string $id): array {
        if(!$this->story||$campaign['active']!==null)throw new \DomainException('Das letzte Zimmer ist von der Lobby aus erreichbar.');
        if(!$this->available($campaign))throw new \DomainException('Die Geschichte des Hauses ist noch nicht vollständig erschlossen.');
        $s=$campaign['narrative']??[];
        if($type==='solve_finale'){
            if($s['solved']??false)throw new \DomainException('Das Geheimnis wurde bereits entschlüsselt.');
            $input=InvestigationEngine::decode($id);
            if($input['puzzle']!=='finale')throw new \DomainException('Unbekanntes Rätsel.');
            $s['solved']=InvestigationEngine::matches($this->story['challenge'],$input['answer']);
            $s['notice']=$s['solved']?'Die letzte Seite lässt sich öffnen.':$this->story['challenge']['feedback'];
        }elseif($type==='choose_epilogue'){
            if(!($s['solved']??false)||isset($s['choice'])||!isset($this->story['choices'][$id]))throw new \DomainException('Diese Abschlussentscheidung ist nicht verfügbar.');
            $s['choice']=$id;$s['notice']='Deine Geschichte ist abgeschlossen.';
        }else throw new \DomainException('Unbekannte Geschichtenaktion.');
        return $s;
    }
    public function view(array $campaign,array $world): ?array {
        if(!$this->story)return null;
        $found=$this->fragments($campaign);$state=$campaign['narrative']??[];$available=$this->available($campaign);$solved=$state['solved']??false;
        $choice=$this->story['choices'][$state['choice']??'']??null;
        $fragments=[];$arrival=null;$bios=[];$active=$campaign['active'];
        foreach($this->story['fragments'] as $id=>$f){
            if($active===$f['room'])$arrival=$f['arrival'];
            if(isset($found[$id]))$fragments[]=['id'=>$id,'roomId'=>$f['room'],'room'=>$world[$f['room']]['room'],'title'=>$f['title'],'text'=>$f['text']];
        }
        foreach($this->story['characters'] as $id=>$bio){
            $visited=false;$detail=false;
            foreach($world as $rid=>$w)if($w['actor']===$id){
                if(isset($campaign['rooms'][$rid]))$visited=true;
                foreach($found as $f)if($f['room']===$rid)$detail=true;
            }
            if($visited)$bios[]=['name'=>ucfirst($id),'role'=>$bio['role'],'bio'=>$bio['bio'],'detail'=>$detail?$bio['detail']:null,'asset'=>'assets/svg/'.$id.'.svg'];
        }
        $total=count($this->story['fragments']);$count=count($found);
        $act=$choice?'Nachklang':($available?'Die letzte Tür':($count>=4?'Die Spuren verbinden sich':($count>=1?'Ein unerwarteter Zusammenhang':'Ankunft')));
        $choices=[];
        if($solved&&!$choice)foreach($this->story['choices'] as $id=>$c)$choices[]=['id'=>$id,'label'=>$c['label']];
        $endings=[];
        if($choice)foreach($campaign['completed'] as $id=>$ending)if(isset($world[$id]))$endings[]=['room'=>$world[$id]['room'],'ending'=>$ending['label']];
        return ['title'=>$this->story['title'],'intro'=>$this->story['intro'],'question'=>$this->story['question'],'act'=>$act,'found'=>$count,'total'=>$total,
            'fragments'=>$fragments,'characters'=>$bios,'arrival'=>$arrival,'available'=>$available,'solved'=>$solved,'finished'=>$choice!==null,
            'challenge'=>$available&&!$solved?InvestigationEngine::view($this->story['challenge']):null,
            'reveal'=>$solved?$this->story['reveal']:null,'choices'=>$choices,'epilogue'=>$choice?['label'=>$choice['label'],'text'=>$choice['text'],'closing'=>$this->story['epilogue'],'encounters'=>$endings]:null,'notice'=>$state['notice']??''];
    }
}
