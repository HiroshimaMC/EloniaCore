<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class FeedCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("feed", $core);
        $this->setDescription("Permet de régénérai sa barre de nourriture entièrement.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "feed.cmd")){
                $sender->setFood(20);
                $sender->setSaturation(20);
                $sender->sendMessage("§f[§gE§f] Votre barre de nourriture est désormais pleine !");
            }else{
                $sender->sendMessage(EloniaCore::VIP_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }
}