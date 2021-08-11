<?php


namespace EloniaCore\tasks\MineTask;


use EloniaCore\Entities\Vindicateur;
use EloniaCore\Entities\Zombie;
use EloniaCore\Main;
use pocketmine\block\Air;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class EmeraldTask extends Task
{
    private $m;

    private $c = 0;

    public function __construct(Main $main)
    {
        $this->m = $main;
    }

    public function onRun(int $currentTick)
    {
        $config = $this->m->config;
        $monde = $config->get("monde");
        $level = Server::getInstance()->getLevelByName("Mine");
        $mine = Main::getCoordsConfig("EmeraldMob");
        #coord = $mine[array_rand($mine)];
        foreach ($mine as $coord) {
            $finalcoords = explode(":", $coord);
            back:
            $nbt = Entity::createBaseNBT(new Vector3((int)$finalcoords[0], (int)$finalcoords[1], (int)$finalcoords[2]));
            $zombie = new Vindicateur($level, $nbt);
            $zombie->spawnToAll();
            $this->c++;
            $spawnnumber = $this->m->mine->get("EmeraldMob")["vindicateur"]["spawn-number"];
            if (!$this->c === $spawnnumber) {
                goto back;
            }
        }
    }

}