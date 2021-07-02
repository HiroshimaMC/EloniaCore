<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaModded\Utils\ForgeManager;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class SmeltTask extends Task
{
    private ForgeManager $manager;
    private Player $player;
    private int $time;

    public function __construct(ForgeManager $manager, Player $player, int $time)
    {
        $this->manager = $manager;
        $this->player = $player;
        $this->time = $time;
    }

    public function onRun(int $currentTick)
    {
        if ($this->player->isOnline()){
            $this->player->sendMessage("§f[§gE§f] Un fragment de mercure a terminé de cuire ! Venez le récupérez à la forge.");
        }
        $this->manager->removeItemLoad($this->player, $this->time);
    }

}