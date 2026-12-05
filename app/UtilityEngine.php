<?php
declare(strict_types=1);
namespace Unentangled;

/** Deterministic, bounded utility selection. Scores model authored NPC goals, never player quality. */
final class UtilityEngine {
    public static function features(array $state,array $profile): array {
        $r=$state['relationship'];
        $features=['tension'=>$state['tension'],'frustration'=>$state['frustration'],'pressure'=>$state['pressure'],
            'credit'=>$r['credit'],'trust'=>$r['trust'],'reciprocity'=>$r['reciprocity'],
            'schemaPeak'=>max([0,...array_values($state['schemas'])]),'turn'=>min(100,$state['turn']??0),
            'paused'=>($state['event']??'')==='pause'?100:0,
            'pauseCount'=>min(100,$state['pauseCount']??0)];
        $recent=array_count_values(array_column(array_slice($state['history']??[],-6),'strategy'));
        $features['repetition']=min(100,max(0,max([1,...array_values($recent)])-1)*25);
        foreach($state['motives'] as $id=>$m){
            $features['motive.'.$id.'.activation']=$m['activation'];
            $features['motive.'.$id.'.satisfaction']=$m['satisfaction'];
            $features['motive.'.$id.'.need']=MotiveEngine::clamp(($profile['motives'][$id]??50)/100*$m['activation']*(100-$m['satisfaction'])/100);
        }
        foreach($state['schemas'] as $id=>$value)$features['schema.'.$id]=$value;
        foreach(['norms'=>'norm','rules'=>'rule'] as $group=>$prefix){
            foreach($profile[$group] as $id=>$item)$features[$prefix.'.'.$id]=$state[$group][$id]??0;
        }
        return $features;
    }
    public static function matches(array $features,array $conditions): bool {
        foreach($conditions as $key=>$bounds){
            $v=$features[$key]??null;
            if($v===null||$v<($bounds['min']??-100)||$v>($bounds['max']??100))return false;
        }
        return true;
    }
    public static function validate(array $node,array $profile): void {
        if(!array_key_exists('utility',$node))return;
        $u=$node['utility'];
        if(!is_array($u)||!is_array($u['candidates']??null)||count($u['candidates'])<1||count($u['candidates'])>24)throw new \LogicException('Invalid utility candidates');
        if(isset($node['ending']))throw new \LogicException('Utility on terminal node');
        $default=$node['defaultStrategy'];$candidates=$u['candidates'];
        if(!isset($candidates[$default])||!empty($candidates[$default]['when']))throw new \LogicException('Unconditional utility fallback required');
        $keys=['tension','frustration','pressure','credit','trust','reciprocity','schemaPeak','turn','paused','pauseCount','repetition'];
        foreach(MotiveEngine::IDS as $id)foreach(['activation','satisfaction','need'] as $dim)$keys[]='motive.'.$id.'.'.$dim;
        foreach(['schemas'=>'schema','norms'=>'norm','rules'=>'rule'] as $group=>$prefix)foreach(array_keys($profile[$group]) as $id)$keys[]=$prefix.'.'.$id;
        $number=static fn($v,$min,$max)=>is_int($v)&&$v>=$min&&$v<=$max;
        if(!$number($u['noise']??0,0,10)||!is_bool($u['allowPause']??false))throw new \LogicException('Invalid utility settings');
        foreach($candidates as $id=>$c){
            if(!is_string($id)||!isset($profile['strategies'][$id])||!is_array($c)||!$number($c['base']??null,-100,100))throw new \LogicException('Invalid utility strategy');
            if($id!==$default&&(!is_string($node['variants'][$id]['line']??null)||trim($node['variants'][$id]['line'])===''))throw new \LogicException('Utility strategy requires authored dialogue variant');
            foreach(['weights','when','effects'] as $key)if(isset($c[$key])&&!is_array($c[$key]))throw new \LogicException('Invalid utility map');
            foreach($c['weights']??[] as $key=>$weight)if(!in_array($key,$keys,true)||!$number($weight,-40,40))throw new \LogicException('Invalid utility weight');
            foreach($c['when']??[] as $key=>$bounds){
                if(!in_array($key,$keys,true)||!is_array($bounds)||!$bounds||array_diff(array_keys($bounds),['min','max']))throw new \LogicException('Invalid utility condition');
                foreach($bounds as $value)if(!$number($value,$key==='reciprocity'?-100:0,100))throw new \LogicException('Invalid utility condition bound');
                if(($bounds['min']??-100)>($bounds['max']??100))throw new \LogicException('Inverted utility condition');
            }
            if(isset($c['offer'])&&(!is_array($c['offer'])||!is_string($c['offer']['label']??null)||trim($c['offer']['label'])===''||!is_string($c['offer']['next']??null)))throw new \LogicException('Invalid NPC offer');
            foreach($c['effects']??[] as $key=>$value)if(!in_array($key,['tension','frustration'],true)||!$number($value,-20,20))throw new \LogicException('Invalid NPC effect');
        }
    }
    public function decide(array $state,array $profile,array $node): array {
        $u=$node['utility'];$features=self::features($state,$profile);$ranking=[];
        foreach($u['candidates'] as $id=>$c){
            if(!self::matches($features,$c['when']??[])){
                $ranking[$id]=['eligible'=>false,'score'=>null,'components'=>[]];continue;
            }
            $parts=['base'=>$c['base']];
            foreach($c['weights']??[] as $key=>$weight)$parts[$key]=round($weight*$features[$key]/100,3);
            // Learned outcome is the NPC's own estimated relief, not a judgment of the player.
            $parts['experience']=round(($state['learning'][$id]['value']??0)*.05,3);
            $last=array_slice($state['history']??[],-4);
            $parts['repeatPenalty']=-min(4,count(array_filter($last,fn($e)=>$e['strategy']===$id)));
            // Seeded, order-independent noise; no random redraw on reload.
            $hash=hash('sha256',($state['seed']??'legacy').'|'.($state['turn']??0).'|'.$id.'|'.($node['line']??''));
            $parts['variation']=round(((hexdec(substr($hash,0,6))/16777215)*2-1)*($u['noise']??0),3);
            $ranking[$id]=['eligible'=>true,'score'=>round(array_sum($parts),3),'components'=>$parts];
        }
        $eligible=array_filter($ranking,fn($x)=>$x['eligible']);
        uksort($eligible,fn($a,$b)=>($eligible[$b]['score']<=>$eligible[$a]['score'])?:strcmp($a,$b));
        $winner=array_key_first($eligible)??$node['defaultStrategy'];
        return ['mode'=>'utility','selected'=>$winner,'turn'=>$state['turn']??0,'event'=>$state['event']??'start','candidates'=>$ranking,
            'effects'=>$u['candidates'][$winner]['effects']??[]];
    }
}
