<?php


namespace EloniaCore\EloniaBox\Utils;


use pocketmine\item\Item;

class Reward
{
    private Item $item;
    private int $chance;

    public function __construct(string $data)
    {
        $id = explode(":", $data);
        $this->item = Item::get($id[0], $id[1], $id[2]);
        $this->chance = $id[3];
    }

    /**
     * @return Item
     */
    public function getItem(): Item
    {
        return $this->item;
    }

    /**
     * @return int|mixed
     */
    public function getChance()
    {
        return $this->chance;
    }
}