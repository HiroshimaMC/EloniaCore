<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class EndCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("end", $core);
        $this->setDescription("Téléporte au monde de l'end");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $level = Server::getInstance()->getLevelByName("EndWorld");
            Server::getInstance()->loadLevel("EndWorld");
            $sender->teleport($level->getSafeSpawn());
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}