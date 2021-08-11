<?php


namespace EloniaCore\EloniaEconomy\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class AdminCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("adminmoney", $core);
        $this->setDescription("Admin Money");
        $this->setPermission("money.admin");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "money.admin")){
                Economy::AdminUI($sender);
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            $sender->sendMessage("Pas dans la console");
        }
    }

}