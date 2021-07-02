<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use EloniaCore\EloniaVanilla\Tiles\HopperTile;
use EloniaCore\EloniaVanilla\Utils\Form;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\block\BlockToolType;
use pocketmine\block\Transparent;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\IntTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class Hopper extends Transparent
{
    public function __construct()
    {
        parent::__construct(self::HOPPER_BLOCK, 0, "Hopper");
    }

    public function getToolType(): int
    {
        return BlockToolType::TYPE_PICKAXE;
    }

    public function getHardness(): float
    {
        return 3;
    }

    public function getBlastResistance(): float
    {
        return 24;
    }

    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null): bool
    {
        $faces = [
            0 => 0,
            1 => 0,
            2 => 3,
            3 => 2,
            4 => 5,
            5 => 4,
        ];
        $this->meta = $faces[$face];

        Tile::createTile("HopperTile", $this->getLevel(), HopperTile::createNBT($this, $face, $item, $player));
        return $this->getLevel()->setBlock($blockReplace, $this, true, true);
    }

    public function onBreak(Item $item, Player $player = null): bool
    {
        $tile = $this->getLevel()->getTile($this->asVector3());
        if ($tile instanceof HopperTile){
            $chest = Item::get(Item::HOPPER, 0, 1);
            $chest->setNamedTagEntry(new IntTag("HopperUpgrade", (int)$tile->getUpgrade()));
            $this->getLevel()->dropItem($this->add(0.5, 0.5, 0.5), $chest);
            $tile->getInventory()->dropContents($this->level, $this);
            $tile->close();
        }
        return $this->getLevelNonNull()->setBlock($this, BlockFactory::get(Block::AIR), true, true);
    }

    public function onActivate(Item $item, Player $player = null): bool
    {
        $tile = $this->getLevel()->getTile($this);
        if ($tile instanceof HopperTile){
            if ($player->isSneaking()){
                Form::Hopper($player, $tile);
            }else $player->addWindow($tile->getInventory());
        }
        return true;
    }
}