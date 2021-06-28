<?php


namespace EloniaCore\EloniaSkyBlock;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Entities\elonien\ElonienManager;
use EloniaCore\EloniaSkyBlock\Entities\island\IslandManager;
use EloniaCore\EloniaSkyBlock\Generator\GeneratorManager;
use EloniaCore\EloniaSkyBlock\Generator\NetherGenerator;
use EloniaCore\EloniaSkyBlock\Providers\JsonProvider;
use EloniaCore\EloniaSkyBlock\Utils\ChallengeManager;
use EloniaCore\EloniaSkyBlock\Utils\MessageManager;
use pocketmine\item\Item;
use pocketmine\level\generator\hell\Nether;
use pocketmine\Server;

class Skyblock
{
    /**
     * @var Skyblock
     */
    private static Skyblock $skyblock;
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;
    /**
     * @var CommandMap
     */
    private CommandMap $commandManager;
    /**
     * @var ElonienManager
     */
    private ElonienManager $ElonienManager;
    /**
     * @var IslandManager
     */
    private IslandManager $IslandManager;
    /**
     * @var JsonProvider
     */
    private JsonProvider $provider;
    /**
     * @var MessageManager
     */
    private MessageManager $MessageManager;
    /**
     * @var GeneratorManager
     */
    private GeneratorManager $generator;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaSkyblock......§e|");
        $this->init();
    }

    private function init(): void
    {
        self::$skyblock = $this;
        $this->initData();
        $this->IslandManager = new IslandManager($this);
        $this->ElonienManager = new ElonienManager($this);
        $this->commandManager = new CommandMap($this);
        $this->MessageManager = new MessageManager($this);
        $this->provider = new JsonProvider($this);
        $this->generator = new GeneratorManager($this);
        $this->commandManager->registerCommands();
        \pocketmine\level\generator\GeneratorManager::addGenerator(NetherGenerator::class, "nethergenerator", true);
        if (is_null($this->getCore()->getServer()->getLevelByName("NetherIsland"))){
            Server::getInstance()->generateLevel("NetherIsland", 0, NetherGenerator::class);
        }
    }

    private function initData(): void
    {

        @mkdir($this->getCore()->getDataFolder()."SkyBlock");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data/island");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data/elonien");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data/challenges");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data/challenges/island");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data/challenges/nether");
        @mkdir($this->getCore()->getDataFolder()."SkyBlock/data/challenges/mine");
        $this->core->saveResource("SkyBlock/parametre.yml");
        $this->core->saveResource("SkyBlock/messages.json");
        $this->core->saveResource("SkyBlock/messages-en.json");
    }

    /**
     * @return Skyblock
     */
    public static function getSkyblock(): Skyblock
    {
        return self::$skyblock;
    }

    /**
     * @return ElonienManager
     */
    public function getElonienManager(): ElonienManager
    {
        return $this->ElonienManager;
    }


    /**
     * @return IslandManager
     */
    public function getIslandManager(): IslandManager
    {
        return $this->IslandManager;
    }

    /**
     * @return CommandMap
     */
    public function getCommandManager(): CommandMap
    {
        return $this->commandManager;
    }

    /**
     * @return JsonProvider
     */
    public function getProvider(): JsonProvider
    {
        return $this->provider;
    }

    /**
     * @return MessageManager
     */
    public function getMessageManager(): MessageManager
    {
        return $this->MessageManager;
    }

    /**
     * @return GeneratorManager
     */
    public function getGenerator(): GeneratorManager
    {
        return $this->generator;
    }

    /**
     * @return EloniaCore
     */
    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    public function getChatFormat(): string
    {
        return "§cIslandChat >> §8{rank} {name}: §c{msg}";
    }


}