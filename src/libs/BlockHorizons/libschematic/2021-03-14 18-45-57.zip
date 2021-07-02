<?php


namespace EloniaCore\events;


use EloniaCore\item\NetheriteAxe;
use EloniaCore\Main;
use pocketmine\block\Air;
use pocketmine\block\Block;
use pocketmine\block\GoldOre;
use pocketmine\block\IronOre;
use pocketmine\block\Wood;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\Listener;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\math\Vector3;

class NetheriteEvent implements Listener
{
    private $m;

    public function __construct(Main $main)
    {
        $this->m = $main;
    }

    /*public function BreakBlock(BlockBreakEvent $ev)
    {
        $player = $ev->getPlayer();
        $block = $ev->getBlock();
        $item = $ev->getItem();
        if ($item->getId() === 745) {
            switch ($block->getId()) {
                case 15:
                    $ev->setDrops([Item::get(Item::IRON_INGOT)]);
                    break;
                case 14:
                    $ev->setDrops([Item::get(Item::GOLD_INGOT)]);
                    break;
                case 1:
                    $ev->setDrops([Item::get(Item::STONE)]);
                    break;
            }
        } elseif ($item->getId() == 746) {

            if($block instanceof Wood){
                if (!$block->getLevel()->getName() === "Spawn" or "Informations" or "Arene" or "Event" or "Dungeons") NetheriteAxe::TreeDestroy($block, $player, $block->getLevel());
            }
        }
    }*/
}