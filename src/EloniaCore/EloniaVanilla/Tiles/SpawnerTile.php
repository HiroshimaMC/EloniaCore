<?php


namespace EloniaCore\EloniaVanilla\Tiles;


use pocketmine\block\Block;
use pocketmine\entity\Entity;
use pocketmine\entity\Human;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\level\particle\FloatingTextParticle;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\tile\Spawnable;

class SpawnerTile extends Spawnable
{
    private int $upgrade = 1;
    private int $spawner = 0;
    public int $delay;

    private int $tick = 0;

    public FloatingTextParticle $text;


    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setInt("Upgrade", $this->upgrade);
        $nbt->setInt("SpawnerType", $this->spawner);
    }

    protected function readSaveData(CompoundTag $nbt): void
    {
      if ($nbt->getInt("Upgrade") !== null) $this->upgrade = $nbt->getInt("Upgrade");
      if ($nbt->getInt("SpawnerType") !== null) $this->spawner = $nbt->getInt("SpawnerType");
      $this->delay = 0;
    }

    public function getSpawner(): ?int
    {
        return $this->spawner;
    }

    protected function addAdditionalSpawnData(CompoundTag $nbt): void
    {
        // nope
    }

    public function onUpdate(): bool
    {
        if ($this->closed) return false;
        $this->timings->startTiming();
        if ($this->canUpdate()) {
            $number = 0;
            if ($this->delay >= $this->getDelayByUpgrade()) { // check if delay > delayByUpgrade
                $success = 0;
                for ($i = 0; $i < 16; $i++) {
                    if ($success > 0) {
                        $this->delay = 0;
                        return true;
                    }
                    $pos = $this->add(mt_rand() / mt_getrandmax() * 8, mt_rand(-1, 1), mt_rand() / mt_getrandmax() * 8);
                    $target = $this->getLevel()->getBlock($pos);
                    if ($target->getId() == Item::AIR) {
                        $success++;
                        respawn:
                        $entity = Entity::createEntity($this->getSpawner(), $this->getLevel(), Entity::createBaseNBT($target->add(0.5, 0, 0.5), null, lcg_value() * 360, 0));
                        if ($entity instanceof Entity) {
                            $entity->spawnToAll();
                            $number++;
                        }
                        if ($number < $this->getEntityNumber()){
                            goto respawn;
                        }
                    }
                }
                if ($success > 0) {
                    $this->delay = 0; // reset delay because the entity spawning
                }
            } else {
                $this->delay++; // +1 delay because the entity not spawning
            }
        }
        $this->timings->stopTiming();
        if ($this->tick === 20){
            $this->tick = 0;
            $number = $this->getUpgrade();
            $entityName = $this->entityName($this->getSpawner());
            $timeRemaining = round(($this->getDelayByUpgrade()/20)-($this->delay/20));
            if(!isset($this->text)){
                $text = new FloatingTextParticle($this->asPosition()->add(0.5, 1, 0.5), "§7$timeRemaining secondes", "§gx{$number} §f{$entityName}");
                $this->level->addParticle($text, $this->level->getPlayers());
                $this->text = $text;

            } else {
                $this->text->setTitle("§gx{$number} §f{$entityName}");
                $this->text->setText("§7$timeRemaining secondes");
                $this->level->addParticle($this->text, $this->level->getPlayers());

            }
			$block = $this->level->getBlock($this);
			if($block->getId() !== Block::MOB_SPAWNER){
				$this->text->setInvisible(true);
				$this->level->addParticle($this->text, $this->level->getPlayers());
				$this->close();
			}
        }else $this->tick++;
        return true;
    }

    public function canUpdate(): bool
    {
        // Credit => BurgerSpawner - Heisenburger69 => https://github.com/Heisenburger69/BurgerSpawners
        if (!$this->getLevel()->isChunkLoaded($this->getX() >> 4, $this->getZ() >> 4)) return false;

        if ($this->getSpawner() === 0) return false;

        if ($this->getLevel()->getNearestEntity($this, 25, Human::class) instanceof Player) return true;

        return false;
    }

    public function getDelayByUpgrade(): int
    {
        switch ($this->upgrade){
            default:
            case 1:
                return 45*20;
            case 2:
                return 25*20;
            case 3:
                return 15*20;
        }
    }

    public function setSpawner(int $spawner): void
    {
        $this->spawner = $spawner;
    }

    /**
     * @return int
     */
    public function getUpgrade(): int
    {
        return $this->upgrade;
    }

    public function addUpgrade(): int
    {
        return $this->upgrade = $this->upgrade+1;
    }

    public static function createNBT(Vector3 $pos, ?int $face = null, ?Item $item = null, ?Player $player = null): CompoundTag
    {
        $upgrade = 1;
        if ($item->getNamedTagEntry("Upgrade") !== null){
            $upgrade = (int)$item->getNamedTagEntry("Upgrade")->getValue();
        }
        $spawner = 0;
        if ($item->getNamedTagEntry("SpawnerType") !== null){
            $spawner = (int)$item->getNamedTagEntry("SpawnerType")->getValue();
        }
        $nbt = new CompoundTag("", [
            new StringTag(self::TAG_ID, static::getSaveId()),
            new IntTag(self::TAG_X, (int) $pos->x),
            new IntTag(self::TAG_Y, (int) $pos->y),
            new IntTag(self::TAG_Z, (int) $pos->z),
            new IntTag("Upgrade", (int)$upgrade),
            new IntTag("SpawnerType", (int)$spawner)
        ]);

        return $nbt;
    }

    public function getEntityNumber(): int
    {
        switch ($this->upgrade){
            default:
            case 1:
                return 1;
            case 2:
                return 3;
            case 3:
                return 5;
        }
    }

    public function __construct(Level $level, CompoundTag $nbt)
    {
        parent::__construct($level, $nbt);
        $this->scheduleUpdate();
		$text = new FloatingTextParticle($this->asPosition()->add(0.5, 1, 0.5), "§70 secondes", "§gx0 §f[x]");
		$this->level->addParticle($text, $this->level->getPlayers());
		$this->text = $text;
    }

    private function entityName(?int $getSpawner): string
    {
        $egg = [57 => "Vindicateur", 11 => "Vache", 12 => "Cochon", 13 => "Mouton", 33 => "Crepper", 38 => "Enderman", 35 => "Araignée", 43 => "Blaze", 32 => "Zombie", 34 => "Squelette", 36 => "Pigmen"];
        return $egg[$getSpawner] ?? "Inconnu";
    }
}