<?php


namespace EloniaCore\EloniaModded\Utils;


use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Tiles\ChestTile;
use EloniaCore\EloniaModded\Tiles\TotemTile;
use pocketmine\Player;

class FarmManager
{
    private Modded $modded;
    private \SQLite3 $FertileDB;

    public function __construct(Modded $modded)
    {
        $this->modded = $modded;
        $this->FertileDB = new \SQLite3($modded->getCore()->getDataFolder()."Modded/data/FertileDB.db");
        $this->FertileDB->exec("CREATE TABLE IF NOT EXISTS fertile(x INT, y INT, z INT, level TEXT, amount INT);");
    }

    public function PlaceFertileBlock(int $x, int $y, int $z, string $level, int $amount= null): void
    {
        if (is_null($amount)) $amount = 0;
        $block = $this->FertileDB->prepare("INSERT INTO fertile (amount, x, y, z, level) VALUES (:amount, :x, :y, :z, :level)");
        $block->bindValue(":amount", $amount);
        $block->bindValue(":x", $x);
        $block->bindValue(":y", $y);
        $block->bindValue(":z", $z);
        $block->bindValue(":level", $level);
        $result = $block->execute();
    }

    public function getFertileBlockAmountAt(int $x, int $y, int $z, string $level): int
    {
        $result = $this->FertileDB->query("SELECT amount FROM fertile WHERE x = '$x' AND y = '$y' AND z = '$z' AND level = '$level';");
        $result = $result->fetchArray(SQLITE3_ASSOC);
        var_dump($result);
        if (empty($result)) return 0;
        return (int)$result["amount"];
    }

    public function breakFertileBlockAt(int $x, int $y, int $z, string $level): void
    {
        $action = $this->FertileDB->prepare("DELETE FROM fertile WHERE x = '$x' AND y = '$y' AND z = '$z' AND level = '$level';");
        $action->execute();
    }

    public function addAmountToFertileBlock(int $x, int $z, int $y, string $level): void
    {
        $amount = 1 + $this->getFertileBlockAmountAt($x, $y, $z, $level);
        $action = $this->FertileDB->prepare("UPDATE fertile SET amount = '$amount' WHERE x = '$x' AND y = '$y' AND z = '$z' AND level = '$level';");
        $action->execute();
    }

    public function getUpgrade(ChestTile $tile): array
    {
        switch ($tile->getUpgrade()) {
            case 1:
                return ["limit" => 7, "price" => 50000, "recolt" => "patates"];
            case 2:
                return ["limit" => 15, "price" => 250000, "recolt" => "carottes"];
            case 3:
                return ["limit" => 25, "price" => 500000, "recolt" => "betteraves"];
            default:
                return ["limit" => 25, "price" => 0, "recolt" => "..."];
        }
    }

    public function upgrade(Player $player, ChestTile $tile): void
    {
        $upgrade = $this->getUpgrade($tile);
        if (Economy::getMoneyMember($player) >= $upgrade["price"] && $tile->getUpgrade() < 4){
            Economy::remMoneyMember($player->getName(), $upgrade["price"]);
            $tile->addUpgrade();
            $player->sendMessage("[§gE§f] Votre coffre de fermier a été amélioré !");
        }else{
            $player->sendMessage("[§gE§f] Vous n'avez pas les fonds nécessaire.");
        }
    }

    public function upgradeTotem(Player $player, TotemTile $tile)
    {
        $upgrade = $this->getUpgradeTotem($tile);
        if (Economy::getMoneyMember($player) >= $upgrade["price"] && $tile->getUpgrade() < 4){
            Economy::remMoneyMember($player->getName(), $upgrade["price"]);
            $tile->addUpgrade();
            $player->sendMessage("[§gE§f] Votre totem a été amélioré !");
        }else{
            $player->sendMessage("[§gE§f] Vous n'avez pas les fonds nécessaire.");
        }
    }

    public function getUpgradeTotem(TotemTile $tile): array
    {
        switch ($tile->getUpgrade()) {
            case 1:
                return ["limit" => 7, "price" => 250000, "recolt" => "patates."];
            case 2:
                return ["limit" => 15, "price" => 450000, "recolt" => "carottes."];
            case 3:
                return ["limit" => 25, "price" => 1000000, "recolt" => "betteraves"];
            default:
                return ["limit" => 25, "price" => 0, "recolt" => "..."];
        }
    }


}