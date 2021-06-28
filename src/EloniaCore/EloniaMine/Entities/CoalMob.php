<?php


namespace EloniaCore\EloniaMine\Entities;


use EloniaCore\EloniaMine\IAMob;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;

class CoalMob extends IAMob
{
    public int $health = 50;
    public int $damage = 5;
    public string $mine = "coal";

    public const NETWORK_ID = self::ZOMBIE;
    public $width = 0.6;
    public $height = 1.95;

    public function getName(): string
    {
        return "Zombie - Mine Charbon/Fer/Or";
    }

    public function setArmor(): void
    {
        $inventory = new ArmorInventory($this);
        $inventory->addItem(Item::get(Item::STONE_SWORD));
        $inventory->setHelmet(Item::get(Item::LEATHER_HELMET));
        $inventory->setChestplate(Item::get(Item::LEATHER_CHESTPLATE));
        $inventory->setLeggings(Item::get(Item::LEATHER_LEGGINGS));
        $inventory->setBoots(Item::get(Item::LEATHER_BOOTS));
    }

}