<?php


namespace EloniaCore\EloniaEssential\Tasks;


use EloniaCore\EloniaEssential\Entities\DropBox;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class SpawnDropBox extends Task{
	public function __construct(){
		date_default_timezone_set("Europe/Paris");
	}

	public function onRun(int $currentTick){
		$date = new \DateTime("now");
		$time = explode(":", DropBox::TIME_TO_SPAWN);
		if ($time[0] === $date->format("H") && $time[1] === $date->format("i")){
			new DropBox();
			Server::getInstance()->broadcastMessage('§aUn larguage vient de tomber !');
		}
	}
}