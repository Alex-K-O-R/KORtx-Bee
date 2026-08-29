<?php
namespace app\nodes\menus\SideGeneralMenu;
use app\nodes\menus\MenuRecModel;
use app\WebUIApplication;
use app\pages\Pages;

class SystemSetup {
    public static function buildSections(WebUIApplication $App){
        $name = array('RU'=>'Главная', 'EN'=>'Main page');
        $arr[] = new MenuRecModel(
            $name, WebUIApplication::domain.Pages::getDynamic(Pages::main), ($App->Page()->getPageMask()==Pages::main), null
        );

        $name = array('RU'=>'Выход', 'EN'=>'Logout');
        $arr[] = new MenuRecModel(
            $name, WebUIApplication::domain.Pages::getDynamic(Pages::logout), ($App->Page()->getPageMask()==Pages::logout), null
        );

        return $arr;
    }
}