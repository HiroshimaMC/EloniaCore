<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\level\Position;
use pocketmine\Player;

class Warps
{
    public static function Warps(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $form = new SimpleForm(function(Player $player, $data = null) use($elonien){
            $islandTarget = $data;
            if ($islandTarget != null){
                if ($islandTarget == "warps-manage"){
                    self::ManageWarps($player, $elonien->getIsland());
                }else{
                    self::WarpsIsland($player, $islandTarget);
                }
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Warps");
            $form->setContent("§g> §fListe des îles en ligne");
            if ($elonien->hasIsland()){
                if (PermManager::hasPerm($player, "warps")){
                    $form->addButton("§8Warps de l'île\n§gGerer les warps", 0, "textures/ui/warp", "warps-manage");
                }
            }
            foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $island){
                if (count($island->getWarps()) !== 0) {
                    $warpsNumber = count($island->getWarps());
                    $form->addButton($island->getName() . "\n§a$warpsNumber warps", 0, "textures/ui/islands", $island->getIdentifier());
                }
            }
        }else{
            $form->setTitle("Elonia | Warps");
            $form->setContent("§g> §fList of islands online");
            if ($elonien->hasIsland()){
                if (PermManager::hasPerm($player, "warps")){
                    $form->addButton("§8Island Warps\n§gManage warps", 0, "textures/ui/warp", "warps-manage");
                }
            }
            foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $island) {
                if (count($island->getWarps()) !== 0) {
                    $warpsNumber = count($island->getWarps());
                    $form->addButton($island->getName() . "\n§a$warpsNumber warps", 0, "textures/ui/islands", $island->getIdentifier());
                }
            }
        }
        $form->sendToPlayer($player);
    }

    private static function ManageWarps(Player $player, Island $island): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $form = new SimpleForm(function(Player $player, ?int $data) use($elonien, $island){
            if (!isset($data)) return;
            switch ($data){
                case 0:
                    self::addWarps($player, $island);
                    break;
                case 1:
                    self::remWarps($player, $island);
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Warps");
            $form->addButton("§8Ajouter un warp");
            $form->addButton("§8Supprimer un warp");
        }else{
            $form->setTitle("Elonia | Warps");
            $form->addButton("§8Add warp");
            $form->addButton("§8Remove warp");
        }
        $form->sendToPlayer($player);
    }

    private static function WarpsIsland(Player $player, $islandId): void
    {
        Skyblock::getSkyblock()->getProvider()->loadIsland($islandId);
        $islandTarget = Skyblock::getSkyblock()->getIslandManager()->getIsland($islandId);
        $form = new CustomForm(function (Player $player, $data) use ($islandTarget) {
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data === null) {
                return;
            }
            if ($data[0] !== null){
                $warps = [];
                $int = 0;
                foreach ($islandTarget->getWarps() as $warp){
                    $warps[$int]= $warp["name"];
                    $int++;
                }
                $thiswarp = $islandTarget->getWarpByName($warps[$data[0]]);
                if ($thiswarp["lock"] != true){
                    $player->teleport(new Position($thiswarp["x"], $thiswarp["y"], $thiswarp["z"], $islandTarget->getLevel()));
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "TP-TO-WARP", ["warp" => $warps[$data[0]], "island" => $islandTarget->getName()]));
                }else{
                    if ($islandTarget->isLocked() != true){
                        $player->teleport(new Position($thiswarp["x"], $thiswarp["y"], $thiswarp["z"], $islandTarget->getLevel()));
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "TP-TO-WARP"));
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "IS-LOCK"));
                    }
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }

        });
        $warps = [];
        foreach ($islandTarget->getWarps() as $warp){
            $warps[]= $warp["name"];
        }
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Warps");
            $form->addDropdown("Warps disponible", $warps);
        } else {
            $form->setTitle("Elonia | Warps");
            $form->addDropdown("Warps available", $warps);
        }
        $form->sendToPlayer($player);
    }

    private static function addWarps(Player $player, Island $island): void
    {
        $form = new CustomForm(function (Player $player, $data) {
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $island = $elonien->getIsland();
            if ($data === null) {
                return;
            }
            if ($data[1] !== null && $data[2] !== null){
                if (count($island->getWarps()) === $island->getWarpsLimit()){
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "MAX-WARP"));
                }else{
                    if ($player->getLevel() === $island->getLevel()) {
                        $island->setWarp($data[1], $player->getPosition(), (bool)$data[2]);
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "WARP-ADD", ["warp" => $data[1]]));
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "BAD-LEVEL-WARP"));
                    }
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Warps");
            $form->addLabel("§g> §fLe warp sera placer sur votre position.");
            $form->addInput("§8Nom du warp");
            $form->addToggle("Inaccesible lorsque l'île est fermée ?");
        } else {
            $form->setTitle("Elonia | Warps");
            $form->addLabel("§g> §fThe warp will be placed on your position.");
            $form->addInput("§8Name of warp");
            $form->addToggle("Inaccessible when the island is closed ?");
        }
        $form->sendToPlayer($player);
    }

    private static function remWarps(Player $player, Island $island): void
    {
        $form = new CustomForm(function (Player $player, $data) {
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $island = $elonien->getIsland();
            if ($data === null) {
                return;
            }
            if ($data[1] !== null){
                $warps = [];
                $int = 0;
                foreach ($island->getWarps() as $warp){
                    $warps[$int]= $warp["name"];
                    $int++;
                }
                $island->removeWarpByName($warps[$data[1]]);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "WARP-DELETE", ["warp" => $warps[$data[1]]]));
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        $warps = [];
        foreach ($island->getWarps() as $warp){
            $warps[]= $warp["name"];
        }
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Warps");
            $form->addLabel("§g> §fSélectionnez le warp que vous voulez supprimer");
            $form->addDropdown("§8Warps", $warps);
        } else {
            $form->setTitle("Elonia | Warps");
            $form->addLabel("§g> §fSelect the warp you want delete");
            $form->addDropdown("§8Warps", $warps);
        }
        $form->sendToPlayer($player);
    }

}