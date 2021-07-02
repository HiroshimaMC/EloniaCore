<?php


namespace EloniaCore\EloniaModded\Blocks;


use EloniaCore\EloniaModded\Tiles\ChestTile;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\block\TrappedChest;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\IntTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class FarmeurChest extends TrappedChest
{
    public function getName(): string
    {
        return "FarmerChest";
    }

    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null): bool
    {
        $this->getLevelNonNull()->setBlock($blockReplace, $this, true, true);
        Tile::createTile("FarmeurChestTile", $this->getLevelNonNull(), ChestTile::createNBT($this, $face, $item, $player));
        return true;
    }

    public function onBreak(Item $item, Player $player = null): bool
    {
        $tile = $this->getLevel()->getTile($this->asVector3());
        if ($tile instanceof ChestTile){
            $chest = Item::get(Item::TRAPPED_CHEST, 0, 1);
            $chest->setNamedTagEntry(new IntTag("FarmerUpgrade", (int)$tile->getUpgrade()));
            $this->getLevel()->dropItem($this->add(0.5, 0.5, 0.5), $chest);
            $tile->getInventory()->dropContents($this->level, $this);
            $tile->close();
        }
        return $this->getLevelNonNull()->setBlock($this, BlockFactory::get(Block::AIR), true, true);
    }
}