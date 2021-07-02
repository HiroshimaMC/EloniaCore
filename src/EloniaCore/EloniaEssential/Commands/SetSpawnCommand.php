<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaGroups\Groups;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class SetSpawnCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("setspawn", $core);
        $this->setDescription("SetSpawn");
        $this->setPermission("set.spawn");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "set.spawn")){
                Essential::setSpawn($sender->getPosition());
                $sender->sendMessage("§f[§gE§f] Le spawn/lobby/hub a été définis.");
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }

}