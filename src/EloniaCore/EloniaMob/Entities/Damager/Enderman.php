<?php


namespace EloniaCore\EloniaMob\Entities\Damager;


use EloniaCore\EloniaMob\Utils\DamagerMob;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\Player;

class Enderman extends DamagerMob
{
    public const NETWORK_ID = self::ENDERMAN;

    public $length = 0.9;
    public $height = 1.8;
    public $width = 0.3;

    public function getName(): string{
        return "Enderman";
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
        return [
            Item::get(Item::ENDER_PEARL, 0, mt_rand(0, 1 * $lootingL)),
        ];
    }

    public function getXpDropAmount(): int
    {
        return 5 + mt_rand(1, 3);
    }
}