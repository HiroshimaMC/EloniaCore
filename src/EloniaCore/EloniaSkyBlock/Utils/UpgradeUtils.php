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
            case 3:
                return 1;
            case 6:
                return 2;
            case 9:
                return 4;
            case 12:
                return 5;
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
            case 8:
                return 3;
            case 10:
                return 4;
        }
        return 1;
    }

    public static function decodeHoppersLevel(Island $island): int
    {
        switch ($island->getHoppersLimit()){
            case 50:
                return 1;
            case 80:
                return 2;
            case 115:
                return 3;
            case 250:
                return 4;
            case 350:
                return 5;
        }
        return 1;
    }

    public static function decodeSpawnersLevel(Island $island): int
    {
        switch ($island->getSpawnersLimit()){
            case 2:
                return 1;
            case 4:
                return 2;
            case 6:
                return 3;
            case 8:
                return 4;
            case 10:
                return 5;
        }
        return 1;
    }

    public static function decodeChestsLevel(Island $island): int
    {
        switch ($island->getChestLimit()){
            case 64:
                return 1;
            case 92:
                return 2;
            case 128:
                return 3;
            case 254:
                return 4;
            case 500:
                return 5;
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
                $island->setMembersLimit(6);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-MEMBERS", ["old-limit" => 3, "new-limit" => 6]));
                break;
            case 3:
                $island->setMembersLimit(9);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-MEMBERS", ["old-limit" => 6, "new-limit" => 9]));
                break;
            case 4:
                $island->setMembersLimit(12);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-MEMBERS", ["old-limit" => 9, "new-limit" => 12]));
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
                $island->setWarpsLimit(8);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-WARPS", ["old-limit" => 5, "new-limit" => 8]));
                break;
            case 4:
                $island->setWarpsLimit(10);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-WARPS", ["old-limit" => 8, "new-limit" => 10]));
                break;
        }
    }

    public static function upgradeHoppers(Player $player, Island $island, int $lvl): void
    {
        switch ($lvl){
            case 2:
                $island->setHoppersLimit(80);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-HOPPERS", ["old-limit" => 50, "new-limit" => 80]));
                break;
            case 3:
                $island->setHoppersLimit(115);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-HOPPERS", ["old-limit" => 80, "new-limit" => 115]));
                break;
            case 4:
                $island->setHoppersLimit(250);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-HOPPERS", ["old-limit" => 115, "new-limit" => 250]));
                break;
            case 5:
                $island->setHoppersLimit(350);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-HOPPERS", ["old-limit" => 250, "new-limit" => 350]));
                break;
        }
    }

    public static function upgradeSpawners(Player $player, Island $island, int $lvl): void
    {
        switch ($lvl){
            case 2:
                $island->setSpawnersLimit(4);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-SPAWNERS", ["old-limit" => 2, "new-limit" => 4]));
                break;
            case 3:
                $island->setSpawnersLimit(6);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-SPAWNERS", ["old-limit" => 4, "new-limit" => 6]));
                break;
            case 4:
                $island->setSpawnersLimit(8);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-SPAWNERS", ["old-limit" => 6, "new-limit" => 8]));
                break;
            case 5:
                $island->setSpawnersLimit(10);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-SPAWNERS", ["old-limit" => 8, "new-limit" => 10]));
                break;
        }
    }

    public static function upgradeChests(Player $player, Island $island, int $lvl): void
    {
        switch ($lvl){
            case 2:
                $island->setChestLimit(92);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-CHESTS", ["old-limit" => 64, "new-limit" => 92]));
                break;
            case 3:
                $island->setChestLimit(128);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-CHESTS", ["old-limit" => 92, "new-limit" => 128]));
                break;
            case 4:
                $island->setChestLimit(254);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-CHESTS", ["old-limit" => 128, "new-limit" => 254]));
                break;
            case 5:
                $island->setChestLimit(500);
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "UPGRADE-CHESTS", ["old-limit" => 254, "new-limit" => 500]));
                break;
        }
    }
}