<?php

namespace Tutorial;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;

class Main extends PluginBase implements Listener {

    public function onEnable(): void{

        $this->getLogger()->info("Tutorial Plugin Enabled");

        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    public function onDisable(): void{
        $this->getLogger()->info("Tutorial Plugin Disabled");
    }

    public function onJoin(PlayerJoinEvent $event): void{
        $player = $event->getPlayer();

        $event->setJoinMessage("$player joined the Tutorial Plugin");
    }

    public function onQuit(PlayerQuitEvent $event): void{

        $player = $event->getPlayer();

        $event->setQuitMessage("$player quit the Tutorial Plugin");
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
        if(strtolower($command->getName()) !== "hello"){
            return false;
        }

        if($sender instanceof Player){
            $sender->sendMessage(TextFormat::AQUA . "Hello " . $sender->getName());
        }else{
            $sender->sendMessage("Hello from HelloPM5! (You are not a player)");
        }

        return true;
    }
}