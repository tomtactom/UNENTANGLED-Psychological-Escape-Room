<?php
declare(strict_types=1);
namespace Unentangled;

/**
 * Contextual authored conditions. Full competing-action Utility AI is reserved for 0.6.
 * This module selects a reaction to the current situation, within the narrative node.
 */
final class RegulationEngine {
    public function choose(array $state,array $profile,array $node): string {
        $context=['tension'=>$state['tension'],'pressure'=>$state['pressure'],
            'credit'=>$state['relationship']['credit'],'trust'=>$state['relationship']['trust'],
            'schemaPeak'=>max([0,...array_values($state['schemas'])]),
            'reciprocity'=>$state['relationship']['reciprocity']];
        foreach($state['motives'] as $id=>$motive) {
            $context['motive.'.$id.'.activation']=$motive['activation'];
            $context['motive.'.$id.'.satisfaction']=$motive['satisfaction'];
        }
        // Ordered, authored conditions, with explicit defaults. Not a classifier.
        foreach($node['reactions'] ?? [] as $reaction) {
            $match=true;
            foreach($reaction['when'] as $key=>$bounds) {
                $v=$context[$key] ?? null;
                if($v===null||$v<($bounds['min'] ?? -100)||$v>($bounds['max'] ?? 100)){$match=false;break;}
            }
            if($match&&isset($profile['strategies'][$reaction['strategy']]))return $reaction['strategy'];
        }
        return $node['defaultStrategy'] ?? 'none';
    }
    public function variant(array $node,string $strategy): array {
        return $node['variants'][$strategy] ?? [];
    }
}
