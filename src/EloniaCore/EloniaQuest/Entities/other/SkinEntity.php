<?php


namespace EloniaCore\EloniaQuest\Entities\other;


use pocketmine\entity\Human;
use pocketmine\level\Level;
use pocketmine\nbt\tag\CompoundTag;

class SkinEntity extends Human
{
    public function __construct(Level $level, CompoundTag $nbt)
    {
        $this->setCanSaveWithChunk(false);
        parent::__construct($level, $nbt);
    }
}