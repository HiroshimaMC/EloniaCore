<?php


namespace EloniaCore\EloniaMine\Entities;


use EloniaCore\EloniaMine\IAMob;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;

class MercureMob extends IAMob
{
    public int $health = 150;
    public int $damage = 8;
    public string $mine = "mercure";

    public const NETWORK_ID = self::VINDICATOR;
    public $width = 0.6;
    public $height = 1.95;

    public function getName(): string
    {
        return "Vindicateur - Mine Mercure";
    }

    public function setArmor(): void
    {
        $inventory = new ArmorInventory($this);
        $inventory->addItem(Item::get(Item::GOLD_SWORD));
        $inventory->setHelmet(Item::get(Item::GOLD_HELMET));
        $inventory->setChestplate(Item::get(Item::GOLD_CHESTPLATE));
        $inventory->setLeggings(Item::get(Item::GOLD_LEGGINGS));
        $inventory->setBoots(Item::get(Item::GOLD_BOOTS));
    }

}