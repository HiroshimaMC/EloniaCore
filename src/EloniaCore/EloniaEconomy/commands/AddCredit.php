<?php


namespace EloniaCore\EloniaEconomy\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\Server;

class AddCredit extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("addcredit", $core);
        $this->setDescription("AddCredit");
        $this->setPermission("credit.add");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "credit.add")) {
                if ($args[0] && $args[1] !== null) {
                    if (Server::getInstance()->getPlayer($args[0]) != null) {
                        $player = Server::getInstance()->getPlayer($args[0]);
                    } else {
                        $player = Server::getInstance()->getOfflinePlayer($args[0]);
                    }
                    Economy::addCreditMember($player, $args[1]);
                }
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            if ($args[0] && $args[1] !== null) {
                if (Server::getInstance()->getPlayer($args[0]) != null) {
                    $player = Server::getInstance()->getPlayer($args[0]);
                } else {
                    $player = Server::getInstance()->getOfflinePlayer($args[0]);
                }
                Economy::addCreditMember($player, $args[1]);
            }
        }
    }

}