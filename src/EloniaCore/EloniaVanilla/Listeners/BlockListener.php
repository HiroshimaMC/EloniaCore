<?php


namespace EloniaCore\EloniaVanilla\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\block\Block;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\Listener;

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
}