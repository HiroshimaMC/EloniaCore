<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaGroups\Groups;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class DelEventCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("delevent", $core);
        $this->setDescription("DelEvent");
        $this->setPermission("del.event");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "del.event")){
                Essential::setEvent($sender->getPosition());
                $sender->sendMessage("§f[§gE§f] Le point d'event a été supprimé");
                Essential::$event = false;
                Server::getInstance()->broadcastMessage("§f[§gE§f] L'event est terminé !");
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }

}