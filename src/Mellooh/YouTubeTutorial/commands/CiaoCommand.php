<?php

namespace Mellooh\YouTubeTutorial\commands;

use Mellooh\YouTubeTutorial\Main;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;

class CiaoCommand extends Command{

    private Main $plugin;

    public function __construct(Main $plugin){
        $this->plugin = $plugin;

        parent::__construct("ciao", "Send a message", "/ciao");

        $this->setPermission("tutorial.ciao");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) : void{
        if(!$sender->hasPermission("tutorial.ciao")){
            $sender->sendMessage($this->plugin->getConfig()->get("no-permission"));
            return;
        }

        $message = $this->plugin->getConfig()->get("command-message");

        $message = str_replace("{player}", $sender->getName(), $message);

        $sender->sendMessage($message);
    }
}