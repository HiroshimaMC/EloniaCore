<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class SpawnCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("spawn", $core);
        $this->setDescription("Se téléporter au spawn.");
        $this->setAliases(["lobby", "hub"]);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $sender->teleport(Essential::getSpawn());
            $sender->sendMessage("§f[§gE§f] Vous avez été téléporté au spawn.");
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }

}