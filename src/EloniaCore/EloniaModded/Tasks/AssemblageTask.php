<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaModded\Utils\ForgeManager;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class AssemblageTask extends Task
{
    private ForgeManager $manager;
    private Player $player;
    private string $craft;

    public function __construct(ForgeManager $manager, Player  $player, string $Craft)
    {
        $this->manager = $manager;
        $this->player = $player;
        $this->craft = $Craft;
    }

    public function onRun(int $currentTick)
    {
        $craftName = $this->manager->getAssemblagesCrafts()[$this->craft];
        if ($this->player->isOnline()){
            $this->player->sendMessage("§f[§gE§f] Votre $craftName a terminé de s'assembler dans la forge !");
        }
    }
}