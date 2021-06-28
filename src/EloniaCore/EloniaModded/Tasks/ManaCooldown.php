<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Utils\ManaManager;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class ManaCooldown extends Task
{
    /**
     * @var ManaManager
     */
    private ManaManager $manager;
    /**
     * @var Player
     */
    private Player $player;

    public function __construct(ManaManager $manager, Player $player)
    {
        $this->manager = $manager;
        $this->player = $player;
    }

    public function onRun(int $currentTick)
    {
        $this->manager->removePlayerToCooldown($this->player);
        EloniaCore::getInstance()->getScheduler()->cancelTask($this->getTaskId());
    }

}