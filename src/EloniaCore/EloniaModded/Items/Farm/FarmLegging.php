<?php


namespace EloniaCore\EloniaModded\Items\Farm;


use pocketmine\item\ChainLeggings;

class FarmLegging extends ChainLeggings
{
    public function getDefensePoints(): int
    {
        return 6;
    }

    public function getMaxDurability(): int
    {
        return 555;
    }
}