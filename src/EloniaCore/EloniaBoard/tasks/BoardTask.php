<?php


namespace EloniaCore\EloniaBoard\tasks;


use EloniaCore\EloniaBoard\Scoreboard;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\VotePartyManager;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class BoardTask extends Task
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
    }

    public function onRun(int $currentTick)
    {
        foreach (Scoreboard::$scoreboards as $player){
			Scoreboard::updateScoreboard($player);
        }
    }
}