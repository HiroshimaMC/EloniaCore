<?php


namespace EloniaCore\EloniaBoss\Tasks;


use EloniaCore\EloniaBoss\Boss;
use EloniaCore\EloniaCore;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class SpawnTask extends Task
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        date_default_timezone_set("Europe/Paris");
        $this->core = $core;
    }

    public function onRun(int $currentTick)
    {
        $config = EloniaCore::getInstance()->getBoss()->getConfig();
        $date = new \DateTime("now");
        foreach ($config->get("heure") as $time){
            $time = explode(":", $time);
            if ($time[0] === $date->format("H") && $time[1] === $date->format("i")){
                EloniaCore::getInstance()->getBoss()->spawn();
                Server::getInstance()->broadcastMessage("[§gE§f] Un boss vient de spawn, /arene pour s'y tp !");
                $this->core->getScheduler()->scheduleRepeatingTask(new BossTask($this->core), 20*60*10);
            }
        }

    }

}