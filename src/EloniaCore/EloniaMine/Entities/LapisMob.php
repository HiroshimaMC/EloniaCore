<?php


namespace EloniaCore\EloniaMine\Entities;


use EloniaCore\EloniaMine\IAMob;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;

class LapisMob extends IAMob
{
    public int $health = 150;
    public int $damage = 6;
    public string $mine = "lapis";

    public const NETWORK_ID = self::SKELETON;
    public $height = 1.99;
    public $width = 0.6;

    public function getName(): string
    {
        return "Squelette - Mine Lapis/Redstone";
    }

    public function setArmor(): void
    {
        $inventory = new ArmorInventory($this);
        $inventory->addItem(Item::get(Item::IRON_SWORD));
        $inventory->setHelmet(Item::get(Item::IRON_HELMET));
        $inventory->setChestplate(Item::get(Item::IRON_CHESTPLATE));
        $inventory->setLeggings(Item::get(Item::IRON_LEGGINGS));
        $inventory->setBoots(Item::get(Item::IRON_BOOTS));
    }

}