<?php


namespace EloniaCore\managers;


use pocketmine\block\Block;
use pocketmine\block\BlockToolType;
use pocketmine\block\Transparent;
use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\Server;

class PortalNether extends Transparent {

    /** @var int $id */
    protected $id = Block::PORTAL;

    public function __construct($meta = 0){
        $this->meta = $meta;
    }

    /**
     * @return string
     */
    public function getName(): string{
        return "Portal";
    }

    /**
     * @return float
     */
    public function getHardness(): float{
        return -1;
    }

    /**
     * @return float
     */
    public function getResistance(): float{
        return 0;
    }

    /**
     * @return int
     */
    public function getToolType(): int{
        return BlockToolType::TYPE_PICKAXE;
    }

    /**
     * @return bool
     */
    public function canPassThrough(): bool{
        return true;
    }

    /**
     * @return bool
     */
    public function hasEntityCollision(): bool{
        return true;
    }


    /**
     * @param Entity $entity
     */
    public function onEntityCollide(Entity $entity): void{
        if ($entity instanceof Player){
            Server::getInstance()->dispatchCommand($entity, "warp nether");
        }
    }
}