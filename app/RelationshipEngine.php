<?php
declare(strict_types=1);
namespace Unentangled;

/** Directed relationship NPC -> current interaction partner. No player obligation score. */
final class RelationshipEngine {
    public function initial(array $profile): array {
        return ['credit'=>$profile['relationship']['credit'],'trust'=>$profile['initialState']['trust'],
            'reciprocity'=>0,'encounters'=>0];
    }
    public function update(array $state,array $motive,array $signal): array {
        $creditDelta=($motive['complementarity']-$motive['threat'])*.45+($signal['credit'] ?? 0);
        $state['credit']=MotiveEngine::clamp($state['credit']+$creditDelta);
        $state['trust']=MotiveEngine::clamp($state['trust']+($signal['trust'] ?? 0)+$creditDelta*.3);
        // Observed exchange, not a debt: a gift creates no entitlement.
        $state['reciprocity']=MotiveEngine::clamp($state['reciprocity']+($signal['exchange'] ?? 0),-100,100);
        $state['encounters']++;
        return $state;
    }
}
