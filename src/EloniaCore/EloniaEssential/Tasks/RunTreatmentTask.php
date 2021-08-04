<?php


namespace EloniaCore\EloniaEssential\Tasks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\config\TreatmentAreaConfig;
use pocketmine\item\Item;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class RunTreatmentTask extends Task{

	public function onRun(int $currentTick){
		$essentialManager = EloniaCore::getInstance()->getEssential();
		foreach($essentialManager->onTreatmentAreaPlayers as $player => $time){
			$playerInstance = Server::getInstance()->getPlayer($player);
			if(!$playerInstance){
				unset($essentialManager->onTreatmentAreaPlayers[$player]);
				continue;
			}
			$updatedTime = ++$time;
			if($updatedTime >= TreatmentAreaConfig::TIME_OF_TREATMENT){
				$startItem = explode(':', TreatmentAreaConfig::START_ITEM);
				$startItemInstance = Item::get($startItem[0], $startItem[1], 1);
				if($playerInstance->getInventory()->contains($startItemInstance)){
					$playerInstance->getInventory()->removeItem($startItemInstance);
					$finalItem = explode(':', TreatmentAreaConfig::FINAL_ITEM);
					$finalItemInstance = Item::get($finalItem[0], $finalItem[1], 1);
					$playerInstance->getInventory()->addItem($finalItemInstance);

					$playerInstance->sendTip('§aSuccès > §fTon maïs viens de se transformer en popcorn !');
				}
				$essentialManager->onTreatmentAreaPlayers[$player] = 0;
			} else {
				$essentialManager->onTreatmentAreaPlayers[$player] = $updatedTime;
				$playerInstance->sendTip("§gTraitement: $updatedTime/".TreatmentAreaConfig::TIME_OF_TREATMENT);
			}
		}
	}
}