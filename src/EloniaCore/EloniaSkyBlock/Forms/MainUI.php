<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;

class MainUI
{
    public static function HelpUI(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, $data = null){
            if($data !== null or "exit"){
                if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
                    self::AboutCommandFr($player, $data);
                }else{
                    self::AboutCommandEn($player, $data);
                }
            }

        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Aide - Skyblock");
            foreach (Skyblock::getSkyblock()->getCommandManager()->getCommands() as $command){
                $cmdName = $command->getName();
                if ($cmdName !== "schematic" or "islandspawn"){
                    $form->addButton("§8/is {$cmdName}\n§gA propos", -1, "", $cmdName);
                }
            }
            $form->addButton("§4Quitter", 0, "", "exit");
        }else{
            $form->setTitle("Elonia - Help - Skyblock");
            foreach (Skyblock::getSkyblock()->getCommandManager()->getCommands() as $command){
                $cmdName = $command->getName();
                if ($cmdName !== "schematic" or "islandspawn"){
                    $form->addButton("§8/is {$cmdName}\n§gAbout info", -1, "", $cmdName);
                }
            }
            $form->addButton("§4Exit", 0, "", "exit");
        }
        $form->sendToPlayer($player);
    }

    public static function MainIsland(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $form = new SimpleForm(function(Player $player, ?int $data)use($elonien){
            if(!isset($data)) return;
            switch($data){
                case 0:
                    Server::getInstance()->dispatchCommand($player, "is go");
                    break;
                case 1:
                    Server::getInstance()->dispatchCommand($player, "is members");
                    break;
                case 2:
                    Server::getInstance()->dispatchCommand($player, "is ch");
                    break;
                case 3:
                    Server::getInstance()->dispatchCommand($player, "is upgrade");
                    break;
                case 4:
                    Server::getInstance()->dispatchCommand($player, "is bank");
                    break;
                case 5:
                    Server::getInstance()->dispatchCommand($player, "is param");
                    break;
                case 6:
                    Server::getInstance()->dispatchCommand($player, "is invite");
                    break;
                case 7:
                    Server::getInstance()->dispatchCommand($player, "is ally");
                    break;
                case 8:
                    Server::getInstance()->dispatchCommand($player, "is island");
                    break;
                case 9:
                    Server::getInstance()->dispatchCommand($player, "is visit");
                    break;
                case 10:
                    Server::getInstance()->dispatchCommand($player, "is top");
                    break;
                case 11:
                    Server::getInstance()->dispatchCommand($player, "is warp");
                    break;
                case 12:
                    if ($elonien->getRank() === 3) {
                        Server::getInstance()->dispatchCommand($player, "is disband");
                    }else{
                        Server::getInstance()->dispatchCommand($player, "is leave");
                    }
                    break;
                case 13:
                    Server::getInstance()->dispatchCommand($player, "is help");
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Menu Principal - Skyblock");
            $form->setContent("§gBienvenue dans le menu principal d'EloniaSkyBlock");
            $form->addButton("§8Se Téléporter\n§gSe rendre sur son île", 0, "textures/ui/teleport-icon");
            $form->addButton("§8Membres\n§gListe des membres", 0, "textures/ui/member-icon");
            $form->addButton("§8Challenges\n§gListe des challenges", 0, "textures/ui/challenges-icon");
            $form->addButton("§8Améliorations\n§gListe des améliorations", 0, "textures/ui/upgrade-icon");
            $form->addButton("§8Banque\n§gGerer la banque", 0, "textures/ui/bank");
            $form->addButton("§8Paramètre\n§gParamétrer l'ile", 0, "textures/ui/settings");
            $form->addButton("§8Inviter\n§gInviter un joueur", 0, "textures/ui/invite");
            $form->addButton("§8Alliance\n§gFaire une alliance", 0, "textures/ui/ally");
            $form->addButton("§8Iles\n§gListe des île en ligne", 0, "textures/ui/islands");
            $form->addButton("§8Visiter\n§gVisiter une île", 0, "textures/ui/visit");
            $form->addButton("§8Top\n§gClassement des îles", 0, "textures/ui/top");
            $form->addButton("§8Warp\n§gListe des warps disponible", 0, "textures/ui/warp");
            if ($elonien->getRank() === 3) {
                $form->addButton("§8Suprimmer\n§gSuprimmer son île", 0, "textures/ui/disband-icon");
            }else{
                $form->addButton("§8Quitter\n§gQuitter l'île", 0, "textures/ui/leave");
            }
            $form->addButton("§8Aide\n§gMenu d'aide", 0, "textures/ui/help-icon");
            $form->addButton("§4Quitter", 0, "textures/ui/back-icon");
        }else{
            $form->setTitle("Elonia - Main Menu - Skyblock");
            $form->setContent("§gWelcome to the main menu of EloniaSkyBlock");
            $form->addButton("§8Teleport\n§gGo to your island", 0, "textures/ui/teleport-icon");
            $form->addButton("§8Members\n§gList of members", 0, "textures/ui/member-icon");
            $form->addButton("§8Challenges\n§gList of challenges", 0, "textures/ui/challenges-icon");
            $form->addButton("§8Upgrade\n§gList of upgrades", 0, "textures/ui/upgrade-icon");
            $form->addButton("§8Bank\n§gManage the bank", 0, "textures/ui/bank");
            $form->addButton("§8Settings\n§gSettings the island", 0, "textures/ui/settings");
            $form->addButton("§8Invite\n§gInvite a player", 0, "textures/ui/invite");
            $form->addButton("§8Ally\n§gMake a ally", 0, "textures/ui/ally");
            $form->addButton("§8Islands\n§gList of online islands", 0, "textures/ui/islands");
            $form->addButton("§8Visit\n§gVisit a island", 0, "textures/ui/visit");
            $form->addButton("§8Top\n§gRanking of islands", 0, "textures/ui/top");
            $form->addButton("§8Warp\n§gList of available warps", 0, "textures/ui/warp");
            if ($elonien->getRank() === 3) {
                $form->addButton("§8Disband\n§gDisband your island", 0, "textures/ui/disband-icon");
            }else{
                $form->addButton("§8Leave\n§gLeave the island", 0, "textures/ui/leave");
            }
            $form->addButton("§8Help\n§gHelp Menu", 0, "textures/ui/help-icon");
            $form->addButton("§4Exit", 0, "textures/ui/back-icon");
        }
        $form->sendToPlayer($player);
    }

    public static function MainNoIsland(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data){
            if(!isset($data)) return;
            switch($data){
                case 0:
                    Server::getInstance()->dispatchCommand($player, "is create");
                    break;
                case 1:
                    Server::getInstance()->dispatchCommand($player, "is invite");
                    break;
                case 2:
                    Server::getInstance()->dispatchCommand($player, "is island");
                    break;
                case 3:
                    Server::getInstance()->dispatchCommand($player, "is visit");
                    break;
                case 4:
                    Server::getInstance()->dispatchCommand($player, "is top");
                    break;
                case 5:
                    Server::getInstance()->dispatchCommand($player, "is warp");
                    break;
                case 6:
                    Server::getInstance()->dispatchCommand($player, "is help");
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Menu Principal - Skyblock");
            $form->setContent("§gBienvenue dans le menu principal d'EloniaSkyBlock");
            $form->addButton("§8Crée\n§gCrée une île", 0 , "textures/ui/plus");
            $form->addButton("§8Invitation\n§gRejoindre une île", 0, "textures/ui/invite");
            $form->addButton("§8Iles\n§gListe des île en ligne", 0, "textures/ui/islands");
            $form->addButton("§8Visiter\n§gVisiter une île", 0, "textures/ui/visit");
            $form->addButton("§8Top\n§gClassement des îles", 0, "textures/ui/top");
            $form->addButton("§8Warp\n§gListe des warps disponible", 0, "textures/ui/warp");
            $form->addButton("§8Aide\n§gMenu d'aide", 0, "textures/ui/help-icon");
            $form->addButton("§4Quitter", 0, "textures/ui/back-icon");
        }else{
            $form->setTitle("Elonia - Main Menu - Skyblock");
            $form->setContent("§gWelcome to the main menu of EloniaSkyBlock");
            $form->addButton("§8Create\n§gCreate a island", 0, "textures/ui/plus");
            $form->addButton("§8Invitation\n§gJoin a island",0, "textures/ui/invite");
            $form->addButton("§8Islands\n§gList of online islands", 0, "textures/ui/islands");
            $form->addButton("§8Visit\n§gVisit a island", 0, "textures/ui/visit");
            $form->addButton("§8Top\n§gRanking of islands", 0, "textures/ui/top");
            $form->addButton("§8Warp\n§gList of available warps", 0, "textures/ui/warp");
            $form->addButton("§8Help\n§gHelp Menu", 0, "textures/ui/help-icon");
            $form->addButton("§4Exit", 0, "textures/ui/back-icon");
        }
        $form->sendToPlayer($player);
    }

    private static function AboutCommandFr(Player $player, $data): void
    {
        $cmd = self::infoCmdFr($data);
        $form = new SimpleForm(function(Player $player,?int $data){
        });
        $name = $cmd["name"];
        $desc = $cmd["desc"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Aide - Skyblock");
            $form->setContent("§gNom de la commande: §f/is $name\n§gDescription: §f$desc");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Help - Skyblock");
            $form->setContent("§gName of command: §f/is $name\n§gDescription: §f$desc");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function AboutCommandEn(Player $player, $data): void
    {
        $cmd = self::infoCmdEn($data);
        $form = new SimpleForm(function(Player $player,?int $data){
        });
        $name = $cmd["name"];
        $desc = $cmd["desc"];
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Aide - Skyblock");
            $form->setContent("§gNom de la commande: §f/is $name\n§gDescription: §f$desc");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Help - Skyblock");
            $form->setContent("§gName of command: §f/is $name\n§gDescription: §f$desc");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function infoCmdFr($data): ?array
    {
        switch ($data){
            case "create":
                return ["name" => "create", "desc" => "Permet de crée une île."];
            case "ally":
                return ["name" => "ally", "desc" => "Permet de faire une alliance, accepter une alliance ou bien gerer une alliance actuelle.\nUtilisable seulement si vous faîtes partie d'une île."];
            case "bank":
                return ["name" => "bank", "desc" => "Permet d'ajouter/récupérer de l'argent à la banque de l'île (nécessite une permission)\nUtilisable seulement si vous faîtes partie d'une île."];
            case "challenge":
                return ["name" => "challenge", "desc" => "Permet de voir la liste des challenges ainsi que la récompense accordé.\nUtilisable seulement si vous faîtes partie d'une île."];
            case "chat":
                return ["name" => "chat", "desc" => "Permet de parler seulement avec les membres de votre îles ou bien au contraire de parler à tous les joueurs.\nUtilisable seulement si vous faîtes partie d'une île."];
            case "disband":
                return ["name" => "disband", "desc" => "Permet de supprimer son île (nécessite d'être le fondateur de l'île)\nUtilisable seulement si vous faîtes partie d'une île."];
            case "go":
                return ["name" => "go", "desc" => "Permet de se téléportez à son île\nUtilisable seulement si vous faîtes partie d'une île."];
            case "help":
                return ["name" => "help", "desc" => "Permet d'avoir de l'aide sur les commandes disponible"];
            case "invite":
                return ["name" => "invite", "desc" => "Permet d'inviter un joueur ou bien d'accepter une invitation"];
            case "island":
                return ["name" => "island", "desc" => "Permet de voir la liste des îles en ligne"];
            case "leave":
                return ["name" => "leave", "desc" => "Permet de quitter l'île auquel on fais partie\nUtilisable seulement si vous faîtes parie d'une île"];
            case "members":
                return ["name" => "members", "desc" => "Permet d'avoir la liste des joueurs de l'île\nUtilisable seulement si vous faîtes partie d'une île"];
            case "setspawn":
                return ["name" => "setspawn", "desc" => "Permet de définir un point d'apparition sur l'île (nécessite une permission)\nUtilisable seulement si vous faîtes partie d'une île."];
            case "settings":
                return ["name" => "settings", "desc" => "Permet d'obtenir des information sur l'île et la paramétré (nécessite une permission)\nUtilisable seulement si vous faîtes partie d'une île."];
            case "top":
                return ["name" => "top", "desc" => "Permet de savoir qui est top island."];
            case "upgrade":
                return ["name" => "upgrade", "desc" => "Permet d'améliorer des éléments de l'île\nUtilisable seulement si vous faîtes partie d'une île"];
            case "visit":
                return ["name" => "visit", "desc" => "Permet de visiter une île spécifique"];
            case "warp":
                return ["name" => "warp", "desc" => "Permet d'avoir la liste des warp disponible ou bien de crée un warp (seulement si vous faîtes partie d'une île)"];
        }
        return ["name" => "??", "desc" => "Commande inconnue"];
    }

    private static function infoCmdEn($data): ?array
    {
        switch ($data){
            case "create":
                return ["name" => "create", "desc" => "Allows you to create an island."];
            case "ally":
                return ["name" => "ally", "desc" => "Allows you to make an alliance, accept an alliance or manage a current alliance.\nUsable only if you are part of an island."];
            case "bank":
                return ["name" => "bank", "desc" => "Allows you to add / retrieve money from the island bank (requires permission).\nUsable only if you are part of an island."];
            case "challenge":
                return ["name" => "challenge", "desc" => "Allows you to see the list of challenges as well as the reward granted.\nUsable only if you are part of an island."];
            case "chat":
                return ["name" => "chat", "desc" => "Allows you to speak only with members of your island or on the contrary to speak to all players.\nUsable only if you are part of an island."];
            case "disband":
                return ["name" => "disband", "desc" => "Allows you to delete your island (requires you to be the founder of the island)\nOnly usable if you are part of an island."];
            case "go":
                return ["name" => "go", "desc" => "Allows you to teleport to its island \nOnly usable if you are part of an island."];
            case "help":
                return ["name" => "help", "desc" => "Allows you to have help on the commands available"];
            case "invite":
                return ["name" => "invite", "desc" => "Allows you to invite a player or to accept an invitation"];
            case "island":
                return ["name" => "island", "desc" => "Allows you to see the list of islands online"];
            case "leave":
                return ["name" => "leave", "desc" => "Allows you to leave the island you are part of \nOnly usable if you are part of an island"];
            case "members":
                return ["name" => "members", "desc" => "Allows you to have the list of players on the island \nOnly usable if you are part of an island"];
            case "setspawn":
                return ["name" => "setspawn", "desc" => "Allows you to set a spawn point on the island (requires permission) \nUsable only if you are part of an island."];
            case "settings":
                return ["name" => "settings", "desc" => "Allows you to get information about the island and its settings (requires permission) \nUsable only if you are part of an island."];
            case "top":
                return ["name" => "top", "desc" => "Lets know who is top island."];
            case "upgrade":
                return ["name" => "upgrade", "desc" => "Allows you to upgrade elements of the island \nOnly usable if you are part of an island"];
            case "visit":
                return ["name" => "visit", "desc" => "Allows you to visit a specific island"];
            case "warp":
                return ["name" => "warp", "desc" => "Allows you to have the list of available warps or to create a warp (only if you are part of an island)"];
        }
        return ["name" => "??", "desc" => "Unknown Command"];
    }

}