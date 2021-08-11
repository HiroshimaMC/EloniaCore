<?php


namespace EloniaCore\EloniaChallenge\utils;


use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\item\ItemFactory;
use pocketmine\Player;

class IslandAPI
{
    private array $starter;
    private array $adventurer;
    private array $knight;
    private array $viking;
    private array $expert;
    private array $warrior;
    private array $wizard;
    private array $lord;
    private array $legend;
    private array $no;
    /**
     * @var string[]
     */
    private array $rank;

    public function __construct()
    {
        $this->rank = ["...", "Starter", "Adventurer", "Knight", "Viking", "Expert", "Warrior", "King", "Lord", "Wizard", "Legend"];
        $this->initData();
        $this->initRank();
    }

    private function initData(): void
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder()."Challenge/Island/";
        @mkdir($DataFolder."no");
        @mkdir($DataFolder."starter");
        @mkdir($DataFolder."adventurer");
        @mkdir($DataFolder."knight");
        @mkdir($DataFolder."viking");
        @mkdir($DataFolder."expert");
        @mkdir($DataFolder."warrior");
        @mkdir($DataFolder."king");
        @mkdir($DataFolder."lord");
        @mkdir($DataFolder."wizard");
        @mkdir($DataFolder."legend");
    }

    private function initRank(): void
    {
        $challengeList = [];
        for ($ch = 1; $ch <= 40; $ch++){
            $challengeList[] = $ch;
        }
        $this->no = $challengeList;
        $this->starter = $challengeList;
        $this->adventurer = $challengeList;
        $this->knight = $challengeList;
        $this->viking = $challengeList;
        $this->expert = $challengeList;
        $this->warrior = $challengeList;
        $this->lord = $challengeList;
        $this->wizard = $challengeList;
        $this->legend = $challengeList;
    }

    /**
     * @return array
     */
    public function getStarter(): array
    {
        return $this->starter;
    }

    /**
     * @return array
     */
    public function getNo(): array
    {
        return $this->no;
    }

    /**
     * @return array
     */
    public function getAdventurer(): array
    {
        return $this->adventurer;
    }

    /**
     * @return array
     */
    public function getExpert(): array
    {
        return $this->expert;
    }

    /**
     * @return array
     */
    public function getKnight(): array
    {
        return $this->knight;
    }

    /**
     * @return array
     */
    public function getLegend(): array
    {
        return $this->legend;
    }

    /**
     * @return array
     */
    public function getLord(): array
    {
        return $this->lord;
    }

    /**
     * @return array
     */
    public function getViking(): array
    {
        return $this->viking;
    }

    /**
     * @return array
     */
    public function getWarrior(): array
    {
        return $this->warrior;
    }

    /**
     * @return array
     */
    public function getWizard(): array
    {
        return $this->wizard;
    }

    /**
     * @return string[]
     */
    public function getRank(): array
    {
        return $this->rank;
    }


    public function getDataChallenge(string $challenge): array
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder()."Challenge/Island/";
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

    public function getEntityName(string $challenge): string
    {
        $id = $this->getDataChallenge($challenge)["block"];
        return $this->entityName($id);
    }

    public function getIdTarget(string $challenge): string
    {
        return $this->getDataChallenge($challenge)["block"];
    }

    public function getStatus(Player $player, Island $island): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            if ($island->getIslandChallenge() <= 40) return "Débloqué"; else return "Complété";
        } else {
            if ($island->getIslandChallenge() <= 40) return "Unlocked"; else return "Completed";
        }
    }

    public function getChallengeProgress(Island $island, string $challenge): string
    {
        if ($island->getIslandChallenge() === explode("-", $challenge)[1]) {
            $progress = $island->getIslandChallengeProgression();
        } elseif ($island->getIslandChallenge() > explode("-", $challenge)[1]) {
            return "Complété";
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
        $rank = $data["rank-reward"] ?? null;
        if ($money !== null) Economy::addMoneyMember($player->getName(), $money);
        if ($rank != null){
            RanksManager::giveRank($island, $rank);
        }
        if (explode("-", $challenge)[1] !== 400){
            $island->setIslandChallenge(explode("-", $challenge)[1] + 1);
            $island->setIslandChallengeProgression(0);
            $island->save();
        }else{
            $island->sendMessage("§cIslandChat >> §fFélicitation ! Vous avez réalisé les 400 challenges disponible dans la category île ");
        }
		Challenge::updateBossBar($player);
    }


    private function entityName(?int $getSpawner): string
    {
        $egg = [11 => "Vache", 12 => "Cochon", 13 => "Mouton", 33 => "Crepper", 38 => "Enderman", 35 => "Araignée", 43 => "Blaze", 32 => "Zombie", 34 => "Squelette", 36 => "Pigmen"];
        return $egg[$getSpawner] ?? "Inconnu";
    }
}