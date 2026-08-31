<?php

use app\nodes\menus\SideGeneralMenu\SideGeneralMenu;
use app\nodes\menus\SideGeneralMenu\SideGeneralMenuOptions;
use app\WebUIApplication;
use app\models\UserMDL;
use app\pages\Page;
use app\pages\Pages;

/**
 * @var Page $this
 * @var WebUIApplication $App
 */
$App = $this->Application();

/**
 * @var UserMDL $User
 */
$User = $this->Properties()->getVar('user');

?>
<div class="content-wrapper">
   <div class="grid-wrapper admin-setup">
       <div class="grid-content">
           <div class="all-sections">
               <!-- TODO: ...
                <div class="infoblock entities-control">
                    <a href="<?=Pages::getDynamic(Pages::system_setup_entities, ['list'])?>">
                        <div class="icon"></div>
                        <div class="text">
                            <?=$App->Translater(array('RU'=>'Сущности в системе', 'EN'=>'System entities'))?>
                        </div>
                    </a>
                </div>
                -->
                <div class="infoblock users-control">
                    <a href="<?=Pages::getDynamic(Pages::user_control)?>">
                        <div class="icon"></div>
                        <div class="text">
                            <?=$App->Translater(array('RU'=>'Управление пользователями', 'EN'=>'Users control'))?>
                        </div>
                    </a>
                </div>
           </div>
       </div>
       <div class="grid-menu">
           <!--
           <?
                SideGeneralMenu::Draw(
                    $App
                    , SideGeneralMenuOptions::buildFromParameters($App)
                );
           ?>
           -->
       </div>
   </div>
</div>

