<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaModded\Modded;
use pocketmine\scheduler\Task;

class PickaxeUse extends Task
{

    /**
     * @var Modded
     */
    private Modded $modded;

    public function __construct(Modded $modded)
    {
        $this->modded = $modded;
    }

    public function onRun(int $currentTick)
    {
        $this->modded->usePickaxe();
    }

}