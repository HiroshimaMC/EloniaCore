<?php


namespace EloniaCore\EloniaBox\Listeners;


use EloniaCore\EloniaBox\Entities\BoxEntity;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\Listener;
use pocketmine\Player;

class BoxListener implements Listener
{
    public function BoxInteraction(EntityDamageByEntityEvent $event): void
    {
        $player = $event->getDamager();
        $box = $event->getEntity();
        if ($player instanceof Player && $box instanceof BoxEntity){
            $event->setCancelled(true);
            $item = $player->getInventory()->getItemInHand();
            if (!$box->onInteract($player, $item))$player->sendMessage("§f[§gE§f] Vous n'avez pas de clé adapté pour.");
        }
    }

}