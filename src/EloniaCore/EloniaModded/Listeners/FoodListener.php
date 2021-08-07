<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Items\Food\Orange;
use EloniaCore\EloniaModded\Items\Food\Peach;
use EloniaCore\EloniaModded\Items\Food\Plum;
use EloniaCore\EloniaModded\Items\Food\Pomme;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Tasks\SoupeTask;
use pocketmine\event\block\LeavesDecayEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\item\Item;

class FoodListener implements \pocketmine\event\Listener
{
    public function FeuilleQuiTombe(LeavesDecayEvent $event): void
    {
        if ($event->getBlock()->getLevel() !== "Spawn" or "Lobby") {
            $level = $event->getBlock()->getLevel();
            $vector = $event->getBlock()->asVector3();
            if (mt_rand(0, 50) === 1) {
                $level->dropItem($vector, new Plum());
                return;
            }
            if (mt_rand(0, 35) === 1) {
                $level->dropItem($vector, new Orange());
                return;
            }
            if (mt_rand(1, 20) === 1) {
                $level->dropItem($vector, new Pomme());
                return;
            }
            if (mt_rand(1, 10) === 1) {
                $level->dropItem($vector, new Peach(400));
                return;
            }
        }
    }

    public function onEat(PlayerInteractEvent $event): void
    {
        $item = $event->getItem();
        if ($item->getId() === 464){
            Modded::setFlyEffect($event->getPlayer());
            EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new SoupeTask($event->getPlayer()), 20*60*5);
            $event->getPlayer()->sendMessage("§f[§gE§f] §fVous avez obtenue le fly pendant 5 minutes.");
            $event->getPlayer()->getInventory()->remove($item->setCount(1));
        }
    }

}