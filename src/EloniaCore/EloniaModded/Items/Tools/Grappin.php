<?php


namespace EloniaCore\EloniaModded\Items\Tools;


use EloniaCore\EloniaModded\Modded;
use pocketmine\entity\Entity;
use pocketmine\item\FishingRod;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\Player;

class Grappin extends FishingRod
{
    public function onClickAir(Player $player, Vector3 $directionVector) : bool{
        if(Modded::getFishingHook($player) === null){
            $nbt = Entity::createBaseNBT($player);
            $hook = Entity::createEntity("Grappin", $player->level, $nbt, $player);
            $hook->spawnToAll();
        }else{
            $hook = Modded::getFishingHook($player);
            $hook->handleHookRetraction();
        }
        $player->broadcastEntityEvent(AnimatePacket::ACTION_SWING_ARM);
        return true;
    }
}