<?php


namespace EloniaCore\managers;


use EloniaCore\ApiBossBar\DiverseBossBar;
use EloniaCore\commands\GiveItem;
use EloniaCore\commands\QuestCommand;
use EloniaCore\events\QuestEvent;
use EloniaCore\Main;
use pocketmine\command\ConsoleCommandSender;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class QuestManager
{
    /**
     * @var DiverseBossBar
     * BossBar pour le monde Ile
     */
    public static $bari;

    /**
     * @var DiverseBossBar
     * Bossbar pour le monde Spawn
     */
    public static $bar;

    /**
     * @var Main
     */
    private $m;

    public function __construct(Main $main)
    {
        $this->m = $main;
        self::register();
        self::$bar = (new DiverseBossBar());
        self::$bari = (new DiverseBossBar());
    }

    /*
     * Class de l'API special quete (Monde Spawn).
     */

    public function register()
    {
        $this->m->getServer()->getCommandMap()->register("EloniaCore", new QuestCommand($this->m));
        $this->m->getServer()->getCommandMap()->register("EloniaCore", new GiveItem($this->m));
        $this->m->getServer()->getPluginManager()->registerEvents(new QuestEvent(), $this->m);

    }

    public static function getQuestName($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $name = $data->get("name");
        return $name;
    }

    public static function getQuestEvent($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $event = $data->get("event");
        return $event;

    }

    public static function getQuestObjectif($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $obj = $data->get("objectif");
        return $obj;
    }

    public static function getObjetifPourcentage($questid, $member)
    {

        $objtotal = self::getQuestObjectif($questid);
        $objmember = self::getMemberObj($member);
        if ($objmember === 0){
            $obj = 1;
            $pourcentage = ($obj / $objtotal) * 100;
            return $pourcentage;
        }else{
            $pourcentage = ($objmember / $objtotal) * 100;
            return $pourcentage;
        }
    }

    public static function createQuest(Player $player, $questid, $questname, $objectifTxt, $objetcif, $event, $id, $rcommande, $rid, $world)
    {
        if ($world === "Spawn"){
            $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML, [
                "name" => $questname,
                "id" => $questid,
                "event" => $event,
                "item" => ["id" => (int)$id, "meta" => 0],
                "objectif" => (int)$objetcif,
                "objectif-txt" => $objectifTxt,
                "recompense" => ["commande" => $rcommande, "item" => ["id" => (int)$rid, "meta" => 0]],
                "monde" => $world
            ]);
            $data->save();
            $player->sendMessage("[§6Quest§r] La $questid, au nom de : $questname à bien été crée .");
        }else{
            $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML, [
                "name" => $questname,
                "id" => $questid,
                "event" => $event,
                "item" => ["id" => (int)$id, "meta" => 0],
                "objectif" => (int)$objetcif,
                "objectif-txt" => $objectifTxt,
                "recompense" => ["commande" => $rcommande, "item" => ["id" => (int)$rid, "meta" => 0]],
                "monde" => $world
            ]);
            $data->save();
            $player->sendMessage("[§6Quest§r] La $questid, au nom de : $questname à bien été crée .");
        }
    }

    public static function sendRewardQuest(Player $pl, $questid)
    {


        $name = strtolower($pl->getName());
        $datamembre = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML);
        $oldquest = $datamembre->get("quest-spawn");
        $data = explode("-", $oldquest);
        $newquest = $data[1] +1;
        $datamembre->set("quest-spawn", "quest-$newquest");
        $datamembre->save();

        $questitems = self::getQuestRewId($questid);
        $questcmd = self::getQuestCommand($questid);
        if (!$questitems == null){
            $questmeta = self::getQuestRewMeta($questid);
            #$count = self::getQuestRewCount($questid);
            $pl->getInventory()->addItem(Item::get($questitems, $questmeta, 1));
        }
        if (!$questcmd == null){
            $questcmdwithplayer = str_replace("{name}", $pl->getName(), $questcmd);
            Server::getInstance()->dispatchCommand(new ConsoleCommandSender(), $questcmdwithplayer);
        }
        self::addBossBarr($pl, "quest-$newquest");
    }

    public static function getQuestObjId($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $id = $data->get("item")["id"];
        return $id;
    }

    public static function getQuestObjectifTxt($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $txt = $data->get("objectif-txt");
        return $txt;
    }

    public static function getMemberObj(Player $member)
    {
        $name = strtolower($member->getName());
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML);
        $obj = $data->get("objectif-spawn");
        return $obj;
    }

    private static function getQuestCommand($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $cmd = $data->get("recompense")["commande"];
        return $cmd;
    }

    public static function getQuestObjMeta($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $meta = $data->get("item")["meta"];
        return $meta;
    }

    private static function getQuestRewMeta($questid) : int
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $meta = $data->get("recompense")["item"]["meta"];
        return $meta;
    }

    public static function addBossBarr(Player $pl, $questid)
    {
        $questname = self::getQuestName($questid);
        $objectif = self::getQuestObjectifTxt($questid);
        $mobj = self::getMemberObj($pl);
        $qobj = self::getQuestObjectif($questid);
        if (!self::getObjetifPourcentage($questid, $pl) === 0){
            $p2 = (self::getObjetifPourcentage($questid, $pl))/100;
            self::$bar->setTitleFor([$pl],"§6$questname §e- §6$objectif §e- §6$mobj §e/§6$qobj")->setPercentageFor([$pl], $p2)->addPlayer($pl);
        }else{
            $p2 = 0;
            self::$bar->setTitleFor([$pl],"§6$questname §e- §6$objectif §e- §6$mobj §e/§6$qobj")->setPercentageFor([$pl], $p2)->addPlayer($pl);
        }
    }

    private static function getQuestRewCount($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $count = $data->get("recompense")["item"]["count"];
        return $count;
    }

    public static function getQuestRewId($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Spawn/$questid.yml", Config::YAML);
        $id = $data->get("recompense")["item"]["id"];
        return $id;
    }


    /*
     * QuestAPI pour les monde des joueurs ( Ile )
     */

    public static function getQuestNameIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $name = $data->get("name");
        return $name;
    }

    public static function getQuestEventIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $event = $data->get("event");
        return $event;

    }

    public static function getQuestObjectifIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $obj = $data->get("objectif");
        return $obj;
    }

    public static function getObjetifPourcentageIle($questid, $member)
    {

        $objtotal = self::getQuestObjectifIle($questid);
        $objmember = self::getMemberObjIle($member);
        if ($objmember === 0){
            $obj = 1;
        $pourcentage = ($obj / $objtotal) * 100;
        return $pourcentage;
        }else{
            $pourcentage = ($objmember / $objtotal) * 100;
            return $pourcentage;
        }
    }

    public static function sendRewardQuestIle(Player $pl, $questid)
    {


        $name = strtolower($pl->getName());
        $datamembre = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML);
        $oldquest = $datamembre->get("quest-ile");
        $data = explode("-", $oldquest);
        $newquest = $data[1] +1;
        $datamembre->set("quest-ile", "quest-$newquest");
        $datamembre->save();

        $questitems = self::getQuestRewIdIle($questid);
        $questcmd = self::getQuestCommandIle($questid);
        if (!$questitems == null){
            $questmeta = self::getQuestRewMetaIle($questid);
            #$count = self::getQuestRewCount($questid);
            $pl->getInventory()->addItem(Item::get($questitems, $questmeta, 1));
        }
        if (!$questcmd == null){
            $questcmdwithplayer = str_replace("{name}", $pl->getName(), $questcmd);
            Server::getInstance()->dispatchCommand(new ConsoleCommandSender(), $questcmdwithplayer);
        }
        self::addBossBarrIle($pl, "quest-$newquest");
    }

    public static function getQuestObjIdIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $id = $data->get("item")["id"];
        return $id;
    }

    public static function getQuestObjectifTxtIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $txt = $data->get("objectif-txt");
        return $txt;
    }

    public static function getMemberObjIle(Player $member)
    {
        $name = strtolower($member->getName());
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML);
        $obj = $data->get("objectif-ile");
        return $obj;
    }

    private static function getQuestCommandIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $cmd = $data->get("recompense")["commande"];
        return $cmd;
    }

    public static function getQuestObjMetaIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $meta = $data->get("item")["meta"];
        return $meta;
    }

    private static function getQuestRewMetaIle($questid) : int
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $meta = $data->get("recompense")["item"]["meta"];
        return $meta;
    }

    public static function addBossBarrIle(Player $pl, $questid)
    {
        $questname = self::getQuestNameIle($questid);
        $objectif = self::getQuestObjectifTxtIle($questid);
        $mobj = self::getMemberObjIle($pl);
        $qobj = self::getQuestObjectifIle($questid);
            $p2 = (self::getObjetifPourcentageIle($questid, $pl))/100;
            self::$bari->setTitleFor([$pl],"§6$questname §e- §6$objectif §e- §6$mobj §e/§6$qobj")->setPercentageFor([$pl], $p2)->addPlayer($pl);
    }

    private static function getQuestRewCountIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $count = $data->get("recompense")["item"]["count"];
        return $count;
    }

    public static function getQuestRewIdIle($questid)
    {
        $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/Ile/$questid.yml", Config::YAML);
        $id = $data->get("recompense")["item"]["id"];
        return $id;
    }

}