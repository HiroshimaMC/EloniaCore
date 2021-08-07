<?php


namespace EloniaCore\EloniaBox\Utils;


use pocketmine\item\Item;

class Reward
{
    const REWARD_TYPE = [
        'item',
        'credit',
        'money',
    ];

    private string $type;


    private Item $item;

    private int $amount;

    private int $chance;

    public function __construct(string $data)
    {
        $id = explode(":", $data);
        $this->type = $id[0];
        switch ($id[0]){
            case self::REWARD_TYPE[0]:
                $this->item = Item::get($id[1], $id[2], $id[3]);
                $this->chance = $id[4];
                break;
            case self::REWARD_TYPE[1]:
            case self::REWARD_TYPE[2]:
                $this->amount = $id[1];
                $this->chance = $id[2];
                break;
        }

    }


    public function getType(): string{
        return $this->type;
    }

    public function getAmount(): int{
        return $this->amount;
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