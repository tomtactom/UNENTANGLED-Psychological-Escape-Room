<?php
declare(strict_types=1);
namespace Unentangled;

/** Authored schemas are hypotheses about a fictional character, never a player. */
final class SchemaEngine {
    public function initial(array $profile): array {
        $result=[];
        foreach($profile['schemas'] as $id=>$schema) $result[$id]=MotiveEngine::clamp($schema['initial'] ?? 10);
        return $result;
    }
    public function update(array $state,array $profile,array $tags): array {
        $peak=0;$activated=[];
        foreach($profile['schemas'] as $id=>$schema) {
            $trigger=count(array_intersect($tags,$schema['triggers']));
            $buffer=count(array_intersect($tags,$schema['buffers'] ?? []));
            $state[$id]=MotiveEngine::clamp($state[$id]*.72+$trigger*$schema['sensitivity']*.45-$buffer*16);
            $peak=max($peak,$state[$id]);
            if($state[$id]>=60)$activated[]=$id;
        }
        $norms=[];$rules=[];$pressure=0;
        foreach(['norms','rules'] as $type) {
            foreach($profile[$type] as $id=>$item) {
                // Norms concern the NPC's own actions; rules concern expectations of the other person.
                $strength=$item['rigidity']/100;
                $base=$state[$item['schema']]*$strength;
                $matched=count(array_intersect($tags,$item['triggers']));
                $value=MotiveEngine::clamp($base*.65+$matched*22*$strength);
                if($type==='norms')$norms[$id]=$value;else $rules[$id]=$value;
                $pressure=max($pressure,$value);
            }
        }
        return ['state'=>$state,'norms'=>$norms,'rules'=>$rules,'pressure'=>$pressure,'peak'=>$peak,'activated'=>$activated];
    }
}
