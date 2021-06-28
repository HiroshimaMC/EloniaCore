<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaModded\Modded;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class SoupeTask extends Task
{
    private Player $player;

    public function __construct(Player $player)
    {
        $this->player = $player;
    }

    public function onRun(int $currentTick)
    {
        Modded::setFlyEffect($this->player, false);
        if($this->player->isOnline()){
            if($this->player->isFlying()) $this->player->setFlying(false);
            $this->player->sendMessage("§f[§gE§f] §fVous avez perdue le fly.");
        }
    }

}