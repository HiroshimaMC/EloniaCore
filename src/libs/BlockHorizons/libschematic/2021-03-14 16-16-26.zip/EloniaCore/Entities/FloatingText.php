<?php


namespace EloniaCore\Entities;


use pocketmine\event\entity\EntityDamageEvent;

class FloatingText extends \pocketmine\entity\Entity
{

    public const NETWORK_ID = self::CHICKEN;

    public $width = 0;
    public $height = 0;
   
    public function initEntity(): void
    {
        $this->setScale(0.0001);

        $this->setNameTagVisible();
        $this->setNameTagAlwaysVisible();

        $this->propertyManager->setFloat(self::DATA_BOUNDING_BOX_WIDTH, 0.0);
        $this->propertyManager->setFloat(self::DATA_BOUNDING_BOX_HEIGHT, 0.0);
    }

    /*
     * Properties of the entity :
     * PS : Setting the mob immobile ect...
     */

    public function isImmobile(): bool
    {
        return true;
    }

    public function isFireProof(): bool
    {
        return true;
    }

    public function attack(EntityDamageEvent $source): void
    {
        $source->setCancelled(true);
    }

    public function canBeCollidedWith(): bool
    {
        return false;
    }

}