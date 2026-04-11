<?php

namespace Mellooh\YouTubeTutorial\listeners;

use Mellooh\YouTubeTutorial\Main;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;

class PlayerListener implements Listener{

    private Main $plugin;

    public function __construct(Main $plugin){
        $this->plugin = $plugin;
    }

    public function onJoin(PlayerJoinEvent $event) : void{
        $player = $event->getPlayer();

        $message = (string) $this->plugin->getConfig()->get("join-message");

        $message = str_replace("{player}", $player->getName(), $message);

        $player->sendMessage($message);
    }
}