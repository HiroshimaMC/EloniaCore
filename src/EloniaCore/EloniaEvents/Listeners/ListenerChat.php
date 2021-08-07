<?php


namespace EloniaCore\EloniaEvents\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCommandPreprocessEvent;
use pocketmine\Server;

class ListenerChat implements Listener
{
    public function onSendMessage(PlayerCommandPreprocessEvent $event): void
    {
        $player = $event->getPlayer();
        $msg = $event->getMessage();
        $manager = EloniaCore::getInstance()->getEvents();
        if (!is_null($manager->chat)){
            if ($msg === strval($manager->answer)){
                $manager->chat = null;
                $somme = mt_rand(500, 3500);
                Server::getInstance()->broadcastMessage("§cEvents >>§f {$player->getName()} a été le/la premier a trouvé la bonne réponse ({$manager->answer}), il/elle gagne $somme$ !");
                Economy::addMoneyMember($player->getName(), $somme);
            }
        }
    }
}