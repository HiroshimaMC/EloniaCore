<?php


namespace EloniaCore\EloniaSkyBlock;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Entities\elonien\ElonienManager;
use EloniaCore\EloniaSkyBlock\Utils\MessageManager;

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
     * @var FormManager
     */
    private FormManager $FormManager;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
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
        $this->FormManager = new FormManager($this);
        $this->provider = new JsonProvider($this);
        $this->commandManager->registerCommands();
    }

    private function initData(): void
    {
        @mkdir($this->getCore()->getDataFolder()."Skyblock/data/elonien");
        @mkdir($this->getCore()->getDataFolder()."Skyblock/data/island");
        $this->core->saveResource("Skyblock/parametre.yml");
        $this->core->saveResource("Skyblock/messages.yml");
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
     * @return FormManager
     */
    public function getFormManager(): FormManager
    {
        return $this->FormManager;
    }

    /**
     * @return EloniaCore
     */
    public function getCore(): EloniaCore
    {
        return $this->core;
    }


}