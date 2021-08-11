<?php

namespace EloniaCore\Party\event\highest;

use EloniaCore\Party\event\executor\farmparty\OnFarmPartyBreakBlock;
use pocketmine\event\Event;
use pocketmine\event\Listener;
use pocketmine\plugin\EventExecutor;

class OnBreakBlockHighest implements Listener, EventExecutor
{
    public function execute(Listener $listener, Event $event)
    {
        OnFarmPartyBreakBlock::execute($event);
    }
}