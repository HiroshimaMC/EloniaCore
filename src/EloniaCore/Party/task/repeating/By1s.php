<?php


namespace EloniaCore\Party\task\repeating;


use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\FarmPartyManager;
use EloniaCore\Party\task\TaskLoader;
use pocketmine\scheduler\Task;

class By1s extends Task
{
    /**
     * @var TaskLoader
     */
    private $taskLoader;

    /**
     * By1s constructor.
     * @param TaskLoader $taskLoader
     */
    public function __construct(TaskLoader $taskLoader)
    {
        $this->taskLoader = $taskLoader;
    }

    /**
     * @param int $currentTick
     */
    public function onRun(int $currentTick)
    {
        /** @var FarmPartyManager $farmPartyManager */
        $farmPartyManager = Loader::getInstance()->getManagerLoader()->getManager(IContent::FARM_PARTY);
        $farmPartyManager->getFarmParty()->taskRestoreBlock();
    }
}