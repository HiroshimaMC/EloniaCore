<?php


namespace EloniaCore\EloniaEconomy\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class TopCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("topmoney", $core);
        $this->setDescription("Ouvre l'interface des joueurs les plus riches !");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            Economy::TopUI($sender);
        }else{
            $sender->sendMessage("Pas dans la console");
        }
    }

}