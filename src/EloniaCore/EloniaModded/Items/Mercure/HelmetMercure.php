<?php


namespace EloniaCore\EloniaModded\Items\Mercure;


use pocketmine\item\Armor;
use pocketmine\item\ChainHelmet;
use pocketmine\item\GoldHelmet;

class HelmetMercure extends ChainHelmet
{

    public function getMaxDurability(): int
    {
        return 15000;
    }

    public function getDefensePoints(): int
    {
        return 4;
    }

    public function isUnbreakable(): bool
    {
        return false;
    }
}