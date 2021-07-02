<?php


namespace EloniaCore\EloniaVanilla\Entities\Other;


use EloniaCore\EloniaVanilla\Tiles\SpawnerTile;
use pocketmine\entity\Entity;
use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;

class SpawnerEntity extends Entity
{

    public const NETWORK_ID = self::PLAYER;

    public $height = 1.0;
    public $width = 1.0;
    private int $tick = 0;

    public function __construct(Level $level, CompoundTag $nbt)
    {
        parent::__construct($level, $nbt);
        $this->scheduleUpdate();
        $this->setNameTagVisible(true);
    }

    public function onUpdate(int $currentTick): bool
    {
        if ($this->tick === 20){
            $tile = $this->getLevel()->getTile(new Vector3($this->getX(), $this->getY()-1, $this->getZ()));
            if ($tile instanceof SpawnerTile){
                $number = $tile->getUpgrade();
                $name = $this->entityName($tile->getSpawner());
                $time = $tile->getDelayByUpgrade() - $tile->delay;
                $this->setNameTag("§gx{$number} §f{$name}\n§7{$time} seconde");
            }else $this->close();
        }else{
            $this->tick++;
        }
        return true;
    }

    private function entityName(?int $getSpawner): string
    {
        $egg = [11 => "Vache", 12 => "Cochon", 13 => "Mouton", 33 => "Crepper", 38 => "Enderman", 35 => "Araignée", 43 => "Blaze", 32 => "Zombie", 34 => "Squelette", 36 => "Pigmen"];
        return $egg[$getSpawner] ?? "Spawner Inactif";
    }
}