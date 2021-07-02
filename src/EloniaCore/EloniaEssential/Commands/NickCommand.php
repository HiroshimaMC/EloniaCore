<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class NickCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("nick", $core);
        $this->setDescription("Changer son nom en jeu");
        $this->setPermission("nick.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "nick.cmd")){
                if (isset($args[0])){
                    if ($args[0] == "reset") {
                        if ($sender->namedtag->hasTag("nick")) $sender->namedtag->removeTag("nick");
                        $sender->sendMessage("§f[§gE§f] Votre pseudo a été réinitialiser.");
                    } else {
                        $sender->namedtag->setString("nick", $args[0]);
                        $sender->sendMessage("§f[§gE§f] Votre pseudo a été changé en {$args[0]}.");
                    }
                }else $sender->sendMessage("§f[§gE§f] Il manque un argument (/nick pseudo | reset)");
            }else $sender->sendMessage(EloniaCore::VIP_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}