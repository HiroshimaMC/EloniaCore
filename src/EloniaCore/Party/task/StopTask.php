<?php


namespace EloniaCore\Party\task;


use pocketmine\scheduler\Task;

abstract class StopTask extends Task
{
    protected function stop(): void
    {
        $this->getHandler()->cancel();
    }
}