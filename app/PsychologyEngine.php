<?php
declare(strict_types=1);
namespace Unentangled;

/** MDHR-inspired fictional simulation. All coefficients are design choices. */
final class PsychologyEngine {
    public function __construct(private MotiveEngine $motives=new MotiveEngine(),
        private SchemaEngine $schemas=new SchemaEngine(),private RelationshipEngine $relationships=new RelationshipEngine(),
        private RegulationEngine $regulation=new RegulationEngine()) {}
    public function initial(array $profile,array $node,?array $relationship=null): array {
        $s=$profile['initialState']+['motives'=>$this->motives->initial($profile),
            'schemas'=>$this->schemas->initial($profile),'norms'=>[],'rules'=>[],
            'pressure'=>0,'relationship'=>$this->relationships->initial($profile),
            'strategy'=>'none','history'=>[],'lastSignal'=>[]];
        if($relationship!==null){$s['relationship']=$relationship;$s['trust']=$relationship['trust'];}
        $s['strategy']=$this->regulation->choose($s,$profile,$node);
        $s['history'][]=['strategy'=>$s['strategy'],'tags'=>[],'activated'=>[]];
        return $s;
    }
    public function transition(array $state,array $profile,array $signal,array $target): array {
        $m=$this->motives->update($state['motives'],$profile['motives'],$signal['motives'] ?? []);
        $s=$this->schemas->update($state['schemas'],$profile,$signal['tags'] ?? []);
        $r=$this->relationships->update($state['relationship'],$m,$signal);
        $state['motives']=$m['state'];$state['schemas']=$s['state'];
        $state['norms']=$s['norms'];$state['rules']=$s['rules'];$state['pressure']=$s['pressure'];
        $state['relationship']=$r;$state['trust']=$r['trust'];
        // Partial decay, not a global morality reward. A clear boundary can increase NPC tension.
        $state['tension']=MotiveEngine::clamp($state['tension']*.74+6+$m['threat']*.6+$s['peak']*.15+$s['pressure']*.12-$m['complementarity']*.4+($signal['tension'] ?? 0));
        $state['frustration']=MotiveEngine::clamp($state['frustration']*.72+($signal['frustration'] ?? 0)+$m['threat']*.25+$s['pressure']*.1);
        $state['lastSignal']=$signal['tags'] ?? [];
        $state['strategy']=$this->regulation->choose($state,$profile,$target);
        $state['history'][]=['strategy'=>$state['strategy'],'tags'=>$state['lastSignal'],'activated'=>$s['activated']];
        $state['history']=array_slice($state['history'],-50);
        return $state;
    }
    public function presentation(array $state,array $node): array {
        $v=$this->regulation->variant($node,$state['strategy']);
        return ['line'=>$v['line'] ?? $node['line'],
            'cue'=>$v['presentation'] ?? $node['presentation'] ?? ['pose'=>'neutral','description'=>'']];
    }
    public function atmosphere(array $npc): string {
        if($npc['tension']>=70)return 'tense';
        if($npc['tension']>=40)return 'uncertain';
        return 'neutral';
    }
}
