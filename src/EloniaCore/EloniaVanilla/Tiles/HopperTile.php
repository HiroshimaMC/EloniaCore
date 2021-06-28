<?php


namespace EloniaCore\EloniaVanilla\Tiles;


use EloniaCore\EloniaVanilla\Blocks\Hopper;
use EloniaCore\EloniaVanilla\Inventory\HopperInventory;
use pocketmine\block\BrewingStand;
use pocketmine\entity\object\ItemEntity;
use pocketmine\inventory\DoubleChestInventory;
use pocketmine\inventory\InventoryHolder;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\tile\Chest;
use pocketmine\tile\Container;
use pocketmine\tile\ContainerTrait;
use pocketmine\tile\Nameable;
use pocketmine\tile\NameableTrait;
use pocketmine\tile\Spawnable;
use pocketmine\tile\Tile;

class HopperTile extends Spawnable implements InventoryHolder, Container, Nameable
{
    use NameableTrait, ContainerTrait;

    private ?HopperInventory $inventory = null;
    private CompoundTag $nbt;
    private int $upgrade;
    private float $distanceX;
    private float $distanceZ;

    protected function readSaveData(CompoundTag $nbt): void
    {
        if ($nbt->getInt("HopperUpgrade", null) !== null ) $this->upgrade = $nbt->getInt("HopperUpgrade"); else $this->upgrade = 1;
        $this->distanceX = $nbt->getFloat("distX");
        $this->distanceZ = $nbt->getFloat("distZ");
        $this->nbt = $nbt;
        $this->inventory = new HopperInventory($this);
        $this->loadItems($nbt);
        $this->scheduleUpdate();
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setInt("HopperUpgrade", $this->upgrade);
        $nbt->setFloat("distX", $this->distanceX);
        $nbt->setFloat("distZ", $this->distanceZ);
        $this->saveItems($nbt);
    }

    public function getInventory()
    {
        return $this->inventory;
    }

    public function getRealInventory()
    {
        return $this->inventory;
    }

    public function getDefaultName(): string
    {
        return "HopperTile";
    }

    /**
     * @return int
     */
    public function getUpgrade(): int
    {
        return $this->upgrade;
    }

    /**
     * @param int $upgrade
     */
    public function setUpgrade(int $upgrade): void
    {
        $this->upgrade = $upgrade;
    }

    public function addUpgrade(): void
    {
        $this->upgrade = $this->upgrade+1;
    }


    public function onUpdate(): bool
    {
        if ((Server::getInstance()->getTick() % 8) == 0) {
            // Code de base => Teaspoon - CortexPe => https://github.com/CortexPE/TeaSpoon
            if (!($this->getBlock() instanceof Hopper)) return false;
            $boundingBox = $this->getBlock()->getBoundingBox();
            $boundingBox->maxY += round(($boundingBox->maxY + 1), 0, PHP_ROUND_HALF_UP);
            foreach($this->getLevel()->getNearbyEntities($boundingBox) as $entity){
                if(!($entity instanceof ItemEntity) or !$entity->isAlive() or $entity->isFlaggedForDespawn() or $entity->isClosed())continue;
                var_dump("coucou");
                $item = $entity->getItem();
                if($item instanceof Item){
                    if($item->isNull()){
                        $entity->kill();
                        continue;
                    }
                    $itemClone = clone $item;
                    $itemClone->setCount(1);
                    if($this->inventory->canAddItem($itemClone)){
                        $this->inventory->addItem($itemClone);
                        $item->count--;
                        if($item->getCount() <= 0){
                            $entity->flagForDespawn();
                        }
                    }
                }
            }

            $source = $this->getLevel()->getTile($this->getBlock()->getSide(Vector3::SIDE_UP));
            if($source instanceof Container){
                $inventory = $source->getInventory();
                $firstOccupied = null;
                if(!($source instanceof BrewingStand)){
                    for($index = 0; $index < $inventory->getSize(); $index++){
                        if(!$inventory->getItem($index)->isNull()){
                            $firstOccupied = $index;
                            break;
                        }
                    }
                }
                if($firstOccupied !== null){
                    $item = clone $inventory->getItem($firstOccupied);
                    $item->setCount(1);
                    if(!$item->isNull()){
                        if($this->inventory->canAddItem($item)){
                            $this->inventory->addItem($item);
                            $inventory->removeItem($item);
                            $inventory->sendContents($inventory->getViewers());
                            if($source instanceof Chest){
                                if($source->isPaired()){
                                    $pair = $source->getPair();
                                    $pInv = $pair->getInventory();
                                    $pInv->sendContents($pInv->getViewers());
                                }
                            }
                        }
                    }
                }
            }

            if(!($this->getLevel()->getTile($this->getBlock()->getSide(Vector3::SIDE_DOWN)) instanceof Hopper)) {
                $target = $this->getLevel()->getTile($this->getBlock()->getSide($this->getBlock()->getDamage()));
                if ($target instanceof Container) {
                    $inv = $target->getInventory();
                    foreach ($this->inventory->getContents() as $item) {
                        if ($item->isNull()) {
                            continue;
                        }
                        $targetItem = clone $item;
                        $targetItem->setCount(1);

                        if ($inv instanceof DoubleChestInventory) {
                            $left = $inv->getLeftSide();
                            $right = $inv->getRightSide();
                            if ($right->canAddItem($targetItem)) $inv = $right; else $inv = $left;
                        }

                        if ($inv->canAddItem($targetItem)) {
                            if (!($target instanceof BrewingStand)) {
                                $inv->addItem($targetItem);
                                $this->inventory->removeItem($targetItem);
                                $inv->sendContents($inv->getViewers());
                            }
                            if ($target instanceof Chest) {
                                if ($target->isPaired()) {
                                    $pair = $target->getPair();
                                    $pInv = $pair->getInventory();
                                    $pInv->sendContents($pInv->getViewers());
                                }
                                break;
                            } else break;
                        }
                    }
                }
            }
        }
        return true;
    }

    public static function createNBT(Vector3 $pos, ?int $face = null, ?Item $item = null, ?Player $player = null): CompoundTag
    {
        $upgrade = 0;
        if ($item->getNamedTagEntry("HopperUpgrade") !== null){
            $upgrade = (int)$item->getNamedTagEntry("HopperUpgrade")->getValue();
        }
        $nbt = new CompoundTag("", [
            new ListTag("Items", []),
            new StringTag("id", "Hopper"),
            new IntTag("x", $pos->x),
            new IntTag("y", $pos->y),
            new IntTag("z", $pos->z),
            new IntTag("HopperUpgrade", (int)$upgrade),
            new FloatTag("distX", (float)$pos->x+2),
            new FloatTag("distZ", (float)$pos->z+2)
        ]);
        return $nbt;
    }

    private function getUpgradeDistance(): array
    {
        return ["x" => $this->distanceX, "z" => $this->distanceZ];
    }

}