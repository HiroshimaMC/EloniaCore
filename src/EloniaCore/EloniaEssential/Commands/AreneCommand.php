<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class AreneCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("arene", $core);
        $this->setDescription("Téléporte au monde Arene");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $level = Server::getInstance()->getLevelByName("Arene");
            Server::getInstance()->loadLevel("Arene");
            $sender->teleport($level->getSafeSpawn());
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}