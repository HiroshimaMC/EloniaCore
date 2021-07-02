<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use pocketmine\block\Block;
use pocketmine\block\CocoaBlock;
use pocketmine\event\block\BlockGrowEvent;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\Player;

class Cacao extends CocoaBlock
{
    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null) : bool{
        $faces = [3 => 2, 5 => 1, 2 => 0, 4 => 3];
        if($blockClicked->getId() === 17 && $blockClicked->getDamage() === 3){
            $this->meta = $faces[$face] ?? 18 /*Chiffre au hasard -_-*/;
            if ($this->meta !== 18){
                $this->getLevelNonNull()->setBlock($blockReplace, $this, true, true);
                return true;
            }
        }
        return false;
    }

    public function onNearbyBlockChange() : void{
        if($this->getDamage() === 0 or 4 or 8){
            if ($this->getSide(Vector3::SIDE_WEST)->getId() === Block::WOOD && $this->getSide(Vector3::SIDE_WEST)->getDamage() === 3) {
                $this->getLevelNonNull()->useBreakOn($this);
                return;
            }
        }
        /*if($this->getDamage() === 2 or 6 or 10){
            if ($this->getSide(Vector3::SIDE_EAST)->getId() !== Block::WOOD && $this->getSide(Vector3::SIDE_EAST)->getDamage() !== 3) {
                $this->getLevelNonNull()->useBreakOn($this);
                return;
            }
        }*/
        /*if($this->getDamage() === 1 or 5 or 9){
            if ($this->getSide(Vector3::SIDE_NORTH)->getId() !== Block::WOOD && $this->getSide(Vector3::SIDE_NORTH)->getDamage() !== 3) {
                $this->getLevelNonNull()->useBreakOn($this);
                return;
            }
        }
        if($this->getDamage() === 3 or 7 or 11){
            if ($this->getSide(Vector3::SIDE_SOUTH)->getId() !== Block::WOOD && $this->getSide(Vector3::SIDE_SOUTH)->getDamage() !== 3) {
                $this->getLevelNonNull()->useBreakOn($this);
                return;
            }
        }*/
    }

    public function ticksRandomly() : bool{
        return true;
    }

    public function onRandomTick() : void{
        if(mt_rand(0, 2) === 1){
            if($this->meta <= 0x07){
                $block = clone $this;
                $block->meta += 4;
                $ev = new BlockGrowEvent($this, $block);

                $ev->call();
                if(!$ev->isCancelled()){
                    $this->getLevelNonNull()->setBlock($this, $ev->getNewState(), true, true);
                }
            }
        }
    }

}