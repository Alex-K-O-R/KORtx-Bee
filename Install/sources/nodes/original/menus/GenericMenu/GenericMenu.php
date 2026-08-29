<?php
namespace app\nodes\menus;

use app\nodes\Node;
use app\nodes\NodeOptions;
use app\pages\Page;

abstract class GenericMenu extends Node {

    /**
     * @var Page $Page
     */
    protected $Page;

    protected function Render(?NodeOptions $nodeParametersContainer = null): void
    {
        ?>
        <div class="nav__tr">
            <ul class="tab-menu">
                <?
                foreach($nodeParametersContainer->getSections() as $im){
                    ?>
                    <li<?=($im->is_selected)?' class="active"':''?>><a href="<?=$im->href?>"><?=$this->App->Translater($im->name)?></a></li>
                    <?
                }
                ?>
            </ul>
        </div>
        <?
    }
}