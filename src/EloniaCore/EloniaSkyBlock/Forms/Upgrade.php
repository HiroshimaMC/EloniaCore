<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Utils\UpgradeManager;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class Upgrade
{

    public static function Upgrade(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            switch($data){
                case 0:
                    self::UpgradeInfo($player, $island, "Members");

                    break;
                case 1:
                    self::UpgradeInfo($player, $island, "Warps");
                    break;
                case 2:
                    self::UpgradeInfo($player, $island, "Hoppers");
                    break;
                case 3:
                    self::UpgradeInfo($player, $island, "Chests");
                    break;
                case 4:
                    self::UpgradeInfo($player, $island, "Spawners");
                    break;
                case 5:
                    self::UpgradeInfo($player, $island, "Minions");
                    break;
                case 6:
                    self::upgradeOre($player, $island);
                    break;
            }
        });
        $membersLvl = UpgradeManager::decodeMembers($island);
        $membersLvl = $membersLvl["level"];
        $warpsLvl = UpgradeManager::decodeWarps($island);
        $warpsLvl = $warpsLvl["level"];
        $hoppersLvl = UpgradeManager::decodeHoppers($island);
        $hoppersLvl = $hoppersLvl["level"];
        $spawnersLvl = UpgradeManager::decodeSpawners($island);
        $spawnersLvl = $spawnersLvl["level"];
        $chestLvl = UpgradeManager::decodeChest($island);
        $chestLvl = $chestLvl["level"];
        $minionsLvl = UpgradeManager::decodeMinions($island);
        $minionsLvl = $minionsLvl["level"];
        $oreLvl = UpgradeManager::decodeMinions($island);
        $oreLvl = $oreLvl["level"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Améliorations - Skyblock");
            $form->setContent("§gBienvenue dans le menu d'amélioration d'EloniaSkyBlock");
            $form->addButton("§8Membres - Niveau $membersLvl", 0 , "textures/ui/member-icon");
            $form->addButton("§8Warps - Niveau $warpsLvl", 0, "textures/ui/warp");
            $form->addButton("§8Entonnoirs - Niveau $hoppersLvl", 0, "textures/ui/hopper");
            $form->addButton("§8Coffres - Niveau $chestLvl", 0, "textures/ui/chest");
            $form->addButton("§8Spawners - Niveau $spawnersLvl", 0, "textures/ui/spawner");
            $form->addButton("§8Minions - Niveau $minionsLvl", 0, "textures/ui/minions");
            $form->addButton("§8Générateur à Minerai - Niveau $oreLvl", 0, "textures/ui/ore");
            $form->addButton("§4Quitter", 0, "textures/ui/back-icon");
        }else{
            $form->setTitle("Elonia - Upgrades - Skyblock");
            $form->setContent("§gWelcome to the upgrades menu of EloniaSkyBlock");
            $form->addButton("§8Members - Level $membersLvl", 0 , "textures/ui/member-icon");
            $form->addButton("§8Warps - Level $warpsLvl", 0, "textures/ui/warp");
            $form->addButton("§8Hoppers - Level $hoppersLvl", 0, "textures/ui/hopper");
            $form->addButton("§8Chests - Level $chestLvl", 0, "textures/ui/chest");
            $form->addButton("§8Spawners - Level $spawnersLvl", 0, "textures/ui/spawner");
            $form->addButton("§8Minions - Level $minionsLvl", 0, "textures/ui/minions");
            $form->addButton("§8Ore Generator - Level $oreLvl", 0, "textures/ui/ore");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function UpgradeInfo(Player $player, Island $island, string $upgrade): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) use ($island, $upgrade) {
            if (!isset($data)) return;
            switch ($data) {
                case 0:
                    UpgradeManager::upgrade($player, $island, $upgrade);
            }
        });
        $upgradeName = UpgradeManager::TranslateType($player, $upgrade);
        $info = UpgradeManager::decodeLevel($island, $upgrade);
        $level = $info["level"];
        $oldCount = $info["limit"];
        $newLevel = $info["next"];
        $newCount = $info["nextLimit"];
        $money = $info["money"];
        $coins = $info["coins"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia - Amélioration $upgradeName - SkyBlock");
            $form->setContent("§fActuellement, votre amélioration est au niveau §g$level §f, vous pouvez allez jusqu'à §g$oldCount $upgradeName\n\n§fEn améliorant, votre amélioration passera au niveau §g$newLevel §f, vous pourrez allez jusqu'à §g$newCount $upgradeName §f.\n\n§gL'amélioration coûte: $money  ou $coins .");
            $form->addButton("§8Améliorer\n§g$money ");
            $form->addButton("§8Quitter");
        }else{
            $form->setTitle("Elonia - $upgradeName Upgrades - SkyBlock");
            $form->setContent("§fActuellement, votre amélioration est au niveau $level, vous pouvez allez jusqu'à $oldCount $upgradeName\n\n§fEn améliorant, votre amélioration passera au niveau $newLevel, vous pourrez allez jusqu'à $newCount $upgradeName.\n\n§fL'amélioration coûte: $money  ou $coins .");
            $form->addButton("§8Upgrades\n§g$money ");
            $form->addButton("§8Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function upgradeOre(Player $player, Island $island): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) use ($island) {
            if (!isset($data)) return;
            switch ($data) {
                case 0:
                    UpgradeManager::upgradeOre($player, $island);
            }
        });
        $upgrade = UpgradeManager::decodeOre($island);
        $level = $upgrade["level"];
        $newLevel = $upgrade["nextlevel"];
        $unlock = $upgrade["unlock"];
        $money = $upgrade["money"];
        $coins = $upgrade["coins"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia - Amélioration Minerai - SkyBlock");
            $form->setContent("§fActuellement, votre amélioration est au niveau §g$level §f\n\n§fEn améliorant, votre amélioration passera au niveau §g$newLevel §f, vous débloquerai les minerais suivant \n$unlock §f.\n\n§gL'amélioration coûte: $money  ou $coins .");
            $form->addButton("§8Améliorer\n§g$money ");
            $form->addButton("§8Quitter");
        }else{
            $form->setTitle("Elonia - Ore Upgrades - SkyBlock");
            $form->setContent("§fActuellement, votre amélioration est au niveau §g$level\n\n§fEn améliorant, votre amélioration passera au niveau §g$newLevel §f, vous débloquerai les minerais suivant: \n$unlock.\n\n§fL'amélioration coûte: $money  ou $coins .");
            $form->addButton("§8Upgrades\n§g$money ");
            $form->addButton("§8Exit");
        }
        $form->sendToPlayer($player);
    }
}