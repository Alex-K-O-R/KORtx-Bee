<?php
namespace app\filters\models;

use app\dba\DBAccess;
use app\dba\DBAccessGeneric;
use app\filters\FilterConverter;
use app\filters\FilterModes;
use app\filters\FilterToDbOperatorConverter;
use app\filters\ModelFilterDescription;
use app\utilities\inner\CIS;
use app\utilities\inner\DataConversion;


abstract class GeneralFilterableModel {
    /**
     * @var ModelFilterDescription[]
     */
    private $filterDescriptions = array();

    private $lang_id = null;

    private $resultSQL = '';

    private $filter = array();

    private $DBA = null;

    protected abstract function LoadFilterFields();

    public function __construct($get, $lang_id = null){
        $this->filterDescriptions = $this->LoadFilterFields();
        $this->lang_id = ($lang_id===null)?$lang_id:intval($lang_id);
        //$all_incomings = $this->getAllAvailableFieldsForFiltration();

        $this->processLevel($get, $this->filterDescriptions);
    }

    public function EscapeValues($Provider){
        $this->DBA = $Provider;
        return $this;
    }

    /**
     * @param $get
     * @param $all_incomings
     */
    private function processLevel($get, $all_incomings)
    {
        $sqlPart = '';
        $count=0;
        foreach($all_incomings as $i => $v) {
/*            if (!is_string($i))
                continue;*/
            if (is_array($v)) {
                $sqlPart = $this->processLevel($get, $v);

                if (!empty($sqlPart)) {
                    if ($count > 0) {
                    $this->resultSQL .= ' AND ';
                    }
                    $this->resultSQL .=  $sqlPart ? ' (' . $sqlPart . ') ' : '';
                    $count++;
                }
            } else {
                /**
                 * @var ModelFilterDescription $v
                 */
                $values = array();
                if (mb_stristr($v->getGETFieldName() ?? '', ',') && $key = explode(',', $v->getGETFieldName())) {
                    foreach ($key as $k) {
                        $k = trim($k);
                        if (isset($get[$k])) {
                            $this->filter[$k][] = CIS::l($get, $k, '');
                        }
                        $values[] = CIS::l($get, $k, null);
                    }

                    if (!empty($values)) {
                        $this->filter[$v->getGETFieldName()] = $values;
                    }
                } else {
                    $value = CIS::l($get, $v->getGETFieldName(), null);

                    if ($v->getGETFieldName() && !is_null($value)) {
                        if (isset($get[$v->getGETFieldName()])) {
                            $this->filter[$v->getGETFieldName()] = $value;
                        }
                        $values = $value;
                    }
                }

                $subPart = $this->processElement($values, $i, $v);
                if (!empty($subPart)) {
                    if ($count > 0) $sqlPart .= ' OR ';

                    $sqlPart .= $subPart;
                    $count++;
                }
            }
        }

        return $sqlPart;
    }

    /**
     * @param $val
     * @param $key
     * @param $element
     * @return string
     */
    private function processElement($val, $key, &$element)
    {
        $sqlPart = '';

        if ($element->getFilterValue() === 'null' || $element->getFilterValue() === 'NULL') {
            $element->setFilterValue('');
        }
        if (is_null($element->getFilterValue()) && (isset($this->filter[$element->getGETFieldName()]) === false)) {
            $sqlPart ='';
        } else {
            if (is_array($val)) {
                foreach ($val as &$subV) {
                    $subV = $this->DBA ? $this->DBA->escape_string($subV) : $subV;
                }
            } else {
                $val = $this->DBA ? $this->DBA->escape_string($val) : $val;
            }

            $sqlPart = FilterConverter::SQLConditionStructureForInput(
                $key,
                $element->getFilterType(),
                !empty($val) ? $val : $element->getFilterValue(),
                $element->getIsSQLFieldDynamic() ? true : null
            );
        }

        return $sqlPart;
    }

    public function getAllAvailableFieldsForFiltration(){
        return count($this->filterDescriptions)?array_keys($this->filterDescriptions):$this->filterDescriptions;
    }


    public function getResultSQLConditions()
    {
        return ($this->resultSQL==='')?'':' AND ('.$this->resultSQL.')';
    }

    public function getFilter()
    {
        return $this->filter;
    }

    public function getJsFilterRepresentation(){
        ?>{
        <?foreach($this->getFilter() as $n=>$f){?>
            '<?=$n?>':'<?=DataConversion::TEXT_to_JSON($f)?>',
        <?}?>
        }<?
    }

}

?>