<?php


namespace EloniaCore\EloniaEssential\Tasks;


use EloniaCore\EloniaEssential\Essential;
use pocketmine\Player;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class CombatTask extends Task
{
    public function onRun(int $currentTick)
    {
        foreach (Essential::$inCombat as $entity => $time){
            if ((time()-$time) > 15){
                $player = Server::getInstance()->getPlayer($entity);
                if ($player instanceof Player){
                    $player->sendMessage(Essential::$combatMessage[1]);
                }
                unset(Essential::$inCombat[$entity]);
            }
        }
    }

}