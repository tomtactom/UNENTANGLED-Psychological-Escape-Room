<?php
declare(strict_types=1);
namespace Unentangled;

/** Separate stable importance, situational activation and satisfaction. */
final class MotiveEngine {
    public const IDS = ['recognition','importance','reliability','solidarity','autonomy','boundaries'];
    public static function clamp(float $n, int $min=0, int $max=100): int {
        return (int)round(max($min,min($max,$n)));
    }
    public function initial(array $profile): array {
        $state=[];
        foreach(self::IDS as $id) {
            $state[$id]=['activation'=>self::clamp($profile['initialActivation'][$id] ?? 20),
                'satisfaction'=>self::clamp($profile['initialSatisfaction'][$id] ?? 50)];
        }
        return $state;
    }
    public function update(array $state,array $weights,array $signals): array {
        $gain=0.0;$threat=0.0;$total=0.0;
        foreach(self::IDS as $id) {
            $importance=$weights[$id]/100;
            $signal=$signals[$id] ?? 0;
            $old=$state[$id];
            $satisfaction=self::clamp($old['satisfaction']+$signal);
            $activation=self::clamp($old['activation']*.7+12*$importance+max(0,-$signal)*$importance*.8-max(0,$signal)*.4);
            $state[$id]=['activation'=>$activation,'satisfaction'=>$satisfaction];
            $gain+=max(0,$signal)*$importance;
            $threat+=max(0,-$signal)*$importance;
            $total+=$importance;
        }
        return ['state'=>$state,'complementarity'=>self::clamp($gain/max(1,$total)*2),
            'threat'=>self::clamp($threat/max(1,$total)*2)];
    }
}
