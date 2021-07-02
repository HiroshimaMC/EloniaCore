<?php


namespace EloniaCore\EloniaModded\Tiles;


use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class TotemTile extends Tile
{
    private int $upgrade;

    protected function readSaveData(CompoundTag $nbt): void
    {
        if ($nbt->getInt("FarmerTotem") !== null ) $this->upgrade = $nbt->getInt("FarmerTotem"); else $this->upgrade = 1;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setInt("FarmerTotem", $this->upgrade);
    }

    public function getUpgrade(): int
    {
        return $this->upgrade;
    }

    public function addUpgrade(): int
    {
        return $this->upgrade = $this->upgrade+1;
    }

    public static function createNBT(Vector3 $pos, ?int $face = null, ?Item $item = null, ?Player $player = null): CompoundTag
    {
        $upgrade = 1;
        if ($item->getNamedTagEntry("FarmerTotem") !== null){
            $upgrade = (int)$item->getNamedTagEntry("FarmerTotem")->getValue();
        }
        $nbt = new CompoundTag("", [
            new StringTag(self::TAG_ID, static::getSaveId()),
            new IntTag(self::TAG_X, (int) $pos->x),
            new IntTag(self::TAG_Y, (int) $pos->y),
            new IntTag(self::TAG_Z, (int) $pos->z),
            new IntTag("FarmerTotem", (int)$upgrade)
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