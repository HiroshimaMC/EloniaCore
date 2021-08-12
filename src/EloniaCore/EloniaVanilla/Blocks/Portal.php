<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use EloniaCore\EloniaVanilla\Tasks\netherTeleport;
use pocketmine\block\Air;
use pocketmine\block\Block;
use pocketmine\block\BlockToolType;
use pocketmine\block\Transparent;
use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\types\DimensionIds;
use pocketmine\Player;
use pocketmine\Server;

class Portal extends Transparent
{

	private $teleportationTask = [];

    /** @var int $id */
    protected $id = Block::PORTAL;

    public function __construct($meta = 0){
        $this->meta = $meta;
    }

    /**
     * @return string
     */
    public function getName(): string{
        return "Portal";
    }

    /**
     * @return float
     */
    public function getHardness(): float{
        return -1;
    }

    /**
     * @return float
     */
    public function getResistance(): float{
        return 0;
    }

    /**
     * @return int
     */
    public function getToolType(): int{
        return BlockToolType::TYPE_PICKAXE;
    }

    /**
     * @return bool
     */
    public function canPassThrough(): bool{
        return true;
    }

    /**
     * @return bool
     */
    public function hasEntityCollision(): bool{
        return true;
    }

    /**
     * @param Item $item
     * @param Player|null $player
     * @return bool
     */
    public function onBreak(Item $item, Player $player = null): bool{
        if($this->getSide(Vector3::SIDE_WEST) instanceof Portal or
            $this->getSide(Vector3::SIDE_EAST) instanceof Portal
        ){//x方向
            for($x = $this->x; $this->getLevel()->getBlockIdAt($x, $this->y, $this->z) == Block::PORTAL; $x++){
                for($y = $this->y; $this->getLevel()->getBlockIdAt($x, $y, $this->z) == Block::PORTAL; $y++){
                    $this->getLevel()->setBlock(new Vector3($x, $y, $this->z), new Air());
                }
                for($y = $this->y - 1; $this->getLevel()->getBlockIdAt($x, $y, $this->z) == Block::PORTAL; $y--){
                    $this->getLevel()->setBlock(new Vector3($x, $y, $this->z), new Air());
                }
            }
            for($x = $this->x - 1; $this->getLevel()->getBlockIdAt($x, $this->y, $this->z) == Block::PORTAL; $x--){
                for($y = $this->y; $this->getLevel()->getBlockIdAt($x, $y, $this->z) == Block::PORTAL; $y++){
                    $this->getLevel()->setBlock(new Vector3($x, $y, $this->z), new Air());
                }
                for($y = $this->y - 1; $this->getLevel()->getBlockIdAt($x, $y, $this->z) == Block::PORTAL; $y--){
                    $this->getLevel()->setBlock(new Vector3($x, $y, $this->z), new Air());
                }
            }
        }else{//z方向
            for($z = $this->z; $this->getLevel()->getBlockIdAt($this->x, $this->y, $z) == Block::PORTAL; $z++){
                for($y = $this->y; $this->getLevel()->getBlockIdAt($this->x, $y, $z) == Block::PORTAL; $y++){
                    $this->getLevel()->setBlock(new Vector3($this->x, $y, $z), new Air());
                }
                for($y = $this->y - 1; $this->getLevel()->getBlockIdAt($this->x, $y, $z) == Block::PORTAL; $y--){
                    $this->getLevel()->setBlock(new Vector3($this->x, $y, $z), new Air());
                }
            }
            for($z = $this->z - 1; $this->getLevel()->getBlockIdAt($this->x, $this->y, $z) == Block::PORTAL; $z--){
                for($y = $this->y; $this->getLevel()->getBlockIdAt($this->x, $y, $z) == Block::PORTAL; $y++){
                    $this->getLevel()->setBlock(new Vector3($this->x, $y, $z), new Air());
                }
                for($y = $this->y - 1; $this->getLevel()->getBlockIdAt($this->x, $y, $z) == Block::PORTAL; $y--){
                    $this->getLevel()->setBlock(new Vector3($this->x, $y, $z), new Air());
                }
            }
        }

        return true;
    }

    /**
     * @param Item $item
     * @param Block $block
     * @param Block $target
     * @param int $face
     * @param Vector3 $facePos
     * @param Player|null $player
     * @return bool
     */
    public function place(Item $item, Block $block, Block $target, int $face, Vector3 $facePos, Player $player = null): bool{
        if($player instanceof Player){
            $this->meta = $player->getDirection() & 0x01;
        }
        $this->getLevel()->setBlock($block, $this, true, true);

        return true;
    }

    /**
     * @param Item $item
     * @return array
     */
    public function getDrops(Item $item): array{
        return [];
    }

    /**
     * @param Entity $entity
     */
    public function onEntityCollide(Entity $entity): void
    {
        if ($entity instanceof Player) {
			$elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($entity);
			if(!RanksManager::elonienHasRank($elonien, 'Expert')) {
				$entity->sendTip('§cRank Expert pour debloquer');
				return;
			}
			$playerName = $entity->getName();
			if(isset($this->teleportationTask[$playerName])){
				if(!$this->teleportationTask[$playerName]->isEnd()){
					return;
				}
			}
			if ($entity->getLevel() instanceof Level && $elonien->hasIsland()) {
                if ($entity->getLevel()->getName() != $elonien->getIsland()->getNetherLevel()->getName()) { // OVERWORLD -> NETHER
                    $level = $elonien->getIsland()->getNetherLevel();
                    $posNether = $level->getSpawnLocation();
					$teleportationTask = new netherTeleport($entity, DimensionIds::NETHER, $posNether);
					$this->teleportationTask[$playerName] = $teleportationTask;
					EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask($teleportationTask, 20 * 4);
				} else {
                    $level = $elonien->getIsland()->getLevel();
                    $posOverworld = $level->getSpawnLocation();
					$teleportationTask = new netherTeleport($entity, DimensionIds::OVERWORLD, $posOverworld);
					$this->teleportationTask[$playerName] = $teleportationTask;
					EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask($teleportationTask, 20 * 4);
				}
            }
        } else {
            $entity->teleport(Server::getInstance()->getDefaultLevel()->getSafeSpawn());
        }
    }

}