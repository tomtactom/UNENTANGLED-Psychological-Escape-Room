<?php
declare(strict_types=1);
namespace Unentangled;

/** MDHR-inspired fictional simulation. All coefficients are design choices. */
final class PsychologyEngine {
    public function __construct(private MotiveEngine $motives=new MotiveEngine(),
        private SchemaEngine $schemas=new SchemaEngine(),private RelationshipEngine $relationships=new RelationshipEngine(),
        private RegulationEngine $regulation=new RegulationEngine(),private BehaviourMemory $memory=new BehaviourMemory()) {}
    public function initial(array $profile,array $node,?array $relationship=null,?string $seed=null,array $learning=[]): array {
        $s=$profile['initialState']+['motives'=>$this->motives->initial($profile),
            'schemas'=>$this->schemas->initial($profile),'norms'=>[],'rules'=>[],
            'pressure'=>0,'relationship'=>$this->relationships->initial($profile),
            'strategy'=>'none','history'=>[],'lastSignal'=>[]];
        if($relationship!==null){$s['relationship']=$relationship;$s['trust']=$relationship['trust'];}
        $s=$this->memory->initialize($s,$seed??bin2hex(random_bytes(16)));
        $s['learning']=array_intersect_key($learning,$profile['strategies']);
        $s=$this->select($s,$profile,$node);
        $s['history'][]=['strategy'=>$s['strategy'],'tags'=>[],'activated'=>[]];
        return $s;
    }
    public function transition(array $state,array $profile,array $signal,array $target): array {
        $state=$this->memory->initialize($state,hash('sha256',$profile['id'].'|legacy'));
        $m=$this->motives->update($state['motives'],$profile['motives'],$signal['motives'] ?? []);
        $s=$this->schemas->update($state['schemas'],$profile,$signal['tags'] ?? []);
        $r=$this->relationships->update($state['relationship'],$m,$signal);
        $state=$this->memory->observe($state,$m,$signal);
        $state['turn']++;$state['event']='response';$state['pauseCount']=0;
        $state['motives']=$m['state'];$state['schemas']=$s['state'];
        $state['norms']=$s['norms'];$state['rules']=$s['rules'];$state['pressure']=$s['pressure'];
        $state['relationship']=$r;$state['trust']=$r['trust'];
        // Partial decay, not a global morality reward. A clear boundary can increase NPC tension.
        $state['tension']=MotiveEngine::clamp($state['tension']*.74+6+$m['threat']*.6+$s['peak']*.15+$s['pressure']*.12-$m['complementarity']*.4+($signal['tension'] ?? 0));
        $state['frustration']=MotiveEngine::clamp($state['frustration']*.72+($signal['frustration'] ?? 0)+$m['threat']*.25+$s['pressure']*.1);
        $state['lastSignal']=$signal['tags'] ?? [];
        $state=$this->select($state,$profile,$target);
        $state['history'][]=['strategy'=>$state['strategy'],'tags'=>$state['lastSignal'],'activated'=>$s['activated']];
        $state['history']=array_slice($state['history'],-50);
        return $state;
    }
    /** One explicit simulation step. No wall clock, background agent or automatic player action. */
    public function pause(array $state,array $profile,array $node): array {
        $state=$this->memory->initialize($state,hash('sha256',$profile['id'].'|legacy'));
        $state['turn']++;$state['pauseCount']++;$state['event']='pause';
        $m=$this->motives->update($state['motives'],$profile['motives'],[]);
        $s=$this->schemas->update($state['schemas'],$profile,[]);
        $state['motives']=$m['state'];$state['schemas']=$s['state'];
        $state['norms']=$s['norms'];$state['rules']=$s['rules'];$state['pressure']=$s['pressure'];
        $state['tension']=MotiveEngine::clamp($state['tension']*.82+$s['peak']*.09);
        $state['frustration']=MotiveEngine::clamp($state['frustration']*.8);
        $state['lastSignal']=[];
        $state=$this->select($state,$profile,$node);
        $state['history'][]=['strategy'=>$state['strategy'],'tags'=>['pause'],'activated'=>$s['activated']];
        $state['history']=array_slice($state['history'],-50);
        return $state;
    }
    private function select(array $state,array $profile,array $node): array {
        $decision=$this->regulation->decide($state,$profile,$node);
        $state['strategy']=$decision['selected'];
        foreach($decision['effects'] as $key=>$delta)$state[$key]=MotiveEngine::clamp($state[$key]+$delta);
        return $this->memory->record($state,$decision);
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
