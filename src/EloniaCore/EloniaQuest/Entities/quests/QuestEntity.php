<?php


namespace EloniaCore\EloniaQuest\Entities\quests;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Entities\other\Checkpoint;
use EloniaCore\EloniaQuest\Entities\other\NPC;
use EloniaCore\EloniaQuest\Quest;
use EloniaCore\EloniaQuest\Utils\SimpleChat;
use pocketmine\Player;
use pocketmine\Server;

class QuestEntity
{
    private int $id;
    private string $name;
    private string $desc;
    private array $checkpoint;
    /**
     * @var QuestManager
     */
    private QuestManager $manager;

    public function __construct(QuestManager $questManager, int $id, string $name, string $description, array $checkPoint)
    {
        $this->manager = $questManager;
        $this->id = $id;
        $this->name = $name;
        $this->desc = $description;
        $this->checkpoint = $checkPoint;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getDesc(): string
    {
        return $this->desc;
    }

    /**
     * @return array
     */
    public function getCheckpoint(): array
    {
        return $this->checkpoint;
    }

    public function addCheckpoint(Checkpoint $checkpoint): void
    {
        $this->checkpoint[$checkpoint->getCheckpointNumber()] = ["x" => $checkpoint->getPos()->getX(), "y" => $checkpoint->getPos()->getY(), "z" => $checkpoint->getPos()->getZ(), "level" => $checkpoint->getPos()->getLevel()->getName(), "chat" => $checkpoint->getChat()];
    }

    public function loadCheckpoints(): void
    {
        foreach ($this->checkpoint as $checkpoint){
            $Id = $checkpoint["chat"]["id-npc"];
            var_dump($Id);
            $entity = Quest::getQuest()->findNPC((string)$Id);
            if ($entity !== null) {
                if ($entity instanceof NPC) {
                    #$entity->setChatEnable(true);
                    #$entity->setText($checkpoint["chat"]["content"]);
                    #$entity->setActionJson($checkpoint["chat"]["json"]);
                    $chat = new SimpleChat(function(?int $response){
                    });
                    $chat->setTitle($checkpoint["chat"]["title"]);
                    $chat->setContents($checkpoint["chat"]["content"]);
                    $chat->addButton($checkpoint["chat"]["button1"]);
                    $chat->addButton($checkpoint["chat"]["button2"]);
                    $chat->setActionJson($checkpoint["chat"]["json"]);
                    $entity->setChat($chat);
                } else {
                    EloniaCore::getInstance()->getLogger()->info("entity null");
                }
            }else{
                Server::getInstance()->getLogger()->info("null");
            }
        }
    }

    /**
     * @param string $desc
     */
    public function setDesc(string $desc): void
    {
        $this->desc = $desc;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function save(): void
    {
        $this->manager->getQuest()->getProvider()->saveQuest($this);
    }
}