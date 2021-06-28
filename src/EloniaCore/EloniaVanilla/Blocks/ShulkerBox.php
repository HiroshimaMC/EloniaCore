<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use EloniaCore\EloniaVanilla\Tiles\ShulkerTile;
use pocketmine\block\Block;
use pocketmine\block\BlockToolType;
use pocketmine\block\Transparent;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\math\Vector3;
use pocketmine\Player;
use pocketmine\tile\Container;
use pocketmine\tile\Tile;

class ShulkerBox extends Transparent
{
    public function __construct($id = self::SHULKER_BOX)
    {
        parent::__construct($id, 0);
    }

    public function getName(): string
    {
        return "ShulkerBox";
    }

    public function getToolType(): int
    {
        return BlockToolType::TYPE_PICKAXE;
    }

    public function getHardness(): float
    {
        return 2;
    }

    public function getBlastResistance(): float
    {
        return 30;
    }

    public function getDrops(Item $item): array
    {
        return [];
    }

    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null): bool
    {
        $this->getLevel()->setBlock($blockReplace, $this, true, true);
        $nbt = ShulkerTile::createNBT($this, $face, $item, $player);
        $items = $item->getNamedTag()->getTag(Container::TAG_ITEMS);
        if($items !== null) $nbt->setTag($items);
        Tile::createTile("ShulkerTile", $this->getLevel(), $nbt);
        ($inv = $player->getInventory())->clear($inv->getHeldItemIndex());
        $this->setDamage($this->meta);
        return true;
    }

    public function onBreak(Item $item, Player $player = null): bool
    {
        $t = $this->getLevel()->getTile($this);
        if($t instanceof ShulkerTile){
            $item = ItemFactory::get($this->id, $this->id != self::UNDYED_SHULKER_BOX ? $this->meta : 0, 1);
            $itemNBT = clone $item->getNamedTag();
            $itemNBT->setTag($t->getCleanedNBT()->getTag(Container::TAG_ITEMS));
            $item->setNamedTag($itemNBT);
            $this->getLevel()->dropItem($this->add(0.5,0.5,0.5), $item);
            $t->getInventory()->clearAll();
        }
        return $this->getLevel()->setBlock($this, Block::get(Block::AIR), true, true);
    }

    public function onActivate(Item $item, Player $player = null): bool
    {
        $tile = $this->getLevel()->getTile($this);
        if (!($tile instanceof ShulkerTile)) $tile = Tile::createTile("ShulkerTile", $this->getLevel(), ShulkerTile::createNBT($this));
        $player->addWindow($tile->getInventory());
        return true;
    }

}