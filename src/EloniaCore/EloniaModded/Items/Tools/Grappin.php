<?php


namespace EloniaCore\EloniaModded\Items\Tools;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\entity\Entity;
use pocketmine\item\FishingRod;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\Player;

class Grappin extends FishingRod{
	public function onClickAir(Player $player, Vector3 $directionVector) : bool{
		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
		if(RanksManager::elonienHasRank($elonien, 'Viking')){
			if(Modded::getFishingHook($player) === null){
				$nbt = Entity::createBaseNBT($player);
				$hook = Entity::createEntity("Grappin", $player->level, $nbt, $player);
				$hook->spawnToAll();
			}else{
				$hook = Modded::getFishingHook($player);
				$hook->handleHookRetraction();
			}
			$player->broadcastEntityEvent(AnimatePacket::ACTION_SWING_ARM);
		} else {
			$player->sendTip('§cTu dois posséder le rank Viking');
		}
		return true;
	}
}