<?php


namespace EloniaCore\EloniaVanilla\Inventory;


use pocketmine\inventory\ContainerInventory;
use pocketmine\level\Level;
use pocketmine\network\mcpe\protocol\BlockEventPacket;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\WindowTypes;
use pocketmine\Player;

class ShulkerInventory extends ContainerInventory
{
    public function getDefaultSize(): int
    {
        return 57;
    }

    public function getNetworkType(): int
    {
        return WindowTypes::CONTAINER;
    }

    public function getName(): string
    {
        return "ShulkerBox";
    }

    public function onOpen(Player $who): void
    {
        parent::onOpen($who);
        $level = $this->getHolder()->getLevel();
        if ($level instanceof Level){
            $this->animation(true);
            $level->broadcastLevelSoundEvent($this->getHolder()->add(0.5, 0.5, 0.5), LevelSoundEventPacket::SOUND_SHULKERBOX_OPEN);
        }
    }

    public function onClose(Player $who): void
    {
        $level = $this->getHolder()->getLevel();
        if ($level instanceof Level){
            $this->animation(false);
            $level->broadcastLevelSoundEvent($this->getHolder()->add(0.5, 0.5, 0.5), LevelSoundEventPacket::SOUND_SHULKERBOX_OPEN);
        }
        parent::onClose($who);
    }

    public function animation(bool $status): void
    {
        $pk = new BlockEventPacket();
        $pk->x = (int)$this->getHolder()->x;
        $pk->y = (int)$this->getHolder()->y;
        $pk->z = (int)$this->getHolder()->z;
        $pk->eventType = 1;
        $pk->eventData = $status ? 1 : 0;
        $this->getHolder()->getLevel()->addChunkPacket($this->getHolder()->getX() >> 4, $this->getHolder()->getZ() >> 4, $pk);
    }

}