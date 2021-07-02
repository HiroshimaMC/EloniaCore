<?php


namespace EloniaCore\EloniaModded\Items\Farm;


use pocketmine\item\ChainChestplate;

class FarmChestplate extends ChainChestplate
{
    public function getDefensePoints(): int
    {
        return 6;
    }

    public function getMaxDurability(): int
    {
        return 592;
    }

}