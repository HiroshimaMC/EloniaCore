<?php


namespace EloniaCore;


use pocketmine\entity\Entity;
use pocketmine\level\Level;
use pocketmine\Server;
use pocketmine\utils\Config;
use revivalpmmp\pureentities\entity\monster\walking\Zombie;
use revivalpmmp\pureentities\PureEntities;

class API
{
    public static function getHealhMob($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $health = $data->get($minemob)[$namemob]["vie"];
        return $health;
    }

    public static function getDamageMob($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $d = $data->get($minemob)[$namemob]["degat"];
        return $d;
    }

    public static function getSpeedMob($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $d = $data->get($minemob)[$namemob]["speed"];
        return $d;
    }

    public static function getDropMob($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $d = $data->get($minemob)[$namemob]["id"];
        return $d;
    }

    public static function getDropMMob($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $d = $data->get($minemob)[$namemob]["meta"];
        return $d;
    }

    public static function getDropCMob($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $d = $data->get($minemob)[$namemob]["count"];
        return $d;
    }

    public static function getMaxChance($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        $d = $data->get($minemob)[$namemob]["maxchance"];
        return $d;
    }

    public static function getMinChance($namemob, $minemob)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        return $data->get($minemob)[$namemob]["chance"];
    }

    public static function getPos1X() : int
    {
        $config = new Config(Main::getInstance()->getDataFolder()."elonia.yml", Config::YAML);
        return $config->get("protection")["pos1"]["x"];
    }

    public static function getPos2X()
    {
        $config = new Config(Main::getInstance()->getDataFolder()."elonia.yml", Config::YAML);
        return $config->get("protection")["pos2"]["x"];
    }

    public static function getPos1Y()
    {
        $config = new Config(Main::getInstance()->getDataFolder()."elonia.yml", Config::YAML);
        return $config->get("protection")["pos1"]["y"];
    }

    public static function getPos2Y()
    {
        $config = new Config(Main::getInstance()->getDataFolder()."elonia.yml", Config::YAML);
        return $config->get("protection")["pos2"]["y"];
    }

    public static function getPos1Z()
    {
        $config = new Config(Main::getInstance()->getDataFolder()."elonia.yml", Config::YAML);
        return $config->get("protection")["pos1"]["z"];
    }

    public static function getPos2Z()
    {
        $config = new Config(Main::getInstance()->getDataFolder()."elonia.yml", Config::YAML);
        return $config->get("protection")["pos2"]["z"];
    }
}