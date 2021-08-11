<?php


namespace EloniaCore\EloniaVanilla\Utils;


use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\nbt\tag\IntTag;
use pocketmine\Player;

/**
 * Credit => BurgerSpawner.
 */
class MobStacker
{

    CONST STACK = 'Stack';
    /* @var Living */
    private $entity;

    /**
     * Mobstacker constructor.
     * @param Living $entity
     */
    public function __construct(Living $entity)
    {
        $this->entity = $entity;
    }

    public function stack(): void
    {
        if ($this->isStacked()) {
            $this->updateNameTag();
            return;
        }
        if (($mob = $this->findNearStack()) == null) {
            $nbt = new IntTag(self::STACK, 1);
            $this->entity->namedtag->setTag($nbt);
            $mobstack = $this;
        } else {
            $this->entity->flagForDespawn();
            $mobstack = new Mobstacker($mob);
            $count = $mob->namedtag->getInt(self::STACK);
            $mob->namedtag->setInt(self::STACK, ++$count);
        }
        $mobstack->updateNameTag();
    }

    /**
     * @return bool
     */
    public function isStacked(): bool
    {
        return $this->entity->namedtag->hasTag(self::STACK);
    }

    public function updateNameTag(): void
    {
        $this->entity->setNameTagAlwaysVisible(True);
        $this->entity->setNameTag("§gx{$this->getStackAmount()} §f{$this->entity->getName()}");
    }

    /**
     * @param int $range
     * @return Living|null
     */
    public function findNearStack(int $range = 16): ?Living
    {
        $entity = $this->entity;
        if ($entity->isFlaggedForDespawn() or $entity->isClosed()) return null;
        $boundingBox = $entity->getBoundingBox()->expandedCopy($range, $range, $range);
        foreach ($entity->getLevel()->getNearbyEntities($boundingBox) as $e) {
            if (!$e instanceof Player and $e instanceof Living) {
                if ($e->distance($entity) <= $range and $e->getName() === $entity->getName()) {
                    $ae = new Mobstacker($e);
                    if ($ae->isStacked() and !$this->isStacked()) return $e;
                }
            }
        }
        return null;
    }

    /**
     * @param Player|null $player
     * @return bool
     */
    public function removeStack(Player $player = null): bool
    {
        $entity = $this->entity;
        $nbt = $entity->namedtag;
        if (!$this->isStacked() or ($c = $this->getStackAmount()) <= 1) {
            return false;
        }
        $nbt->setInt(self::STACK, --$c);
        $event = new EntityDeathEvent($entity, $this->entity->getDrops());
        $event->call();
        $this->updateNameTag();
        if($player){
			foreach ($this->entity->getDrops() as $drop){
				$player->getInventory()->addItem($drop);
			}
			$player->addXp($entity->getXpDropAmount());
		}
        return true;
    }

    /**
     * @return int
     */
    public function getStackAmount(): int
    {
        return $this->entity->namedtag->getInt(self::STACK);
    }
}