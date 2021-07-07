<?php

namespace EloniaCore\Party\event;

use EloniaCore\EloniaCore;
use EloniaCore\Party\event\highest\OnBreakBlockHighest;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\EventPriority;
use pocketmine\Server;

class EventFactory
{

    public function __construct()
    {
        $this->init();
    }

    public function init(): void{
        $manager = Server::getInstance()->getPluginManager();
        foreach (self::setup() as $param){
            $manager->registerEvent($param[0], $param[1], $param[2], $param[3], EloniaCore::getInstance(), $param[4]??false);
        }
    }

    /**
     * @return array
     */
    private static function setup(): array
    {
        return [
            [
                BlockBreakEvent::class,
                new OnBreakBlockHighest(),
                EventPriority::HIGHEST,
                new OnBreakBlockHighest()
            ]
        ];
    }
}