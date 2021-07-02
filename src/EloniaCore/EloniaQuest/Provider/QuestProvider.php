<?php


namespace EloniaCore\EloniaQuest\Provider;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Entities\quests\QuestEntity;
use EloniaCore\EloniaQuest\Quest;
use pocketmine\Player;
use pocketmine\utils\Config;

class QuestProvider
{
    /**
     * @var Quest
     */
    private Quest $quest;

    public function __construct(Quest $quest)
    {
        $this->quest = $quest;
    }

    public function loadQuests(): void
    {
        $path = EloniaCore::getInstance()->getDataFolder()."Quest/data/quests";
        $Files = scandir($path, SCANDIR_SORT_NONE);
        foreach ($Files as $file) {
            if (pathinfo($path . "/$file", PATHINFO_EXTENSION) == "json") {
                $FileData = new Config($path . "/$file", Config::JSON);
                $this->loadQuest($FileData->get("id"));
            }
        }
    }

    private function loadQuest(int $id)
    {
        $data = $this->getDataQuest((int)$id);
        $this->quest->getManager()->openQuest((int)$data->get("id"),
            $data->get("name"),
            $data->get("desc"),
            $data->get("checkpoint")
        );
    }

    public function saveQuest(QuestEntity $entity): void
    {
        var_dump($entity->getCheckpoint());
        $data = $this->getDataQuest((int)$entity->getId());
        $data->set("id", $entity->getId());
        $data->set("name", $entity->getName());
        $data->set("desc", $entity->getDesc());
        $data->set("checkpoint", $entity->getCheckpoint());
        $data->save();
    }

    public function getDataQuest(int $id): Config
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder()."Quest/data/quests";
        return new Config($DataFolder."/quest-$id.json", Config::JSON);
    }

    public function getUserQuest(Player $player): Config
    {
        $DataFolder = EloniaCore::getInstance()->getDataFolder()."Quest/data/players";
        $name = strtolower($player->getName());
        return new Config($DataFolder."/$name.json", Config::JSON, [
            "name" => $player->getName(),
            "main-quest" => null,
            "main-checkpoint" => null,
            "second-quest" => null,
            "second-checkpoint" => null
        ]);
    }
}