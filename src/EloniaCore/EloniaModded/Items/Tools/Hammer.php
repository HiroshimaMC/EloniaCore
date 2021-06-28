<?php


namespace EloniaCore\EloniaModded\Items\Tools;


use EloniaCore\EloniaModded\Utils\TieredTool;
use pocketmine\item\Item;

class Hammer extends TieredTool
{
    private int $mana;

    public function __construct()
    {
        parent::__construct(Item::GOLD_SHOVEL, 0, "Hammer", self::TIER_MERCURE);
        $this->mana = 100;
    }

    public function getMaxDurability(): int
    {
        return 2500;
    }

    public function isUnbreakable(): bool
    {
        return false;
    }

    public function getMana(): int
    {
        return $this->mana;
    }

    public function removeMana(int $mana): void
    {
        $this->mana = $this->mana - $mana;
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function getAttackPoints(): int
    {
        return 8;
    }

    protected function getBaseMiningEfficiency(): float
    {
        return 0;
    }

    public function applyDamage(int $amount): bool
    {
        return parent::applyDamage(1);
    }

}