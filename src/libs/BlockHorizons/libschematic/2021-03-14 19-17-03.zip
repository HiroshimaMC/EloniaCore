<?php


namespace EloniaCore\events;


use EloniaCore\Main;
use pocketmine\block\Block;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\Listener;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\Player;
use CortexPE\entity\mob\Wolf;

class DropEvent implements Listener
{
    private $m;

    public function __construct(Main $main)
    {
        $this->m = $main;
    }

    public function Drop(BlockBreakEvent $ev)
    {
        $drop = $this->m->drop;
        $pl = $ev->getPlayer();
        $block = $ev->getBlock();
        $arraydrop = $drop->getAll();
        foreach ($arraydrop as $item => $drop) {
            $dropblock = $drop["block"];
            $drops = $drop["drop"];
            $maxchance = $drop["maxchance"];
            $chance = $drop["chance"];
            if ($block->getLevel()->getName() == "Spawn"){
                if (!$block->getId() === 141 or 142 or 59 or 244 or 86 or 103 or 117) {
                    if (!$block->getId() === 49) {
                        if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                            $rand = mt_rand($chance, $maxchance);
                            if ($rand <= $chance) {
                                $finaledrop = explode(":", $drops);
                                $ev->setDrops([Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2])]);
                            }
                        }
                    }
                }
            }else {
                if (!$block->getId() === 49) {
                    if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                        $rand = mt_rand($chance, $maxchance);
                        if ($rand <= $chance) {
                            $finaledrop = explode(":", $drops);
                            $ev->setDrops([Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2])]);
                        }
                    }
                }else{
                    if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                        $rand = mt_rand($chance, $maxchance);
                        if ($rand <= $chance) {
                            $finaledrop = explode(":", $drops);
                            $ev->setDrops([Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2])]);
                        }
                    }
                }
            }
        }
    }
}