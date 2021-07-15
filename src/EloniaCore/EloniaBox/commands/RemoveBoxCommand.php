<?php


namespace EloniaCore\EloniaBox\commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use pocketmine\Player;

class RemoveBoxCommand extends PluginCommand{
	public function __construct()
	{
		parent::__construct("removebox", EloniaCore::getInstance());
		$this->setDescription("Remove a box entity");
		$this->setUsage('/removebox [cancel]');
		$this->setPermission('box.usage');
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args){
		if (!$this->testPermission($sender)) {
			return;
		}
		if(!($sender instanceof Player)){
			$sender->sendMessage(EloniaCore::CONSOLE);
			return;
		}
		$boxManager = EloniaCore::getInstance()->getBox();
		if(count($args) === 0){
			$boxManager->setOnRemoveBox($sender->getName());
			$sender->sendMessage('§aTape un box pour le supprimer. /removebox cancel pour annuler');
			return;
		}
		$cancel = array_shift($args);
		if($cancel === 'cancel'){
			$boxManager->cancelOnRemovebox($sender->getName());
		} else {
			throw new InvalidCommandSyntaxException();
		}
	}
}