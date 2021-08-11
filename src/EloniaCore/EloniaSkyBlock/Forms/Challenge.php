<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Utils\ChallengeManager;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;

class Challenge
{

    public static function Challenge(Player $player, Island $island): void
    {
        $status = \EloniaCore\EloniaChallenge\Challenge::getIslandAPI()->getStatus($player, $island);
        $nstatus = \EloniaCore\EloniaChallenge\Challenge::getNetherAPI()->getStatus($player, $island);
        $mstatus = \EloniaCore\EloniaChallenge\Challenge::getMineAPI()->getStatus($player, $island);
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            switch($data){
                case 0:
                    self::IslandChallenge($player, $island);
                    break;
                case 1:
                    self::NetherChallenge($player, $island);
                    break;
                case 2:
                    self::MineChallenge($player, $island);
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            $form->addButton("§8Ile - Challenges\n§g[$status]");
            $form->addButton("§8Nether - Challenges\n§g[$nstatus]");
            $form->addButton("§8Mine - Challenges\n§g[$mstatus]");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            $form->addButton("§8Island - Challenges\n§g[$status]");
            $form->addButton("§8Nether - Challenges\n§g[$nstatus]");
            $form->addButton("§8Mine - Challenges\n§g[$mstatus]");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

  /*  private static function IslandChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            switch ($data){
                case 0:
                    self::StarterChallenge($player, $island);
                    break;
                case 1:
                    self::AdventurerChallenge($player, $island);
                    break;
                case 2:
                    self::KnightChallenge($player, $island);
                    break;
                case 3:
                    self::VikingChallenge($player, $island);
                    break;
                case 4:
                    self::ExpertChallenge($player, $island);
                    break;
                case 5:
                    self::WarriorChallenge($player, $island);
                    break;
                case 6:
                    self::KingChallenge($player, $island);
                    break;
                case 7:
                    self::LordChallenge($player, $island);
                    break;
                case 8:
                    self::WizardChallenge($player, $island);
                    break;
                case 9:
                    self::LegendChallenge($player, $island);
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            $form->addButton("Rank Starter");
            $form->addButton("Rank Adventurer");
            $form->addButton("Rank Knight");
            $form->addButton("Rank Viking");
            $form->addButton("Rank Expert");
            $form->addButton("Rank Warrior");
            $form->addButton("Rank King");
            $form->addButton("Rank Lord");
            $form->addButton("Rank Wizard");
            $form->addButton("Rank Legend");
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            $form->addButton("Rank Starter");
            $form->addButton("Rank Adventurer");
            $form->addButton("Rank Knight");
            $form->addButton("Rank Viking");
            $form->addButton("Rank Expert");
            $form->addButton("Rank Warrior");
            $form->addButton("Rank King");
            $form->addButton("Rank Lord");
            $form->addButton("Rank Wizard");
            $form->addButton("Rank Legend");
        }
        $form->sendToPlayer($player);
    }*/

    public static function IslandChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function (Player $player, $data = null) use ($island) {
            if (is_null($data)) return;
            self::IslandRank($player, $island, $data);
        });
        $form->setTitle("Elonia - Challenges - Skyblock");
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) === "fr") {
            foreach (\EloniaCore\EloniaChallenge\Challenge::getIslandAPI()->getRank() as $rank) {
                if ($rank !== "..."){
                    $form->addButton("Rang $rank", -1, "", strtolower($rank));
                }else{
                    $form->addButton("Aucun rang", -1, "", "no");
                }
            }
        } else {
            foreach (\EloniaCore\EloniaChallenge\Challenge::getIslandAPI()->getRank() as $rank) {
                if ($rank !== "...") {
                    $form->addButton("Rank $rank", -1, "", strtolower($rank));
                } else {
                    $form->addButton("No rank", -1, "", "no");
                }
            }
        }
        $form->sendToPlayer($player);
    }

    public static function IslandRank(Player $player, Island $island, string $rank): void
    {
        $manager = \EloniaCore\EloniaChallenge\Challenge::getIslandAPI();
        $form = new SimpleForm(function (Player $player, $data = null)use($island, $manager){
            if (is_null($data)) return;
            self::InfoChallenge($player, $island, $data);
        });
        $form->setTitle("Elonia - Challenges - Skyblock");
        foreach ($manager->getNo() as $value){
            $progress = $manager->getChallengeProgress($island, $rank."-".$value);
            $form->addButton("§8Challenge n°$value\n§g$progress", -1, "", $rank."-".$value);
        }
        $form->sendToPlayer($player);
    }

    private static function InfoChallenge(Player $player, Island $island, $challenge): void
    {
           $island->save();
        if ($island->getIslandChallenge() == explode("-", $challenge)[1]){
            $manager = \EloniaCore\EloniaChallenge\Challenge::getIslandAPI();
            $form = new SimpleForm(function (Player $player, ?int $data) use ($island) {
                if (!isset($data)) return;
            });
            $event = $manager->getEventChallenge($challenge);
            $number = $manager->getCountChallenge($challenge);
            $block = $manager->getBlockChallenge($challenge);
            $progress = $island->getIslandChallengeProgression()."/".$number;
            $delimit = explode("/", $progress);
            $forcent = $delimit[0] * 100 / $delimit[1];
            $reward = $manager->translateReward($challenge);
            $ch = explode("-", $challenge)[1];
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
                $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}/100)\n§gRécompense:§8 $reward");
                $form->addButton("§4Quitter");
            } else {
                $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgress:§8 $progress ({$forcent}%)\n§gReward:§8 $reward");
                $form->addButton("§4Exit");
            }
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Vous n'avez pas encore atteint ce challenge.");
    }

    // CH - RANKS

  /*  private static function ChallengeInfoIsland(Player $player, Island $island, int $ch): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
        });
        $event = ChallengeManager::TranslateEventIsland($player, $ch);
        $number = ChallengeManager::getCountChallengeIsland($ch);
        $block = ChallengeManager::getBlockChallengeIsland($ch);
        $progress = ChallengeManager::getChallengeIsland($island, $ch);
        $delimit = explode("/", $progress);
        $forcent = $delimit[0] * 100/$delimit[1];
        $reward = ChallengeManager::TranslateRewardIsland($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}/100)\n§gRécompense:§8 $reward");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}%)\n§gReward:§8 $reward");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function StarterChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getStarterChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getStarterChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function AdventurerChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 21;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getAdventurerChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getAdventurerChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function KnightChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 41;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getKnightChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getKnightChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function VikingChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 61;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getVikingChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getVikingChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function ExpertChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 81;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getExpertChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getExpertChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function WarriorChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 101;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getWarriorChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getWarriorChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function KingChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 121;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getKingChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getKingChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function LordChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 141;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getLordChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getLordChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function WizardChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 161;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getWizardChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getWizardChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function LegendChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 181;
            self::ChallengeInfoIsland($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getLegendChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getLegendChallenge() as $challenge){
                $progress = ChallengeManager::getChallengeIsland($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    //CH - Nether

    private static function ChallengeInfoNether(Player $player, Island $island, int $ch): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
        });
        $event = ChallengeManager::TranslateEventNether($player, $ch);
        $number = ChallengeManager::getCountChallengeNether($ch);
        $block = ChallengeManager::getBlockChallengeNether($ch);
        $progress = ChallengeManager::getChallengeNether($island, $ch);
        $delimit = explode("/", $progress);
        $forcent = $delimit[0] * 100/$delimit[1];
        $reward = ChallengeManager::TranslateRewardNether($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}/100)\n§gRécompense:§8 $reward");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}%)\n§gReward:§8 $reward");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function NetherChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoNether($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getNetherCh() as $challenge){
                $progress = ChallengeManager::getChallengeNether($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }

        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::getNetherCh() as $challenge){
                $progress = ChallengeManager::getChallengeNether($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    //CH - Mine

    private static function ChallengeInfoMine(Player $player, Island $island, int $ch): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
        });
        $event = ChallengeManager::TranslateEventMine($player, $ch);
        $number = ChallengeManager::getCountChallengeMine($ch);
        $block = ChallengeManager::getBlockChallengeMine($ch);
        $progress = ChallengeManager::getChallengeMine($island, $ch);
        $delimit = explode("/", $progress);
        $forcent = $delimit[0] * 100/$delimit[1];
        $reward = ChallengeManager::TranslateRewardMine($ch);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}/100)\n§gRécompense:§8 $reward");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}%)\n§gReward:§8 $reward");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function MineChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            switch ($data){
                case 0:
                    self::MineFer($player, $island);
                    break;
                case 1:
                    self::MineOr($player, $island);
                    break;
                case 2:
                    self::MineLapis($player, $island);
                    break;
                case 3:
                    self::MineRedstone($player, $island);
                    break;
                case 4:
                    self::MineDiamant($player, $island);
                    break;
                case 5:
                    self::MineEmeraude($player, $island);
                    break;
                case 6:
                    self::MineMercure($player, $island);
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            $form->addButton("Mine Fer/Charbon");
            $form->addButton("Mine Or");
            $form->addButton("Mine Lapis");
            $form->addButton("Mine Redstone");
            $form->addButton("Mine Diamant");
            $form->addButton("Mine Émeraude");
            $form->addButton("Mine Mercure");
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            $form->addButton("Mine Iron/Coal");
            $form->addButton("Mine Gold");
            $form->addButton("Mine Lapis");
            $form->addButton("Mine Redstone");
            $form->addButton("Mine Diamond");
            $form->addButton("Mine Emerald");
            $form->addButton("Mine Mercure");
        }
        $form->sendToPlayer($player);
    }

    private static function MineFer(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineFer() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineFer() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function MineOr(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineOr() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineOr() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function MineLapis(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineLapis() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineLapis() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function MineDiamant(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineDiamond() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineDiamond() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function MineRedstone(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineRedstone() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineRedstone() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function MineEmeraude(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineEmerald() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineEmerald() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }

    private static function MineMercure(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $ch = $data + 1;
            self::ChallengeInfoMine($player, $island, $ch);
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineMercure() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }else{
            $form->setTitle("Elonia - Challenges - Skyblock");
            foreach (ChallengeManager::MineMercure() as $challenge){
                $progress = ChallengeManager::getChallengeMine($island, $challenge);
                $form->addButton("§8Challenge n°$challenge\n§g$progress");
            }
        }
        $form->sendToPlayer($player);
    }*/
    private static function MineChallenge(Player $player, Island $island): void
    {
        $form = new SimpleForm(function (Player $player, $data = null) use ($island) {
            if (is_null($data)) return;
            self::Mine($player, $island, $data);
        });
        $form->setTitle("Elonia - Challenges - Skyblock");
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) === "fr") {
            foreach (\EloniaCore\EloniaChallenge\Challenge::getMineAPI()->getMine() as $mine => $value) {
                if ($mine !== "..."){
                    $form->addButton("Mine $value", -1, "", strtolower($mine));
                }else{
                    $form->addButton("Aucune Mine", -1, "", "no");
                }
            }
        } else {
            foreach (\EloniaCore\EloniaChallenge\Challenge::getMineAPI()->getMine() as $mine => $value) {
                if ($mine !== "..."){
                    $form->addButton("Mine $value", -1, "", strtolower($mine));
                }else{
                    $form->addButton("No Mine", -1, "", "no");
                }
            }
        }
        $form->sendToPlayer($player);
    }

    private static function Mine(Player $player, Island $island, string $data): void
    {
        $manager = \EloniaCore\EloniaChallenge\Challenge::getMineAPI();
        $form = new SimpleForm(function (Player $player, $data = null)use($island, $manager){
            if (is_null($data)) return;
            self::InfoMine($player, $island, $data);
        });
        $form->setTitle("Elonia - Challenges - Skyblock");
        foreach ($manager->getRankByName($data) as $value){
            $progress = $manager->getChallengeProgress($island, $data."-".$value);
            $form->addButton("§8Challenge n°$value\n§g$progress", -1, "", $data."-".$value);
        }
        $form->sendToPlayer($player);
    }

    private static function InfoMine(Player $player, Island $island, $challenge): void
    {
        if ($island->getMineChallenge() == $challenge){
            $manager = \EloniaCore\EloniaChallenge\Challenge::getMineAPI();
            $form = new SimpleForm(function (Player $player, ?int $data) use ($island) {
                if (!isset($data)) return;
            });
            $event = $manager->getEventChallenge($challenge);
            $number = $manager->getCountChallenge($challenge);
            $block = $manager->getBlockChallenge($challenge);
            $progress = $manager->getChallengeProgress($island, $challenge);
            $delimit = explode("/", $progress);
            $forcent = $delimit[0] * 100 / $delimit[1];
            $reward = $manager->translateReward($challenge);
            $ch = explode("-", $challenge)[1];
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
                $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}/100)\n§gRécompense:§8 $reward");
                $form->addButton("§4Quitter");
            } else {
                $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgress:§8 $progress ({$forcent}%)\n§gReward:§8 $reward");
                $form->addButton("§4Exit");
            }
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Vous n'avez pas encore atteint ce challenge.");
    }

    private static function NetherChallenge(Player $player, Island $island)
    {
        $manager = \EloniaCore\EloniaChallenge\Challenge::getNetherAPI();
        $form = new SimpleForm(function (Player $player, $data = null)use($island, $manager){
            if (is_null($data)) return;
            self::InfoNether($player, $island, $data);
        });
        $form->setTitle("Elonia - Challenges - Skyblock");
        foreach ($manager->getChallenge() as $value){
            $progress = $manager->getChallengeProgress($island, $value);
            $form->addButton("§8Challenge n°$value\n§g$progress", -1, "", $value);
        }
        $form->sendToPlayer($player);
    }

    private static function InfoNether(Player $player, Island $island, $challenge)
    {
        if ($island->getNetherChallenge() == $challenge){
            $manager = \EloniaCore\EloniaChallenge\Challenge::getNetherAPI();
            $form = new SimpleForm(function (Player $player, ?int $data) use ($island) {
                if (!isset($data)) return;
            });
            $event = $manager->getEventChallenge($challenge);
            $number = $manager->getCountChallenge($challenge);
            $block = $manager->getBlockChallenge($challenge);
            $progress = $manager->getChallengeProgress($island, $challenge);
            $delimit = explode("/", $progress);
            $forcent = $delimit[0] * 100 / $delimit[1];
            $reward = $manager->translateReward($challenge);
            $ch = explode("-", $challenge)[1];
            $form->setTitle("Elonia - Challenge n°$ch - Skyblock");
            if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
                $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgression:§8 $progress ({$forcent}/100)\n§gRécompense:§8 $reward");
                $form->addButton("§4Quitter");
            } else {
                $form->setContent("§gChallenge:§8 $event {$number}x $block.\n§gProgress:§8 $progress ({$forcent}%)\n§gReward:§8 $reward");
                $form->addButton("§4Exit");
            }
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Vous n'avez pas encore atteint ce challenge.");
    }
}