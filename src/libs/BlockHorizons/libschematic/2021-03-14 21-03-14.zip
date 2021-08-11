<?php


namespace EloniaCore\tasks;


use EloniaCore\Main;
use pocketmine\level\Level;
use pocketmine\entity\Entity;
use EloniaCore\Entities\BoxEntity;
use pocketmine\event\entity\ItemSpawnEvent;
use pocketmine\event\inventory\InventoryPickupItemEvent;
use pocketmine\item\Item;
use pocketmine\level\particle\HugeExplodeParticle;
use pocketmine\level\sound\AnvilUseSound;
use pocketmine\level\sound\ClickSound;
use pocketmine\Player;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\CompoundTag;

class BoxTask extends \pocketmine\scheduler\Task
{

    private $player;
    private $box;

    private $maxTime;
    private $timer = 0;

    public function __construct(Player $player, BoxEntity $box)
    {
        $this->player = $player;
        $this->box = $box;

        $this->maxTime = rand(1, count($box->getLoots()));
         
    }

    public function onRun(int $currentTick)
    {
        $player = $this->player;

        if (!$this->player->isOnline() or $this->box === null) {
            return Main::getInstance()->getScheduler()->cancelTask($this->getTaskId());
        }

        $playerItem = $this->getKey($player);
        $the_key = null;

        if (!$player->getInventory()->getItemInHand()->getId() === BoxEntity::KEY_ID){

            $player->sendMessage("§c- §7Vous n'avez pas de clef dans votre inventaire.");
            return Main::getInstance()->getScheduler()->cancelTask($this->getTaskId());

        } else {

            $count = 0;

                if ($playerItem->getCustomName() !== $this->box->getType()) {
                    $count++;
                    $player->sendMessage("§c- §7Vous n'avez pas de clef dans votre inventaire.");
                    return Main::getInstance()->getScheduler()->cancelTask($this->getTaskId());
                } else {
                    $the_key = $playerItem;
                }
        }

        $this->timer++;

        $itemName = $this->box->getLoots()[(int)($this->maxTime - 1)];
        $itemName = $itemName->getName();


        $player->getLevel()->addSound(new ClickSound($player->asVector3()));

        if ($this->timer === $this->maxTime) {
            /*
             * Ajout des %
             */

            $rand = rand(0, 100);

            if ($this->box->getType() == "Boutique") {
                if ($rand <= 2) {
                    $item = Item::get(378, 0, 1);
                } elseif ($rand <= 7 && $rand > 2) {
                    $item = Item::get(383, 13, 1);
                } elseif ($rand <= 12 && $rand > 7) {
                    $item = Item::get(383, 57, 1);
                } elseif ($rand <= 42 && $rand > 12) {
                    $item = Item::get(133, 0, 64);
                } elseif ($rand <= 52 && $rand > 42) {
                    $item = Item::get(372, 0, 5);
                } elseif ($rand <= 57 && $rand > 52) {
                    $item = ((Item::get(281, 0, 2))->setCustomName("Elementaire"));
                } elseif ($rand <= 82 && $rand > 57) {
                    $item = Item::get(383, 34, 1);
                } elseif ($rand <= 90 && $rand > 82) {
                    $item = ((Item::get(281, 0, 3))->setCustomName("Premium"));
                } elseif ($rand <= 100 && $rand > 90) {
                    $item = Item::get(383, 34, 1);
                }
            } elseif ($this->box->getType() == "Vote") {
                if ($rand <= 5) {
                    $item = Item::get(341, 0, 1);
                } elseif ($rand <= 10 && $rand > 5) {
                    $item = Item::get(465, 0, 1);
                } elseif ($rand <= 15 && $rand > 10) {
                    $item = Item::get(336, 0, 1);
                } elseif ($rand <= 20 && $rand > 15) {
                    $item = Item::get(337, 0, 1);
                } elseif ($rand <= 23 && $rand > 20) {
                    $item = ((Item::get(281, 0, 1))->setCustomName("Elementaire"));
                } elseif ($rand <= 43 && $rand > 23) {
                    $item = Item::get(410, 0, 10);
                } elseif ($rand <= 63 && $rand > 43) {
                    $item = Item::get(17, 0, 32);
                } elseif ($rand <= 89 && $rand > 63) {
                    $item = Item::get(42, 0, 64);
                } elseif ($rand <= 100 && $rand > 89) {
                    $item = ((Item::get(281, 0, 1))->setCustomName("Premium"));
                }
            } elseif ($this->box->getType() == "Event") {
                if ($rand <= 7) {
                    $item = Item::get(138, 0, 1);
                } elseif ($rand <= 15 && $rand > 7) {
                    $item = Item::get(262, 12, 1);
                } elseif ($rand <= 25 && $rand > 15) {
                    $item = Item::get(383, 43, 1);
                } elseif ($rand <= 50 && $rand > 25) {
                    $item = Item::get(52, 0, 1);
                } elseif ($rand <= 65 && $rand > 50) {
                    $item = ((Item::get(281, 0, 1))->setCustomName("Premium"));
                } elseif ($rand <= 100 && $rand > 65) {
                    $item = Item::get(57, 0, 64);
                }
            } elseif ($this->box->getType() == "Elementaire") {
                if ($rand <= 20) {
                    $item = Item::get(341, 0, 1);
                } elseif ($rand <= 45 && $rand > 20) {
                    $item = Item::get(336, 0, 1);
                } elseif ($rand <= 70 && $rand > 45) {
                    $item = Item::get(337, 0, 1);
                } elseif ($rand <= 100 && $rand > 70) {
                    $item = Item::get(465, 0, 1);
                }
            } elseif ($this->box->getType() == "Premium") {
                if ($rand <= 2) {
                    $item = Item::get(433, 0, 1);
                } elseif ($rand <= 7 && $rand > 2) {
                    $item = Item::get(437, 0, 1);
                } elseif ($rand <= 17 && $rand > 7) {
                    $item = Item::get(383, 34, 1);
                } elseif ($rand <= 29 && $rand > 17) {
                    $item = Item::get(414, 0, 1);
                } elseif ($rand <= 42 && $rand > 29) {
                    #$item =((Item::get(281, 0, 1))->setCustomName("Premium"));
                    $item = Item::get(86, 0, 64);
                } elseif ($rand <= 60 && $rand > 42) {
                    $item = ((Item::get(281, 0, 2))->setCustomName("Elementaire"));
                } elseif ($rand <= 78 && $rand > 60) {
                    $item = Item::get(372, 0, 2);
                } elseif ($rand <= 100 && $rand > 78) {
                    $item = Item::get(410, 0, 16);
                }
            }


            $player->getLevel()->addSound(new AnvilUseSound($player->asVector3()));

            if ($this->box !== null) {

                $this->box->getLevel()->addParticle(new HugeExplodeParticle(new Vector3($this->box->x, $this->box->y + 4, $this->box->z)));

                $this->dropItem(new Vector3($this->box->x, $this->box->y + 4, $this->box->z), $item, null, 10, $this->box->getLevel());
                $i = $player->getInventory()->getItemInHand();

                    if ($i->getCustomName() === $the_key->getCustomName()){
                        $i->setCount($i->getCount() - 1);
                        $i->setDamage($i->getDamage());
                        $player->getInventory()->setItemInHand($i);
                    }

                if ($player->getInventory()->canAddItem($item)) {
                    $player->getInventory()->addItem($item);
                    $player->sendMessage("§f- §eVous avez eu §f" . $item->getName() . " §fx" . $item->getCount() . " §een ouvrant la box");
                } else {
                    $player->getLevel()->dropItem(new Vector3($this->box->x, $this->box->y, $this->box->z), $item);

                    $player->sendMessage("§a- §fVous n'avez pas assez de place ducoup votre item est tombé par terre, prenez le !");
                }

                return Main::getInstance()->getScheduler()->cancelTask($this->getTaskId());

            }
        }
    }

    public function dropItem(Vector3 $source, Item $item, Vector3 $motion = null, int $delay = 10, Level $level){
		$motion = $motion ?? new Vector3(lcg_value() * 0.2 - 0.1, 0.2, lcg_value() * 0.2 - 0.1);
		$itemTag = $item->nbtSerialize();
		$itemTag->setName("Item");

		if(!$item->isNull()){
			$nbt = Entity::createBaseNBT($source, $motion, lcg_value() * 360, 0);
			$nbt->setShort("Health", 5);
			$nbt->setShort("PickupDelay", $delay);
			$nbt->setTag($itemTag);
			$itemEntity = Entity::createEntity("FloatingItem", $level, $nbt);
        $itemEntity->spawnToAll();
		}
		return null;
	}

    public function getKey(Player $player){
        return $player->getInventory()->getItemInHand();
    } 

}