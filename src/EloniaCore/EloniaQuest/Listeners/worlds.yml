<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class HealCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("heal", $core);
        $this->setDescription("Permet de régénérai sa vie entièrement.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "heal.cmd")){
                $sender->setHealth(20);
                $sender->sendMessage("§f[§gE§f] Votre vie est désormais pleine !");
            }else{
                $sender->sendMessage(EloniaCore::VIP_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }
}