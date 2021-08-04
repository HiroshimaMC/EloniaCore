<?php


namespace EloniaCore\EloniaModded\Items\Mercure;


use EloniaCore\EloniaModded\Utils\TieredTool;
use pocketmine\entity\Creature;
use pocketmine\entity\Effect;
use pocketmine\entity\EffectInstance;
use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\item\Tool;

class SwordMercure extends TieredTool
{
    public function __construct()
    {
        parent::__construct(Item::GOLD_SWORD, 0, "MercureSword", self::TIER_MERCURE);
    }

    public function isUnbreakable(): bool
    {
        return false;
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function getAttackPoints(): int
    {
        return 24;
    }

    protected function getBaseMiningEfficiency(): float
    {
        return parent::getBaseMiningEfficiency() * 1.5;
    }

    public function onAttackEntity(Entity $victim): bool
    {
        if ($victim instanceof Creature){
            $victim->addEffect(new EffectInstance(Effect::getEffect(Effect::POISON), 5*20, 2, true));
        }
        return parent::onAttackEntity($victim);
    }

    public function getMaxDurability(): int
    {
        return parent::getMaxDurability();
    }

    public function applyDamage(int $amount): bool
    {
        return parent::applyDamage(24);
    }

}