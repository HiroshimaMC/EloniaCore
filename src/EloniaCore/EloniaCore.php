<?php


namespace EloniaCore;


use EloniaCore\EloniaBoard\Scoreboard;
use EloniaCore\EloniaBoss\Boss;
use EloniaCore\EloniaBox\Box;
use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaChat\EloniaChat;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaEssential\Entities\DropBox;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaEvents\Events;
use EloniaCore\EloniaGroups\Groups;
use EloniaCore\EloniaKits\Kits;
use EloniaCore\EloniaMine\Mine;
use EloniaCore\EloniaMob\Mob;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaQuest\Quest;
use EloniaCore\EloniaShop\Shop;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\ChallengeManager;
use EloniaCore\EloniaStaff\Staff;
use EloniaCore\EloniaTranslate\Translate;
use EloniaCore\EloniaVanilla\Vanilla;
use EloniaCore\Party\Loader;
use HiroTeam\IslandLimit\IslandLimitMain;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerDataSaveEvent;
use pocketmine\level\Location;
use pocketmine\OfflinePlayer;
use pocketmine\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\Server;
use pocketmine\utils\Config;
use slapper\entities\SlapperHuman;

class EloniaCore extends PluginBase implements Listener
{

    const NO_PERM = "[§gE§f] Vous n'avez pas la permission de faire ceci.";
    const CONSOLE = "[§gE§f] Action impossible dans la console.";
    const VIP_PERM = "[§gE§f] Vous devez posséder un grade pour faire cette action.";
    const STAFF_PREFIX = "§gStaff >>§f ";
    /**
     * @var EloniaCore
     */
    private static EloniaCore $instance;

    /**
     * @var Skyblock
     */
    private Skyblock $skyblock;

    /**
     * @var Translate
     */
    private Translate $translate;
    /**
     * @var Essential
     */
    private Essential $essential;
    /**
     * @var Economy
     */
    private Economy $economy;
    /**
     * @var Groups
     */
    private Groups $groups;
    /**
     * @var Scoreboard
     */
    private Scoreboard $scoreboard;
    /**
     * @var EloniaChat
     */
    private EloniaChat $chat;
    /**
     * @var Staff
     */
    private Staff $staff;
    /**
     * @var Quest
     */
    private Quest $quest;
    /**
     * @var Modded
     */
    private Modded $modded;
    /**
     * @var Boss
     */
    private Boss $boss;
    /**
     * @var Vanilla
     */
    private Vanilla $vanilla;
    private Challenge $challenge;
    private Kits $kits;
    private Mob $mob;
    private Mine $mine;
    private Shop $shop;
    private Box $box;
    private Events $events;
	private Loader $party;


	public function onEnable(): void
    {
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->initWorld();
        self::$instance = $this;
        $this->init();

    }
    public function onCreationPlayer(PlayerCreationEvent $event){
	    var_dump('ça passe issou');
        $event->setPlayerClass(EloniaPlayer::class);
    }
    /**
     * @return Events
     */
    public function getEvents(): Events
    {
        return $this->events;
    }

    /**
     * @return EloniaCore
     */
    public static function getInstance(): EloniaCore
    {
        return self::$instance;
    }

    /**
     * @return Shop
     */
    public function getShop(): Shop
    {
        return $this->shop;
    }

    /**
     * @return Skyblock
     */
    public function getSkyblock(): Skyblock
    {
        return $this->skyblock;
    }

    /**
     * @return Quest
     */
    public function getQuest(): Quest
    {
        return $this->quest;
    }

    /**
     * @return Staff
     */
    public function getStaff(): Staff
    {
        return $this->staff;
    }

    /**
     * @return Essential
     */
    public function getEssential(): Essential
    {
        return $this->essential;
    }

    /**
     * @return Translate
     */
    public function getTranslate(): Translate
    {
        return $this->translate;
    }

    /**
     * @return Economy
     */
    public function getEconomy(): Economy
    {
        return $this->economy;
    }

    /**
     * @return Scoreboard
     */
    public function getScoreboard(): Scoreboard
    {
        return $this->scoreboard;
    }

    /**
     * @return Groups
     */
    public function getGroups(): Groups
    {
        return $this->groups;
    }

    /**
     * @return EloniaChat
     */
    public function getChat(): EloniaChat
    {
        return $this->chat;
    }

    /**
     * @return Modded
     */
    public function getModded(): Modded
    {
        return $this->modded;
    }

    /**
     * @return Boss
     */
    public function getBoss(): Boss
    {
        return $this->boss;
    }

    /**
     * @return Vanilla
     */
    public function getVanilla(): Vanilla
    {
        return $this->vanilla;
    }

