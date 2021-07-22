<?php


namespace EloniaCore\EloniaChallenge\utils;


use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\item\ItemFactory;
use pocketmine\Player;

class MineAPI
{
    private array $coal;
    private array $lapis;
    private array $diam;
    private array $mercure;
    /**
     * @var string[]
     */
    private array $mine;

    public function __construct()
    {
        $this->mine = ["coal" => "Charbon/Fer/Or", "lapis" => "Lapis/Redstone", "diamond" => "Diamant/Emeraude", "mercure" => "Mercure"];
        $this->initData();
        $this->initRank();
    }

    private function initData(): void
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder()."Challenge/Mine/";
        @mkdir($DataFolder."no");
        @mkdir($DataFolder."coal");
        @mkdir($DataFolder."lapis");
        @mkdir($DataFolder."diamond");
        @mkdir($DataFolder."mercure");
    }

    private function initRank(): void
    {
        $challengeList = [];
        for ($ch = 1; $ch <= 30; $ch++){
            $challengeList[] = $ch;
        }
        $this->coal = $challengeList;
        $this->lapis = $challengeList;
        $this->diam = $challengeList;
        $this->mercure = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    /**
     * @return array
     */
    public function getCoal(): array
    {
        return $this->coal;
    }

    public function getMine(): array
    {
        return $this->mine;
    }

    /**
     * @return array
     */
    public function getDiam(): array
    {
        return $this->diam;
    }

    /**
     * @return array
     */
    public function getLapis(): array
    {
        return $this->lapis;
    }

    /**
     * @return array
     */
    public function getMercure(): array
    {
        return $this->mercure;
    }

    public function getDataChallenge(string $challenge): array
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder()."Challenge/Mine/";
        $ch = explode("-", $challenge);
        return json_decode(file_get_contents($DataFolder."$ch[0]/ch-$ch[1].json"), true);
    }

    public function getEventChallenge(string $challenge): string
    {
        $data = $this->getDataChallenge($challenge);
        if (!isset($data["event"])) return "unknown";
        return $data["event"];
    }

    public function getCountChallenge(string $challenge): int
    {
        $data = $this->getDataChallenge($challenge);
        if (!isset($data["count"])) return 9999;
        return $data["count"];
    }

    public function getBlockChallenge(string $challenge): string
    {
        $block = explode(":", $this->getDataChallenge($challenge)["block"]);
        return ItemFactory::get($block[0], $block[1])->getName();
    }

    public function getIdTarget(string $challenge): string
    {
        return $this->getDataChallenge($challenge)["block"];
    }

    public function getEntityName(string $challenge): string
    {
        $id = $this->getDataChallenge($challenge)["block"];
        return $this->entityName($id);
    }

    public static function getStatus(Player $player, Island $island): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            if ($island->getMineChallenge() <= 40) return "Débloqué"; else return "Complété";
        } else {
            if ($island->getMineChallenge() <= 40) return "Unlocked"; else return "Completed";
        }
    }

    public function getChallengeProgress(Island $island, string $challenge): string
    {
        if ($island->getMineChallenge() === explode("-", $challenge)[1]) {
            $progress = $island->getMineChallengeProgression();
        } elseif ($island->getMineChallenge() > explode("-", $challenge)[1]) {
            $progress = $island->getMineChallengeProgression();
        }else{
            $progress = "0";
        }
        $maxProgress = $this->getCountChallenge($challenge);
        return $progress . "/" . $maxProgress;
    }

    public function translateEvent(Player $player, string $ch): string
    {
        $event = $this->getEventChallenge($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            if ($event == "place") return "Placer";
            elseif ($event == "break") return "Casser";
            elseif ($event == "craft") return "Fabriquer";
            elseif ($event == "eat") return "Manger";
            elseif ($event == "kill") return "Tuer";
            else return "Cuire";
        }else{
            if ($event== "place") return "Place";
            elseif ($event == "break") return "Break";
            elseif ($event == "craft") return "Craft";
            elseif ($event == "eat") return "Eat";
            elseif ($event == "kill") return "Kill";
            else return "Smelt";
        }
    }

    public function translateReward(string $challenge): string
    {
        $data = $this->getDataChallenge($challenge);
        $money = $data["reward-money"] ?? null;
        $item = $data["reward_item"] ?? null;
        $rank = $data["rank-reward"] ?? null;
        if ($money !== null) $money = "\n  - $money ";
        if ($item !== null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $name = $item->getName();
            $number = $item->getCount();
            $item = "\n  - $number x $name";
        }
        if ($rank != null) $rank = "\n  - Rank $rank";

        return $money."".$item."".$rank;
    }

    public function sendReward(Player $player, Island $island, string $challenge): void
    {
        $data = $this->getDataChallenge($challenge);
        $money = $data["reward-money"] ?? null;
        $item = $data["reward-item"] ?? null;
        $rank = $data["rank-reward"] ?? null;
        if ($money !== null) Economy::addMoneyMember($player->getName(), $money);
        if ($item != null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $player->getInventory()->addItem($item);
        }
        if ($rank != null){
            switch (explode("-", $challenge)[0]){
                case "coal":
                    $island->setMineChallenge("lapis-0");
                    break;
                case "lapis":
                    $island->setMineChallenge("diamond-0");
                    break;
                case "diamond":
                    $island->setMineChallenge("mercure-0");
                    break;
            }
        }
        if (explode("-", $challenge)[1] !== 110){
            $island->addMineChallenge(1);
            $island->setMineChallengeProgression(0);
        }else{
            $island->sendMessage("§cIslandChat >> §fFélicitation ! Vous avez réalisé les 110 challenges disponible dans la category Mine ");
        }
		Challenge::updateBossBar($player);
    }

    public function getRankByName(string $data): array
    {
        switch ($data){
            case "coal":
                return $this->coal;
            case "lapis":
                return $this->lapis;
            case "diamond":
                return $this->diam;
            case "mercure":
                return $this->mercure;
        }
        return ["Meskine sa existe pas"];
    }

    private function entityName(?int $getSpawner): string
    {
        $egg = [11 => "Vache", 12 => "Cochon", 13 => "Mouton", 33 => "Crepper", 38 => "Enderman", 35 => "Araignée", 43 => "Blaze", 32 => "Zombie", 34 => "Squelette", 36 => "Pigmen"];
        return $egg[$getSpawner] ?? "Inconnu";
    }
}