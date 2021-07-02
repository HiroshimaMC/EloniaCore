<?php


namespace EloniaCore\EloniaKits\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaKits\Forms\Kit;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class KitCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("kit", $core);
        $this->setDescription("Liste des kits");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            Kit::ListKit($sender);
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }
}