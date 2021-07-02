<?php


namespace EloniaCore\tasks;


use EloniaCore\Main;
use pocketmine\block\Block;
use pocketmine\item\Item;
use pocketmine\level\particle\DestroyBlockParticle;
use pocketmine\level\particle\ItemBreakParticle;
use pocketmine\level\particle\SmokeParticle;
use pocketmine\level\particle\SporeParticle;
use pocketmine\level\particle\TerrainParticle;
use pocketmine\scheduler\Task;

class CultureTask extends Task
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
        if ($this->t === 30){
                $level->setBlock($this->ab, Block::get($this->b->getId(), 7));
                $id = $this->getTaskId();
                $this->m->getScheduler()->cancelTask($id);
        }else {
                $level->addParticle(new ItemBreakParticle($this->ab, Item::get(351, 15)));
        }
    }
}
