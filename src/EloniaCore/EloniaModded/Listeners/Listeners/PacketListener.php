<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Entities\CauldronEntity;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Utils\CraftManager;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\entity\Entity;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\ContainerClosePacket;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\Server;

class PacketListener implements Listener
{
    private bool $open = true;

    public function DataReceive(DataPacketReceiveEvent $event)
    {
        $packet = $event->getPacket();
        if ($packet instanceof PlayerActionPacket){
            $player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);

			if ($packet->action == PlayerActionPacket::ACTION_START_BREAK) {
                // mercure pickaxe
                if ($event->getPlayer()->getInventory()->getItemInHand()->getId() == Item::GOLD_PICKAXE) {

                    $ev = new BlockBreakEvent($event->getPlayer(), $event->getPlayer()->getLevel()->getBlockAt($packet->x, $packet->y, $packet->z), Item::get(Item::GOLD_PICKAXE), false, [], 0);
                    $ev->call();
					if(!RanksManager::elonienHasRank($elonien, 'Legend')){
						$ev->setCancelled();
						$player->sendTip('§cTu dois posséder le rank Legend');
					}
                    if (!$ev->isCancelled(true)) {
                        Modded::$Pickaxe[$player->getName()] = "2:{$packet->x}:{$packet->y}:{$packet->z}";
                    }
                }
                // mercure axe
                if ($event->getPlayer()->getInventory()->getItemInHand()->getId() == Item::GOLD_AXE) {
                    $ev = new BlockBreakEvent($event->getPlayer(), $event->getPlayer()->getLevel()->getBlockAt($packet->x, $packet->y, $packet->z), Item::get(Item::GOLD_AXE), false, [], 0);
                    $ev->call();
					if(!RanksManager::elonienHasRank($elonien, 'Legend')){
						$ev->setCancelled();
						$player->sendTip('§cTu dois posséder le rank Legend');
					}
                    if (!$ev->isCancelled(true)) {
                        Modded::$Pickaxe[$player->getName()] = "2:{$packet->x}:{$packet->y}:{$packet->z}";
                    }
                }
            } else if ($packet->action == PlayerActionPacket::ACTION_ABORT_BREAK or $packet->action == PlayerActionPacket::ACTION_STOP_BREAK) {
                unset(Modded::$Pickaxe[$player->getName()]);
            }
        }

        if($event->getPacket() instanceof ContainerClosePacket){
            $this->open = false;
            $event->getPlayer()->sendDataPacket($event->getPacket(), false, true);
            $this->open = true;
        }
    }

    public function onDataPacketSend(DataPacketSendEvent $event) : void{
        if($this->open && $event->getPacket() instanceof ContainerClosePacket){
            $event->setCancelled();
        }
    }

    public function initCraft(PlayerJoinEvent $ev): void
    {
        $ev->getPlayer()->dataPacket(CraftManager::$packet);
        $entity = Server::getInstance()->getLevelByName("Lobby")->getNearestEntity(new Vector3(81, 93, -28), 1);
        if ($entity instanceof CauldronEntity){
            $entity->setScale(3);
            $entity->namedtag->setFloat("Scale", 3);
            $entity->getDataPropertyManager()->setFloat(Entity::DATA_SCALE, 3);
            $entity->sendData($entity->getViewers());
        }
    }

}