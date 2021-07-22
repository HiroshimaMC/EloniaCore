<?php


namespace EloniaCore\EloniaChallenge\utils;


use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use pocketmine\item\ItemFactory;
use pocketmine\Player;

class NetherAPI
{
    private array $challenge;

    public function __construct()
    {
        $this->challenge = [];
        for ($ch = 1; $ch <= 40; $ch++){
            $this->challenge[] = $ch;
        }
    }

    /**
     * @return array
     */
    public function getChallenge(): array
    {
        return $this->challenge;
    }

    public function getDataChallenge(string $challenge): array
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder() . "Challenge/Nether/";
        return json_decode(file_get_contents($DataFolder . "ch-$challenge.json"), true);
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
            if ($island->getNetherChallenge() <= 50) return "Débloqué"; else return "Complété";
        } else {
            if ($island->getNetherChallenge() <= 50) return "Unlocked"; else return "Completed";
        }
    }

    public function getChallengeProgress(Island $island, int $challenge): string
    {
        if ($island->getNetherChallenge() === $challenge) {
            $progress = $island->getNetherChallengeProgression();
        } elseif ($island->getNetherChallenge() > $challenge) {
            $progress = $island->getNetherChallengeProgression();
        } else {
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
        if ($item !== null) {
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $name = $item->getName();
            $number = $item->getCount();
            $item = "\n  - $number x $name";
        }
        if ($rank != null) $rank = "\n  - Rank $rank";

        return $money . "" . $item . "" . $rank;
    }

    public function sendReward(Player $player, Island $island, int $challenge): void
    {
        $data = $this->getDataChallenge($challenge);
        $money = $data["reward-money"] ?? null;
        $item = $data["reward-item"] ?? null;
        if ($money !== null) Economy::addMoneyMember($player->getName(), $money);
        if ($item != null) {
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $player->getInventory()->addItem($item);
        }
        if ($challenge !== 50) {
            $island->setNetherChallenge($island->getNetherChallenge()+1);
            $island->setNetherChallenge(0);
        } else {
            $island->sendMessage("§cIslandChat >> §fFélicitation ! Vous avez réalisé les 50 challenges disponible dans la category Nether ");
        }
		Challenge::updateBossBar($player);
    }

    private function entityName(?int $getSpawner): string
    {
        $egg = [11 => "Vache", 12 => "Cochon", 13 => "Mouton", 33 => "Crepper", 38 => "Enderman", 35 => "Araignée", 43 => "Blaze", 32 => "Zombie", 34 => "Squelette", 36 => "Pigmen"];
        return $egg[$getSpawner] ?? "Inconnu";
    }
}