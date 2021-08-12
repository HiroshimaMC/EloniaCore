<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\Server;

class MineCommand extends PluginCommand{

	const LEVEL_NAME = 'Mine';

	public function __construct(EloniaCore $core)
	{
		parent::__construct("mine", $core);
		$this->setDescription("Téléporte au monde Mine");
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args)
	{
		if ($sender instanceof Player){
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($sender);
			if(RanksManager::elonienHasRank($elonien, 'Lord')) {
				$level = Server::getInstance()->getLevelByName(self::LEVEL_NAME);
				Server::getInstance()->loadLevel(self::LEVEL_NAME);
				$sender->teleport($level->getSafeSpawn());
			} else {
				$sender->sendMessage('§cRank Lord pour debloquer');
			}

		}else $sender->sendMessage(EloniaCore::CONSOLE);
	}
}