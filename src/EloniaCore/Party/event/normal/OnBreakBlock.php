<?php

namespace EloniaCore\Party\event\normal;

use EloniaCore\Party\event\executor\farmparty\OnFarmPartyBreakBlock;
use pocketmine\event\Event;
use pocketmine\event\Listener;
use pocketmine\plugin\EventExecutor;

class OnBreakBlock implements Listener, EventExecutor
{
    public function execute(Listener $listener, Event $event)
    {
        OnFarmPartyBreakBlock::execute($event);
    }
}