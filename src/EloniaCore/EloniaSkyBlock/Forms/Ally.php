<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\IslandFactory;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class Ally
{
    public static function Ally(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, $data = null) use($island) {
            $islandInvite = $data;
            if ($islandInvite == null) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if (PermManager::hasPerm($player, "ally")) {
                if ($islandInvite == "ally-propose") {
                    self::sendAlly($player, $island);
                } else {
                    $islandInvite = Skyblock::getSkyblock()->getIslandManager()->getIsland($islandInvite);
                    self::AllyInfo($player, $island, $islandInvite);
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Alliance");
            $form->setcontent("§g> §fVous souhaitez faire une alliance avec une autre île ?\nCliquez alors sur le bouton ci dessou !");
            $form->addButton("§8Proposez une alliance", 0,"textures/ui/plus", "ally-propose");
            foreach ($island->getAllyinvitation() as $item => $value){
                Skyblock::getSkyblock()->getProvider()->loadIsland($item);
                $islandname = Skyblock::getSkyblock()->getIslandManager()->getIsland($item)->getName();
                $form->addButton("§8Demande d'aliance\n§g$islandname", 0,"textures/ui/ally", $item);
            }
        }else{
            $form->setTitle("Elonia | Ally");
            $form->setcontent("§g> §fDo you want to make an alliance with another island?\nClick on the button below!");
            $form->addButton("§8Invite to a ally", 0,"textures/ui/plus", "ally-propose");
            foreach ($island->getAllyinvitation() as $item => $value){
                $islandname = Skyblock::getSkyblock()->getIslandManager()->getIsland($item)->getName();
                $form->addButton("§8Ally invitation\n§g$islandname", 0,"textures/ui/ally", $item);
            }
        }
        $form->sendToPlayer($player);
    }

    private static function AllyInfo(Player $player, Island $island, ?Island $islandInvite): void
    {
        $invitation = $island->getInvitationAllyFrom($islandInvite->getIdentifier());
        $form = new SimpleForm(function(Player $player, ?int $data) use($island, $islandInvite, $invitation) {
            if (!isset($data)) return;
            switch ($data){
                case 0:
                    $invitation->accept();
                    break;
                case 1:
                    $invitation->deny();
                    break;
            }
        });
        $name = $islandInvite->getName();
        $perms = $invitation->getPerms();
        $break = self::Translate($perms["break"]);
        $place = self::Translate($perms["place"]);
        $interact = self::Translate($perms["interact"]);
        $timeSend = $invitation->getTimeSend();
        $time = $invitation->getTime();
        if ($time === 0){
            $hours = "Illimiter";
        }else{
            $hours = self::calculTime($time);
            $send = self::calculTime($timeSend);
            $hours = $hours["H"]-$send["H"]."H";
        }
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Alliance");
            $form->setContent("§gNom: §f$name\n§gDurée: §f$hours\n§gPermissions:\n  - Casser => $break\n  - Placer => $place\n  - Interagir => $interact");
            $form->addButton("Accepter");
            $form->addButton("Refuser");

        }else{
            $form->setTitle("Elonia | Ally");
            $form->setContent("§gName: §f$name\n§gTime: §f$hours\n§gPermissions:\n  - break => $break\n  - Place => $place\n  - Interact => $interact");
            $form->addButton("Accept");
            $form->addButton("Decline");
        }
        $form->sendToPlayer($player);
    }

    public static function calculTime(int $int): array
    {
        $day = floor($int / 86400);
        $hourSec = $int % 86400;
        $hour = floor($hourSec / 3600);
        $minuteSec = $hourSec % 3600;
        $minute = floor($minuteSec / 60);
        $remainingSec = $minuteSec % 60;
        $second = ceil($remainingSec);
        if(!isset($day)) $day = 0;
        if (!isset($hour)) $hour = 0;
        if (!isset($minute)) $minute = 0;
        if (!isset($second)) $second = 0;
        return ["D" => $day, "H" => $hour, "M" => $minute];
    }

    private static function sendAlly(Player $player, Island $island): void
    {
        $form = new CustomForm(function (Player $player, $data) use ($island) {
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data === null) {
                return;
            }
            EloniaCore::getInstance()->getLogger()->info("$data[0]");
            EloniaCore::getInstance()->getLogger()->info("$data[1]");
            EloniaCore::getInstance()->getLogger()->info("$data[2]");
            if (!$island->hasAlly()) {
                if ($data[1] !== null and $data[2] !== null) {
                    $islands = [];
                    $number = 0;
                    foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $otherisland) {
                        $islands[$number] = $otherisland->getIdentifier();
                        $number++;
                    }
                    $islandTarget = Skyblock::getSkyblock()->getIslandManager()->getIsland($islands[$data[1]]);
                    if ($islandTarget !== $island) {
                        if (!$islandTarget->hasAlly()) {
                            if ($data[2] === 24) {
                                $time = 0;
                            } else {
                                $time = time() + (($data[2] + 1) * 60 * 60);
                                echo $time;
                            }
                            self::sendAllyTwo($player, $island, $islandTarget, $time);
                        } else {
                            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "HAS-ALLY"));
                        }
                    } else {
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "SELF"));
                    }
                } else {
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
                }
            } else {
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "MAX-ALLY"));
            }
        });
        $islands = [];
        foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $otherisland){
            $islands[] = $otherisland->getName();

        }
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Alliance");
            $form->addLabel("§g> §fChoisissez l'ile avec laquelle vous voulez faire une alliance.");
            $form->addDropdown("§8Iles", $islands);
            $form->addStepSlider("Durée (en heure)", ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "illimiter"]);
        } else {
            $form->setTitle("Elonia | Ally");
            $form->addLabel("§g> §fChoose the island you want to make an ally");
            $form->addDropdown("§8Islands", $islands);
            $form->addStepSlider("Timing (in hours)", ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "unlimited"], "1", );
        }
        $form->sendToPlayer($player);
    }

    public static function hasAlly(Player $player, ?Island $island): void
    {
        $ally = $island->getAlly();
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $form = new SimpleForm(function(Player $player, ?int $data) use($island, $ally, $elonien) {
            if (!isset($data)) return;
            switch ($data){
                case 0:
                    $level = Skyblock::getSkyblock()->getIslandManager()->getIsland($ally["id"])->getLevel();
                    $player->teleport($level->getSpawnLocation());
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "TP-TO-ALLY"));
                    break;
                case 1:
                    $island->setAlly([]);
                    Skyblock::getSkyblock()->getIslandManager()->getIsland($ally["id"])->setAlly([]);
                    $nameSender = $island->getName();
                    $nameTarget = Skyblock::getSkyblock()->getIslandManager()->getIsland($ally["id"])->getName();
                    Skyblock::getSkyblock()->getIslandManager()->getIsland($ally["id"])->sendMessage("§cIslandChat >>§f L'alliance avec $nameSender n'est plus actif");
                    $island->sendMessage("§cIslandChat >>§f L'alliance avec $nameTarget n'est plus actif");
                    break;
            }
        });

        Skyblock::getSkyblock()->getProvider()->loadIsland($ally["id"]);
        $name = Skyblock::getSkyblock()->getIslandManager()->getIsland($ally["id"])->getName();
        $perms = $ally["perm"];
        $break = self::Translate($perms["break"]);
        $place = self::Translate($perms["place"]);
        $interact = self::Translate($perms["interact"]);
        $timeSend = $ally["time-send"];
        $time = $ally["time"];
        if ($time === 0){
            $hours = "Illimiter";
        }else{
            $hours = self::calculTime($time);
            $send = self::calculTime($timeSend);
            $hours = $hours["H"]-$send["H"]."H";
        }
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Alliance");
            $form->setContent("§gNom de l'ile allié: §f$name\n§gTemp restant: §f$hours\n§gPermission:\n  Casser: $break\n  §gPlacer: §f$place\n  §gInterragir: §f$interact");
            $form->addButton("Se téléporter à leur île");
            $form->addButton("Quitter l'alliance");
        }else{
            $form->setTitle("Elonia | Ally");
            $form->setContent("§gName of ally island: §f$name\n§gRemaining time: §f$hours\n§gPermission:\n  Break: §f$break\n  §gPlace: §f$place\n  §gInteract: §f$interact");
            $form->addButton("Teleport to their island");
            $form->addButton("Quit the ally");

        }
        $form->sendToPlayer($player);
    }

    private static function Translate($getPerms): string
    {
        switch ($getPerms) {
            case true or 1:
                return "✔";
            case false or 0:
                return "❌";
                break;
            default:
                return "❌";
        }
    }

    private static function sendAllyTwo(Player $player, Island $island, ?Island $islandTarget, int $time): void
    {
        $form = new CustomForm(function (Player $player, $data) use ($island, $islandTarget, $time) {
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data === null) {
                return;
            }
            if($data[1] !== null && $data[2] !== null && $data[3] !== null){
                $perms = [];
                $perms["break"] = (bool)$data[1];
                $perms["place"] = (bool)$data[2];
                $perms["interact"] = (bool)$data[3];
                \EloniaCore\EloniaSkyBlock\Utils\Ally::send($island, $islandTarget, $perms, $time, time());
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }

        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Alliance");
            $form->addLabel("§g> §fSélectionnez les permissions !");
            $form->addToggle("Casser des blocs");
            $form->addToggle("Placer des blocs");
            $form->addToggle("Interragir (coffres, portes ...)");
        } else {
            $form->setTitle("Elonia | Ally");
            $form->addLabel("§g> §fSelect the permission");
            $form->addToggle("Breaks blocks");
            $form->addToggle("Place blocks");
            $form->addToggle("Interact (chests, doors ...)");
        }
        $form->sendToPlayer($player);
    }
}