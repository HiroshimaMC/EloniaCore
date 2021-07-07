<?php


namespace EloniaCore\Party\commands\utilities;


use EloniaCore\EloniaCore;
use EloniaCore\Party\commands\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\Player;

class DessousCommand extends BaseCommand
{

    public function __construct(EloniaCore $loader, string $name, string $description, string $usage, ?string $permission)
    {
        parent::__construct($loader, $name, $description, $usage, $permission);
    }


    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if(!($sender instanceof Player)){
            $sender->sendMessage(self::NO_PLAYER);
            return;
        }
        $sender->y--;
        $block = $sender->getLevel()->getBlock($sender);
        $sender->sendMessage("§eL'id du bloc en dessous est ". $block->getId() . ":" . $block->getDamage());
    }
}