<?php


namespace EloniaCore\EloniaModded\Blocks;


use pocketmine\block\NetherWartPlant;

class MaisBlock extends NetherWartPlant
{
    public function canBeFlowedInto(): bool
    {
        return false;
    }

}