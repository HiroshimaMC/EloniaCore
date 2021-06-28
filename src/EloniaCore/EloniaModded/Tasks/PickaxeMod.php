<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Modded;
use pocketmine\Player;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class PickaxeMod extends Task
{
    /**
     * @var Player
     */
    private Player $player;
    /**
     * @var Modded
     */
    private Modded $modded;

    public function __construct(Player $player, Modded $modded)
    {
        $this->modded = $modded;
        $this->player = $player;
    }

    public function onRun(int $currentTick)
    {
        unset($this->modded->pickaxeMod[$this->player->getName()]);
        $this->player->sendTip("§cBoost mod disponible !");
        EloniaCore::getInstance()->getScheduler()->cancelTask($this->getTaskId());

    }

}