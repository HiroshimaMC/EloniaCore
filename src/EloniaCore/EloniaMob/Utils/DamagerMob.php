<?php


namespace EloniaCore\EloniaMob\Utils;


use EloniaCore\EloniaModded\Items\Farm\FarmLegging;
use pocketmine\entity\Creature;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\level\Level;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\Player;

abstract class DamagerMob extends Creature
{
    public int $tick = 40;
    public $lastUpdate = 0;

    public $width = 1;
    public $height = 1;
    /**
     * @var int|mixed
     */
    public int $damage = 5;

    public function __construct(Level $level, CompoundTag $nbt)
    {
        parent::__construct($level, $nbt);
        $this->setMaxHealth(20);
    }



    public function onUpdate(int $currentTick): bool
    {
        if ($this->tick === 0){
            foreach($this->getLevel()->getEntities() as $entity){
                if ($entity instanceof Player && $entity->distanceSquared($this) <= 4){
                    if ($entity->getArmorInventory()->getLeggings() instanceof FarmLegging){
                        $damage = mt_rand(2, 5);
                        $ev = new EntityDamageByEntityEvent($entity, $this, EntityDamageEvent::CAUSE_ENTITY_ATTACK, $damage, []);
                        $this->attack($ev);
                        $this->doHitAnimation();
                    }
                }
                if ($entity instanceof Player && $entity->distanceSquared($this) <= 1){
                    $ev = new EntityDamageByEntityEvent($this, $entity, EntityDamageEvent::CAUSE_ENTITY_ATTACK, $this->damage);
                    $entity->attack($ev);
                    $entity->doHitAnimation();
                }
            }
            $this->tick = 40;
        }else $this->tick--;
        return parent::onUpdate($currentTick);
    }

}