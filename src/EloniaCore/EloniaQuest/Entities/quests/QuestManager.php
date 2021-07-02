<?php


namespace EloniaCore\EloniaQuest\Entities\quests;


use EloniaCore\EloniaQuest\Quest;

class QuestManager
{
    /**
     * @var Quest
     */
    private Quest $quest;
    private array $quests = [];

    public function __construct(Quest $quest)
    {
        $this->quest = $quest;
    }

    /**
     * @return array
     */
    public function getQuests(): array
    {
        return $this->quests;
    }

    public function getThisQuest(string $id): ?QuestEntity
    {
        return $this->quests[$id] ?? null;
    }

    /**
     * @return Quest
     */
    public function getQuest(): Quest
    {
        return $this->quest;
    }

    public function openQuest(int $id, string $name, string $desc, array $checkPoint): void
    {
        $this->quests[$id] = new QuestEntity($this, $id, $name, $desc, $checkPoint);
    }
}