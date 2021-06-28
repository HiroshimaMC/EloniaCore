<?php


namespace EloniaCore\EloniaVanilla\Utils;


use EloniaCore\EloniaVanilla\Inventory\EnchantInventory;
use pocketmine\network\mcpe\protocol\FilterTextPacket;
use pocketmine\Player;

class EnchantManager
{
    private static array $inventories = [];
    private static array $texts = [];

    public static function getTemporarilyInventory(Player $player) : ?EnchantInventory
    {
        return self::$inventories[$player->getRawUniqueId()] ?? null;
    }

    public static function setTemporarilyInventory(Player $player, ?EnchantInventory $inventory) : void
    {
        self::$inventories[$player->getRawUniqueId()] = $inventory;
    }

    public static function equalsTemporarilyInventory(Player $player, string $expectedInventory) : bool
    {
        return self::getTemporarilyInventory($player) instanceof $expectedInventory;
    }

    public static function setTemporarilyText(Player $player, FilterTextPacket $packet) : void
    {
        self::$texts[$player->getRawUniqueId()] = $packet->getText();
    }

    public static function getTemporarilyText(Player $player) : ?string
    {
        return self::$texts[$player->getRawUniqueId()] ?? null;
    }

    public static function resetTemporarilyText(Player $player) : void
    {
        self::$texts[$player->getRawUniqueId()] = null;
    }

    public static function resetTemporarilyData(Player $player) : void
    {
        self::$inventories[$player->getRawUniqueId()] = null;
        self::resetTemporarilyText($player);
    }
}