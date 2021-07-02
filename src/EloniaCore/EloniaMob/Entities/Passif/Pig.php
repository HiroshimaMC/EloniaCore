<?php


namespace EloniaCore\EloniaMob\Entities\Passif;


use EloniaCore\EloniaMob\Utils\PassifMob;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\Player;

class Pig extends PassifMob
{
    public $width = 0.9;
    public $height = 0.9;
    public const NETWORK_ID = self::PIG;

    public function getName(): string
    {
        return "Cochon";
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
            Item::get(Item::RAW_PORKCHOP, 0, mt_rand(1, 3 * $lootingL)),
        ];
    }

    public function getXpDropAmount(): int
    {
        return mt_rand(1, 3);
    }
}