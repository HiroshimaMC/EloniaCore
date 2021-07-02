<?php


namespace EloniaCore\EloniaMine\Entities;


use EloniaCore\EloniaMine\IAMob;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;

class DiamantMob extends IAMob
{
    public int $health = 300;
    public int $damage = 7;
    public string $mine = "diamant";

    public const NETWORK_ID = self::WITHER_SKELETON;
    public $width = 0.7;
    public $height = 2.4;

    public function getName(): string
    {
        return "Wither Squelette - Mine Diamant/Émeraude";
    }

    public function setArmor(): void
    {
        $inventory = new ArmorInventory($this);
        $inventory->addItem(Item::get(Item::DIAMOND_SWORD));
        $inventory->setHelmet(Item::get(Item::DIAMOND_HELMET));
        $inventory->setChestplate(Item::get(Item::DIAMOND_CHESTPLATE));
        $inventory->setLeggings(Item::get(Item::DIAMOND_LEGGINGS));
        $inventory->setBoots(Item::get(Item::DIAMOND_BOOTS));
    }

}