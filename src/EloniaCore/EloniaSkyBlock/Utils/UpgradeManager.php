<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\block\Air;
use pocketmine\block\Block;
use pocketmine\block\Coal;
use pocketmine\block\CoalOre;
use pocketmine\block\Cobblestone;
use pocketmine\block\DiamondOre;
use pocketmine\block\EmeraldOre;
use pocketmine\block\GoldOre;
use pocketmine\block\IronOre;
use pocketmine\block\LapisOre;
use pocketmine\block\NetherQuartzOre;
use pocketmine\block\RedstoneOre;
use pocketmine\block\Stone;
use pocketmine\Player;

class UpgradeManager
{

    public static function upgrade(Player $player, Island $island, string $type): void
    {
        switch ($type){
            case "Members":
                $info = self::decodeMembers($island);
                if (Economy::getMoneyMember($player) >= $info["money"]) {
                    Economy::remMoneyMember($player->getName(), $info["money"]);
                    $island->setMembersLimit($info["nextLimit"]);
                    $island->sendMessage("§cIslandChat >> §fLa limite de membres a été améliorer, désormais, vous passez de {$info["limit"]} membres maximum à {$info["nextLimit"]} membres maximum.");
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
                }
                break;
            case "Warps":
                $info = self::decodeWarps($island);
                if (Economy::getMoneyMember($player) >= $info["money"]) {
                    Economy::remMoneyMember($player->getName(), $info["money"]);
                    $island->setWarpsLimit($info["nextLimit"]);
                    $island->sendMessage("§cIslandChat >> §fLa limite de warps a été améliorer, désormais, vous passez de {$info["limit"]} warps maximum à {$info["nextLimit"]} warps maximum.");
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
                }
                break;
            case "Hoppers":
                $info = self::decodeHoppers($island);
                if (Economy::getMoneyMember($player) >= $info["money"]) {
                    Economy::remMoneyMember($player->getName(), $info["money"]);
                    $island->setHoppersLimit($info["nextLimit"]);
                    $island->sendMessage("§cIslandChat >> §fLa limite de hoppers a été améliorer, désormais, vous passez de {$info["limit"]} entonnoirs maximum à {$info["nextLimit"]} entonnoirs maximum.");
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
                }
                break;
            case "Chests":
                $info = self::decodeChest($island);
                if (Economy::getMoneyMember($player) >= $info["money"]) {
                    Economy::remMoneyMember($player->getName(), $info["money"]);
                    $island->setChestLimit($info["nextLimit"]);
                    $island->sendMessage("§cIslandChat >> §fLa limite de coffres a été améliorer, désormais, vous passez de {$info["limit"]} coffres maximum à {$info["nextLimit"]} coffres maximum.");
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
                }
                break;
            case "Spawners":
                $info = self::decodeSpawners($island);
                if (Economy::getMoneyMember($player) >= $info["money"]) {
                    Economy::remMoneyMember($player->getName(), $info["money"]);
                    $island->setSpawnersLimit($info["nextLimit"]);
                    $island->sendMessage("§cIslandChat >> §fLa limite de spawners a été améliorer, désormais, vous passez de {$info["limit"]} spawners maximum à {$info["nextLimit"]} spawners maximum.");
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
                }
                break;
            case "Minions":
                $info = self::decodeMinions($island);
                if (Economy::getMoneyMember($player) >= $info["money"]) {
                    Economy::remMoneyMember($player->getName(), $info["money"]);
                    $island->setMinionsLimit($info["nextLimit"]);
                    $island->sendMessage("§cIslandChat >> §fLa limite de minions a été améliorer, désormais, vous passez de {$info["limit"]} minions maximum à {$info["nextLimit"]} minions maximum.");
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
                }
                break;
        }
    }

