<?php

namespace EloniaCore\EloniaBox\commands;

use EloniaCore\EloniaBox\Box;
use EloniaCore\EloniaBox\Entities\BoxEntity;
use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class BoxCommand extends PluginCommand{

	public function __construct()
	{
		parent::__construct("box", EloniaCore::getInstance());
		$this->setDescription("Spawn a box entity");
		$this->setUsage('box [id]');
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
		$boxConfig = EloniaCore::getInstance()->getBox()->getBoxConfig();
		if(count($args) === 0){
			$boxIdName = "\n";
			foreach($boxConfig->getAll() as $id => $value){
				$boxIdName .= $id . ': ' .$value['boxName'] . "\n";
			}
			$sender->sendMessage("§aListe des box et son id: \n$boxIdName\nFaite /box <id> pour faire spawn un box");
		} else {
			$typeId = array_shift($args);
			if(!$boxConfig->get($typeId)){
				$sender->sendMessage('§cVeillez entrer un id de box existant');
				return;
			}
			$boxEntity = new BoxEntity($sender->getLevel(), Box::createBaseNBT($sender));
			$boxEntity->initializeBox($typeId);
			$sender->sendMessage('§aVous avez bien faire spawn un box id ' . $typeId);
		}

	}


}