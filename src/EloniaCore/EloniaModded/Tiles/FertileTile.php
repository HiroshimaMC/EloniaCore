<?php


namespace EloniaCore\EloniaModded\Tiles;


use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class FertileTile extends Tile
{
    private int $upgrade;

    protected function readSaveData(CompoundTag $nbt): void
    {
        if ($nbt->getInt("RottenAmount", null) !== null ) $this->upgrade = $nbt->getInt("RottenAmount"); else $this->upgrade = 0;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setInt("RottenAmount", $this->upgrade);
    }

    public function getRottenFlesh(): int
    {
        return $this->upgrade;
    }

    public function addRottenFlesh(): int
    {
        return $this->upgrade = $this->upgrade+1;
    }

    public function setRottenFlesh(int $amount): int
    {
        return $this->upgrade = $amount;
    }

    public static function createNBT(Vector3 $pos, ?int $face = null, ?Item $item = null, ?Player $player = null): CompoundTag
    {
        $upgrade = 0;
        if ($item->getNamedTagEntry("RottenAmount") !== null){
            $upgrade = (int)$item->getNamedTagEntry("RottenAmount")->getValue();
        }
        $nbt = new CompoundTag("", [
            new StringTag(self::TAG_ID, static::getSaveId()),
            new IntTag(self::TAG_X, (int) $pos->x),
            new IntTag(self::TAG_Y, (int) $pos->y),
            new IntTag(self::TAG_Z, (int) $pos->z),
            new IntTag("RottenAmount", (int)$upgrade)
        ]);
        $nbt->setInt("RottenAmount", $upgrade);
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