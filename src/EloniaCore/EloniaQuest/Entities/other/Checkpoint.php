<?php


namespace EloniaCore\EloniaQuest\Entities\other;


use EloniaCore\EloniaQuest\Entities\quests\QuestEntity;
use pocketmine\level\Position;

class Checkpoint
{
    /**
     * @var QuestEntity
     */
    private QuestEntity $quest;
    private int $questId;
    /**
     * @var Position
     */
    private Position $pos;
    private int $checkpointNumber;
    private array $chat;

    public function __construct(QuestEntity $quest, Position $position, int $CheckpointNumber, array $chat)
    {
        $this->quest = $quest;
        $this->questId = $quest->getId();
        $this->pos = $position;
        $this->checkpointNumber = $CheckpointNumber;
        $this->chat = $chat;
    }

    /**
     * @return QuestEntity
     */
    public function getQuest(): QuestEntity
    {
        return $this->quest;
    }

    /**
     * @return int
     */
    public function getQuestId(): int
    {
        return $this->questId;
    }

    /**
     * @return int
     */
    public function getCheckpointNumber(): int
    {
        return $this->checkpointNumber;
    }

    /**
     * @return Position
     */
    public function getPos(): Position
    {
        return $this->pos;
    }

    /**
     * @return array
     */
    public function getChat(): array
    {
        return $this->chat;
    }

    /**
     * @param array $chat
     */
    public function setChat(array $chat): void
    {
        $this->chat = $chat;
    }

    /**
     * @param Position $pos
     */
    public function setPos(Position $pos): void
    {
        $this->pos = $pos;
    }

    /**
     * @param int $questId
     */
    public function setQuestId(int $questId): void
    {
        $this->questId = $questId;
    }

    /**
     * @param QuestEntity $quest
     */
    public function setQuest(QuestEntity $quest): void
    {
        $this->quest = $quest;
    }

    /**
     * @param int $checkpointNumber
     */
    public function setCheckpointNumber(int $checkpointNumber): void
    {
        $this->checkpointNumber = $checkpointNumber;
    }

}