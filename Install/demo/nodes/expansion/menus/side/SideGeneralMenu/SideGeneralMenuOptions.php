<?php

namespace app\nodes\menus\SideGeneralMenu;

use app\Application;
use app\nodes\menus\MenuRecModel;
use app\nodes\NodeOptions;
use app\utilities\inner\CIE;

class SideGeneralMenuOptions extends NodeOptions
{
    const SECTIONS = 'sections';

    /**
     * @param ?Application $appContext
     */
    public static function buildFromParameters($appContext = null): NodeOptions
    {
        $options = new static();

        $sectionsInfo = SystemSetup::buildSections($appContext);

        $options->addVar(self::SECTIONS, $sectionsInfo);

        return $options;
    }

    /**
     * @return MenuRecModel[]
     */
    public function getSections()
    {
        return $this->getVar(self::SECTIONS);
    }
}