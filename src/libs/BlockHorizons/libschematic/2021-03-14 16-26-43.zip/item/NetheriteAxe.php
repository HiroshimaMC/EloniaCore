<?php


namespace EloniaCore\item;


use EloniaCore\Main;
use EloniaCore\tasks\WoodTask;
use pocketmine\block\Air;
use pocketmine\block\Block;
use pocketmine\block\BlockToolType;
use pocketmine\entity\Entity;
use pocketmine\item\Axe;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\Player;
use pocketmine\Server;

class NetheriteAxe extends Axe
{
    public function __construct(int $meta = 0)
    {
        parent ::__construct(746, $meta, "Netherite axe", 5);
    }

    public function getBlockToolType(): int
    {
        return BlockToolType::TYPE_AXE;
    }

    public function getBlockToolHarvestLevel(): int
    {
        return 5;
    }

    public function getMaxDurability(): int
    {
        return 5000;
    }

    public function onDestroyBlock(Block $block): bool
    {
        if ($block -> getHardness() > 0) {
            return $this -> applyDamage(0);
        }
        return false;
    }

    public function getAttackPoints(): int
    {
        return 7;
    }

    public function onAttackEntity(Entity $victim): bool
    {
        return $this -> applyDamage(0);
    }

}