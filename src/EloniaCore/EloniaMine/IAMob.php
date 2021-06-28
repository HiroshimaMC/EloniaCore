<?php


namespace EloniaCore\EloniaMine;


use EloniaCore\EloniaModded\Items\Farm\FarmLegging;
use pocketmine\block\Block;
use pocketmine\block\Fence;
use pocketmine\block\FenceGate;
use pocketmine\block\Lava;
use pocketmine\block\Liquid;
use pocketmine\block\Stair;
use pocketmine\block\StoneSlab;
use pocketmine\block\Water;
use pocketmine\entity\Creature;
use pocketmine\entity\Entity;
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\level\Level;
use pocketmine\math\Math;
use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\Player;

/**
 * Class IAMob
 * Mini IA pour les Mobs Mine
 *  - attack player
 *  - follow player
 */
abstract class IAMob extends Living
{
    private int $damageTick = 0;
    private int $movementTick = 0;

    private $target = null;

    private int $stayTime = 0;
    private int $moveTime = 0;
    private int $attackDelay = 0;
    public int $damage = 5;
    public string $mine = "coal";
    public int $health = 20;

    public function __construct(Level $level, CompoundTag $nbt)
    {
        parent::__construct($level, $nbt);
        $this->setNameTag($this->getName());
        $this->setNameTagVisible(true);
        $this->setNameTagAlwaysVisible(false);
        #$this->setArmor();
        $this->setMaxHealth($this->health);
    }

    abstract public function setArmor(): void;

    public function onUpdate(int $currentTick): bool
    {
        if(!$this->isAlive() || $this->isClosed() || $this->isFlaggedForDespawn()){
            return false;
        }
        $tickDiff = $currentTick - $this->lastUpdate;
        $target = $this->followTarget($tickDiff);
        $this->entityBaseTick($tickDiff);
        $this->damageTick++;
        $this->movementTick++;
        if ($this->damageTick === 40){
            $this->damageTick = 0;
            foreach($this->getLevel()->getEntities() as $entity){
                if ($entity instanceof Player && $entity->distanceSquared($this) <= 4){
                    if ($entity->getArmorInventory()->getLeggings() instanceof FarmLegging){
                        $damage = mt_rand(2, 5);
                        $ev = new EntityDamageByEntityEvent($entity, $this, EntityDamageEvent::CAUSE_ENTITY_ATTACK, $damage, []);
                        $this->attack($ev);
                        $this->doHitAnimation();
                    }
                }
            }
        }
        if ($this->movementTick === 120){
            $this->movementTick = 0;
        }
        if($target instanceof Entity && $target->distanceSquared($this) <= 3){
            $this->attackEntity($target);
        }elseif(
            $target instanceof Vector3
            && $this->distanceSquared($target) <= 1
            && $this->motion->y == 0
        ){
            $this->moveTime = 0;
        }
        return true;
    }

    public function entityBaseTick(int $tickDiff = 1): bool{
        $this->attackDelay += $tickDiff;
        return parent::entityBaseTick($tickDiff);
    }

    public function attackEntity(Entity $player){
        if($this->attackDelay > 20 && $this->distanceSquared($player) < 2){
            $this->attackDelay = 0;
            $ev = new EntityDamageByEntityEvent($this, $player, EntityDamageEvent::CAUSE_ENTITY_ATTACK, $this->damage);
            $player->attack($ev);
            $this->doHitAnimation();
        }
    }

    private function checkTarget(): void
    {
        if ($this->target instanceof Player && $this->target->isAlive()){
            if ($this->distanceSquared($this->target) > 4){
                foreach ($this->getLevel()->getChunkEntities($this->x, $this->z) as $entity){
                    if ($entity instanceof Player && $this->distanceSquared($entity) <= 3){
                        $this->target = $entity;
                        return;
                    }
                }
            }
        }else{
            foreach ($this->getLevel()->getChunkEntities($this->x, $this->z) as $entity){
                if ($entity instanceof Player && $this->distanceSquared($entity) <= 3){
                    $this->target = $entity;
                    return;
                }
            }
            $this->target = null;
        }
    }

