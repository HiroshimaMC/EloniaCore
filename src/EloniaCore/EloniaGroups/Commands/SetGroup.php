<?php


namespace EloniaCore\EloniaGroups\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaGroups\Entities\GroupsEntity;
use EloniaCore\EloniaGroups\Groups;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class SetGroup extends PluginCommand
{

    public function __construct(EloniaCore $core)
    {
        parent::__construct("setgroup", $core);
        $this->setDescription("SetGroup");
        $this->setPermission("set.group");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "set.group")){
                if (isset($args[0]) && isset($args[1])) {
                    if (Server::getInstance()->getPlayer($args[0]) != null) {
                        $player = Server::getInstance()->getPlayer($args[0]);
                    } else {
                        $player = Server::getInstance()->getOfflinePlayer($args[0]);
                    }
                    if ($player === null) {
                        $sender->sendMessage("/setgroup {player} {group}");
                        return;
                    }
                    $group = EloniaCore::getInstance()->getGroups()->getGroup($args[1]);
                    if ($group instanceof GroupsEntity) {
                        EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $group);
                    } else {
                        $sender->sendMessage("/setgroup {player} {group}");
                    }
                } else $sender->sendMessage("/setgroup {player} {group}");
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            if (isset($args[0]) && isset($args[1])) {
                if (Server::getInstance()->getPlayer($args[0]) != null) {
                    $player = Server::getInstance()->getPlayer($args[0]);
                } else {
                    $player = Server::getInstance()->getOfflinePlayer($args[0]);
                }
                if ($player === null) {
                    $sender->sendMessage("/setgroup {player} {group}");
                    return;
                }
                $group = EloniaCore::getInstance()->getGroups()->getGroup($args[1]);
                if ($group instanceof GroupsEntity) {
                    EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $group);
                } else {
                    $sender->sendMessage("/setgroup {player} {group}");
                }
            } else $sender->sendMessage("/setgroup {player} {group}");
        }
    }

}