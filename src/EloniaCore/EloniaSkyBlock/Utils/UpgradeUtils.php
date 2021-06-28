<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\Player;

class UpgradeUtils
{

    public static function decodeMembersLevel(Island $island): int
    {
        switch ($island->getMembersLimit()){
            case 2:
                return 1;
            case 5:
                return 2;
            case 10:
                return 3;
        }
        return 1;
    }

    public static function decodeWarpsLevel(Island $island): int
    {
        switch ($island->getWarpsLimit()){
            case 2:
                return 1;
            case 5:
                return 2;
            case 10:
                return 3;
        }
        return 1;
    }

    public static function decodeHoppersLevel(Island $island): int
    {
        switch ($island->getHoppersLimit()){
            case 2:
                return 1;
            case 5:
                return 2;
            case 10:
                return 3;
        }
        return 1;
    }

    public static function decodeSpawnersLevel(Island $island): int
    {
        switch ($island->getMembersLimit()){
            case 2:
                return 1;
            case 5:
                return 2;
            case 10:
                return 3;
        }
        return 1;
    }

    public static function decodeChestsLevel(Island $island): int
    {
        switch ($island->getMembersLimit()){
            case 2:
                return 1;
            case 5:
                return 2;
            case 10:
                return 3;
        }
        return 1;
    }

    public static function decodeMinionsLevel(Island $island): int
    {
        switch ($island->getMembersLimit()){
            case 2:
                return 1;
            case 5:
                return 2;
            case 10:
                return 3;
        }
        return 1;
    }

    public static function upgradeMembers(Player $player, Island $island, int $lvl): void
    {
        switch ($lvl){
            case 2:
                $island->setMembersLimit(5);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-MEMBERS", ["old-limit" => 2, "new-limit" => 5]));
                break;
            case 3:
                $island->setMembersLimit(10);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-MEMBERS", ["old-limit" => 5, "new-limit" => 10]));
                break;
        }
    }

    public static function upgradeWarps(Player $player, Island $island, int $lvl): void
    {
        switch ($lvl){
            case 2:
                $island->setWarpsLimit(5);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-WARPS", ["old-limit" => 2, "new-limit" => 5]));
                break;
            case 3:
                $island->setWarpsLimit(10);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-WARPS", ["old-limit" => 5, "new-limit" => 10]));
                break;
        }
    }
}