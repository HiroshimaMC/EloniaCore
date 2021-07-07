<?php

namespace EloniaCore\Party\commands\dropparty;

use EloniaCore\EloniaCore;
use EloniaCore\Party\commands\BaseCommand;
use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\DropPartyManager;
use EloniaCore\utils\MessageReplacer;
use pocketmine\command\CommandSender;

class DropPartyCommand extends BaseCommand
{
    /**
     * DropPartyCommand constructor.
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
        /** @var DropPartyManager $droppartyManager */
        $droppartyManager = $loader->getManagerLoader()->getManager(IContent::DROPPARTY);
        $hourMinute = $droppartyManager->getDropPartyInstance()->getRemainingTime();
        $sender->sendMessage((new MessageReplacer())->replace(
            $loader->getResourceManager()->getResource(IContent::DROPPARTY)->get('broadcastTimer'),
            [
                'prefix' => Core201::$prefix,
                'hour' => $hourMinute[0],
                'minute' => $hourMinute[1]
            ]
        ));
    }
}