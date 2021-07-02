<?php


namespace EloniaCore\EloniaEssential\Tasks;


use EloniaCore\EloniaCore;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use EloniaCore\EloniaEssential\Essential;

class AtmTask extends Task
{
    public function onRun(int $currentTick)
    {
        // je l'instaure ici car flm de faire une task apart
        date_default_timezone_set('Europe/Paris');
        if(date("G:i") == "23:59") {
            if (EloniaCore::getInstance()->getEssential()->jour === 30){
                EloniaCore::getInstance()->getEssential()->jour = 1;
            }else EloniaCore::getInstance()->getEssential()->jour++;
        }
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            if (isset(Essential::$atm[$player->getName()])){
                Essential::$atm[$player->getName()] = Essential::$atm[$player->getName()]+0.80;
            }else Essential::$atm[$player->getName()] = 0.80;
        }
    }

}