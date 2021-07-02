<?php


namespace EloniaCore\EloniaModded\Items\Farm;


use pocketmine\item\ChainHelmet;

class FarmHelmet extends ChainHelmet
{
    public function getDefensePoints(): int
    {
        return 3;
    }

    public function getMaxDurability(): int
    {
        return 407;
    }

}