<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class EchangeRoom extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("echangeroom", $core);
        $this->setDescription("Téléporte au lieu");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $level = Server::getInstance()->getLevelByName("Echange");
            Server::getInstance()->loadLevel("Echange");
            $sender->teleport($level->getSafeSpawn());
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}