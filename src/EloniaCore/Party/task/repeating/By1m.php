<?php

namespace EloniaCore\Party\task\repeating;

use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\DropPartyManager;
use EloniaCore\Party\managers\FarmPartyManager;
use EloniaCore\Party\managers\VotePartyManager;
use pocketmine\scheduler\Task;

class By1m extends Task
{
    /**
     * @var Loader
     */
    private $loader;

    /**
     * By1m constructor.
     * @param Loader $loader
     */
    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
    }

    /**
     * @param int $currentTick
     */
    public function onRun(int $currentTick)
    {
        $manager = $this->loader->getManagerLoader();
        /** @var DropPartyManager $dropparty */
        $dropParty = $manager->getManager(IContent::DROPPARTY);
        $dropParty->getDropPartyInstance()->taskToDo();
        /** @var VotePartyManager $voteParty */
        $voteParty = $manager->getManager(IContent::VOTEPARTY);
        $voteParty->taskToDo();
        /** @var FarmPartyManager $farmPartyManager
            Todo desactivé temporairement
         */
        //$farmPartyManager = Loader::getInstance()->getManagerLoader()->getManager(IContent::FARM_PARTY);
        //$farmPartyManager->getFarmParty()->taskToDo();
    }
}