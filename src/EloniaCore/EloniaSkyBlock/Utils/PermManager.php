<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\Player;

class PermManager
{
    public static function hasPerm(Player $player, string $perm): bool
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $island = $elonien->getIsland();
        switch ($elonien->getRank()){
            case 0:
                return $island->hasMemberPerm($perm);
            case 1:
                return $island->hasOfficierPerm($perm);
            case 2:
                return $island->hasLeaderPerm($perm);
            case 3:
                return true;
        }
        return false;
    }

    public static function TranslatePerm(Player $player, string $perm): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            switch ($perm) {
                case "interact":
                    return "Interragir (coffres, boutons, etc...)";
                case "place":
                    return "Poser des blocks";
                case "break":
                    return "Casser des blocks";
                case "deposit-money":
                    return "Déposer de l'argent (banque)";
                case "recup-money":
                    return "Récupérer de l'argent (banque)";
                case "name":
                    return "Changer le nom de l'île";
                case "desc":
                    return "Changer la description de l'île";
                case "status":
                    return "Changer le status de l'île";
                case "reset":
                    return "Réinitialiser l'île";
                case "kick":
                    return "Bannir/Exclure un membre";
                case "promote":
                    return "Promouvoir/Rétrograder un membre";
                case "perms":
                    return "Modifier les permission d'un grade";
                case "invite":
                    return "Inviter un joueur";
                case "warps":
                    return "Gerer les warps";
                case "setspawn":
                    return "Definir le spawn de l'île";
            }
        }else{
            switch ($perm) {
                case "interact":
                    return "Interact (chests, button and other)";
                case "place":
                    return "Place blocks";
                case "break":
                    return "Break blocks";
                case "deposit-money":
                    return "Deposit money in the bank";
                case "recup-money":
                    return "Take money in the bank";
                case "name":
                    return "Change the island name";
                case "desc":
                    return "Change the island description ";
                case "status":
                    return "Change the island status";
                case "reset":
                    return "Reset island";
                case "kick":
                    return "Ban/kick a member";
                case "promote":
                    return "Promote/demote a member";
                case "perms":
                    return "Edit grade permissions";
                case "invite":
                    return "Invite a player";
                case "warps":
                    return "Manage warps";
                case "setspawn":
                    return "Set the spawn of island";
            }
        }
        return "??";
    }

}