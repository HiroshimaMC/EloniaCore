<?php


namespace EloniaCore\EloniaModded\Tiles;


use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class ExpBankTile extends Tile
{
    private int $exp;

    protected function readSaveData(CompoundTag $nbt): void
    {
        if ($nbt->getInt("ExpAmount", null) !== null ) $this->exp = $nbt->getInt("ExpAmount"); else $this->exp = 0;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setInt("ExpAmount", $this->exp);
    }

    public function getExpAmount(): int
    {
        return $this->exp;
    }

    public function addExpAMount(int $amount): int
    {
        return $this->exp = $this->exp+$amount;
    }

    public function setExpAmount(int $amount): int
    {
        return $this->exp = $amount;
    }

    public function removeExpAmount(int $amount): int
    {
        return $this->exp = $this->exp-$amount;
    }

    public static function createNBT(Vector3 $pos, ?int $face = null, ?Item $item = null, ?Player $player = null): CompoundTag
    {
        $exp = 0;
        if ($item->getNamedTagEntry("ExpAmount") !== null){
            $exp = (int)$item->getNamedTagEntry("ExpAmount")->getValue();
        }
        $nbt = new CompoundTag("", [
            new StringTag(self::TAG_ID, static::getSaveId()),
            new IntTag(self::TAG_X, (int) $pos->x),
            new IntTag(self::TAG_Y, (int) $pos->y),
            new IntTag(self::TAG_Z, (int) $pos->z),
            new IntTag("ExpAmount", (int)$exp)
        ]);
        if($item !== null){
            $customBlockData = $item->getCustomBlockData();
            if($customBlockData !== null){
                foreach($customBlockData as $customBlockDataTag){
                    $nbt->setTag(clone $customBlockDataTag);
                }
            }
        }
        return $nbt;
    }

}