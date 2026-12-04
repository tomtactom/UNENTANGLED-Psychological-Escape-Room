<?php
declare(strict_types=1);
namespace Unentangled;
final class ContentRepository {
    public function level(string $id): array {
        // Explicit registry avoids arbitrary file reads via user-controlled IDs.
        $registry = ['office' => __DIR__ . '/../content/office.php'];
        if (!isset($registry[$id])) { throw new \InvalidArgumentException('Unbekannter Raum'); }
        $level = require $registry[$id];
        $this->validate($level);
        return $level;
    }
    public function validate(array $level): void {
        $nodes = $level['nodes'];
        if (!isset($nodes[$level['start']], $nodes[$level['exit']])) {
            throw new \LogicException('Invalid start or exit');
        }
        foreach ($nodes as $id => $node) {
            if (isset($node['ending'])) { continue; }
            foreach ($node['choices'] as $choice) {
                if (!isset($nodes[$choice['next']])) { throw new \LogicException('Invalid dialogue edge: '.$id); }
                foreach ($choice['requires'] ?? [] as $clue) {
                    if (!isset($level['clues'][$clue])) { throw new \LogicException('Unknown clue'); }
                }
            }
        }
        foreach ($level['objects'] as $object) {
            if (!isset($level['clues'][$object['clue']])) { throw new \LogicException('Unknown object clue'); }
        }
        foreach ($level['puzzles'] as $puzzle) {
            if (!isset($level['clues'][$puzzle['reward']])) { throw new \LogicException('Unknown puzzle reward'); }
            foreach ($puzzle['requires'] as $clue) {
                if (!isset($level['clues'][$clue])) { throw new \LogicException('Unknown puzzle requirement'); }
            }
        }
    }
}
