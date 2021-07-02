<?php


namespace EloniaCore\EloniaModded\Blocks;


use pocketmine\block\Block;
use pocketmine\block\Solid;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\Player;

class Forge extends Solid
{
    public function __construct()
    {
        parent::__construct(251, 0, "Forge", 251);
    }

    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null) : bool
    {
        $this->setDamage(2);
        $this->getLevel()->setBlock($this, $this, true, true);
        return true;
    }

    public function getName(): string
    {
        return "Forge";
    }
}