<?php


namespace EloniaCore\tasks;


use EloniaCore\events\MineEvent;
use EloniaCore\Main;
use pocketmine\block\Block;
use pocketmine\block\DiamondOre;
use pocketmine\item\Item;
use pocketmine\level\particle\DestroyBlockParticle;
use pocketmine\level\particle\ItemBreakParticle;
use pocketmine\level\particle\Particle;
use pocketmine\level\particle\TerrainParticle;
use pocketmine\math\Vector3;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use pocketmine\utils\Config;

class MineTask extends Task
{
    private $b;
    /**
     * @var Block
     */
    private $ab;
    /**
     * @var Main
     */
    private $m;

    private $t = 0;


    public function __construct(Main $main, Block $ablock, Block $block)
    {
        $this->m = $main;
        $this->ab = $ablock;
        $this->b = $block;
    }

    public function onRun(int $currentTick)
    {
        $this->t++;
        $level = $this->ab->getLevel();
        if ($this->t === 7){
            if ($this->ab->getId() === 142 or 141 or 86 or 59 or 103) {
                $level->setBlock($this->ab, Block::get($this->b->getId(), 7));
                $id = $this->getTaskId();
                $this->m->getScheduler()->cancelTask($id);
            }elseif ($this->ab->getId() === 17) {
                $level->setBlock($this->ab, Block::get($this->b->getId(), 0));
                $id = $this->getTaskId();
                $this->m->getScheduler()->cancelTask($id);
            }else{
                $level->setBlock($this->ab, Block::get($this->b->getId()));
                $id = $this->getTaskId();
                $this->m->getScheduler()->cancelTask($id);
            }
        }else {
            if (!$this->ab->getId() === 142 or 141 or 86 or 59 or 103) {
                $level->addParticle(new DestroyBlockParticle($this->ab, $this->ab));
            }else {
                $level->addParticle(new ItemBreakParticle($this->ab, Item::get(Item::BONE)));
            }
        }
    }
}