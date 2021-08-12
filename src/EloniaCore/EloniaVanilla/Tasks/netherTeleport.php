<?php


namespace EloniaCore\EloniaVanilla\Tasks;


use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\ChangeDimensionPacket;
use pocketmine\network\mcpe\protocol\PlayStatusPacket;
use pocketmine\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class netherTeleport extends Task{
	private Player $player;
	private int $level;
	private Vector3 $pos;

	private $isEnd = false;

	public function __construct(Player $player, int $dimension, Vector3 $vector3){
		$this->player = $player;
		$this->level = $dimension;
		$this->pos = $vector3;
	}

	public function onRun(int $currentTick){
		$pk = new ChangeDimensionPacket();
		$pk->dimension = $this->level;
		$pk->position = $this->pos;
		$pk->respawn = false;
		$this->player->dataPacket($pk);
		$this->player->teleport($this->pos);
		EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function(int $currentTick) : void{
			$player = Server::getInstance()->getPlayer($this->player->getName());
			if($player){
				$player->sendPlayStatus(PlayStatusPacket::PLAYER_SPAWN);
				$this->isEnd = true;
				EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function(int $currentTick) use ($player): void{
					if($player->isOnline()){
						Challenge::updateBossBar($player);
					}
				}), 20);
			}
		}), 20);
	}

	public function getPlayer(): Player{
		return $this->player;
	}

	public function isEnd(): bool{
		return $this->isEnd;
	}
}