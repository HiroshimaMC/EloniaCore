<?php


namespace EloniaCore\EloniaShop\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaShop\Forms\ShopForm;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class ShopCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("shop", $core);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            ShopForm::Category($sender);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}