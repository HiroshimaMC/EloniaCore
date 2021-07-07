<?php


namespace EloniaCore\EloniaShop\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaShop\Forms\Boutique\CategoryBoutiqueForm;
use EloniaCore\EloniaShop\Forms\ShopForm;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class BoutiqueCommand extends PluginCommand{

	public function __construct(EloniaCore $core)
	{
		parent::__construct("boutique", $core);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args)
	{
		if ($sender instanceof Player){
			new CategoryBoutiqueForm($sender);
		}else $sender->sendMessage(EloniaCore::CONSOLE);
	}
}