<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\IslandFactory;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\ModalForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\utils\Config;

class Create
{

    public static function Create(Player $player): void
    {
        $form = new CustomForm(function(Player $player, $data){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[0] != null) {
                $name = $data[0];
                $desc = $data[1];
                if (self::NameAvailability($name)) {
                    if ($desc !== "") {
                        if (self::DescAvailability($desc)) {
                            self::Create2($player, $name, $desc);
                        }else{
                            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "DESC-UNAVAILABLE"));
                        }
                    }else{
                        self::Create2($player, $name, $desc);
                    }
                }else{
                    $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NAME-UNAVAILABLE"));
                }
            }else{
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia - Créée ton île - 1/3");
            $form->addInput("§g> §fNom");
            $form->addInput("§g> §fDescription");
        }else{
            $form->setTitle("Elonia - Create your island - 1/3");
            $form->addInput("§g> §fName");
            $form->addInput("§g> §fDescription");
        }
        $form->sendToPlayer($player);
    }

    public static function Create2(Player $player, string $name, $desc = ""): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($name, $desc){
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if(!isset($data)) return;
            switch($data){
                case 0:
                    IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "Basic", $name, $desc);
                    break;
                case 1:
                    IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "Easy", $name, $desc);
                    break;
                case 2:
                    IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "Hard", $name, $desc);
                    break;
                case 3:
                    if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "vip.type")) {
                        IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "VIP", $name, $desc);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien,"NO-PERM"));
                    }
                    break;
                case 4:
                    if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "mvp.type")) {
                        IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "MVP", $name, $desc);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien,"NO-PERM"));
                    }
                    break;
                case 5:
                    if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "supreme.type")) {
                        IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "Supreme", $name, $desc);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien,"NO-PERM"));
                    }
                    break;
                case 6:
                    if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "supreme.type")) {
                        IslandFactory::createIslandFor(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "SupremeHardcore", $name, $desc);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien,"NO-PERM"));
                    }
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Créée ton île - 2/3");
            $form->setContent("§g> §fChoisissez votre île:");
            $form->addButton("§8Normal");
            $form->addButton("§8Facile");
            $form->addButton("§8Expert");
            if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "vip.type")){
                $form->addButton("§3VIP\n§8[Débloqué]");
            }else{
                $form->addButton("§3VIP\n§8[Bloqué]");
            }
            if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "mvp.type")){
                $form->addButton("§gMVP\n§8[Débloqué]");
            }else{
                $form->addButton("§gMVP\n§8[Bloqué]");
            }
            if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "supreme.type")){
                $form->addButton("§dSuprême - Basic\n§8[Débloqué]");
                $form->addButton("§dSuprême - Hardcore\n§8[Débloqué]");
            }else{
                $form->addButton("§dSuprême - Basic\n§8[Bloqué]");
                $form->addButton("§dSuprême - Hardcore\n§8[Bloqué]");
            }
        }else{
            $form->setTitle("Elonia - Create your island - 2/3");
            $form->setContent("§8> §fChoose your island:");
            $form->addButton("§8Basic");
            $form->addButton("§8Easy");
            $form->addButton("§8Hard");
            $form->addButton("§8Expert");
            if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "vip.type")){
                $form->addButton("§3VIP\n§8[Unlocked]");
            }else{
                $form->addButton("§3VIP\n§8[Locked]");
            }
            if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "mvp.type")){
                $form->addButton("§gMVP\n§8[Unlocked]");
            }else{
                $form->addButton("§gMVP\n§8[Locked]");
            }
            if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "supreme.type")){
                $form->addButton("§dSuprême - Basic\n§8[Unlocked]");
                $form->addButton("§dSuprême - Hardcore\n§8[Unlocked]");
            }else{
                $form->addButton("§dSuprême - Basic\n§8[Locked]");
                $form->addButton("§dSuprême - Hardcore\n§8[Locked]");
            }
        }
        $form->sendToPlayer($player);
    }

    public static function Create3(Player $player, Island $island): void
    {
        $form = new ModalForm(function(Player $player, bool $data) use($island) {
            if (!isset($data)) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data == true) {
                $player->teleport($island->getSpawnLocation());
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "ISLAND-TELEPORT"));
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "ISLAND-CREATE"));
            } else {
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "ISLAND-CREATE"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Crée ton île - 3/3");
            $form->setContent("§gVoulez-vous vous téléporter directement sur votre île?");
            $form->setButton1("§8Téléportez-moi !");
            $form->setButton2("§8Pas pour le moment");
        }else{
            $form->setTitle("Elonia - Create your island - 3/3");
            $form->setContent("§gDo you want to teleport directly to your island ?");
            $form->setButton1("§8Teleport me !");
            $form->setButton2("§8Not for the moment");
        }
        $form->sendToPlayer($player);
    }

    public static function NameAvailability(?string $name): bool
    {
        if (($l = strlen($name)) > (12)) {
            return false;
        }
        if ($l < (3)) {
            return false;
        }
        if (!ctype_alpha($name)) {
            return false;
        }
        $path = EloniaCore::getInstance()->getDataFolder()."SkyBlock/data/island";
        $Files = scandir($path, SCANDIR_SORT_NONE);
        foreach ($Files as $file){
            if (pathinfo($path."/$file", PATHINFO_EXTENSION) == "json") {
                $FileData = new Config($path . "/$file", Config::JSON);
                $nameis = $FileData->get("name");
                if (strtolower($nameis) != strtolower($name)) {
                    return true;
                } else {
                    return false;
                }
            }
        }
        return false;
    }

    public static function DescAvailability(?string $name): bool
    {
        if (($l = strlen($name)) > (64)) {
            return false;
        }else{
            if ($l < (3)) {
                return false;
            }
            return true;
        }
    }

}