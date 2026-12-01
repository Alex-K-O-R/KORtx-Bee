<?php
namespace app\models\inner;

class SettingsMap {
    protected $data = [];

    function __construct(array &$rows)
    {
        foreach ($rows as &$row) {
            $j = 0;
            $setting_id = &$row[$j++];
            $sys_name = &$row[$j++];
            $ent_type = &$row[$j++];
            $ent_id = &$row[$j++];
            $floatv = &$row[$j++];
            $stringv = &$row[$j++];
            $datetimev = &$row[$j++];

            if (!isset($this->data[$ent_id])) {
                $this->data[$ent_id] = array();
            }

            if (!isset($this->data[$ent_id][$sys_name])) {
                $this->data[$ent_id][$sys_name] = $floatv ?? $datetimev ?? $stringv;
            }
        }
    }

    public function getSettingValuesForId(int $id, string $setting)
    {
        return $this->data[$id][$setting] ?? null;
    }
}