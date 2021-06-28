<?php


namespace EloniaCore\EloniaVanilla\Inventory;


use EloniaCore\EloniaVanilla\Tiles\HopperTile;
use pocketmine\inventory\ContainerInventory;
use pocketmine\network\mcpe\protocol\types\WindowTypes;

class HopperInventory extends ContainerInventory
{
    public function __construct(HopperTile $hopper)
    {
        parent::__construct($hopper);
    }

    public function getName(): string
    {
        return "Hopper";
    }

    public function getDefaultSize(): int
    {
        return  5;
    }

    public function getNetworkType(): int
    {
        return WindowTypes::HOPPER;
    }

    public function getHolder()
    {
        return $this->holder;
    }
}