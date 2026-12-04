<?php
declare(strict_types=1);
namespace Unentangled;
/**
 * Fictional NPC state only. The weights are game-design parameters, not
 * psychological measurements of the player or empirical effect sizes.
 */
final class PsychologyEngine {
    public function apply(array $state, array $effects): array {
        foreach ($effects as $key => $delta) {
            if (!array_key_exists($key, $state) || !is_numeric($delta)) {
                throw new \LogicException('Unknown NPC state effect');
            }
            $state[$key] = max(0, min(100, $state[$key] + (int)$delta));
        }
        return $state;
    }
    public function atmosphere(array $npc): string {
        if ($npc['tension'] >= 70) { return 'tense'; }
        if ($npc['tension'] >= 40) { return 'uncertain'; }
        return 'neutral';
    }
}
