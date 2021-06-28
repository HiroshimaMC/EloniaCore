<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class EventCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("event", $core);
        $this->setDescription("Se téléporter à l'event en cours.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (Essential::$event === true) {
                $sender->teleport(Essential::getEvent());
                $sender->sendMessage("§f[§gE§f] Vous avez été téléporté à l'event.");
            }else{
                $sender->sendMessage("§f[§gE§f] Aucun event en cours !");
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }

}