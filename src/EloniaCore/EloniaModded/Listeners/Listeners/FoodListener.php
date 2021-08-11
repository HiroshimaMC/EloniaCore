<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Items\Food\ManaBucket;
use EloniaCore\EloniaModded\Items\Food\Orange;
use EloniaCore\EloniaModded\Items\Food\Peach;
use EloniaCore\EloniaModded\Items\Food\Plum;
use EloniaCore\EloniaModded\Items\Food\Pomme;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Tasks\SoupeTask;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\event\block\LeavesDecayEvent;
use pocketmine\event\player\PlayerInteractEvent;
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
        $player = $event->getPlayer();

		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);

		switch($item->getId()){
			case Item::RAW_RABBIT:
			case Item::RABBIT_STEW:
			case 400:
			case Item::COOKIE:
				if(!RanksManager::elonienHasRank($elonien, 'Starter')){
					$event->setCancelled();
					$player->sendTip('§cTu dois posséder le rank Starter');
				}
				break;
			case 464:
				if(RanksManager::elonienHasRank($elonien, 'Adventurer')){
					Modded::setFlyEffect($event->getPlayer());
					EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new SoupeTask($event->getPlayer()), 20*60*5);
					$event->getPlayer()->sendMessage("§f[§gE§f] §fVous avez obtenue le fly pendant 5 minutes.");
					$event->getPlayer()->getInventory()->remove($item->setCount(1));
				} else {
					$event->setCancelled();
					$player->sendTip('§cTu dois posséder le rank Adventurer');
				}
				break;
			case Item::APPLE_ENCHANTED:
				if(!RanksManager::elonienHasRank($elonien, 'Expert')){
					$event->setCancelled();
					$player->sendTip('§cTu dois posséder le rank Expert');
				}
				break;
		}
		if($item instanceof ManaBucket){
			if(RanksManager::elonienHasRank($elonien, 'King')){
				foreach($item->getAdditionalEffects() as $effect){
					$player->addEffect($effect);
				}
				$player->getInventory()->removeItem($item->setCount(1));
				$player->getInventory()->addItem($item->getResidue());
			} else {
				$player->sendTip('§cTu dois posséder le rank King');
			}
		}
    }

}