    public static function TranslateType(Player $player, string $upgrade): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player)) {
            switch ($upgrade) {
                case "Members":
                    return "Membres";
                case "Warps":
                    return "Warps";
                case "Hoppers":
                    return "Entonnoirs";
                case "Chests":
                    return "Coffres";
                case "Spawners":
                    return "Spawners";
                case "Minions":
                    return "Minions";
            }
        }else{
            return $upgrade;
        }
        return $upgrade;
    }

    public static function decodeLevel(Island $island, string $upgrade): array
    {
        switch ($upgrade) {
            case "Members":
                return self::decodeMembers($island);
            case "Warps":
                return self::decodeWarps($island);
            case "Hoppers":
                return self::decodeHoppers($island);
            case "Chests":
                return self::decodeChest($island);
            case "Spawners":
                return self::decodeSpawners($island);
            case "Minions":
                return self::decodeMinions($island);
        }
        return ["level" => 0, "limit" => 0, "next" => 0, "nextLimit" => 0];
    }

    public static function decodeMembers(Island $island): array
    {
        switch ($island->getMembersLimit()) {
            case 3:
                return ["level" => 1, "limit" => 3, "next" => 2, "nextLimit" => 6, "money" => 150000, "coins" => "soon"];
            case 6:
                return ["level" => 2, "limit" => 6, "next" => 3, "nextLimit" => 9, "money" => 245000, "coins" => "soon"];
            case 9:
                return ["level" => 3, "limit" => 9, "next" => 3, "nextLimit" => 12, "money" => 500000, "coins" => "soon"];
            case 12:
                return ["level" => 4, "limit" => 12, "next" => "Niveaux max", "nextLimit" => 12, "money" => 0, "coins" => "soon"];
        }
        return ["level" => 1, "limit" => 3, "next" => 2, "nextLimit" => 5, "money" => 150000, "coins" => "soon"];
    }

    public static function decodeWarps(Island $island): array
    {
        switch ($island->getWarpsLimit()) {
            case 2:
                return ["level" => 1, "limit" => 2, "next" => 2, "nextLimit" => 5, "money" => 80000, "coins" => "soon"];
            case 5:
                return ["level" => 2, "limit" => 5, "next" => 3, "nextLimit" => 8, "money" => 145000, "coins" => "soon"];
            case 8:
                return ["level" => 3, "limit" => 8, "next" => 3, "nextLimit" => 10, "money" => 215000, "coins" => "soon"];
            case 10:
                return ["level" => 4, "limit" => 10, "next" => "Niveaux max", "nextLimit" => 10, "money" => 0, "coins" => "soon"];
        }
        return ["level" => 1, "limit" => 2, "next" => 2, "nextLimit" => 5, "money" => 80000, "coins" => "soon"];
    }

    public static function decodeHoppers(Island $island): array
    {
        switch ($island->getHoppersLimit()) {
            case 50:
                return ["level" => 1, "limit" => 50, "next" => 2, "nextLimit" => 80, "money" => 128000, "coins" => "soon"];
            case 80:
                return ["level" => 2, "limit" => 80, "next" => 3, "nextLimit" => 115, "money" => 245000, "coins" => "soon"];
            case 115:
                return ["level" => 3, "limit" => 115, "next" => 4, "nextLimit" => 250, "money" => 525000, "coins" => "soon"];
            case 250:
                return ["level" => 4, "limit" => 250, "next" => 5, "nextLimit" => 350, "money" => 525000, "coins" => "soon"];
            case 350:
                return ["level" => 5, "limit" => 350, "next" => "Niveaux max", "nextLimit" => 350, "money" => 525000, "coins" => "soon"];
        }
        return ["level" => 1, "limit" => 50, "next" => 2, "nextLimit" => 80, "money" => 128000, "coins" => "soon"];
    }

    public static function decodeChest(Island $island): array
    {
        switch ($island->getChestLimit()) {
            case 64:
                return ["level" => 1, "limit" => 64, "next" => 2, "nextLimit" => 92, "money" => 50000, "coins" => "soon"];
            case 92:
                return ["level" => 2, "limit" => 92, "next" => 3, "nextLimit" => 128, "money" => 95000, "coins" => "soon"];
            case 128:
                return ["level" => 3, "limit" => 128, "next" => 4, "nextLimit" => 254, "money" => 200000, "coins" => "soon"];
            case 254:
                return ["level" => 4, "limit" => 254, "next" => 5, "nextLimit" => 254, "money" => 600000, "coins" => "soon"];
            case 500:
                return ["level" => 5, "limit" => 500, "next" => "Niveaux max", "nextLimit" => 254, "money" => 0, "coins" => "soon"];
        }
        return ["level" => 1, "limit" => 64, "next" => 2, "nextLimit" => 92, "money" => 50000, "coins" => "soon"];
    }

    public static function decodeSpawners(Island $island): array
    {
        switch ($island->getSpawnersLimit()) {
            case 2:
                return ["level" => 1, "limit" => 2, "next" => 2, "nextLimit" => 4, "money" => 200000, "coins" => "soon"];
            case 4:
                return ["level" => 2, "limit" => 4, "next" => 3, "nextLimit" => 6, "money" => 450000, "coins" => "soon"];
            case 6:
                return ["level" => 3, "limit" => 6, "next" => 4, "nextLimit" => 8, "money" => 800000, "coins" => "soon"];
            case 8:
                return ["level" => 4, "limit" => 8, "next" => 5, "nextLimit" => 10, "money" => 1200000, "coins" => "soon"];
            case 10:
                return ["level" => 5, "limit" => 10, "next" => "Niveau max", "nextLimit" => 10, "money" => 0, "coins" => "soon"];
        }
        return ["level" => 1, "limit" => 2, "next" => 2, "nextLimit" => 4, "money" => 200000, "coins" => "soon"];
    }

    public static function decodeMinions(Island $island): array
    {
        switch ($island->getMinionsLimit()) {
            case 4:
                return ["level" => 1, "limit" => 4, "next" => 2, "nextLimit" => 8, "money" => 120000, "coins" => "soon"];
            case 8:
                return ["level" => 2, "limit" => 8, "next" => 3, "nextLimit" => 12, "money" => 380000, "coins" => "soon"];
            case 12:
                return ["level" => 3, "limit" => 12, "next" => 4, "nextLimit" => 18, "money" => 500000, "coins" => "soon"];
            case 18:
                return ["level" => 4, "limit" => 18, "next" => 5, "nextLimit" => 22, "money" => 500000, "coins" => "soon"];
            case 22:
                return ["level" => 5, "limit" => 22, "next" => "Niveaux max", "nextLimit" => 12, "money" => 0, "coins" => "soon"];
        }
        return ["level" => 1, "limit" => 3, "next" => 2, "nextLimit" => 5, "money" => 120000, "coins" => "soon"];
    }

    public static function OreLvl1(Island $island): Block
    {
        $chance = mt_rand(0, 100);
        chance:
        if ($chance <= 60) {
            if (mt_rand(0, 100) === 1) $island->addBank(5);
            return new Stone();
        }
        if ($chance > 60 && $chance <= 80) {
            if (mt_rand(0, 100) === 1) $island->addBank(5);
            return new CoalOre();
        }
        if ($chance > 80 && $chance <= 100) {
            if (mt_rand(0, 1000) === 1) $island->addBank(5);
            return new Cobblestone();
        }
        goto chance;
    }

    public static function OreLvl2(Island $island): Block
    {
        $chance = mt_rand(0, 100);
        chance:
        if ($chance <= 39) {
            if (mt_rand(0, 90) === 1) $island->addBank(5);
            return new Stone();
        }
        if ($chance > 39 && $chance <= 54) {
            if (mt_rand(0, 90) === 1) $island->addBank(5);
            return new CoalOre();
        }
        if ($chance > 54 && $chance <= 74) {
            if (mt_rand(0, 90) === 1) $island->addBank(5);
            return new Cobblestone();
        }
        if ($chance > 74 && $chance <= 84) {
            if (mt_rand(0, 100) === 1) $island->addBank(7);
            return new LapisOre();
        }
        if ($chance > 84 && $chance <= 100) {
            if (mt_rand(0, 100) === 1) $island->addBank(7);
            return new RedstoneOre();
        }
        goto chance;
    }

    public static function OreLvl3(Island $island): Block
    {
        $chance = mt_rand(0, 100);
        chance:
        if ($chance <= 39) {
            if (mt_rand(0, 80) === 1) $island->addBank(5);
            return new Stone();
        }
        if ($chance > 39 && $chance <= 51) {
            if (mt_rand(0, 80) === 1) $island->addBank(5);
            return new CoalOre();
        }
        if ($chance > 51 && $chance <= 61) {
            if (mt_rand(0, 80) === 1) $island->addBank(5);
            return new Cobblestone();
        }
        if ($chance > 61 && $chance <= 70) {
            if (mt_rand(0, 80) === 1) $island->addBank(7);
            return new LapisOre();
        }
        if ($chance > 70 && $chance <= 79) {
            if (mt_rand(0, 80) === 1) $island->addBank(7);
            return new RedstoneOre();
        }
        if ($chance > 79 && $chance <= 89) {
            if (mt_rand(0, 90) === 1) $island->addBank(9);
            return new IronOre();
        }
        if ($chance > 89 && $chance <= 100) {
            if (mt_rand(0, 90) === 1) $island->addBank(9);
            return new GoldOre();
        }
        goto chance;
    }

    public static function OreLvl4(Island $island): Block
    {
        $chance = mt_rand(0, 100);
        chance:
        if ($chance <= 29) {
            if (mt_rand(0, 70) === 1) $island->addBank(5);
            return new Stone();
        }
        if ($chance > 29 && $chance <= 41) {
            if (mt_rand(0, 70) === 1) $island->addBank(5);
            return new CoalOre();
        }
        if ($chance > 41 && $chance <= 51) {
            if (mt_rand(0, 70) === 1) $island->addBank(5);
            return new Cobblestone();
        }
        if ($chance > 51 && $chance <= 58) {
            if (mt_rand(0, 70) === 1) $island->addBank(7);
            return new LapisOre();
        }
        if ($chance > 58 && $chance <= 66) {
            if (mt_rand(0, 70) === 1) $island->addBank(7);
            return new RedstoneOre();
        }
        if ($chance > 66 && $chance <= 74) {
            if (mt_rand(0, 70) === 1) $island->addBank(9);
            return new IronOre();
        }
        if ($chance > 74 && $chance <= 84) {
            if (mt_rand(0, 70) === 1) $island->addBank(9);
            return new GoldOre();
        }
        if ($chance > 84 && $chance <= 91) {
            if (mt_rand(0, 80) === 1) $island->addBank(11);
            return new DiamondOre();
        }
        if ($chance > 91 && $chance <= 100) {
            if (mt_rand(0, 80) === 1) $island->addBank(11);
            return new NetherQuartzOre();
        }
        goto chance;
    }

    public static function OreLvl5(Island $island): Block
    {
        $chance = mt_rand(0, 100);
        chance:
        if ($chance <= 29) {
            if (mt_rand(0, 50) === 1) $island->addBank(5);
            return new Stone();
        }
        if ($chance > 29 && $chance <= 41) {
            if (mt_rand(0, 50) === 1) $island->addBank(5);
            return new CoalOre();
        }
        if ($chance > 41 && $chance <= 51) {
            if (mt_rand(0, 50) === 1) $island->addBank(5);
            return new Cobblestone();
        }
        if ($chance > 51 && $chance <= 58) {
            if (mt_rand(0, 50) === 1) $island->addBank(7);
            return new LapisOre();
        }
        if ($chance > 58 && $chance <= 66) {
            if (mt_rand(0, 50) === 1) $island->addBank(7);
            return new RedstoneOre();
        }
        if ($chance > 66 && $chance <= 74) {
            if (mt_rand(0, 50) === 1) $island->addBank(9);
            return new IronOre();
        }
        if ($chance > 74 && $chance <= 84) {
            if (mt_rand(0, 50) === 1) $island->addBank(9);
            return new GoldOre();
        }
        if ($chance > 84 && $chance <= 91) {
            if (mt_rand(0, 50) === 1) $island->addBank(11);
            return new DiamondOre();
        }
        if ($chance > 91 && $chance <= 97) {
            if (mt_rand(0, 50) === 1) $island->addBank(11);
            return new NetherQuartzOre();
        }
        if ($chance > 97 && $chance <= 100) {
            if (mt_rand(0, 70) === 1) $island->addBank(15);
            return new EmeraldOre();
        }
        goto chance;
    }

    public static function decodeOre(Island $island)
    {
        switch ($island->getOreUpgrade()) {
            case 1:
                return ["level" => 1, "nextlevel" => 2, "unlock" => "  - Lapis\n  - Redstone", "money" => 120000, "coins" => "soon"];
            case 2:
                return ["level" => 2, "nextlevel" => 3, "unlock" => "  - Fer\n  - Or", "money" => 320000, "coins" => "soon"];
            case 3:
                return ["level" => 3, "nextlevel" => 4, "unlock" => "  - Diamant\n  - Quartz", "money" => 620000, "coins" => "soon"];
            case 4:
                return ["level" => 4, "nextlevel" => 5, "unlock" => "  - Émeraude", "money" => 800000, "coins" => "soon"];
            case 5:
                return ["level" => 5, "nextlevel" => 5, "unlock" => "  - Niveaux max", "money" => 0, "coins" => "soon"];
        }
        return ["level" => 1, "nextlevel" => 2, "unlock" => "", "money" => 120000, "coins" => "soon"];
    }

    public static function upgradeOre(Player $player, Island $island)
    {
        $info = self::decodeOre($island);
        if (Economy::getMoneyMember($player) >= $info["money"]) {
            Economy::remMoneyMember($player->getName(), $info["money"]);
            $island->setOreUpgrade($info["nextlevel"]);
            $island->sendMessage("§cIslandChat >> §fLe générateur à minerais est améliorer, vous avez débloqué les block suivants:\n{$info["unlock"]}\nEt les chances d'apparition de minerais ont été augmenté !");
        }else{
            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-MONEY"));
        }
    }
}
