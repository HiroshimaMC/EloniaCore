<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\item\ItemFactory;
use pocketmine\Player;
use pocketmine\utils\Config;
use libs\xenialdan\apibossbar\DiverseBossBar;

class ChallengeManager
{

    /**
     * @var DiverseBossBar
     */
    public static DiverseBossBar $bossbar;
    /**
     * @var DiverseBossBar
     */
    private static DiverseBossBar $nether;
    /**
     * @var DiverseBossBar
     */
    private static DiverseBossBar $mine;

    public function __construct(EloniaCore $core)
    {
        self::$bossbar = (new DiverseBossBar());
        self::$nether = (new DiverseBossBar());
        self::$mine = (new DiverseBossBar());
    }

    // API - CH ILE

    public static function getIslandStatus(Player $player, Island $island): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            if ($island->getChallengeId() <= 60) {
                return "Débloqué";
            } else {
                return "Complété";
            }
        } else {
            if ($island->getChallengeId() <= 60) {
                return "Unlocked";
            } else {
                return "Completed";
            }
        }
    }

    public static function getNetherStatus(Player $player, Island $island): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            if ($island->getChallengeId() <= 60) {
                return "Bloqué";
            } elseif ($island->getChallengeId() > 100) {
                return "Complété";
            }
        } else {
            if ($island->getChallengeId() <= 60) {
                return "Locked";
            } elseif ($island->getChallengeId() > 100) {
                return "Completed";
            }
        }
        return "??";
    }

    public static function getMineStatus(Player $player, Island $island): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            if ($island->getChallengeId() <= 100) {
                return "Bloqué";
            } elseif ($island->getChallengeId() > 100) {
                return "Débloqué";
            }
        } else {
            if ($island->getChallengeId() <= 100) {
                return "Locked";
            }  elseif ($island->getChallengeId() > 100) {
                return "Unlocked";
            }
        }
        return "??";
    }

    public static function getStarterChallenge(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function getAdventurerChallenge(): array
    {
        return [21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40 ];
    }

    public static function getKnightChallenge(): array
    {
        return [41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60];
    }

    public static function getVikingChallenge(): array
    {
        return [61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80];
    }

    public static function getExpertChallenge(): array
    {
        return [81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 91, 92,93, 94, 95, 96, 97, 98, 99, 100];
    }

    public static function getWarriorChallenge(): array
    {
        return [101 ,102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114 ,115 ,116 ,117 ,118 ,119 ,120];
    }

    public static function getKingChallenge(): array
    {
        return [121, 122, 123, 124, 125, 126, 127, 128, 129, 130, 131, 132, 133, 134, 135, 136, 137, 138, 139, 140];
    }

    public static function getLordChallenge(): array
    {
        return [141, 142, 143, 144, 145, 146, 147, 148, 149, 150, 151, 152, 153, 154, 155, 156, 157, 158, 159, 160];
    }

    public static function getWizardChallenge(): array
    {
        return [ 161, 162, 163, 164, 165, 166, 167, 168, 169, 170, 171, 172, 173, 174, 175, 176, 177, 178, 179, 180];
    }

    public static function getLegendChallenge(): array
    {
        return [181, 182, 183, 184, 185, 186, 187, 188, 189, 190, 191, 192, 193, 194, 195, 196, 197, 198, 199, 200];
    }

    public static function getBlockChallengeIsland(int $ch): string
    {
        $data = self::getDataChallengeIsland($ch);
        $block = $data->get("block");
        $block = explode(":",$block);
        return ItemFactory::get($block[0], $block[1])->getName();
    }

    public static function getChallengeIsland(Island $island, int $challenge): string
    {
        if ($island->getChallengeId() === $challenge) {
            $progress = $island->getChallengeProgression();
        } elseif ($island->getChallengeId() > $challenge) {
            $progress = self::getCountChallengeIsland($challenge);
        }else{
            $progress = "0";
        }
        $maxProgress = self::getCountChallengeIsland($challenge);
        return $progress . "/" . $maxProgress;
    }

    public static function TranslateEventIsland(Player $player, int $ch): string
    {
        $event = self::getEventChallengeIsland($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            if ($event == "place") return "Placer";
            elseif ($event == "break") return "Casser";
            elseif ($event == "craft") return "Fabriquer";
            else return "Cuire";
        }else{
            if ($event== "place") return "Place";
            elseif ($event == "break") return "Break";
            elseif ($event == "craft") return "Craft";
            else return "Smelt";
        }
    }

    public static function TranslateRewardIsland(int $ch): string
    {
        $data = self::getDataChallengeIsland($ch);
        $money = $data->get("reward-money");
        $item = $data->get("reward-item");
        $rank = $data->get("reward-rank");
            if ($money != null){
                $money = "\n  - $money \n";
            }
            if ($item != null){
                $item = explode(":", $item);
                $item = ItemFactory::get($item[0], $item[1], $item[2]);
                $name = $item->getName();
                $number = $item->getCount();
                $item = "  - $number x $name\n";
            }
            if ($rank != null){
                $rank = "  - Rank $rank";
            }

            return $money."".$item."".$rank;
    }

    public static function getDataChallengeIsland(int $ch): Config
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder();
        return new Config($DataFolder."SkyBlock/data/challenges/island/ch-$ch.json", Config::JSON);
    }

    public static function getEventChallengeIsland(int $ch): string
    {
        $data = self::getDataChallengeIsland($ch);
        return (string)$data->get("event");
    }

    public static function getCountChallengeIsland(int $ch): int
    {
        $data = self::getDataChallengeIsland($ch);
        return (int)$data->get("count");
    }

    public static function sendBossBarIsland(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        if ($elonien->hasIsland()){
            $ch = $elonien->getIsland()->getChallengeId();
            if ($elonien->getIsland()->getChallengeProgression() === 0){
                $pourcent = 1;
            }else{
                $pourcent = ($elonien->getIsland()->getChallengeProgression()/self::getCountChallengeIsland($ch))*100;
            }
            $event = ChallengeManager::TranslateEventIsland($player, $ch);
            $number = ChallengeManager::getCountChallengeIsland($ch);
            $block = ChallengeManager::getBlockChallengeIsland($ch);
            $count = $elonien->getIsland()->getChallengeProgression();
            $subtitle = "§g$event §f{$number}x §g$block";
            self::$bossbar->setTitleFor([$player],"§gElonia §f- §gChallenge n°$ch §f- §g{$count}§f/§g$number")->setPercentageFor([$player], $pourcent/100)->setSubTitleFor([$player], $subtitle)->addPlayer($player);
        }
    }

    public static function removeBossBarIsland(Player $player): void
    {
        self::$bossbar->removePlayer($player);
        self::$bossbar->hideFrom([$player]);
    }

    public static function sendRewardIsland(Player $player, Island $island, int $ch): void
    {
        $data = self::getDataChallengeIsland($ch);
        $money = $data->get("reward-money");
        $item = $data->get("reward-item");
        $rank = $data->get("reward-rank");
        if ($money != null){
            Economy::addMoneyMember($player->getName(), (int)$money);
        }
        if ($item != null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $player->getInventory()->addItem($item);
        }
        if ($rank != null){
            RanksManager::giveRank($island, $rank);
        }
        if ($ch != 200){
            $island->addChallengeId();
            $newch = $island->getChallengeId();
            $island->setChallengeProgression(0);
        }else{
            $island->sendMessage("§cIslandChat >>§f Félicitation ! Vous avez réalisez les 200 challenges disponible !");
        }
    }

    // API - CH NETHER

    public static function getChallengeNether(Island $island, int $challenge): string
    {
        if ($island->getChNether() === $challenge) {
            $progress = $island->getChNether();
        } elseif ($island->getChNether() > $challenge) {
            $progress = self::getCountChallengeNether($challenge);
        }else{
            $progress = "0";
        }
        $maxProgress = self::getCountChallengeNether($challenge);
        return $progress . "/" . $maxProgress;
    }

    public static function TranslateEventNether(Player $player, int $ch): string
    {
        $event = self::getEventChallengeNether($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            if ($event == "place") return "Placer";
            elseif ($event == "break") return "Casser";
            elseif ($event == "craft") return "Fabriquer";
            else return "Cuire";
        }else{
            if ($event== "place") return "Place";
            elseif ($event == "break") return "Break";
            elseif ($event == "craft") return "Craft";
            else return "Smelt";
        }
    }

    public static function TranslateRewardNether(int $ch): string
    {
        $data = self::getDataChallengeNether($ch);
        $money = $data->get("reward-money");
        $item = $data->get("reward-item");
        $rank = $data->get("reward-rank");
        if ($money != null){
            $money = "\n  - $money \n";
        }
        if ($item != null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $name = $item->getName();
            $number = $item->getCount();
            $item = "  - $number x $name\n";
        }
        if ($rank != null){
            $rank = "  - Rank $rank";
        }

        return $money."".$item."".$rank;
    }

    public static function getDataChallengeNether(int $ch): Config
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder();
        return new Config($DataFolder."SkyBlock/data/challenges/nether/ch-$ch.json", Config::JSON);
    }

    public static function getEventChallengeNether(int $ch): string
    {
        $data = self::getDataChallengeNether($ch);
        return (string)$data->get("event");
    }

    public static function getCountChallengeNether(int $ch): int
    {
        $data = self::getDataChallengeNether($ch);
        return (int)$data->get("count");
    }

    public static function sendBossBarNether(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        if ($elonien->hasIsland()){
            $ch = $elonien->getIsland()->getChNether();
            if ($elonien->getIsland()->getChNether() === 0){
                $pourcent = 1;
            }else{
                $pourcent = ($elonien->getIsland()->getChNether()/self::getCountChallengeNether($ch))*100;
            }
            $event = ChallengeManager::TranslateEventNether($player, $ch);
            $number = ChallengeManager::getCountChallengeNether($ch);
            $block = ChallengeManager::getBlockChallengeNether($ch);
            ($ch);
            $count = $elonien->getIsland()->getChNether();
            $subtitle = "§g$event §f{$number}x §g$block";
            self::$nether->setTitleFor([$player],"§gElonia §f- §gChallenge n°$ch §f- §g{$count}§f/§g$number")->setPercentageFor([$player], $pourcent/100)->setSubTitleFor([$player], $subtitle)->addPlayer($player);
        }
    }

    public static function removeBossBarNether(Player $player): void
    {
        self::$nether->removePlayer($player);
        self::$nether->hideFrom([$player]);
    }

    public static function sendRewardNether(Player $player, Island $island, int $ch): void
    {
        $data = self::getDataChallengeNether($ch);
        $money = $data->get("reward-money");
        $item = $data->get("reward-item");
        $rank = $data->get("reward-rank");
        if ($money != null){
            Economy::addMoneyMember($player->getName(), (int)$money);
        }
        if ($item != null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $player->getInventory()->addItem($item);
        }
        if ($rank != null){
            RanksManager::giveRank($island, $rank);
        }
        if ($ch != 200){
            $island->setChNether($ch+1);
            $island->setNetherData(0);
        }else{
            $island->sendMessage("§cIslandChat >>§f Félicitation ! Vous avez réalisez les 200 challenges disponible !");
        }
    }

    public static function getBlockChallengeNether(int $ch): string
    {
        $data = self::getDataChallengeNether($ch);
        $block = $data->get("block");
        $block = explode(":",$block);
        return ItemFactory::get($block[0], $block[1])->getName();
    }

    public static function getNetherCh(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60];
    }

    // API - CH MINE

    public static function getChallengeMine(Island $island, int $challenge): string
    {
        if ($island->getChMine() === $challenge) {
            $progress = $island->getChMine();
        } elseif ($island->getChMine() > $challenge) {
            $progress = self::getCountChallengeNether($challenge);
        }else{
            $progress = "0";
        }
        $maxProgress = self::getCountChallengeNether($challenge);
        return $progress . "/" . $maxProgress;
    }

    public static function TranslateEventMine(Player $player, int $ch): string
    {
        $event = self::getEventChallengeMine($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            if ($event == "place") return "Placer";
            elseif ($event == "break") return "Casser";
            elseif ($event == "craft") return "Fabriquer";
            elseif ($event == "kill") return "Tuer";
            else return "Cuire";
        }else{
            if ($event== "place") return "Place";
            elseif ($event == "break") return "Break";
            elseif ($event == "craft") return "Craft";
            elseif ($event == "kill") return "Tuer";
            else return "Smelt";
        }
    }

    public static function TranslateRewardMine(int $ch): string
    {
        $data = self::getDataChallengeMine($ch);
        $money = $data->get("reward-money");
        $item = $data->get("reward-item");
        $rank = $data->get("reward-rank");
        if ($money != null){
            $money = "\n  - $money \n";
        }
        if ($item != null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $name = $item->getName();
            $number = $item->getCount();
            $item = "  - $number x $name\n";
        }
        if ($rank != null){
            $rank = "  - Rank $rank";
        }

        return $money."".$item."".$rank;
    }

    public static function getDataChallengeMine(int $ch): Config
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder();
        return new Config($DataFolder."SkyBlock/data/challenges/mine/ch-$ch.json", Config::JSON);
    }

    public static function getEventChallengeMine(int $ch): string
    {
        $data = self::getDataChallengeMine($ch);
        return (string)$data->get("event");
    }

    public static function getCountChallengeMine(int $ch): int
    {
        $data = self::getDataChallengeMine($ch);
        return (int)$data->get("count");
    }

    public static function sendBossBarMine(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        if ($elonien->hasIsland()){
            $ch = $elonien->getIsland()->getChMine();
            if ($elonien->getIsland()->getChMine() === 0){
                $pourcent = 1;
            }else{
                $pourcent = ($elonien->getIsland()->getChMine()/self::getCountChallengeMine($ch))*100;
            }
            $event = ChallengeManager::TranslateEventMine($player, $ch);
            $number = ChallengeManager::getCountChallengeMine($ch);
            $block = ChallengeManager::getCountChallengeMine($ch);
            ($ch);
            $count = $elonien->getIsland()->getChNether();
            $subtitle = "§g$event §f{$number}x §g$block";
            self::$mine->setTitleFor([$player],"§gElonia §f- §gChallenge n°$ch §f- §g{$count}§f/§g$number")->setPercentageFor([$player], $pourcent/100)->setSubTitleFor([$player], $subtitle)->addPlayer($player);
        }
    }

    public static function removeBossBarMine(Player $player): void
    {
        self::$mine->removePlayer($player);
        self::$mine->hideFrom([$player]);
    }

    public static function sendRewardMine(Player $player, Island $island, int $ch): void
    {
        $data = self::getDataChallengeMine($ch);
        $money = $data->get("reward-money");
        $item = $data->get("reward-item");
        $rank = $data->get("reward-rank");
        if ($money != null){
            Economy::addMoneyMember($player->getName(), (int)$money);
        }
        if ($item != null){
            $item = explode(":", $item);
            $item = ItemFactory::get($item[0], $item[1], $item[2]);
            $player->getInventory()->addItem($item);
        }
        if ($rank != null){
            RanksManager::giveRank($island, $rank);
        }
        if ($ch != 200){
            $island->setChMine($ch+1);
            $island->setMineData(0);
        }else{
            $island->sendMessage("§cIslandChat >>§f Félicitation ! Vous avez réalisez les 200 challenges disponible !");
        }
    }

    public static function getBlockChallengeMine(int $ch): string
    {
        $data = self::getDataChallengeMine($ch);
        $block = $data->get("block");
        $block = explode(":",$block);
        return ItemFactory::get($block[0], $block[1])->getName();
    }

    public static function MineFer(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function MineOr(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function MineLapis(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function MineRedstone(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function MineDiamond(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function MineEmerald(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }

    public static function MineMercure(): array
    {
        return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    }
}