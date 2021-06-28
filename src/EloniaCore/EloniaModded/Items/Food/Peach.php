<?php


namespace EloniaCore\EloniaModded\Items\Food;


use pocketmine\entity\Effect;
use pocketmine\entity\EffectInstance;
use pocketmine\item\Food;
use pocketmine\Player;

class Peach extends Food
{
    public function __construct(int $id, int $meta = 0, string $name = "Unknown")
    {
        parent::__construct($id, $meta, $name);
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function requiresHunger(): bool{
        return false;
    }

    public function getFoodRestore() : int{
        return 6;
    }

    public function getSaturationRestore() : float{
        return 14.4;
    }

    public function getAdditionalEffects(): array
    {
        return [new EffectInstance(Effect::getEffect(Effect::SPEED), 15*20, 2)];
    }

}