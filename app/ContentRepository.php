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
            foreach (['x','y'] as $axis) {
                if (!is_numeric($object[$axis] ?? null) || $object[$axis] < 0 || $object[$axis] > 100) { throw new \LogicException('Invalid hotspot position'); }
            }
            if (!isset($level['clues'][$object['clue']])) { throw new \LogicException('Unknown object clue'); }
        }
        $actor = $level['presentation']['actor'] ?? null;
        if ($actor !== null) {
            if (!preg_match('~^assets/svg/[a-zA-Z0-9_-]+\.svg$~D', $actor['asset'] ?? '')) { throw new \LogicException('Invalid actor asset'); }
            foreach ($actor['variants'] ?? [] as $asset) {
                if (!preg_match('~^assets/svg/[a-zA-Z0-9_-]+\.svg$~D', $asset)) { throw new \LogicException('Invalid actor variant'); }
            }
            foreach (['x','y','width'] as $axis) {
                if (!is_numeric($actor[$axis] ?? null) || $actor[$axis] < 0 || $actor[$axis] > 100) { throw new \LogicException('Invalid actor geometry'); }
            }
        }
        foreach ($level['puzzles'] as $puzzle) {
            if (!isset($level['clues'][$puzzle['reward']])) { throw new \LogicException('Unknown puzzle reward'); }
            foreach ($puzzle['requires'] as $clue) {
                if (!isset($level['clues'][$clue])) { throw new \LogicException('Unknown puzzle requirement'); }
            }
        }
    }
}
