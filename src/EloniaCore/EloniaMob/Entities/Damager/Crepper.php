<?php


namespace EloniaCore\EloniaMob\Entities\Damager;


use EloniaCore\EloniaMob\Utils\DamagerMob;
use EloniaCore\EloniaModded\Items\Farm\FarmLegging;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\ExplosionPrimeEvent;
use pocketmine\level\Explosion;
use pocketmine\Player;

class Crepper extends DamagerMob
{
    public const NETWORK_ID = self::CREEPER;

    public function getName(): string
    {
        return "Crepper";
    }

    public function onUpdate(int $currentTick): bool
    {
        $tickDiff = $currentTick - $this->lastUpdate;
        $this->lastUpdate = $currentTick;
        $this->entityBaseTick($tickDiff);
        if(!$this->isAlive() || $this->isClosed() || $this->isFlaggedForDespawn()){
            return false;
        }
        if ($this->tick === 0){
            foreach($this->getLevel()->getEntities() as $entity){
                if ($entity instanceof Player && $entity->distanceSquared($this) <= 4){
                    if ($entity->getArmorInventory()->getLeggings() instanceof FarmLegging){
                        $damage = mt_rand(2, 5);
                        $ev = new EntityDamageByEntityEvent($entity, $this, EntityDamageEvent::CAUSE_ENTITY_ATTACK, $damage);
                        $entity->attack($ev);
                        $this->doHitAnimation();
                    }
                }
                if ($entity instanceof Player && $entity->distanceSquared($this) <= 3){
                    $this->explode();
                }
            }
            $this->tick = 40;
        }else $this->tick--;
        return true;
    }

    public function explode()
    {
        $ev = new ExplosionPrimeEvent($this, 3);
        $ev->call();
        if(!$ev->isCancelled()){
            $explosion = new Explosion($this, $ev->getForce(), $this);
            $ev->setBlockBreaking(true);
            if($ev->isBlockBreaking()){
                $explosion->explodeA();
            }
            $explosion->explodeB();
        }
        $this->close();
    }
}