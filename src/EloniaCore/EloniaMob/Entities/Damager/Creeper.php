<?php


namespace EloniaCore\EloniaMob\Entities\Damager;


use EloniaCore\EloniaMob\Utils\DamagerMob;
use EloniaCore\EloniaModded\Items\Farm\FarmLegging;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\ExplosionPrimeEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\level\Explosion;
use pocketmine\Player;

class Creeper extends DamagerMob
{
    public const NETWORK_ID = self::CREEPER;
    public $height = 1.7;
    public $width = 0.6;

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

    public function getDrops(): array
    {
        $lootingL = 1;
        $cause = $this->lastDamageCause;
        if($cause instanceof EntityDamageByEntityEvent){
            $dmg = $cause->getDamager();
            if($dmg instanceof Player){

                $looting = $dmg->getInventory()->getItemInHand()->getEnchantment(Enchantment::LOOTING);
                if($looting !== null){
                    $lootingL = $looting->getLevel();
                }else{
                    $lootingL = 1;
                }
            }
        }
        if (mt_rand(1, 10) < 3) {
            return [Item::get(Item::GUNPOWDER, 0, 1 * $lootingL)];
        }

        return [];
    }

    public function getXpDropAmount(): int
    {
        return 5 + mt_rand(1, 3);
    }
}