    /**
     * @return Challenge
     */
    public function getChallenge(): Challenge
    {
        return $this->challenge;
    }

    /**
     * @return Kits
     */
    public function getKits(): Kits
    {
        return $this->kits;
    }

    /**
     * @return Mine
     */
    public function getMine(): Mine
    {
        return $this->mine;
    }

    /**
     * @return Mob
     */
    public function getMob(): Mob
    {
        return $this->mob;
    }

    /**
     * @return Box
     */
    public function getBox(): Box
    {
        return $this->box;
    }

    private function init()
    {
        new ChallengeManager($this);
        $this->getLogger()->info("§e+------EloniaSkyblock------+");
        $this->economy = new Economy($this);
        $this->groups = new Groups($this);
        $this->scoreboard = new Scoreboard($this);
        $this->chat = new EloniaChat($this);
        $this->essential = new Essential($this);
        $this->staff = new Staff($this);
        $this->translate = new Translate($this);
        $this->challenge = new Challenge($this);
        $this->skyblock = new Skyblock($this);
        #$this->quest = new Quest($this);
        $this->modded = new Modded($this);
        $this->boss = new Boss($this);
        $this->vanilla = new Vanilla($this);
        $this->kits = new Kits($this);
        $this->mob = new Mob($this);
        #$this->mine = new Mine($this);
        $this->shop = new Shop($this);
        $this->box = new Box($this);
        $this->events = new Events($this);
        $this->party = new Loader();
        $this->getLogger()->info("§e+------EloniaSkyblock------+");
    }

    public function onDisable(){
        foreach ($this->getSkyblock()->getElonienManager()->getEloniens() as $elonien){
            $elonien->save();
        }
        foreach ($this->getSkyblock()->getIslandManager()->getIslands() as $islands){
            $islands->save();
        }
        //$this->getGroups()->saveGroups();
        /*foreach ($this->getQuest()->getManager()->getQuests() as $quest){
            $quest->save();
        }*/
        $this->getModded()->getForge()->save();
        $this->getKits()->save();
        $this->getEssential()->save();
        $this->getBox()->save();
    }

    public function getFile() : string{
		return parent::getFile();
	}

	private function initWorld()
    {
        Server::getInstance()->loadLevel("Spawn");
        Server::getInstance()->loadLevel("Lobby");
        Server::getInstance()->loadLevel("Arene");
        Server::getInstance()->loadLevel("Mine");
    }

    public function getPluginConfig(){
    	return new Config($this->getFile() . 'plugin.yml', Config::YAML);
	}

	public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
		if($sender->isOp()){
			if($command->getName() === 'test'){
				Server::getInstance()->getLogger()->info('Mise à jour des worlds nether en cours...');
				$path = $this->getServer()->getDataPath() . "/worlds/";
				$prefix = 'nether-';
				$i = 0;
				$startMicro = (int) (microtime(true) * 1000);
				foreach(scandir($path) as $dirPath){
					if(substr( $dirPath, 0, strlen($prefix) ) !== $prefix) continue;
					if(Server::getInstance()->loadLevel($dirPath)){
						$level = Server::getInstance()->getLevelByName($dirPath);
						if($level){
							$level->setSpawnLocation(new Location(266, 79, 260));
							Server::getInstance()->unloadLevel($level);
							$i++;
						}
					}
				}
				$endMicro = (int) (microtime(true) * 1000);
				$diff = $endMicro - $startMicro;
				Server::getInstance()->getLogger()->info("Mise à jour de $i worlds nethers sur un nouveau spawn par défaut en $diff ms");

				$startMicro = (int) (microtime(true) * 1000);
				$path = $this->skyblock->getCore()->getDataFolder()."SkyBlock/data/island/";
				Server::getInstance()->getLogger()->info('Mise à jour des challenges nether');
				$time = microtime();
				foreach(scandir($path) as $dirPath){
					if(strlen($dirPath) < 10 or $dirPath === "ne-pas-suprimmer.json") continue;
					$data = new Config("$path . $dirPath", Config::JSON);
					$data->set("ch-nether", 1);
					$data->save();
				}
				$endMicro = (int) (microtime(true) * 1000);
				$diff = $endMicro - $startMicro;
				Server::getInstance()->getLogger()->info('Fin de la mise à jour en ' . $diff . ' ms');
			}
		}
		return true;
	}

	public function onSave(PlayerDataSaveEvent $event){
    	$player = $event->getPlayer();
    	if($player instanceof Player){
    		$player->x = (int) $player->x;
    		$player->y = (int) $player->y;
    		$player->z = (int) $player->z;
 		}
    	if($player instanceof OfflinePlayer){
			$player->x = (int) $player->x;
			$player->y = (int) $player->y;
			$player->z = (int) $player->z;
		}
	}
}