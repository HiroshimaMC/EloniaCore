<?php


namespace EloniaCore\events;


use EloniaCore\API;
use EloniaCore\item\NetheriteAxe;
use EloniaCore\Main;
use EloniaCore\tasks\CultureTask;
use EloniaCore\tasks\MineTask;
use EloniaCore\tasks\WoodTask;
use pocketmine\block\Air;
use pocketmine\block\Bedrock;
use pocketmine\block\Block;
use pocketmine\block\Cobblestone;
use pocketmine\block\Wood;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockUpdateEvent;
use pocketmine\event\Listener;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\scheduler\TaskScheduler;
use pocketmine\Server;
use pocketmine\utils\Config;

class MineEvent implements Listener
{
    private $c;

    public function __construct(Main $main)
    {
        $this->c = $main;
    }

    public function updateEvent(BlockBreakEvent $ev)
    {
        $drop = $this->c->drop;
        $player = $ev->getPlayer();
        $level = $player->getLevel();
        $monde = $this->c->config->get("monde");
        $block = $ev->getBlock();
        $pos = $block;
        $level = $block->getLevel();
        if ($block->getLevel()->getName() == $monde) {
            if ((min(API::getPos1X(), API::getPos2X()) <= $block->getX()) && (max(API::getPos1X(), API::getPos2X()) >= $pos->getX()) && (min(API::getPos1Y(), API::getPos2Y()) <= $pos->getY()) && (max(API::getPos1Y(), API::getPos2Y()) >= $pos->getY()) && (min(API::getPos1Z(), API::getPos2Z()) <= $pos->getZ()) && (max(API::getPos1Z(), API::getPos2Z()) >= $pos->getZ())) {
                $ev->setCancelled(true);
            } else {
                $cultureID = [Block::CARROT_BLOCK, Block::POTATO_BLOCK, Block::WHEAT_BLOCK, Block::MELON_BLOCK, Block::PUMPKIN, Block::BEETROOT_BLOCK];
                $MineID = [Block::OBSIDIAN , Block::COAL_ORE];
                if (in_array($block->getId(), $MineID)) {
                    switch ($block->getId()) {
                        case 49:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            $player->getInventory()->addItem(Item::get(Item::OBSIDIAN));
                            $level->setBlock($block, new Bedrock(), true, false);
                            #$level->dropExperience($block, mt_rand(2, 5));
                            $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 20);
                            break;
                        case 129:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            $player->getInventory()->addItem(Item::get(Item::EMERALD));
                            $level->setBlock($block, new Bedrock(), true, false);
                            #$level->dropExperience($block, mt_rand(2, 5));
                            $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            break;
                        case 56:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem( Item::get(Item::DIAMOND));
                            $level->setBlock($block, new Bedrock(), true, false);
                            #$level->dropExperience($block, mt_rand(2, 5));
                            $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            break;
                        case 16:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::COAL));
                            $level->setBlock($block, new Bedrock(), true, false);
                            #$level->dropExperience($block, mt_rand(2, 5));
                            $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            break;
                        case 14:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            if ($ev->getItem()->getId() === 745) {
                                $player->getInventory()->addItem(Item::get(266));
                                $ev->setCancelled(true);
                                $level->setBlock($block, new Bedrock(), true, false);
                                #$level->dropExperience($block, mt_rand(2, 5));
                                $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            } else {
                                $ev->setCancelled(true);
                                $player->getInventory()->addItem(Item::get($block->getId()));
                                $level->setBlock($block, new Bedrock(), true, false);
                               # $level->dropExperience($block, mt_rand(2, 5));
                                $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            }
                            break;
                        case 15:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            if ($ev->getItem()->getId() === 745) {
                                $player->getInventory()->addItem(Item::get(265));
                                $ev->setCancelled(true);
                                $level->setBlock($block, new Bedrock(), true, false);
                                #$level->dropExperience($block, mt_rand(2, 5));
                                $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            } else {
                                $ev->setCancelled(true);
                                $player->getInventory()->addItem(Item::get($block->getId()));
                                $level->setBlock($block, new Bedrock(), true, false);
                                #$level->dropExperience($block, mt_rand(2, 5));
                                $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, $block), 60);
                            }
                            break;
                        case 1:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get($block->getId()));
                            $level->setBlock($block, new Cobblestone(), true, false);
                            break;
                        case 4:
                            $arraydrop = $drop->getAll();
                            foreach ($arraydrop as $item => $drop) {
                                $dropblock = $drop["block"];
                                $drops = $drop["drop"];
                                $maxchance = $drop["maxchance"];
                                $chance = $drop["chance"];
                                if ($dropblock === strval($block->getId() . ":" . $block->getDamage())) {
                                    $rand = mt_rand($chance, $maxchance);
                                    if ($rand <= $chance) {
                                        $finaledrop = explode(":", $drops);
                                        $player->getInventory()->addItem(Item::get($finaledrop[0], $finaledrop[1], $finaledrop[2]));
                                    }
                                }
                            }
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get($block->getId()));
                            $level->setBlock($block, new Bedrock(), true, false);
                            $nblock = Block::STONE;
                           # $level->dropExperience($block, mt_rand(1, 3));
                            $this->c->getScheduler()->scheduleRepeatingTask(new MineTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                    }
                }
                if (in_array($block->getId(), $cultureID)) {
                    switch ($block->getId()) {
                        case 141:
                            $nblock = $block->getId();
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::CARROT, 0, mt_rand(1, 4)));
                            $level->setBlock($block, new Air(), true, false);
                            $this->c->getScheduler()->scheduleRepeatingTask(new CultureTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                        case 142:
                            $nblock = $block->getId();
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::POTATO, 0, mt_rand(1, 3)));
                            $level->setBlock($block, new Air(), true, false);
                            $this->c->getScheduler()->scheduleRepeatingTask(new CultureTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                        case 59:
                            $nblock = $block->getId();
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::WHEAT, 0, mt_rand(1, 3)));
                            $player->getInventory()->addItem(Item::get(Item::WHEAT_SEEDS, 0, mt_rand(1, 3)));
                            $level->setBlock($block, new Air(), true, false);
                            $this->c->getScheduler()->scheduleRepeatingTask(new CultureTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                        case 244:
                            $nblock = $block->getId();
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::BEETROOT, 0, mt_rand(1, 3)));
                            $level->setBlock($block, new Air(), true, false);
                            $this->c->getScheduler()->scheduleRepeatingTask(new CultureTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                        case 86:
                            $nblock = $block->getId();
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::PUMPKIN, 0, 1));
                            $level->setBlock($block, new Air(), true, false);
                            $this->c->getScheduler()->scheduleRepeatingTask(new CultureTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                        case 103:
                            $nblock = $block->getId();
                            $ev->setCancelled(true);
                            $player->getInventory()->addItem(Item::get(Item::MELON, 0, rand(1, 6)));
                            $level->setBlock($block, new Air(), true, false);
                            $this->c->getScheduler()->scheduleRepeatingTask(new CultureTask($this->c, $block, Block::get($nblock)), 60);
                            break;
                        case 17:
                            if ($block->getDamage() === 0) {
                                $nblock = $block->getId();
                                $ev->setCancelled(true);
                                $player->getInventory()->addItem( Item::get($block->getId()));
                                $level->setBlock($block, new Air(), true, false);
                                $this->c->getScheduler()->scheduleRepeatingTask(new WoodTask($this->c, $block, Block::get(17, 0)), 60);
                            }
                    }
                }
            }
        }
    }
}