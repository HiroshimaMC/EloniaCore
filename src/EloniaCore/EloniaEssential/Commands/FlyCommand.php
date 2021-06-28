<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class FlyCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("fly", $core);
        $this->setDescription("Active le fly");
        $this->setPermission("fly.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "fly.cmd")){
                if ($sender->getAllowFlight()) {
                    $sender->setAllowFlight(false);
                    $sender->setAllowMovementCheats(false);
                    $sender->setFlying(false);
                    $sender->sendMessage("§f[§gE§f] Le fly a été désactiver.");
                }else{
                    $sender->setAllowMovementCheats(true);
                    $sender->setAllowFlight(true);
                    $sender->sendMessage("§f[§gE§f] Le fly a été activer.");
                }
            }
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}