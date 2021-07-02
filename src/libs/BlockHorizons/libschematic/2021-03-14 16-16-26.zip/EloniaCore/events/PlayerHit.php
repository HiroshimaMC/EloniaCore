<?php


namespace EloniaCore\events;


use EloniaCore\API;
use EloniaCore\Entities\BoxEntity;
use EloniaCore\Entities\Pigmen;
use EloniaCore\Entities\Squelette;
use EloniaCore\Entities\Vindicateur;
use EloniaCore\Entities\WitherSquelette;
use EloniaCore\Entities\Zombie;
use EloniaCore\Main;

use Grpc\Server;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\entity\EntitySpawnEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\player\PlayerCommandPreprocessEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\Player;
use pocketmine\event\inventory\InventoryPickupItemEvent;

use pocketmine\item\Item;
use revivalpmmp\pureentities\event\CreatureSpawnEvent;

class PlayerHit implements \pocketmine\event\Listener
{


    /*
     * Empecher le joueur de recuperer l'item :
     */

    public function onPickup(InventoryPickupItemEvent $event)
    {
        $item = $event->getItem();

        if($item->namedtag->hasTag(BoxEntity::ITEM_TAG, "setSuccessfully")) {
            $event->setCancelled();
        }
    }

    /*
     * Empêche le joueur de casser un block si le block se trouve dans la zone protéger
     */

    public function AreaProtect(BlockBreakEvent $ev)
    {
        $pos = $ev->getBlock();
        // Code repris de Iprotector et readapté .
        if ($pos->getLevel()->getName() == "Spawn") {
            if ((min(API::getPos1X(), API::getPos2X()) <= $pos->getX()) && (max(API::getPos1X(), API::getPos2X()) >= $pos->getX()) && (min(API::getPos1Y(), API::getPos2Y()) <= $pos->getY()) && (max(API::getPos1Y(), API::getPos2Y()) >= $pos->getY()) && (min(API::getPos1Z(), API::getPos2Z()) <= $pos->getZ()) && (max(API::getPos1Z(), API::getPos2Z()) >= $pos->getZ())) {
                $ev->setCancelled(true);
            }
        }
    }

    public function onCommand(PlayerCommandPreprocessEvent $event)
    {
        if ($event->getPlayer()->getLevel()->getName() == "Spawn") {
            if (strpos(strtolower($event->getMessage()), '/fly') === 0) {
                $event->setCancelled(true);
            }
        }elseif ($event->getPlayer()->getLevel()->getName() == "Arene"){
            if (strpos(strtolower($event->getMessage()), '/fly') === 0) {
                $event->setCancelled(true);
            }
        }elseif ($event->getPlayer()->getLevel()->getName() == "Event") {
            if (strpos(strtolower($event->getMessage()), '/fly') === 0) {
                $event->setCancelled(true);
            } elseif ($event->getPlayer()->getLevel()->getName() == "Dungeons") {
                if (strpos(strtolower($event->getMessage()), '/fly') === 0) {
                    $event->setCancelled(true);
                } elseif (strpos(strtolower($event->getMessage()), '/ec') === 0) {
                    $event->setCancelled(true);
                }
            }
        }
    }

    public function NoCraft(CraftItemEvent $ev)
    {
        $item = $ev->getOutputs();
        $pl = $ev->getPlayer();
        foreach ($item as $it){
            if ($it->getId() === 378){
                $ev->setCancelled(true);
                $pl->sendMessage("[§eCraft§r] §eCette recette est bloquer.");
            }
        }
    }

    public function showPlayer(PlayerInteractEvent $ev)
    {
        $pl = $ev->getPlayer();
        if ($ev->getItem()->getId() === 351 && $ev->getItem()->getDamage() === 11) {
            if (!$ev->getItem()->getCustomName() == "Joueur Cachés !") {
                foreach (\pocketmine\Server::getInstance()->getOnlinePlayers() as $pla) {
                    $pl->hidePlayer($pla);
                    $pl->getInventory()->getItemInHand()->setCustomName("Joueur Cachés !");
                    $pl->sendMessage("§eLes joueurs sont désormais invisible !");
                }
            }else{
                foreach (\pocketmine\Server::getInstance()->getOnlinePlayers() as $pla) {
                    $pl->showPlayer($pla);
                    $pl->getInventory()->getItemInHand()->setCustomName("Joueur visible !");
                    $pl->sendMessage("§eLes joueurs sont désormais visible !");
                }
            }
        }
    }
}