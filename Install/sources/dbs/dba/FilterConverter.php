<?php
namespace app\filters;

use app\dba\DBAccess;
use app\dba\DBAccessGeneric;
use app\filters\FilterModes;
use app\filters\ModelFilterDescription;
use app\utilities\inner\Arrays;
use app\utilities\inner\CIS;
use app\utilities\inner\DataConversion;

interface IFilterToDbConverter {
    static function SupportedOptions();
    static function SQLConditionStructureForPrimitiveField($fieldname, $sign, $value);
}

abstract class FilterConverter extends FilterToDbOperatorConverter implements IFilterToDbConverter {
    public static function SQLConditionStructureForInput($fieldnames, $sign, $value, $lang_id = null) {
        $fieldnames = Arrays::varToArray($fieldnames);
        $result = '';

        if($count = count($fieldnames) > 0){
            switch ($sign) {
                case FilterModes::BOUND :{
                    if(!is_array($value) || count($value) < 2) return '3=3';
                    $lB = (CIS::l($value, 0, null))?(
                        '('.$fieldnames[0].' <= \''.$value[0].'\' AND '.$fieldnames[1].' >= \''.$value[0].'\'
                    OR '.$fieldnames[0].' >= \''.$value[0].'\')'
                    ):'1=1';

                    $rB = (CIS::l($value, 1, null))?(
                        '('.$fieldnames[0].' <= \''.$value[1].'\' AND '.$fieldnames[1].' >= \''.$value[1].'\'
                    OR '.$fieldnames[1].' <= \''.$value[1].'\')'
                    ):'2=2';

                    $result = $lB.' AND '.$rB;
                } break;

                case FilterModes::EQUALS :{
                    if (is_array($value)) {
                        foreach ($value as &$v) { $v = static::convertValue($v); }
                        $result = !empty($value) ? ($fieldnames[0].' IN ('.Arrays::implode(',', $value).')') : '';
                    } else {
                        $result = self::SQLConditionStructureForPrimitiveField($fieldnames[0], $sign, $value);
                    }
                } break;

                case FilterModes::NOT_EQUALS :{
                    if (is_array($value)) {
                        foreach ($value as &$v) { $v = static::convertValue($v); }
                        $result = !empty($value) ? ($fieldnames[0].' NOT IN ('.Arrays::implode(',', $value).')') : '';
                    } else {
                        $result = self::SQLConditionStructureForPrimitiveField($fieldnames[0], $sign, $value);
                    }
                } break;

                default:
                    for($i = 0; $i < $count; $i++){
                        if(!$lang_id)
                            //$result .= ','.$fieldnames[$i];
                            //else
                            $result .= ($i>0?' OR ':'').self::SQLConditionStructureForPrimitiveField($fieldnames[$i], $sign, $value/*[$i]*/);
                    }
            }

            $result = $result ? '('.$result.')' : '';

            if($lang_id)
                return self::SQLConditionStructureForLanguageRelyingField(Arrays::implode(',', $fieldnames), $sign, $value);
            else return $result;
        }
        return '';
    }


    public static function SQLConditionStructureForLanguageRelyingField($fieldname, $sign, $value, $lang_id = null){
        return
            ' EXISTS(SELECT string_id from '.DBAccessGeneric::table.'
                WHERE string_id IN ('.$fieldname.') AND '.self::SQLConditionStructureForPrimitiveField('value', $sign, $value).
            (( 1==1 || $lang_id===null)?'':' AND lang_id='.$lang_id).' ORDER BY string_id DESC LIMIT 1)';
    }
}