<?php


namespace EloniaCore\EloniaVanilla\Items;


use EloniaCore\EloniaVanilla\Blocks\SpawnerBlock;
use pocketmine\block\Block;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\Player;

class SpawnEgg extends \pocketmine\item\SpawnEgg
{
    public function onActivate(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector): bool
    {
        if ($blockClicked instanceof SpawnerBlock) {
            return false;
        }
        $level = $player->getLevel();
        $nbt = Entity::createBaseNBT($blockReplace->add(1, 0, 1), null, lcg_value() * 360, 0);
        $entity = Entity::createEntity($this->meta, $level, $nbt);
        if ($entity instanceof Entity) {
            if ($player->isCreative()) {
                $entity->spawnToAll();
                return true;
            }
        }
        return true;
    }

}