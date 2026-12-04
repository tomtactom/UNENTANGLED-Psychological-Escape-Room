<?php
declare(strict_types=1);
namespace Unentangled;
final class GameEngine {
    public function __construct(private array $level, private PsychologyEngine $psychology = new PsychologyEngine()) {}
    public function start(int $revision = 0): array {
        return [
            'schemaVersion'=>1, 'level'=>$this->level['id'], 'revision'=>$revision,
            'node'=>$this->level['start'], 'clues'=>[], 'solved'=>[],
            'npc'=>$this->level['npc']['initialState'], 'events'=>[],
            'notice'=>''
        ];
    }
    private function has(array $state, array $requires): bool {
        return count(array_diff($requires, $state['clues'])) === 0;
    }
    public function dispatch(array $state, string $type, string $id = ''): array {
        if ($type === 'reset') { return $this->start($state['revision'] + 1); }
        $node = $this->level['nodes'][$state['node']];
        if (isset($node['ending'])) { throw new \DomainException('Der Raum ist abgeschlossen.'); }
        $state['notice'] = '';
        switch ($type) {
            case 'inspect':
                $obj = $this->level['objects'][$id] ?? null;
                if (!$obj) { throw new \DomainException('Unbekannter Gegenstand.'); }
                $this->discover($state, $obj['clue']);
                $state['notice'] = $this->level['clues'][$obj['clue']]['text'];
                break;
            case 'combine':
                $p = $this->level['puzzles'][$id] ?? null;
                if (!$p || !$this->has($state, $p['requires'])) { throw new \DomainException('Diese Verbindung ist noch nicht verfügbar.'); }
                if (!in_array($id, $state['solved'], true)) { $state['solved'][] = $id; }
                $this->discover($state, $p['reward']);
                $state['notice'] = $this->level['clues'][$p['reward']]['text'];
                break;
            case 'choose':
                $choice = $node['choices'][$id] ?? null;
                if (!$choice || !$this->has($state, $choice['requires'] ?? [])) { throw new \DomainException('Diese Handlung ist nicht verfügbar.'); }
                $state['npc'] = $this->psychology->apply($state['npc'], $choice['effects'] ?? []);
                $state['node'] = $choice['next'];
                break;
            case 'leave':
                $state['node'] = $this->level['exit'];
                break;
            default:
                throw new \DomainException('Unbekannte Handlung.');
        }
        $state['revision']++;
        $state['events'][] = ['revision'=>$state['revision'], 'type'=>$type, 'id'=>$id, 'node'=>$state['node']];
        $state['events'] = array_slice($state['events'], -100);
        return $state;
    }
    private function discover(array &$state, string $clue): void {
        if (!in_array($clue, $state['clues'], true)) { $state['clues'][] = $clue; }
    }
    public function view(array $state): array {
        $node = $this->level['nodes'][$state['node']];
        $ended = isset($node['ending']);
        $choices = [];
        foreach ($node['choices'] ?? [] as $id => $choice) {
            if ($this->has($state, $choice['requires'] ?? [])) {
                $choices[] = ['id'=>$id, 'label'=>$choice['label']];
            }
        }
        $objects = [];
        if (!$ended) {
            foreach ($this->level['objects'] as $id => $o) {
                $objects[] = ['id'=>$id, 'label'=>$o['label'], 'x'=>$o['x'], 'y'=>$o['y'], 'kind'=>$o['kind'] ?? 'document', 'found'=>in_array($o['clue'], $state['clues'], true)];
            }
        }
        $clues = [];
        foreach ($state['clues'] as $id) { $clues[] = ['id'=>$id] + $this->level['clues'][$id]; }
        $puzzles = [];
        if (!$ended) {
            foreach ($this->level['puzzles'] as $id => $p) {
                if ($this->has($state, $p['requires']) && !in_array($id, $state['solved'], true)) {
                    $puzzles[] = ['id'=>$id, 'label'=>$p['label']];
                }
            }
        }
        return [
            'revision'=>$state['revision'], 'title'=>$this->level['title'],
            'subtitle'=>$this->level['subtitle'], 'scene'=>$this->level['scene'],
            'speaker'=>$node['speaker'] ?? 'Ausgang', 'line'=>$node['line'],
            'ending'=>$node['ending'] ?? null, 'feedback'=>$node['feedback'] ?? '',
            'choices'=>$choices, 'objects'=>$objects, 'clues'=>$clues, 'puzzles'=>$puzzles,
            'presentation'=>array_merge($this->level['presentation'] ?? [], ['cue'=>$node['presentation'] ?? ['pose'=>'neutral','description'=>'']]),
            'notice'=>$state['notice'], 'atmosphere'=>$this->psychology->atmosphere($state['npc'])
        ];
    }
}
