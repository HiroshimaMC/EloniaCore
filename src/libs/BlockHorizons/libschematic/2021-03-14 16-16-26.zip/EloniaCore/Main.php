<?php


namespace EloniaCore;


use EloniaCore\commands\AnnonceCommand;
use EloniaCore\commands\BoxCommand;
use EloniaCore\commands\TellCommand;
use EloniaCore\Entities\BoxEntity;
use EloniaCore\Entities\FloatingItem;
use EloniaCore\Entities\FloatingText;
use EloniaCore\events\DropEvent;
use EloniaCore\events\IslandPortal;
use EloniaCore\events\MineEvent;
use EloniaCore\events\NetheriteEvent;
use EloniaCore\events\PlayerHit;
use EloniaCore\managers\NetheriteManager;
use EloniaCore\managers\QuestManager;
use EloniaCore\tasks\MineTask\CoalTask;
use EloniaCore\tasks\MineTask\DiamondTask;
use EloniaCore\tasks\MineTask\EmeraldTask;
use EloniaCore\tasks\MineTask\IronTask;
use EloniaCore\tasks\MineTask\OrTask;
use pocketmine\entity\Entity;
use pocketmine\inventory\ShapedRecipe;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\plugin\PluginBase;
use pocketmine\Server;
use pocketmine\utils\Config;

class Main extends PluginBase
{
    private static $instance = null;

    public $config, $drop;
    /**
     * @var Config
     */
    public $mine;

