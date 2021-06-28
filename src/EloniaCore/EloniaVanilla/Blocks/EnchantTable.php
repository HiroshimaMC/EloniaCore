<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use EloniaCore\EloniaVanilla\Inventory\EnchantInventory;
use pocketmine\block\EnchantingTable;
use pocketmine\item\Item;
use pocketmine\Player;

class EnchantTable extends EnchantingTable
{
    public function onActivate(Item $item, Player $player = null): bool
    {
        $player->addWindow(new EnchantInventory($this));
        return true;
    }
}