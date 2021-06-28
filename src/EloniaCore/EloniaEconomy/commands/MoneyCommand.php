<?php


namespace EloniaCore\EloniaEconomy\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class MoneyCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("money", $core);
        $this->setDescription("Ouvre l'interface de money !");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            Economy::MoneyUI($sender);
        }else{
            $sender->sendMessage("Pas dans la console");
        }
    }

}