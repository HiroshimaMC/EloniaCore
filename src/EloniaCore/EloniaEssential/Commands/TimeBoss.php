<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class TimeBoss extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("timeboss", $core);
        $this->setDescription("Heure du Boss");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $sender->sendMessage("§f[§gE§f] Le Boss apparait à 14H et 19H (heures française).");
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}