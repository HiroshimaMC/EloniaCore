<?php

namespace EloniaCore\EloniaMob\Entities\Damager;

use EloniaCore\EloniaMob\Utils\DamagerMob;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\Player;

class Vindicator extends DamagerMob
{
    public const NETWORK_ID = self::VINDICATOR;
    public $width = 0.6;
    public $height = 1.95;

    public function getName(): string
    {
        return "Vindicator";
    }

    public function getDrops(): array{
        $lootingL = 1;
        $cause = $this->lastDamageCause;
        if($cause instanceof EntityDamageByEntityEvent){
            $dmg = $cause->getDamager();
            if($dmg instanceof Player){


                $looting = $dmg->getInventory()->getItemInHand()->getEnchantment(Enchantment::LOOTING);
                if($looting !== null){
                    $lootingL = $looting->getLevel();
                }else{
                    $lootingL = 1;
                }
            }
        }
        return [Item::get(Item::EMERALD, 0, mt_rand(0, 1 * $lootingL))];
    }

    public function getXpDropAmount(): int
    {
        return 10;
    }
}