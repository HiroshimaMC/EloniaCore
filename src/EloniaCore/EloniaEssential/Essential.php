<?php


namespace EloniaCore\EloniaEssential;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaEssential\Commands\AreneCommand;
use EloniaCore\EloniaEssential\Commands\AtmCommand;
use EloniaCore\EloniaEssential\Commands\ClearCommand;
use EloniaCore\EloniaEssential\Commands\CraftCommand;
use EloniaCore\EloniaEssential\Commands\DayCommand;
use EloniaCore\EloniaEssential\Commands\DecraftCommand;
use EloniaCore\EloniaEssential\Commands\DelEventCommand;
use EloniaCore\EloniaEssential\Commands\EcCommand;
use EloniaCore\EloniaEssential\Commands\EchangeRoom;
use EloniaCore\EloniaEssential\Commands\EndCommand;
use EloniaCore\EloniaEssential\Commands\EventCommand;
use EloniaCore\EloniaEssential\Commands\FeedCommand;
use EloniaCore\EloniaEssential\Commands\FlyCommand;
use EloniaCore\EloniaEssential\Commands\ForceClear;
use EloniaCore\EloniaEssential\Commands\FurnaceAllCommand;
use EloniaCore\EloniaEssential\Commands\FurnaceCommand;
use EloniaCore\EloniaEssential\Commands\HealCommand;
use EloniaCore\EloniaEssential\Commands\InformationCommand;
use EloniaCore\EloniaEssential\Commands\LeaderboardCommand;
use EloniaCore\EloniaEssential\Commands\ListCommand;
use EloniaCore\EloniaEssential\Commands\NickCommand;
use EloniaCore\EloniaEssential\Commands\NightCommand;
use EloniaCore\EloniaEssential\Commands\RCommand;
use EloniaCore\EloniaEssential\Commands\RepairAllCommand;
use EloniaCore\EloniaEssential\Commands\RepairCommand;
use EloniaCore\EloniaEssential\Commands\SetEventCommand;
use EloniaCore\EloniaEssential\Commands\SetSpawnCommand;
use EloniaCore\EloniaEssential\Commands\SpawnCommand;
use EloniaCore\EloniaEssential\Commands\StatCommand;
use EloniaCore\EloniaEssential\Commands\TellCommand;
use EloniaCore\EloniaEssential\Commands\TimeBoss;
use EloniaCore\EloniaEssential\Commands\TimeClear;
use EloniaCore\EloniaEssential\Commands\WarpCommand;
use EloniaCore\EloniaEssential\Commands\XYZCommand;
use EloniaCore\EloniaEssential\Entities\LeaderCredit;
use EloniaCore\EloniaEssential\Entities\LeaderKill;
use EloniaCore\EloniaEssential\Entities\LeaderMoney;
use EloniaCore\EloniaEssential\Entities\LeaderVote;
use EloniaCore\EloniaEssential\Listeners\General;
use EloniaCore\EloniaEssential\Listeners\Message;
use EloniaCore\EloniaEssential\Tasks\AtmTask;
use EloniaCore\EloniaEssential\Tasks\BroadcastMessage;
use EloniaCore\EloniaEssential\Tasks\ClearLag;
use EloniaCore\EloniaEssential\Tasks\CombatTask;
use EloniaCore\EloniaSkyBlock\Utils\ShopManager;
use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\level\Position;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class Essential
{
    private static Config $data;
    private static Config $messages;
    public static array $inCombat = [];
    public static array $combatMessage;
    private static array $deathMessage;
    public static array $msg = [];
    public static Config $topkill;
    public static Config $atmData;
    public static array $atm = [];
    private static Config $easterEgg;
    public static array $time = [];
    private EloniaCore $core;

    public static bool $event = false;
    private array $broadcastMessage;
    private array $clearLagMessage;
    public array $warps = [];
    private Config $day;
    private array $reward = [];
    public int $jour;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaEssential.....§e|");
        $this->initData();
        $this->initEntities();
        Server::getInstance()->getPluginManager()->registerEvents(new General($this), $this->core);
        Server::getInstance()->getPluginManager()->registerEvents(new Message($this), $this->core);
        $core->getScheduler()->scheduleRepeatingTask(new BroadcastMessage($this->broadcastMessage), 20*60*7);
        $core->getScheduler()->scheduleRepeatingTask(new AtmTask(), 20*60);
        $core->getScheduler()->scheduleRepeatingTask(new ClearLag($this->clearLagMessage), 20);
        $core->getScheduler()->scheduleRepeatingTask(new CombatTask(), 20);
        Server::getInstance()->getCommandMap()->unregister(Server::getInstance()->getCommandMap()->getCommand("list"));
        Server::getInstance()->getCommandMap()->unregister(Server::getInstance()->getCommandMap()->getCommand("tell"));
        Server::getInstance()->getCommandMap()->registerAll("Elonia", [
            new SetSpawnCommand($this->core),
            new SpawnCommand($this->core),
            new SetEventCommand($this->core),
            new EventCommand($this->core),
            new DelEventCommand($this->core),
            new AreneCommand($this->core),
            new DayCommand($this->core),
            new NightCommand($this->core),
            new HealCommand($this->core),
            new FeedCommand($this->core),
            new TimeClear($this->core),
            new ForceClear($this->core, $this->clearLagMessage),
            new XYZCommand($this->core),
            new ListCommand("list"),
            new ClearCommand($this->core),
            new EchangeRoom($this->core),
            new EndCommand($this->core),
            new TimeBoss($this->core),
            new RepairCommand($this->core),
            new RepairAllCommand($this->core),
            new CraftCommand($this->core),
            new NickCommand($this->core),
            new DecraftCommand($this->core),
            new FurnaceAllCommand($this->core),
            new FurnaceCommand($this->core),
            new EcCommand($this->core),
            new FlyCommand($this->core),
            new TellCommand("tell"),
            new RCommand($this->core),
            new WarpCommand($this->core),
            new AtmCommand($this->core),
            new LeaderboardCommand($this->core),
            new InformationCommand($this->core),
            new StatCommand($this->core)
        ]);
    }

    public static function setSpawn(Position $pos): void
    {
        $x = $pos->getX();
        $z = $pos->getZ();
        $y = $pos->getY();
        $level = $pos->getLevel()->getName();
        self::$data->set("spawn", "$x:$z:$y:$level");
        self::$data->save();
    }

    public static function getSpawn(): Position
    {
        if(self::$data->get("spawn")){
            $spawn = explode(":", self::$data->get("spawn"));
            $x = $spawn[0];
            $z = $spawn[1];
            $y = $spawn[2];
            $level = Server::getInstance()->getLevelByName($spawn[3]);
            return new Position($x, $y, $z, $level);
        }
        return Server::getInstance()->getDefaultLevel()->getSpawnLocation();
    }

    public static function setEvent(Position $pos): void
    {
        $x = $pos->getX();
        $z = $pos->getZ();
        $y = $pos->getY();
        $level = $pos->getLevel()->getName();
        self::$data->set("event", "$x:$z:$y:$level");
        self::$data->save();
    }

    public static function getEvent(): Position
    {
        $spawn = explode(":", self::$data->get("event"));
        $x = $spawn[0];
        $z = $spawn[1];
        $y = $spawn[2];
        $level = Server::getInstance()->getLevelByName($spawn[3]);
        return new Position($x, $y, $z, $level);
    }
    
    public static function getWhitelistMessage(): string 
    {
        return (string)self::$messages->get("whitelist") ?? "Le serveur est en maintenance !";
    }

    private function initData(): void
    {
        @mkdir("EloniaData");
        @mkdir("EloniaData/Essential");
        self::$atmData = new Config("EloniaData/Essential/atm.json", Config::JSON);
        self::$data = new Config("EloniaData/Essential/data.json", Config::JSON);
        self::$messages = new Config("EloniaData/Essential/messages.yml", Config::YAML, [
            "whitelist" => "§f- §eLa V5 est en développement, on reviens bientôt ! §f-",
            "BroadcastMessage" => ["Message1", "Message2"],
            "ClearLagMessage" => ["{count} entity clear", "{time} avant le prochain clear"],
            "CombatMessage" => ["Vous êtes en combat, attendez {time}.", "Vous n'êtes plus en combat", "Vous ne pouvez pas utiliser cette commande en combat"],
            "DeathMessage" => ["§g{player} §fà été tué par §g{player}", "§g{player} §fs'est cassé les 2 jambes", "§g{player} §fs'est fais ensorceler", "§g{player} §fs'est fais exploser", "§g{player} §fs'est fais tué par §g{mob}", "§g{player} §fest aller nager trop loin", "§g{player} §fà essayer de nager dans la lave", "§g{player} §fà suffoquer", "§g{player} §fà oublier de se nourrir", "§g{player} §fs'est fais piquer par un cactus"]
        ]);
        $this->broadcastMessage = self::$messages->get("BroadcastMessage");
        $this->clearLagMessage = self::$messages->get("ClearLagMessage");
        self::$deathMessage = self::$messages->get("DeathMessage");
        self::$combatMessage = self::$messages->get("CombatMessage");
        self::$topkill = new Config("EloniaData/Essential/kill.json", Config::JSON);
        $this->warps = json_decode(file_get_contents("EloniaData/Essential/data.json"), true)["warps"];
        self::$easterEgg = new Config("EloniaData/Essential/easteregg.json", Config::JSON);
        $this->day = new Config("EloniaData/Essential/rewardDay.json", Config::JSON, [
            "day" => 1
        ]);
        $this->jour = $this->day->get("day");
        $this->reward = json_decode(file_get_contents("EloniaData/Essential/reward.json"), true);
        ShopManager::$players = json_decode(file_get_contents("EloniaData/Shop/data.json"), true);
    }

    /**
     * @return Config
     */
    public static function getTopkill(): Config
    {
        return self::$topkill;
    }

    /**
     * @return Config
     */
    public static function getEasterEgg(): Config
    {
        return self::$easterEgg;
    }

    public static function setInCombat(Player $entity): void
    {
        $message = str_replace("{time}", 15, self::$combatMessage[0]);
        if (isset(self::$inCombat[$entity->getName()])){
            if (time()- self::$inCombat[$entity->getName()] > 15){
                $entity->sendMessage($message);
            }
        }else $entity->sendMessage($message);
        self::$inCombat[$entity->getName()] = time();
    }

    public static function getDeathMessage(): array
    {
        return self::$deathMessage;
    }

    public static function getStatFor(string $name): ?array
    {
        if (file_exists("EloniaData/players/$name.json")){
            $nameA = strtolower($name);
            $data = json_decode(file_get_contents("EloniaData/players/$nameA.json"), true);
            return ["name" => $name, "groups" => EloniaCore::getInstance()->getGroups()->getOfflinePlayerGroup($name), "is" => $is ?? "Aucune", "time" => self::timePass($data["timing"]), "money" => Economy::getOfflineMoney($name), "credits" => Economy::getOfflineCredit($name), "votePoint" => $data["pointVote"], "vote" => $data["vote"], "kill" => self::$topkill->get($name), "mort" => $data["dead"], "boss" => $data["boss"]];
        }else return null;
    }

    private static function timePass(int $int): string
    {
        $retour = [];
        $retour["day"] = floor($int / 86400);
        $hourSec = $int % 86400;
        $retour["hour"] = floor($hourSec / 3600);
        $minuteSec = $hourSec % 3600;
        $retour["minute"] = floor($minuteSec / 60);
        $remainingSec = $minuteSec % 60;
        $retour["second"] = ceil($remainingSec);
        if ($retour["day"] != 0 && $retour["hour"] != 0 && $retour["minute"] != 0) return "{$retour["day"]}j, {$retour["hour"]}h, {$retour["minute"]}m";
        if ($retour["hour"] != 0 && $retour["minute"] != 0 ) return "{$retour["hour"]}h, {$retour["minute"]}m";
        if ($retour["minute"] != 0) return "{$retour["minute"]}m";
        return "{$retour["second"]} secondes";
    }

    public function save(): void
    {
        self::$data->set("warps", $this->warps);
        $this->day->set("day", $this->jour);
        self::$data->save();
        foreach (self::$atm as $name => $item){
            self::$atmData->set($name, $item);
            self::$atmData->save();
        }
        file_put_contents("EloniaData/Shop/data.json", json_encode(ShopManager::$players));
    }

    public function checkReward(Player $player): bool
    {
        $name = $player->getName();
        if (isset($this->reward[$name])){
            if ($this->reward[$name] <= time()){
                return true;
            }else{
                $time = $this->calculTime($this->reward[$name]);
                $player->sendMessage("§f[§gE§f] Vous ne pouvez pas récupérer votre récompense journalière avant $time");
                return false;
            }
        }else return true;
    }

    private function initEntities(): void
    {
        Entity::registerEntity(LeaderKill::class, true, ["killtop"]);
        Entity::registerEntity(LeaderCredit::class, true, ["credittop"]);
        Entity::registerEntity(LeaderVote::class, true, ["votetop"]);
        Entity::registerEntity(LeaderMoney::class, true, ["moneytop"]);
    }

    private function calculTime(int $time): string
    {
        $timex = $time;
        $diff = abs($timex - time());
        $retour = array();

        $tmp = $diff;
        $retour['second'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['second']) /60 );
        $retour['minute'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['minute'])/60 );
        $retour['hour'] = $tmp % 24;

        $tmp = floor( ($tmp - $retour['hour'])  /24 );
        $retour['day'] = $tmp;
        if ($retour["day"] != 0 && $retour["hour"] != 0 && $retour["minute"] != 0) return "{$retour["day"]}j, {$retour["hour"]}h, {$retour["minute"]}m";
        if ($retour["hour"] != 0 && $retour["minute"] != 0 ) return "{$retour["hour"]}h, {$retour["minute"]}m";
        if ($retour["minute"] != 0) return "{$retour["minute"]}m";
        return "{$retour["second"]} secondes";
    }

    public function giveRewardTo(Player $player): void
    {
        $this->reward[$player->getName()] = time()+60*60*24;
        $itemCompacted = $this->day->get($this->jour);
        $itemDecompress = explode(":", $itemCompacted);
        $item = Item::get($itemDecompress[0], $itemDecompress[1], $itemDecompress[2]);
        $player->getInventory()->addItem($item);
        $player->sendMessage("§f[§gE§f] Vous avez reçu votre récompense journalière, revenez dans 24H.");
    }

}