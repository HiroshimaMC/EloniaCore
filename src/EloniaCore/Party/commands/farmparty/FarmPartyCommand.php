<?php

namespace EloniaCore\Party\commands\farmparty;

use EloniaCore\EloniaCore;
use EloniaCore\Party\commands\BaseCommand;
use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\FarmPartyManager;
use pocketmine\command\CommandSender;

class FarmPartyCommand extends BaseCommand
{
    /**
     * FarmPartyCommand constructor.
     * @param Loader $loader
     * @param string $name
     * @param string $description
     * @param string $usage
     * @param string|null $permission
     */
    public function __construct(EloniaCore $loader, string $name, string $description, string $usage, ?string $permission)
    {
        parent::__construct($loader, $name, $description, $usage, $permission);
    }

    /**
     * @param CommandSender $sender
     * @param string $commandLabel
     * @param array $args
     */
    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        $loader = Loader::getInstance();
        /** @var FarmPartyManager $farmPartyManager */
        $farmPartyManager = $loader->getManagerLoader()->getManager(IContent::FARM_PARTY);
        $time = $farmPartyManager->getFarmParty()->getRemainingTime();
        $sender->sendMessage($farmPartyManager->getFarmParty()->getReplacer()->replace($farmPartyManager->getResource()->get('broadcastFarmParty'),
            [
                'prefix' => Core201::$prefix,
                'hour' => $time[0],
                'minute' => $time[1]
            ]));
    }
}