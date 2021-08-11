<?php


namespace EloniaCore\EloniaEssential\Tasks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Entities\DropBox;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class SpawnDropBox extends Task{
	public function __construct(){
		date_default_timezone_set("Europe/Paris");
	}

	public function onRun(int $currentTick){
		$date = new \DateTime("now");

		$config =EloniaCore::getInstance()->getEssential()->getDropBoxConfig();
		if($config->get('time') === $date->format("H"). ':' .$date->format("i")){
			foreach($config->get('dropBox') as $data){
				new DropBox(null, null, $data);
			}
			foreach (Server::getInstance()->getOnlinePlayers() as $player){
                $player->sendMessage($config->get('messageOnSpawn'));
            }
		}
	}
}