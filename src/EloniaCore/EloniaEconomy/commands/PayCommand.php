<?php


namespace EloniaCore\EloniaEconomy\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class PayCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("pay", $core);
        $this->setDescription("Ouvre l'interface de payement !");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            Economy::PayUI($sender);
        }else{
            $sender->sendMessage("Pas dans la console");
        }
    }

}