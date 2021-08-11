<?php


namespace EloniaCore\EloniaVanilla\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\block\Block;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\Listener;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;

class BlockListener implements Listener{
	public function onPlaceShulkerBoxEvent(BlockPlaceEvent $event){
		if($event->getBlock()->getId() === Block::SHULKER_BOX){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'King')){
				$player->sendTip('§cTu dois posséder le rank King');
				$event->setCancelled();
			}
		}
	}
	/**
	 * @param BlockBreakEvent $event
	 * @priority LOWEST
	 */

	public function onBreak(BlockBreakEvent $event) : void{
		$block = $event->getBlock();
		$item = $event->getItem();
		if($event->isCancelled() == false){
			if(($level = $item->getEnchantmentLevel(Enchantment::FORTUNE)) > 0){
				$add = 1 + rand(0, $level);
				switch($block->getId()){
					case Item::COAL_ORE:
						$event->setDrops([Item::get(Item::COAL, 0, 1 + $add)]);
						break;
					case Item::DIAMOND_ORE:
						$event->setDrops([Item::get(Item::DIAMOND, 0, 1 + $add)]);
						break;
					case Item::LAPIS_ORE:
						$event->setDrops([Item::get(Item::DYE, 4, rand(4, 8) + $add)]);
						break;
					case Item::REDSTONE_ORE:
						$event->setDrops([Item::get(Item::REDSTONE_DUST, 0, rand(4, 8) + $add)]);
						break;
					case Item::EMERALD_ORE:
						$event->setDrops([Item::get(Item::EMERALD, 0, 1 + $add)]);
						break;
					case Item::LEAVES:
						if(rand(0, 100) <= $level * 2){
							$event->setDrops([Item::get(Item::APPLE)]);
						}
						break;
					case Item::NETHER_QUARTZ_ORE:
						$event->setDrops([Item::get(Item::NETHER_QUARTZ, 1, rand(4, 8) + $add)]);
						break;
				}
			}
		}
	}
}