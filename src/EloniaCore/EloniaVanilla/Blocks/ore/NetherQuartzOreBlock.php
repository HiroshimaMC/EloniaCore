<?php

namespace EloniaCore\EloniaVanilla\Blocks\ore;

use pocketmine\block\NetherQuartzOre;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;

class NetherQuartzOreBlock extends NetherQuartzOre{

    /**
     * @param Item $item
     * @return Item[]
     */
    public function getDropsForCompatibleTool(Item $item): array{
        return [ItemFactory::get(Item::NETHER_QUARTZ, 0, 1 + mt_rand(0, $item->getEnchantmentLevel(Enchantment::FORTUNE)))];
    }
}