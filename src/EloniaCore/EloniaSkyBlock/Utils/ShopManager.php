<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaEconomy\Economy;
use pocketmine\item\Item;
use pocketmine\Player;

class ShopManager
{
    private static array $category = ["Block", "Farm", "Minerais", "Loot"];

    public static array $block = [];
    public static array $farm = [];
    public static array $minerais = [];
    public static array $loot = [];
    public static array $players = [];
    public static array $id = [];


    public static function getCategory(): array
    {
        return self::$category;
    }

    public static function getCategoryByName(string $name): array
    {
        switch ($name){
            case "block":
                return self::getBlock();
            case "minerais":
                return self::getMinerais();
            case "loot":
                return self::getLoot();
            case "farm":
                return self::getFarm();
        }
        return self::getBlock(); // default
    }

    /**
     * @return array
     */
    public static function getMinerais(): array
    {
        return self::$minerais;
    }

    /**
     * @return array
     */
    public static function getLoot(): array
    {
        return self::$loot;
    }

    /**
     * @return array
     */
    public static function getFarm(): array
    {
        return self::$farm;
    }

    /**
     * @return array
     */
    public static function getBlock(): array
    {
        return self::$block;
    }

    public static function decodeItem(string $value): array
    {
        $explode = explode(":", $value);
        if (isset($explode[4])) $name = $explode[4]; else $name = Item::get($explode[0], $explode[1])->getName();
        return ["id" => $explode[0], "meta" => $explode[1], "buy" => $explode[2], "sell" => $explode[3], "name" => $name, "unlock" => $explode[5]];
    }

    public static function getAvancedFor(Player $player, int $id, int $meta)
    {
        return self::$players[$player->getName()][$id.":".$meta] ?? 0;
    }

    public static function transaction(Player $player, array $item, bool $transaction, int $amount): void
    {
        $inventory = $player->getInventory();
        if ($transaction) { // Vente
            $count = 0;
            foreach ($inventory->getContents() as $content) {
                if ($content->getId() === $item["id"] && $content->getDamage() === $item["meta"]) $count++;
            }
            if ($count >= $amount) {
                $inventory->removeItem(Item::get($item["id"], $item["meta"], $amount));
                Economy::addMoneyMember($player->getName(), $amount * $item["sell"]);
                $number = $amount * $item["sell"];
                $player->sendMessage("[§gE§f] Vous avez vendu §fx$amount {$item["name"]} pour {$number}.");
            } else $player->sendMessage("§f[§gE§f] Vous n'avez pas la quantité nécessaire."); // pas assez d'item
            return;
        } else { // achat
            $number = $amount * $item["buy"];
            if (Economy::getMoneyMember($player) >= $number){
                $inventory->addItem(Item::get($item["id"], $item["meta"], $amount));
                Economy::remMoneyMember($player->getName(), $number);
                $player->sendMessage("[§gE§f] Vous avez acheter §fx$amount {$item["name"]} pour {$number}.");
            }else $player->sendMessage("§f[§gE§f] Vous n'avez pas l'argent nécessaire.");
        }
    }

}