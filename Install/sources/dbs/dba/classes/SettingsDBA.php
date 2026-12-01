<?php

namespace app\dba\inners;

use app\dba\constants\DBSettings;
use app\dba\DBAccess;
use app\dba\IModelDataProvider;
use app\dba\constants\DBChanges;
use app\models\inner\SettingsMap;

class SettingsDBA extends DBAccess implements IModelDataProvider {
    const table = DBSettings::dbprfx.'_settings';
    static function EntityCode($codeLength = 3):string {return 'set';}

    static function PrimaryKeysNames(): array
    {
        return ['setting_id'];
    }

    /** Создаёт базовый SQL запрос для получения всей информации о пользователях системы
     * @return array|bool|null|object
     */
    public function GLOBAL_getAllForAllSQL(): string {
        return 'SELECT '.self::fields_from(
            'setting_id, sys_name, ent_type, ent_id, floatv, stringv, datetimev',
            self::table
        ).'
        FROM '.self::table.' ';
    }

    /**
     * @param string $entType
     * @param int[] $entIds
     * @return bool
     */
    public function removeSettings(string $entType, array $entIds)
    {
        $query = 'DELETE FROM '.self::table.' WHERE ent_type=\''.$entType.'\' AND ent_id IN ('.implode(',', $entIds).')';
        if($this->query($query)) {
            return true;
        }
        else
            return false;
    }

    public function setSetting(string $entType, int $entId, string $setting, $value, $ModificationContext)
    {
        $entId = intval($entId);
        if ($this->removeSettings($entType, [$entId])) {
            if (is_numeric($value) || is_bool($value) || (intval($value) == $value)) {
                $targetField = 'floatv';
            } else if (is_numeric(strtotime($value))) {
                $targetField = 'datetimev';
            } else {
                $targetField = 'stringv';
            }

            $query = 'INSERT INTO '.self::table.'(ent_type, ent_id, sys_name, '.$targetField.') 
                        VALUES(\''.$entType.'\', '.$entId.', \''.$setting.'\', \''.$value.'\')';

            if($this->query($query)) {
                LogDBA::logUserAction($ModificationContext, '?', $value,
                    "User applied new setting *$setting* for entity [$entType, $entId]", DBChanges::level_medium);
                return true;
            }
        }

       return false;
    }

    /**
     * @param string $entType
     * @param int[] $entIds
     * @param string[] $settings
     * @return SettingsMap|bool
     */
    public function getSettingMapForEntities(string $entType, array $entIds, array $settings = []) {
        $result = $this->query(
            $this->GLOBAL_getAllForAllSQL().
                ' WHERE '.self::table.'.ent_type = \''.$entType.'\'
                AND '.self::table.'.ent_id IN ('.implode(',', $entIds).')'.
            ((!empty($settings)) ? ' AND '.self::table.'.sys_name IN (\''.implode('\',\'', $settings).'\')' : ''), 'arr'
        );

        if($result) {
           return new SettingsMap($result);
        }

        return null;
    }
}
