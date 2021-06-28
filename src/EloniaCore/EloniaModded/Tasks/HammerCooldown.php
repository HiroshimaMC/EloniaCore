<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaModded\Utils\ManaManager;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class HammerCooldown extends Task
{
    private Player $player;
    private ManaManager $manager;

    public function __construct(ManaManager $manager, Player $player)
    {
        $this->manager = $manager;
        $this->player = $player;
    }

    public function onRun(int $currentTick)
    {
       if ($this->player->isOnline()){
           $this->player->sendTip("§cVous pouvez désormais utiliser votre marteau !");
       }
       $this->manager->removeToHammerCooldown($this->player);
    }

}