<?php


namespace EloniaCore\EloniaModded\Items\Farm;


use pocketmine\item\ChainBoots;

class FarmBoots extends ChainBoots
{
    public function getDefensePoints(): int
    {
        return 3;
    }

    public function getMaxDurability(): int
    {
        return 481;
    }

}