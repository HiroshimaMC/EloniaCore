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

class SetEventCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("setevent", $core);
        $this->setDescription("SetEvent");
        $this->setPermission("set.event");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "set.event")){
                Essential::setEvent($sender->getPosition());
                $sender->sendMessage("§f[§gE§f] Le point d'event a été définis.");
                Essential::$event = true;
                Server::getInstance()->broadcastMessage("§f[§gE§f] Un event est disponible ! Tapez /event pour s'y rendre.");
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }

}