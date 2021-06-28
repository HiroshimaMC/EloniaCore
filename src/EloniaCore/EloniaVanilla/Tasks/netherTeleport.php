<?php


namespace EloniaCore\EloniaVanilla\Tasks;


use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\ChangeDimensionPacket;
use pocketmine\network\mcpe\protocol\PlayStatusPacket;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class netherTeleport extends Task
{
    private Player $player;
    private int $level;
    private Vector3 $pos;

    public function __construct(Player $player, int $dimension, Vector3 $vector3)
    {
        $this->player = $player;
        $this->level = $dimension;
        $this->pos = $vector3;
    }

    public function onRun(int $currentTick)
    {
        $pk = new ChangeDimensionPacket();
        $pk->dimension = $this->level;
        $pk->position = $this->pos;
        $pk->respawn = false;
        $this->player->dataPacket($pk);
        $this->player->sendPlayStatus(PlayStatusPacket::PLAYER_SPAWN);
        $this->player->teleport($this->pos);
    }

}