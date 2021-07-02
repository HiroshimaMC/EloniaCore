<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\item\Dye;
use pocketmine\math\Vector3;
use pocketmine\Player;

class CacaoSeed extends Dye
{
    public function __construct()
    {
        parent::__construct(4);
    }

    public function getBlock(): Block
    {
        return BlockFactory::get(Block::COCOA_BLOCK);
    }

}