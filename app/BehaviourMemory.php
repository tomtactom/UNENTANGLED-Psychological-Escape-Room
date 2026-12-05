<?php
declare(strict_types=1);
namespace Unentangled;
final class BehaviourMemory {
    public function initialize(array $state,string $seed): array {
        return $state+['seed'=>$seed,'turn'=>0,'event'=>'start','pauseCount'=>0,'learning'=>[],'decisions'=>[]];
    }
    public function observe(array $state,array $motive,array $signal): array {
        $id=$state['strategy']??'none';
        $old=$state['learning'][$id]??['value'=>0,'uses'=>0];
        // Exponentially weighted estimated payoff for the fictional NPC.
        $outcome=MotiveEngine::clamp(($motive['complementarity']-$motive['threat'])*2-($signal['tension']??0),-100,100);
        $state['learning'][$id]=['value'=>MotiveEngine::clamp($old['value']*.75+$outcome*.25,-100,100),'uses'=>min(1000,$old['uses']+1)];
        return $state;
    }
    public function record(array $state,array $decision): array {
        $state['decision']=$decision;
        $state['decisions'][]=['turn'=>$decision['turn'],'event'=>$decision['event'],'selected'=>$decision['selected'],
            'scores'=>array_map(fn($c)=>$c['score'],$decision['candidates']??[])];
        $state['decisions']=array_slice($state['decisions'],-20);
        return $state;
    }
}