    public function followTarget(int $tickDiff)
    {
        if($this->isClosed() or $this->getLevel() == null) return null;
        if($this->isKnockback()){
            $kbLevel = 4 / 1;
            $this->move(($this->motion->x * $tickDiff) / $kbLevel, $this->motion->y, ($this->motion->z * $tickDiff) / $kbLevel);
            $this->motion->y -= 0.2 * $tickDiff;
            $this->updateMovement();
            return null;
        }
        $before = $this->getTarget();
        $this->checkTarget();
        if($this->getTarget() instanceof Creature or $this->getTarget() instanceof Block or $before !== $this->getTarget() and $this->getTarget() !== null){
            $x = $this->getTarget()->x - $this->x;
            $y = $this->getTarget()->y - $this->y;
            $z = $this->getTarget()->z - $this->z;

            $diff = abs($x) + abs($z);
            if($x ** 2 + $z ** 2 < 0.7){
                $this->motion->x = 0;
                $this->motion->z = 0;
            }elseif($diff > 0){
                $this->motion->x = 1 * 0.15 * ($x / $diff);
                $this->motion->z = 1 * 0.15 * ($z / $diff);
                $this->yaw = -atan2($x / $diff, $z / $diff) * 180 / M_PI;
            }
            $this->pitch = $y == 0 ? 0 : rad2deg(-atan2($y, sqrt($x ** 2 + $z ** 2)));

        }
        $dx = $this->motion->x * $tickDiff;
        $dz = $this->motion->z * $tickDiff;
        $isJump = false;
        $this->checkBlockCollision();
        if($this->isCollidedHorizontally or $this->isUnderwater()){
            $isJump = $this->checkJump($dx, $dz);
            $this->updateMovement();
        }
        if($this->stayTime > 0){
            $this->stayTime -= $tickDiff;
            $this->move(0, $this->motion->y * $tickDiff, 0);
        }else{
            $futureLocation = new Vector2($this->x + $dx, $this->z + $dz);
            $this->move($dx, $this->motion->y * $tickDiff, $dz);
            $myLocation = new Vector2($this->x, $this->z);
            if(($futureLocation->x != $myLocation->x || $futureLocation->y != $myLocation->y) && !$isJump){
                $this->moveTime -= 90 * $tickDiff;
            }
        }
        if(!$isJump){
            if($this->isOnGround()){
                $this->motion->y = 0;
            }elseif($this->motion->y > -$this->gravity * 4){
                if(!($this->getLevel()->getBlock(new Vector3(Math::floorFloat($this->x), (int) ($this->y + 0.8), Math::floorFloat($this->z))) instanceof Liquid)){
                    $this->motion->y -= $this->gravity * 1;
                }
            }else{
                $this->motion->y -= $this->gravity * $tickDiff;
            }
        }
        $this->move($this->motion->x, $this->motion->y, $this->motion->z);
        $this->updateMovement();
        parent::updateMovement();
        return $this->getTarget();
    }

    private function isKnockback(): bool
    {
        return $this->attackTime > 0;
    }

    public function getTarget(): ?Vector3
    {
        return $this->target;
    }

    protected function checkJump($dx, $dz){
        if($this->motion->y == $this->gravity * 2){
            return $this->getLevel()->getBlock(new Vector3(Math::floorFloat($this->x), (int) $this->y, Math::floorFloat($this->z))) instanceof Liquid;
        }else{
            if($this->getLevel()->getBlock(new Vector3(Math::floorFloat($this->x), (int) ($this->y + 0.8), Math::floorFloat($this->z))) instanceof Liquid){
                $this->motion->y = $this->gravity * 2;
                return true;
            }
        }

        if($this->motion->y > 0.1 or $this->stayTime > 0){
            return false;
        }

        if($this->getDirection() === null){
            return false;
        }

        $blockingBlock = $this->getLevel()->getBlock($this->getPosition());
        if($blockingBlock->canPassThrough()){
            try{
                $blockingBlock = $this->getTargetBlock(2);
            }catch(\InvalidStateException $ex){
                return false;
            }
        }
        if($blockingBlock != null and 1 > 0){
            $upperBlock = $this->getLevel()->getBlock($blockingBlock->add(0, 1, 0));
            $secondUpperBlock = $this->getLevel()->getBlock($blockingBlock->add(0, 2, 0));
            // check if we can get through the upper of the block directly in front of the entity
            if($upperBlock->canPassThrough() && $secondUpperBlock->canPassThrough()){
                if($blockingBlock instanceof Fence || $blockingBlock instanceof FenceGate){ // cannot pass fence or fence gate ...
                    $this->motion->y = $this->gravity;
                }else if($blockingBlock instanceof StoneSlab or $blockingBlock instanceof Stair){ // on stairs entities shouldn't jump THAT high
                    $this->motion->y = $this->gravity * 4;
                }else if($this->motion->y < ($this->gravity * 3.2)){ // Magic
                    $this->motion->y = $this->gravity * 3.2;
                    if($blockingBlock instanceof Lava || $blockingBlock instanceof Water){
                        $this->motion->y = $this->motion->y * 2;
                    }
                }else{
                    $this->motion->y += $this->gravity * 0.25;
                }
                return true;
            }elseif(!$upperBlock->canPassThrough()){
                $this->yaw = $this->getYaw() + mt_rand(-120, 120) / 10;
            }
        }
        return false;
    }
}