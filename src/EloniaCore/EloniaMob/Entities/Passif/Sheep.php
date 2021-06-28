<?php


namespace EloniaCore\EloniaMob\Entities\Passif;


use EloniaCore\EloniaMob\Utils\PassifMob;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\Player;

class Sheep extends PassifMob
{
    public const NETWORK_ID = self::SHEEP;
    public $width = 0.9;
    public $height = 1.3;

    public function getName(): string
    {
        return "Mouton";
    }

    public function getDrops(): array{
        $lootingL = 1;
        $cause = $this->lastDamageCause;
        if($cause instanceof EntityDamageByEntityEvent){
            $damager = $cause->getDamager();
            if($damager instanceof Player){

                $looting = $damager->getInventory()->getItemInHand()->getEnchantment(Enchantment::LOOTING);
                if($looting !== null){
                    $lootingL = $looting->getLevel();
                }else{
                    $lootingL = 1;
                }
            }
        }
        return [
            Item::get(Item::WOOL, 0, 1 * $lootingL), //TODO: Check proper color
            Item::get(Item::RAW_MUTTON, 0, mt_rand(1, 2 * $lootingL)),
        ];
    }

    public function getXpDropAmount(): int
    {
        return mt_rand(1, 3);
    }
}