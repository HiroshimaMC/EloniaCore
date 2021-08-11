<?php


namespace EloniaCore\EloniaModded\Items\Food;


use pocketmine\entity\Effect;
use pocketmine\entity\EffectInstance;
use pocketmine\entity\Living;
use pocketmine\item\Food;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\item\RabbitStew;

class Orange extends RabbitStew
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
        return [new EffectInstance(Effect::getEffect(Effect::HASTE), 60*20, 2)];
    }

    public function getResidue(){
        return ItemFactory::get(Item::AIR);
    }

}