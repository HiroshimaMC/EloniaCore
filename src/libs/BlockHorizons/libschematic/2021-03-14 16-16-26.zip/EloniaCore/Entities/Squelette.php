<?php


namespace EloniaCore\Entities;


use EloniaCore\API;
use pocketmine\entity\Entity;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\item\LeatherBoots;
use pocketmine\item\LeatherCap;
use pocketmine\item\LeatherPants;
use pocketmine\item\LeatherTunic;
use pocketmine\level\Level;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Color;
use revivalpmmp\pureentities\components\MobEquipment;
use revivalpmmp\pureentities\entity\monster\walking\Skeleton;

class Squelette extends Skeleton
{

    private $time = 0;

    public $health = 20;


    public function getName(): string
    {
        return "Squelette - Mine Fer";
    }

    protected $maxJumpHeight = 1;

    public function isOnFire(): bool
    {
        return false;
    }

    /**
     * @var MobEquipment
     */
    protected $mobEquipment;


    public function getDrops(): array
    {
        $chance = API::getMinChance("squelette", "IronMob");
        $maxchance = API::getMaxChance("squelette", "IronMob");
        $rand = mt_rand(0, $maxchance);
        if ($rand <= $chance) {
            $drop = API::getDropMob("squelette", "IronMob");
            $dropm = API::getDropMMob("squelette", "IronMob");
            $dropc = API::getDropCMob("squelette", "IronMob");
            return [Item::get($drop, $dropm, $dropc)];
        }else{
            return parent::getDrops();
        }
    }


    /*public function initEntity(): void
    {
        $this->mobEquipment = new MobEquipment($this);
        $this->mobEquipment->init();
        $sword = Item::get(Item::IRON_SWORD);
        $leggins = new LeatherPants();
        $leggins->setCustomColor(new Color(96,96,96));
        $chestplate = new LeatherTunic();
        $chestplate->setCustomColor(new Color(96, 96, 96));
        $boots = new LeatherBoots();
        $boots->setCustomColor(new Color(96, 96, 96));
        $helmet = new LeatherCap();
        $helmet->setCustomColor(new Color(96, 96, 96));
        $this->mobEquipment->setLeggings($leggins);
        $this->mobEquipment->setChestplate($chestplate);
        $this->mobEquipment->setBoots($boots);
        $this->mobEquipment->setHelmet($helmet);
        $this->mobEquipment->setMainHand($sword);
    }*/

    public function entityBaseTick(int $tickDiff = 1): bool{
        $this->setNameTag("Squelette - Mine Fer\n".$this->getHealth()."/".$this->getMaxHealth()."");
        $this->time++;
        if ($this->time === 10){
            $lvl = Server::getInstance()->getLevelByName("Spawn");
        }
        $newtag = parent::entityBaseTick($tickDiff);
        $this->mobEquipment = new MobEquipment($this);
        $this->mobEquipment->init();
        $sword = Item::get(Item::IRON_SWORD);
        $leggins = new LeatherPants();
        $leggins->setCustomColor(new Color(96,96,96));
        $chestplate = new LeatherTunic();
        $chestplate->setCustomColor(new Color(96, 96, 96));
        $boots = new LeatherBoots();
        $boots->setCustomColor(new Color(96, 96, 96));
        $helmet = new LeatherCap();
        $helmet->setCustomColor(new Color(96, 96, 96));
        $this->mobEquipment->setLeggings($leggins);
        $this->mobEquipment->setChestplate($chestplate);
        $this->mobEquipment->setBoots($boots);
        $this->mobEquipment->setHelmet($helmet);
        $this->mobEquipment->setMainHand($sword);
        return $newtag;
    }

    public function getMaxHealth(): int
    {
        return API::getHealhMob("squelette", "IronMob");
    }


    public function attackEntity(Entity $player)
    {
        if($this->attackDelay > 10 && $this->distanceSquared($player) < 2){
            $this->attackDelay = 0;
            if($player instanceof Player){
                $damage = $this->getDamage();
                $ev = new EntityDamageByEntityEvent($this, $player, EntityDamageEvent::CAUSE_ENTITY_ATTACK, $damage);
                $player->attack($ev);
                $this->checkTamedMobsAttack($player);
            }
        }
    }

    public function getDamage(int $difficulty = null): float
    {
        return API::getDamageMob("squelette", "IronMob");
    }

    public function getSpeed(): float
    {
        return API::getSpeedMob("squelette", "IronMob");
    }

    public function getMobEquipment(): MobEquipment
    {
        $this->mobEquipment = new MobEquipment($this);
        $this->mobEquipment->init();
        $sword = Item::get(Item::IRON_SWORD);
        $leggins = new LeatherPants();
        $leggins->setCustomColor(new Color(96,96,96));
        $chestplate = new LeatherTunic();
        $chestplate->setCustomColor(new Color(96, 96, 96));
        $boots = new LeatherBoots();
        $boots->setCustomColor(new Color(96, 96, 96));
        $helmet = new LeatherCap();
        $helmet->setCustomColor(new Color(96, 96, 96));
        $this->mobEquipment->setLeggings($leggins);
        $this->mobEquipment->setChestplate($chestplate);
        $this->mobEquipment->setBoots($boots);
        $this->mobEquipment->setHelmet($helmet);
        $this->mobEquipment->setMainHand($sword);
        return $this->mobEquipment;
    }

}