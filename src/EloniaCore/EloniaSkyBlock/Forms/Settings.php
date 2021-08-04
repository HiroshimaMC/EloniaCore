<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\IslandFactory;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\ModalForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class Settings
{
    public static function Settings(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            switch($data){
                case 0:
                    if (PermManager::hasPerm($player, "reset")){
                        self::ResetUI($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
                case 1:
                    if (PermManager::hasPerm($player, "desc")){
                        self::DescUI($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
                case 2:
                    if (PermManager::hasPerm($player, "name")){
                        self::NameUI($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
                case 3:
                    if (PermManager::hasPerm($player, "status")){
                        self::StatusUI($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
                case 4:
                    if (PermManager::hasPerm($player, "edit-perm")){
                        self::PermsUI($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
            }
        });
        $name = $island->getName();
        $desc = $island->getDesc();
        $members = [];
        foreach($island->getMembers() as $member){
            $members[] = $member->getLowerCaseName();
        }
        $members = implode(", ", $members);
        $countMember = count($island->getMembers());
        $maxMember = $island->getMembersLimit();
        $rank = $island->getRank();
        if ($island->isLocked()){
            $status = "Fermée";
        }else{
            $status = "Ouverte";
        }
        $bank = $island->getBank();
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Paramètres");
            $form->setContent("§gNom: §f$name\n§gDescription: §f$desc\n§gRank: §f$rank\n§gMembres ($countMember/$maxMember): §f$members\n§gStatut: §f$status\n§gBanque: §f$bank");
            $form->addButton("§8Réinitialiser son île");
            $form->addButton("§8Définir la description");
            $form->addButton("§8Définir le nom");
            $form->addButton("§8Définir le statut");
            $form->addButton("§8Permissions");
        }else{
            $form->setTitle("Elonia | Settings");
            $form->setContent("§gName: §f$name\n§gDescription: §f$desc\n§gRank: §f$rank\n§gMembers ($countMember/$maxMember): §f$members\n§gStatus: §f$status\n§gBank: §f$bank");
            $form->addButton("§8Reset your island");
            $form->addButton("§8Set description");
            $form->addButton("§8Set name");
            $form->addButton("§8Set status");
            $form->addButton("§8Permissions");
        }
        $form->sendToPlayer($player);
    }

    private static function PermsUI(Player $player, Island $island): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $form = new SimpleForm(function(Player $player, ?int $data) use($island, $elonien){
            if(!isset($data)) return;
            switch($data){
                case 0:
                    if ($elonien->getRank() != 0){
                        self::MembersPerm($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
                case 1:
                    if ($elonien->getRank() > 1){
                        self::OfficierPerm($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
                case 2:
                    if ($elonien->getRank() > 2){
                        self::LeaderPerm($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
                    }
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Permissions");
            $form->addButton("§8Membre\n§gGerer les permissions");
            $form->addButton("§8Officier\n§gGerer les permissions");
            $form->addButton("§8Chef\n§gGerer les permissions");
        }else{
            $form->setTitle("Elonia | Permissions");
            $form->addButton("§8Members\n§gManage permissions");
            $form->addButton("§8Officer\n§gManage permissions");
            $form->addButton("§8Leader\n§gManage permissions");
        }
        $form->sendToPlayer($player);
    }

    private static function MembersPerm(Player $player, Island $island): void
    {
        $form = new CustomForm(function(Player $player, $data) use($island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $perms = [];
            $perms["interact"] = $data[0];
            $perms["place"] = $data[1];
            $perms["break"] = $data[2];
            $perms["deposit-money"] = $data[3];
            $perms["recup-money"] = $data[4];
            $perms["name"] = $data[5];
            $perms["desc"] = $data[6];
            $perms["status"] = $data[7];
            $perms["reset"] = $data[8];
            $perms["kick"] = $data[9];
            $perms["promote"] = $data[10];
            $perms["perms"] = $data[11];
            $perms["invite"] = $data[11];
            $perms["warps"] = $data[11];
            $perms["setspawn"] = $data[11];
            $island->setMemberPerm($perms);
            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "EDIT-PERM"));
        });
        $perms = ["interact", "place", "break", "deposit-money", "recup-money", "name", "desc", "status", "reset", "kick", "promote", "perms", "invite", "warps", "setspawn"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Permissions Membre");
            foreach ($perms as $perm){
                $name = PermManager::TranslatePerm($player, $perm);
                $status = $island->hasMemberPerm($perm);
                $form->addToggle($name, $status);
            }
        }else{
            $form->setTitle("Elonia | Member Permissions");
            foreach ($perms as $perm){
                $name = PermManager::TranslatePerm($player, $perm);
                $status = $island->hasMemberPerm($perm);
                $form->addToggle($name, $status);
            }
        }
        $form->sendToPlayer($player);
    }

    private static function OfficierPerm(Player $player, Island $island): void
    {
        $form = new CustomForm(function(Player $player, $data) use($island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $perms = [];
            $perms["interact"] = $data[0];
            $perms["place"] = $data[1];
            $perms["break"] = $data[2];
            $perms["deposit-money"] = $data[3];
            $perms["recup-money"] = $data[4];
            $perms["name"] = $data[5];
            $perms["desc"] = $data[6];
            $perms["status"] = $data[7];
            $perms["reset"] = $data[8];
            $perms["kick"] = $data[9];
            $perms["promote"] = $data[10];
            $perms["perms"] = $data[11];
            $perms["invite"] = $data[11];
            $perms["warps"] = $data[11];
            $perms["setspawn"] = $data[11];
            $island->setOfficierPerm($perms);
            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "EDIT-PERM"));
        });
        $perms = ["interact", "place", "break", "deposit-money", "recup-money", "name", "desc", "status", "reset", "kick", "promote", "perms", "invite", "warps", "setspawn"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Permission Officier");
            foreach ($perms as $perm){
                $name = PermManager::TranslatePerm($player, $perm);
                $status = $island->hasOfficierPerm($perm);
                $form->addToggle($name, $status);
            }
        }else{
            $form->setTitle("Elonia | Officer Permissions");
            foreach ($perms as $perm){
                $name = PermManager::TranslatePerm($player, $perm);
                $status = $island->hasOfficierPerm($perm);
                $form->addToggle($name, $status);
            }
        }
        $form->sendToPlayer($player);
    }

    private static function LeaderPerm(Player $player, Island $island): void
    {
        $form = new CustomForm(function(Player $player, $data) use($island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $perms = [];
            $perms["interact"] = $data[0];
            $perms["place"] = $data[1];
            $perms["break"] = $data[2];
            $perms["deposit-money"] = $data[3];
            $perms["recup-money"] = $data[4];
            $perms["name"] = $data[5];
            $perms["desc"] = $data[6];
            $perms["status"] = $data[7];
            $perms["reset"] = $data[8];
            $perms["kick"] = $data[9];
            $perms["promote"] = $data[10];
            $perms["perms"] = $data[11];
            $perms["invite"] = $data[11];
            $perms["warps"] = $data[11];
            $perms["setspawn"] = $data[11];
            $island->setLeaderPerm($perms);
            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "EDIT-PERM"));
        });
        $perms = ["interact", "place", "break", "deposit-money", "recup-money", "name", "desc", "status", "reset", "kick", "promote", "perms", "invite", "warps", "setspawn"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Permission Chef");
            foreach ($perms as $perm){
                $name = PermManager::TranslatePerm($player, $perm);
                $status = $island->hasLeaderPerm($perm);
                $form->addToggle($name, $status);
            }
        }else{
            $form->setTitle("Elonia | Leader Permissions");
            foreach ($perms as $perm){
                $name = PermManager::TranslatePerm($player, $perm);
                $status = $island->hasLeaderPerm($perm);
                $form->addToggle($name, $status);
            }
        }
        $form->sendToPlayer($player);
    }

    private static function ResetUI(Player $player, Island $island): void
    {
        $form = new ModalForm(function(Player $player, bool $data) use($island) {
            if (!isset($data)) return;
            if ($data == true) {
                $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
                IslandFactory::resetIsland($island);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "RESET-ISLAND"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Réinitialisation");
            $form->setContent("§fÊtes-vous sûr de vouloir supprimer votre île ?\n§fAprès cette action votre île sera irrécupérable.");
            $form->setButton1("§8Oui");
            $form->setButton2("§8Non");
        }else{
            $form->setTitle("Elonia | Reset");
            $form->setContent("§fAre you sure you want to delete your island ?\n§fAfter this action your island will be unrecoverable.");
            $form->setButton1("§8Yes");
            $form->setButton2("§8No");
        }
        $form->sendToPlayer($player);
    }

    private static function DescUI(Player $player, Island $island): void
    {
        $form = new CustomForm(function(Player $player, $data) use($island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[1] != null) {
                $island->setDesc($data[1]);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "EDIT-DESC"));
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DESC"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Description");
            $form->addLabel("§g> §fTaper la description que vous voulez !");
            $form->addInput("§8Description");
        }else{
            $form->setTitle("Elonia | Description");
            $form->addLabel("§g> §fType the description you want !");
            $form->addInput("§8Description");
        }
        $form->sendToPlayer($player);
    }

    private static function NameUI(Player $player, Island $island): void
    {
        $form = new CustomForm(function(Player $player, $data) use($island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[1] != null) {
                if (Create::NameAvailability($data[1])) {
                    $island->setName($data[1]);
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NAME-TAKEN"));
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-NAME"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Nom");
            $form->addLabel("§g> §fTaper le nom que vous voulez !");
            $form->addInput("§8Nom");
        }else{
            $form->setTitle("Elonia | Name");
            $form->addLabel("§g> §fType the name you want !");
            $form->addInput("§8Name");
        }
        $form->sendToPlayer($player);
    }

    private static function StatusUI(Player $player, Island $island): void
    {
        $form = new CustomForm(function(Player $player, $data) use($island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[0] != null) {
                if ($data[0] === true){
                    $island->setLocked(false);
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "EDIT-STATUS"));
                }else{
                    $island->setLocked(true);
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "EDIT-STATUS"));
                }
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Status");
            $form->addToggle("Fermée/Ouvert");
        }else{
            $form->setTitle("Elonia | Status");
            $form->addToggle("Close/Open");
        }
        $form->sendToPlayer($player);
    }
}