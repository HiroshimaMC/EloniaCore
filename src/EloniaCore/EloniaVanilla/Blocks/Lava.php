<?php

namespace EloniaCore\EloniaVanilla\Blocks;

use pocketmine\block\Lava as PMLava;
use pocketmine\entity\Entity;
use pocketmine\event\entity\EntityCombustByBlockEvent;
use pocketmine\event\entity\EntityDamageByBlockEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\Server;
use pocketmine\Server as PMServer;

class Lava extends PMLava {

    /**
     * @param Entity $entity
     */
    public function onEntityCollide(Entity $entity): void{
        if((Server::getInstance()->getTick() % $this->tickRate()) == 0){
            $entity->fallDistance *= 0.5;
            $ev = new EntityDamageByBlockEvent($this, $entity, EntityDamageEvent::CAUSE_LAVA, 4);
            $entity->attack($ev);
        }
        $ev = new EntityCombustByBlockEvent($this, $entity, 15);
        PMServer::getInstance()->getPluginManager()->callEvent($ev);
        if(!$ev->isCancelled()){
            $entity->setOnFire($ev->getDuration());
        }
        $entity->resetFallDistance();
    }
}