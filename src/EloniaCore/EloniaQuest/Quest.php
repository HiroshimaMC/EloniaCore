<?php


namespace EloniaCore\EloniaQuest;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Commands\CreateQuestCommand;
use EloniaCore\EloniaQuest\Commands\QuestCommand;
use EloniaCore\EloniaQuest\Commands\SkinCommand;
use EloniaCore\EloniaQuest\Entities\other\NPC;
use EloniaCore\EloniaQuest\Entities\other\SkinEntity;
use EloniaCore\EloniaQuest\Entities\quests\QuestManager;
use EloniaCore\EloniaQuest\Listeners\NPCListener;
use EloniaCore\EloniaQuest\Provider\QuestProvider;
use libs\brokiem\snpc\SimpleNPC;
use pocketmine\entity\Entity;
use pocketmine\Server;

class Quest
{
    /**
     * @var Quest
     */
    public static Quest $quest;

    /**
     * @var EloniaCore
     */
    private EloniaCore $core;
    /**
     * @var QuestProvider
     */
    private QuestProvider $provider;
    /**
     * @var QuestManager
     */
    private QuestManager $manager;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaQuest.........§e|");
        Entity::registerEntity(SkinEntity::class, true, ["TestSkin"]);
        $entityName = "quest_png";
        $saveNames = ["questnpc:villager"];
        SimpleNPC::registerEntity(NPC::class, $entityName, true, $saveNames);
        $core->getServer()->getPluginManager()->registerEvents(new NPCListener($this), $this->core);
        $this->init();
    }

    private function init(): void
    {
        self::$quest = $this;
        $this->initData();
        $this->provider = new QuestProvider($this);
        $this->manager = new QuestManager($this);
        $this->provider->loadQuests();
        $this->registerCommands();
    }

    /**
     * @return Quest
     */
    public static function getQuest(): Quest
    {
        return self::$quest;
    }

    /**
     * @return QuestProvider
     */
    public function getProvider(): QuestProvider
    {
        return $this->provider;
    }

    /**
     * @return QuestManager
     */
    public function getManager(): QuestManager
    {
        return $this->manager;
    }

    /**
     * @return EloniaCore
     */
    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    private function initData(): void
    {
        @mkdir($this->getCore()->getDataFolder()."Quest");
        @mkdir($this->getCore()->getDataFolder()."Quest/data");
        @mkdir($this->getCore()->getDataFolder()."Quest/data/quests");
        @mkdir($this->getCore()->getDataFolder()."Quest/data/players");
    }

    private function registerCommands(): void
    {
        Server::getInstance()->getCommandMap()->registerAll("Elonia", [
            new QuestCommand($this->core),
            new CreateQuestCommand($this->core),
            new SkinCommand($this->core)
        ]);
    }

    public function findNPC(string $Id)
    {
        foreach(Server::getInstance()->getLevels() as $level) {
            assert(!$level->isClosed());
            $entities = $level->getEntities();
            foreach ($entities as $entity) {
                if ($entity instanceof NPC) {
                    if ($entity->getCheckpointId() === $Id) {
                        return $entity;
                    }
                }
            }
        }
        return null;
    }
}