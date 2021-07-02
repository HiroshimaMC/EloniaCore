<?php


namespace EloniaCore\EloniaModded\Blocks;


use EloniaCore\EloniaModded\Tiles\TotemTile;
use pocketmine\block\Block;
use pocketmine\block\Crops;
use pocketmine\block\DoublePlant;
use pocketmine\event\block\BlockGrowEvent;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\IntTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class TotemFarm extends DoublePlant
{
    public function __construct()
    {
        parent::__construct(5);
    }

    public function ticksRandomly(): bool
    {
        return true;
    }

    public function onRandomTick(): void
    {
        $tile = $this->getLevel()->getTile($this->asVector3());
        if ($tile instanceof TotemTile) {
            $x = 3;
            $z = 3;
            switch ($tile->getUpgrade()) {
                case 1:
                    $x = 3;
                    $z = 3;
                    break;
                case 2:
                    $x = 7;
                    $z = 7;
                    break;
                case 3:
                    $x = 15;
                    $z = 15;
                    break;
                case 4:
                    $x = 25;
                    $z = 25;
                    break;
            }
            for ($i = -$x; $i < $x+1; ++$i) {
                for ($g = -$z; $g < $z+1; ++$g) {
                    $block = $this->level->getBlockAt($this->x + $i, $this->y, $this->z + $g);
                    if ($block instanceof Crops) {
                        if ($block->getId() == 59) {
                            if ($tile->getUpgrade() > 0) {
                                $block->meta += mt_rand(2, 4);
                                if ($block->meta > 7) {
                                    $block->meta = 7;
                                }
                                $ev = new BlockGrowEvent($this, $block);
                                $ev->call();
                                $block->getLevel()->setBlock($block, $ev->getNewState(), true, true);
                            }

                        }
                        if ($block->getId() == 142) {
                            if ($tile->getUpgrade() > 1) {
                                $block->meta += mt_rand(2, 4);
                                if ($block->meta > 7) {
                                    $block->meta = 7;
                                }
                                $ev = new BlockGrowEvent($this, $block);
                                $ev->call();
                                $block->getLevel()->setBlock($block, $ev->getNewState(), true, true);
                            }
                        }
                        if ($block->getId() == 141) {
                            if ($tile->getUpgrade() > 2) {
                                $block->meta += mt_rand(2, 4);
                                if ($block->meta > 7) {
                                    $block->meta = 7;
                                }
                                $ev = new BlockGrowEvent($this, $block);
                                $ev->call();
                                $block->getLevel()->setBlock($block, $ev->getNewState(), true, true);
                            }
                        }
                        if ($block->getId() == 244) {
                            if ($tile->getUpgrade() > 3) {
                                $block->meta += mt_rand(2, 4);
                                if ($block->meta > 7) {
                                    $block->meta = 7;
                                }
                                $ev = new BlockGrowEvent($this, $block);
                                $ev->call();
                                $block->getLevel()->setBlock($block, $ev->getNewState(), true, true);
                            }
                        }
                    }
                }
            }
        }
    }

    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null): bool
    {
        $this->getLevelNonNull()->setBlock($blockReplace, $this, true, true);
        Tile::createTile("FarmeurTotemTile", $this->getLevelNonNull(), TotemTile::createNBT($this, $face, $item, $player));
        return parent::place($item, $blockReplace, $blockClicked, $face, $clickVector, $player);
    }

    public function onBreak(Item $item, Player $player = null): bool
    {
        $tile = $this->getLevel()->getTile($this->asVector3());
        if ($tile instanceof TotemTile) {
            $chest = Item::get(Item::DOUBLE_PLANT, 5, 1);
            $chest->setNamedTagEntry(new IntTag("FarmerTotem", (int)$tile->getUpgrade()));
            $this->getLevel()->dropItem($this->add(0.5, 0.5, 0.5), $chest);
            $tile->close();
        }
        return parent::onBreak($item, $player);
    }
}