<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class ClearCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("clear", $core);
        $this->setDescription("Supprimer tout le contenue de votre inventaire");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $clear = 0;
            foreach ($sender->getInventory()->getContents() as $index => $value){
                $sender->getInventory()->setItem($index, Item::get(Item::AIR));
                $clear++;
            }
            $sender->sendMessage("§f[§gE§f] Le contenue de votre inventaire a été supprimer ($clear items).");
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}