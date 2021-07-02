<?php


namespace EloniaCore\Entities;


use EloniaCore\Main;
use pocketmine\entity\Skin;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\block\Block;

use EloniaCore\tasks\BoxTask;
use EloniaCore\ui\BoxForm;


class BoxEntity extends \pocketmine\entity\Human
{

    /*
     * Properties :
     */

    const ITEM_CLEAR = Item::WATERLILY;
    const ITEM_TAG = "boxTag";
    const KEY_ID = Item::BOWL;

    public static $lotsList = [];
    public $cooldown = [];
    
    public $type;

    public function initEntity(): void
    {

        $this->setSkin($this->getCustomSkin());
        parent::initEntity();
        $this->setup();

    }

    public function setup() {
     
        $this->type = $this->namedtag->getString("type");
        $this->setNameTag("§7- §e§lBox {$this->getType()} §r§7-\n§f(§7Clickez gauche pour les lots§f)");

    } 
    
    /*
     * Ici tu met le type de box que tu veux :
     */
    
    
    public function setType($type) {
    	$this->type = $type;
	} 
	
	public function getType() {
		return $this->type;
	} 
	
	/*
	 * Les récompenses de chaque type :
	 */
    
     public function getLoots() {
     	switch($this->getType()) {
     	
     	    case "Boutique":
             return [Item::get(383, 57, 1), Item::get(383, 13, 1), Item::get(383, 34, 1), Item::get(133, 0, 64), Item::get(372, 0, 5), Item::get(52, 0, 1), Item::get(378, 0, 1), ((Item::get(281, 0, 2))->setCustomName("Elementaire")), ((Item::get(281, 0, 3))->setCustomName("Premium"))];
             break;
             
     	    case "Vote":
     	    return [Item::get(410, 0, 10), Item::get(17, 0, 32), Item::get(337, 0, 1), Item::get(336, 0, 1), Item::get(465, 0, 1), Item::get(341, 0, 1), Item::get(444, 0, 1), Item::get(42, 0, 16), ((Item::get(281, 0, 1))->setCustomName("Premium")), ((Item::get(281, 0, 1))->setCustomName("Elementaire"))];
             break;             
             
     	    case "Event":
     	    return [Item::get(52, 0, 1), Item::get(383, 43, 1), Item::get(138, 0, 1), Item::get(57, 0, 64), Item::get(262, 12, 1), ((Item::get(281, 0, 1))->setCustomName("Premium"))];
             break;             
             
     	    case "Elementaire":
     	    return [Item::get(336, 0, 1), Item::get(341, 0, 1), Item::get(337, 0, 1), Item::get(465, 0, 1)];
             break;             
             
     	    case "Premium":
     	    return [Item::get(383, 34, 1), Item::get(372, 0, 2), Item::get(437, 0, 1), Item::get(410, 0, 16), Item::get(86, 0, 64), Item::get(433, 0, 1), Item::get(414, 0, 1), ((Item::get(281, 0, 1))->setCustomName("Elementaire"))];
             break;             
             
     	} 
     } 



    /*
     * Ici on annule toute sorte de dégat sur la box :
     */

    public function attack(EntityDamageEvent $event): void
    {
        if($event instanceof EntityDamageByEntityEvent)
        {

            $item = $event->getDamager()->getInventory()->getItemInHand();
            $player = $event->getDamager();

            if($player->getInventory()->contains(Item::get(BoxEntity::KEY_ID, 0, 1)))
            {

                if($player->isSneaking()) {
                    $event->getDamager()->sendForm(new BoxForm($this));
                }

                if(!isset($this->cooldown[$player->getName()]) or (isset($this->cooldown[$player->getName()]) and $this->cooldown[$player->getName()] < time()))
                {

                    $this->cooldown[$player->getName()] = time() + count(BoxEntity::$lotsList);
                    Main::getInstance()->getScheduler()->scheduleRepeatingTask(new BoxTask($event->getDamager(), $this), 20);

                } else {

                    if(isset($this->cooldown[$player->getName()]) and $this->cooldown[$player->getName()] > time())
                    {
                        $event->setCancelled();
                    }

                }

            } else {

                $event->getDamager()->sendForm(new BoxForm($this));

            }


            if($event->getDamager()->getInventory()->getItemInHand()->getId() === self::ITEM_CLEAR)
            {
                $event->getDamager()->sendMessage("§a- §fVous avez supprimé la box avec succés.");
                $this->close();
            }


        }

        $event->setCancelled(true);

    }

    /*
     * Ici on return le nouveau model de la box :
     */

    public function getCustomSkin()
    {

        $imageName = Main::getInstance()->getDataFolder() . "Box/texture.box.png";

        $image = imagecreatefrompng($imageName);
        $data = '';

        for ($y = 0; $y < imagesy($image); $y++) {

            for ($x = 0; $x < imagesx($image); $x++) {

                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $data .= chr($r) . chr($g) . chr($b) . chr(255);
            }
        }

        imagedestroy($image);

        $geometryData = file_get_contents(Main::getInstance()->getDataFolder() . "Box/Box.geo.json");
        return new Skin($this->getSkin()->getSkinId(), $data, "", "geometry.Box", $geometryData);

    }

    public function getPoucentage($type, $id, $m, $name)
    {
        if ($type == "Boutique"){
            switch ($id){
                case 383:
                    switch ($m){
                        case 57:
                            return "10%";
                           break;
                        case 13:
                            return "5%";
                            break;
                        case 34:
                            return "14%";
                            break;
                    }
                    break;
                case 133:
                    return "19%";
                    break;
                case 372:
                    return "12%";
                    break;
                case 52:
                    return "11%";
                    break;
                case 378:
                    return "2%";
                    break;
                case 281:
                    switch ($name){
                        case "Elementaire":
                            return "12%";
                            break;
                        case "Premium":
                            return "15%";
                            break;
                    }
                    break;
            }
        }elseif ($type == "Vote"){
            switch ($id){
                case 410:
                case 17:
                case 42:
                    return "20%";
                    break;
                case 337:
                case 336:
                case 465:
                case 341:
                    return "3%";
                    break;
                case 444:
                    return "23%";
                    break;
                case 281:
                    return "5%";
                    break;
            }
        }elseif ($type == "Event"){
            switch ($id){
                case 383:
                    return "10%";
                    break;
                case 138:
                    return "7%";
                    break;
                case 57:
                    return "25%";
                    break;
                case 262:
                    return "8%";
                    break;
                case 281:
                case 52:
                    return "15%";
                    break;
            }
        }elseif ($type == "Elementaire"){
            switch ($id){
                case 341:
                    return "20%";
                    break;
                case 337:
                case 336:
                    return "25%";
                    break;
                case 465:
                    return "30%";
                    break;
            }
        }elseif ($type == "Premium"){
            switch ($id){
                case 383:
                    return "10%";
                    break;
                case 372:
                case 281:
                    return "18%";
                    break;
                case 437:
                    return "5%";
                    break;
                case 410:
                    return "22%";
                    break;
                case 86:
                    return "13%";
                    break;
                case 433:
                    return "2%";
                    break;
                case 414:
                    return "12%";
                    break;
            }
        }
    }


}