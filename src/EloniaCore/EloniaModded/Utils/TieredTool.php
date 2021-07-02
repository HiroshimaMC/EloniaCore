<?php


namespace EloniaCore\EloniaModded\Utils;


use pocketmine\item\Tool;

class TieredTool extends Tool
{
    public const TIER_WOODEN = 1;
    public const TIER_GOLD = 2;
    public const TIER_STONE = 3;
    public const TIER_IRON = 4;
    public const TIER_DIAMOND = 5;
    public const TIER_FARM = 6;
    public const TIER_MERCURE = 7;
    private int $tool;

    public function __construct(int $id, int $meta, string $name, int $tier)
    {
        $this->tool = $tier;
        parent::__construct($id, $meta, $name);
    }

    private static function getDurabilityTier(int $tool): int
    {
        static $levels = [
            self::TIER_GOLD => 33,
            self::TIER_WOODEN => 60,
            self::TIER_STONE => 132,
            self::TIER_IRON => 251,
            self::TIER_DIAMOND => 1562,
            self::TIER_FARM => 2500,
            self::TIER_MERCURE => 2500
        ];
        return $levels[$tool] ?? 1;
    }

    public function getMaxDurability(): int
    {
        return self::getDurabilityTier($this->tool);
    }

    protected static function getBaseDamageFromTier(int $tier) : int{
        static $levels = [
            self::TIER_WOODEN => 5,
            self::TIER_GOLD => 5,
            self::TIER_STONE => 6,
            self::TIER_IRON => 7,
            self::TIER_DIAMOND => 8,
            self::TIER_FARM => 1,
            self::TIER_MERCURE => 9
        ];

        return $levels[$tier] ?? 0;
    }

    public static function getBaseMiningEfficiencyFromTier(int $tier) : float{
        static $levels = [
            self::TIER_WOODEN => 2,
            self::TIER_STONE => 4,
            self::TIER_IRON => 6,
            self::TIER_DIAMOND => 8,
            self::TIER_GOLD => 12,
            self::TIER_FARM => 1,
            self::TIER_MERCURE => 12
        ];
        return $levels[$tier] ?? 1;
    }

    protected function getBaseMiningEfficiency() : float{
        return self::getBaseMiningEfficiencyFromTier($this->tool);
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

}