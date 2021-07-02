<?php


namespace EloniaCore\EloniaModded\Items\Tools;


use pocketmine\item\Item;

class MouleFill extends Item
{
    public function __construct()
    {
        parent::__construct(Item::MAGMA_CREAM, 0, "Moule Remplit");
    }
}