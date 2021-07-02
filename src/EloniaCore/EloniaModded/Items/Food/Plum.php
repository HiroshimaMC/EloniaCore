<?php


namespace EloniaCore\EloniaModded\Items\Food;


use pocketmine\entity\Effect;
use pocketmine\entity\EffectInstance;
use pocketmine\item\RawRabbit;

class Plum extends RawRabbit
{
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
        return [new EffectInstance(Effect::getEffect(Effect::INVISIBILITY), 15*20, 1)];
    }

}