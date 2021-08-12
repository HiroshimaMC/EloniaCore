<?php


namespace EloniaCore\EloniaVanilla\Tasks;


use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use pocketmine\level\Position;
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
		EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function(int $currentTick) : void{
			$player = Server::getInstance()->getPlayer($this->player->getName());
			if($player){
				$player->sendPlayStatus(PlayStatusPacket::PLAYER_SPAWN);
				$player->teleport($this->pos);
				$this->isEnd = true;
				Challenge::updateBossBar($player);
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