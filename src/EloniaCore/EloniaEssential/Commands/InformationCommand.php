<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class InformationCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("informations", $core);
        $this->setDescription("Téléporte aux informations");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $level = Server::getInstance()->getLevelByName("Informations");
            Server::getInstance()->loadLevel("Informations");
            $sender->teleport($level->getSafeSpawn());
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}