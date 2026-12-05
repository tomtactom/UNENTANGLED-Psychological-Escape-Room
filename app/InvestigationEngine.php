<?php
declare(strict_types=1);
namespace Unentangled;

/** Fact-based puzzles. Psychological interpretations are never treated as proven intentions. */
final class InvestigationEngine {
    public const CATEGORIES=['agreement'=>'Was wurde tatsächlich vereinbart?', 'exchange'=>'Was wurde tatsächlich beigetragen?', 'perspective'=>'Was ist Beobachtung, was Interpretation?'];
    private static function need(bool $ok,string $why): void {if(!$ok)throw new \LogicException($why);}
    public static function validate(array $c): void {
        self::need(in_array($c['type']??null,['pair','sequence','classify','perspective','match','hypothesis'],true),'Unknown investigation type');
        foreach(['prompt','hint','feedback'] as $k)self::need(is_string($c[$k]??null)&&trim($c[$k])!==''&&strlen($c[$k])<=4000,'Missing investigation text '.$k);
        $items=$c['items']??null;self::need(is_array($items)&&count($items)>=2&&count($items)<=16,'Invalid investigation items');
        foreach($items as $id=>$text)self::need(is_string($id)&&preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$id)===1&&!in_array($id,['constructor','prototype'],true)&&is_string($text)&&trim($text)!==''&&strlen($text)<=2000,'Invalid investigation item');
        $answer=$c['answer']??null;self::need(is_array($answer),'Missing investigation answer');
        if(in_array($c['type'],['classify','perspective','match'],true)){
            $options=$c['options']??null;self::need(is_array($options)&&count($options)>=2&&count($options)<=16,'Invalid investigation options');
            foreach($options as $id=>$text)self::need(is_string($id)&&preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$id)===1&&is_string($text)&&trim($text)!==''&&strlen($text)<=2000,'Invalid option');
            self::need(!array_diff_key($items,$answer)&&!array_diff_key($answer,$items),'Incomplete assignment');
            foreach($answer as $value)self::need(is_string($value)&&isset($options[$value]),'Unknown answer option');
        }else{
            self::need(array_is_list($answer)&&count($answer)>=2&&count($answer)<=count($items),'Invalid answer selection');
            foreach($answer as $value)self::need(is_string($value)&&isset($items[$value]),'Unknown answer item');
            self::need(count(array_unique($answer))===count($answer),'Duplicate answer item');
            if($c['type']==='sequence')self::need(count($answer)===count($items),'Incomplete sequence');
            if($c['type']==='pair')self::need(count($answer)===2,'Pair requires two items');
        }
    }
    public static function view(array $c): array {
        return ['type'=>$c['type'],'prompt'=>$c['prompt'],'hint'=>$c['hint'],'items'=>$c['items'],'options'=>$c['options']??[],
            'count'=>count($c['answer'])];
    }
    public static function matches(array $c,array $answer): bool {
        $expected=$c['answer'];
        if(count($answer)!==count($expected))return false;
        foreach($answer as $v)if(!is_string($v))return false;
        if(in_array($c['type'],['classify','perspective','match'],true)){ksort($answer);ksort($expected);return $answer===$expected;}
        if(!array_is_list($answer))return false;
        if($c['type']!=='sequence'){sort($answer);sort($expected);}
        return $answer===$expected;
    }
    public static function decode(string $id): array {
        try{$x=json_decode($id,true,8,JSON_THROW_ON_ERROR);}catch(\JsonException $e){throw new \DomainException('Ungültige Eingabe.');}
        if(!is_array($x)||!is_string($x['puzzle']??null)||!is_array($x['answer']??null)||count($x['answer'])>32)throw new \DomainException('Ungültige Eingabe.');
        return $x;
    }
    public static function comparison(array $level,array $state,string $id): string {
        $pair=explode(':',$id);
        if(count($pair)!==2||$pair[0]===$pair[1]||array_diff($pair,$state['clues']))throw new \DomainException('Wähle zwei verschiedene entdeckte Hinweise.');
        sort($pair);$key=implode(':',$pair);
        return $level['comparisons'][$key]??'Die beiden Fundstücke liefern unterschiedliche Informationen. Eine gemeinsame Absicht lässt sich daraus allein nicht ableiten.';
    }
    public static function validateLevel(array $level): void {
        foreach($level['puzzles'] as $p)if(isset($p['challenge']))self::validate($p['challenge']);
        foreach($level['comparisons']??[] as $pair=>$text){
            $ids=explode(':',$pair);$sorted=$ids;sort($sorted);
            self::need(count($ids)===2&&$ids[0]!==$ids[1]&&$ids===$sorted&&!array_diff($ids,array_keys($level['clues']))&&is_string($text)&&strlen($text)<=4000,'Invalid comparison');
        }
        if(isset($level['investigation'])){
            $i=$level['investigation'];self::need(is_string($i['objective']??null)&&trim($i['objective'])!=='','Invalid investigation objective');
            self::need(isset($level['puzzles'][$i['puzzle']??'']['challenge']),'Investigation puzzle missing');
            self::need(isset(self::CATEGORIES[$i['category']??'']),'Unknown archive category');
        }
    }
}
