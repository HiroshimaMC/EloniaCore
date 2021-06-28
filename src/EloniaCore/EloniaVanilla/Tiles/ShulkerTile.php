<?php


namespace EloniaCore\EloniaVanilla\Tiles;


use EloniaCore\EloniaVanilla\Inventory\ShulkerInventory;
use pocketmine\inventory\InventoryHolder;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\tile\Container;
use pocketmine\tile\ContainerTrait;
use pocketmine\tile\Nameable;
use pocketmine\tile\NameableTrait;
use pocketmine\tile\Spawnable;

class ShulkerTile extends Spawnable implements InventoryHolder, Container, Nameable
{
    use NameableTrait, ContainerTrait;

    protected $inventory;

    protected function readSaveData(CompoundTag $nbt): void
    {
        $this->loadName($nbt);
        $this->inventory = new ShulkerInventory($this);
        $this->loadItems($nbt);
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $this->saveName($nbt);
        $this->saveItems($nbt);
    }

    public function getInventory()
    {
        return $this->inventory;
    }

    public function getRealInventory()
    {
        return $this->inventory;
    }

    public function getDefaultName(): string
    {
        return "ShulkerBox";
    }

    public function close(): void
    {
        if (!$this->isClosed()){
            $this->inventory->removeAllViewers(true);
            $this->inventory = null;
            parent::close();
        }
    }
}