    public function onEnable()
    {
        $tell = new TellCommand("tell");
        $this->getServer()->getCommandMap()->unregister($this->getServer()->getCommandMap()->getCommand($tell->getName()));
        $this->getServer()->getCommandMap()->register("pocketmine", $tell);
        $this->getServer()->getCommandMap()->register("elonia", new AnnonceCommand($this));
        /*$item = Item::get(746, 0, 1);
        $fortune = Enchantment::getEnchantment(18);
        $item->addEnchantment(new EnchantmentInstance(Enchantment::getEnchantment((int)18), 3));
        $axe = new ShapedRecipe(["abc","def","ghi"], [
            "a" => Item::AIR,
            "b" => Item::BROWN_GLAZED_TERRACOTTA,
            "c" => Item::BROWN_GLAZED_TERRACOTTA,
            "d" => Item::AIR,
            "e" => Item::STICK,
            "f" => Item::BROWN_GLAZED_TERRACOTTA,
            "g" => Item::AIR,
            "h" => Item::STICK,
            "i" => Item::AIR,
        ],

            [$item]);
        $this->getServer()->getCraftingManager()->registerRecipe($axe);
        $piochei = Item::get(745, 0, 1);
        $fortune = Enchantment::getEnchantment(18);
        $piochei->addEnchantment(new EnchantmentInstance($fortune, 3));;
        $pioche = new ShapedRecipe(["abc","def","ghi"], [
            "a" => Item::BROWN_GLAZED_TERRACOTTA,
            "b" => Item::BROWN_GLAZED_TERRACOTTA,
            "c" => Item::BROWN_GLAZED_TERRACOTTA,
            "d" => Item::AIR,
            "e" => Item::STICK,
            "f" => Item::AIR,
            "g" => Item::AIR,
            "h" => Item::STICK,
            "i" => Item::AIR,
        ],

            [$piochei]);
        $this->getServer()->getCraftingManager()->registerRecipe($pioche);
        $pelle = Item::get(744, 0, 1);
        $fortune = Enchantment::getEnchantment(18);
        $pelle->addEnchantment(new EnchantmentInstance($fortune, 3));;
        $shovel = new ShapedRecipe(["abc","def","ghi"], [
            "a" => Item::AIR,
            "b" => Item::BROWN_GLAZED_TERRACOTTA,
            "c" => Item::AIR,
            "d" => Item::AIR,
            "e" => Item::STICK,
            "f" => Item::AIR,
            "g" => Item::AIR,
            "h" => Item::STICK,
            "i" => Item::AIR,
        ],

            [$pelle]);
        $this->getServer()->getCraftingManager()->registerRecipe($shovel);
        $houei = Item::get(747, 0, 1);
        $fortune = Enchantment::getEnchantment(18);
        $houei->addEnchantment(new EnchantmentInstance($fortune, 3));;
        $houe = new ShapedRecipe(["abc","def","ghi"], [
            "a" => Item::BROWN_GLAZED_TERRACOTTA,
            "b" => Item::BROWN_GLAZED_TERRACOTTA,
            "c" => Item::BROWN_GLAZED_TERRACOTTA,
            "d" => Item::AIR,
            "e" => Item::STICK,
            "f" => Item::AIR,
            "g" => Item::AIR,
            "h" => Item::STICK,
            "i" => Item::AIR,
        ],

            [$houei]);
        $this->getServer()->getCraftingManager()->registerRecipe($houe);*/

        $this->getServer()->getPluginManager()->registerEvents(new PlayerHit(), $this);
        $this->getServer()->getCommandMap()->register("box", new BoxCommand());
        Entity::registerEntity(FloatingText::class, true);
        Entity::registerEntity(BoxEntity::class, true);
        Entity::registerEntity(FloatingItem::class, true);
        /*
         * Load toute les configs + create les dossier si il ne sont pas présent
         */
        @mkdir($this->getDataFolder()."EloniaDrop");
        @mkdir($this->getDataFolder()."EloniaMine");
        @mkdir($this->getDataFolder()."EloniaQuest");
        @mkdir($this->getDataFolder()."EloniaQuest/player");
        @mkdir($this->getDataFolder()."EloniaQuest/Spawn");
        @mkdir($this->getDataFolder()."EloniaQuest/Ile");
        $this->getLogger()->info("EloniaCore by M.A.T GAMING");
        $this->getLogger()->info("En cas de probléme contacter M.A.T GAMING#8303 sur Discord");
        $this->getLogger()->info("--|___EloniaCore___|--");
        @mkdir($this->getDataFolder());
        $this->saveResource("elonia.yml");
        #if(!is_file($this->getDataFolder()."elonia.yml")){
         #   $this->config = new Config($this->getDataFolder()."elonia.yml", Config::YAML, yaml_parse($this->readResource("elonia.yml")));
        #}else{
            $this->config = new Config($this->getDataFolder()."elonia.yml", Config::YAML);
        #}
        $monde = $this->config->get("monde");
        $this->getServer()->loadLevel($monde);
            if ( Server::getInstance()->isLevelGenerated($monde)){
                # IslandPortal
                if ($this->config->get("islandportal") == true){
                    $this->getServer()->getPluginManager()->registerEvents(new IslandPortal($this), $this);
                    $this->getLogger()->info("  |  IslandPortal  |");
                }else{
                    $this->getLogger()->info("L'Island Portal a été désactivé , pour l'activer rendez vous dans la configuration");
                }
                # EloniaMine
                if ($this->config->get("mine") == true){
                    $this->saveResource("EloniaMine/mine.yml");
                    #if(!is_file($this->getDataFolder()."EloniaMine/mine.yml")){
                        #$this->mine = new Config($this->getDataFolder()."EloniaMine/mine.yml", Config::YAML, yaml_parse($this->readResource("EloniaMine/mine.yml")));
                    #}else{
                        $this->mine = new Config($this->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
                    #}
                    /*$dt = $this->mine->get("DiamondMob")["RespawnTime"];
                    $et = $this->mine->get("EmeraldMob")["RespawnTime"];
                    $ot = $this->mine->get("GoldMob")["RespawnTime"];
                    $it = $this->mine->get("IronMob")["RespawnTime"];
                    $ct = $this->mine->get("CoalMob")["RespawnTime"];*/
                    $this->getServer()->getPluginManager()->registerEvents(new MineEvent($this), $this);
                    /*$this->getScheduler()->scheduleRepeatingTask(new DiamondTask($this), 20 * $dt);
                    $this->getScheduler()->scheduleRepeatingTask(new EmeraldTask($this), 20 * $et);
                    $this->getScheduler()->scheduleRepeatingTask(new OrTask($this), 20 * $ot);
                    $this->getScheduler()->scheduleRepeatingTask(new IronTask($this), 20 * $it);
                    $this->getScheduler()->scheduleRepeatingTask(new CoalTask($this), 20 * $ct);*/
                    $this->getLogger()->info("  |   SpawnsMine   |");
                }else{
                    $this->getLogger()->info("Le SpawnMine a été désactiver , pour l'activer rendez vous dans la configuration");
                }
                # CustomDrop
                if ($this->config->get("customdrop") == true){
                    $this->getServer()->getPluginManager()->registerEvents(new DropEvent($this), $this);
                    if(!is_file($this->getDataFolder()."EloniaDrop/drops.yml")){
                        $this->drop = new Config($this->getDataFolder()."EloniaDrop/drops.yml", Config::YAML, yaml_parse($this->readResource("EloniaDrop/drops.yml")));
                    }else{
                        $this->drop = new Config($this->getDataFolder()."EloniaDrop/drops.yml", Config::YAML);
                    }
                    $this->getLogger()->info("  |   CustomDrop   |");
                }else{
                    $this->getLogger()->info("Le CustomDrop a été désactiver , pour l'activer rendez vous dans la configuration");
                }
                # NetheriteItems
                if ($this->config->get("netherite") == true){
                    NetheriteManager::register();
                    $this->getLogger()->info("  |  NetheriteItem |");
                    $this->getServer()->getPluginManager()->registerEvents(new NetheriteEvent($this), $this);
                }else{
                    $this->getLogger()->info("Netherite Items a été désactiver , pour l'activer rendez vous dans la configuration");
                }
                # CustomQuest
                if ($this->config->get("customquest") == true){
                    new QuestManager($this);
                    $this->getLogger()->info("  |  CustomQuest   |");
                }else{
                    $this->getLogger()->info("CustomQuest a été désactiver , pour l'activer rendez vous dans la configuration");
                }
            }else{
                $this->getLogger()->error("Le monde §4$monde §rn'existe pas , le plugin va se désactiver , merci de changer le nom du monde dans la configuration.");
                Server::getInstance()->getPluginManager()->disablePlugin($this);
            }
        $this->getLogger()->info("--|___EloniaCore___|--");
    }

    private function readResource($res){
        $resource = $this->getResource($res);
        if(!is_resource($resource)){
            $this->getLogger()->debug("Erreur de configuration , contactez M.A.T GAMING#8303 sur discord .");
            return false;
        }
        $content = stream_get_contents($resource);
        @fclose($content);
        return $content;
    }

    public function onLoad() {
        self::$instance = $this;
    }


    public static function getInstance(){
        return self::$instance;
    }

    public static function getMineConfig(): Config
    {
        $mine = new Config(Main::getInstance()->getDataFolder()."EloniaMine/mine.yml", Config::YAML);
        return $mine;
    }

    public static function getCoordsConfig($mine): array
    {
        return self::getMineConfig()->getNested($mine)["spawn"];
    }

    public function onDisable()
    {
        $lvl = Server::getInstance()->getLevelByName("Spawn");
        $entity =$lvl->getEntities();
        foreach($entity as $en) {
            if (!$en instanceof BoxEntity) {
                $en->flagForDespawn();
            }
        }
    }
}