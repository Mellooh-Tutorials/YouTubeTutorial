<?php

namespace Mellooh\YouTubeTutorial;

use Mellooh\YouTubeTutorial\commands\CiaoCommand;
use Mellooh\YouTubeTutorial\listeners\PlayerListener;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase{


    public function onEnable(): void{

        $this->saveDefaultConfig();

        $this->getServer()->getPluginManager()->registerEvents(new PlayerListener($this), $this);

        $this->getServer()->getCommandMap()->register("tutorialplugin", new CiaoCommand($this));

    }
}