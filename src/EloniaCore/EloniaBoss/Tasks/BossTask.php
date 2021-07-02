<?php


namespace EloniaCore\EloniaBoss\Tasks;


use EloniaCore\EloniaBoss\Boss;
use EloniaCore\EloniaCore;
use pocketmine\scheduler\Task;

class BossTask extends Task
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;
    private Boss $boss;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $this->boss = $core->getBoss();
    }

    public function onRun(int $currentTick)
    {
        if ($this->boss->isAlive()){
            $this->boss->despawn();
            $this->core->getScheduler()->cancelTask($this->getTaskId());
        }
    }

}