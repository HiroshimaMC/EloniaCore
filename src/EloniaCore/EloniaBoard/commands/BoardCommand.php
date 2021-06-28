<?php


namespace EloniaCore\EloniaBoard\commands;


use EloniaCore\EloniaBoard\Scoreboard;
use EloniaCore\EloniaCore;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\command\CommandSender;

class BoardCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("scoreboard", $core);
        $this->setDescription("Active/désactive le scoreboard");
        $this->setAliases(["sh", "sb"]);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (isset($args[0])){
                if ($args[0] == "on"){
                    if(!isset(Scoreboard::$scoreboards[($player = $sender->getName())])) Scoreboard::$scoreboards[$sender->getName()] = $sender->getName();
                    $sender->sendMessage("§f[§gE§f] EloniaBoard activé !");
                }elseif ($args[0] == "off"){
                    if(isset(Scoreboard::$scoreboards[($player = $sender->getName())])) {
                    Scoreboard::remove($sender);
                    }
                    $sender->sendMessage("§f[§gE§f] EloniaBoard desactivé !");
                }
            }else{
                $sender->sendMessage("/scoreboard on|off");
            }
        }else{
            $sender->sendMessage("Pas dans la console");
        }
    }

}