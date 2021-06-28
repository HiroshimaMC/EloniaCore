<?php


namespace EloniaCore\EloniaVanilla\Inventory;


use EloniaCore\EloniaVanilla\Inventory\Beacon\NetworkInventoryAction;
use EloniaCore\EloniaVanilla\Packets\InventoryTransactionPacket;
use EloniaCore\EloniaVanilla\Utils\EnchantManager;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\inventory\ContainerInventory;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\inventory\transaction\InventoryTransaction;
use pocketmine\network\mcpe\protocol\ActorEventPacket;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\network\mcpe\protocol\types\ContainerIds;
use pocketmine\network\mcpe\protocol\types\WindowTypes;
use pocketmine\Player;
use pocketmine\event\player\PlayerDropItemEvent;

class EnchantInventory extends ContainerInventory
{
    public function getName() : string{
        return "EnchantInventory";
    }

    public function getDefaultSize() : int{
        return 2;
    }

    public function getNetworkType() : int{
        return WindowTypes::ENCHANTMENT;
    }

    public function getFirstVirtualSlot() : int{
        return 14;
    }

    public function getVirtualSlots() : array{
        return [14, 15];
    }

    public static function callEvent(Player $player, PlayerActionPacket $packet) : void{
        if($packet->action === PlayerActionPacket::ACTION_SET_ENCHANTMENT_SEED){
            $inventory = EnchantManager::getTemporarilyInventory($player);
            if($inventory instanceof EnchantInventory){
                $inventory->setItem(0, $inventory->getItem(0));
            }
        }
    }

    public function open(Player $who) : bool{
        EnchantManager::setTemporarilyInventory($who, $this);
        return parent::open($who);
    }

    public function close(Player $who) : void{
        EnchantManager::resetTemporarilyData($who);
        parent::close($who);
    }

    public function listen(Player $who, InventoryTransactionPacket $packet) : void{
        $tmp = EnchantManager::getTemporarilyInventory($who);
        if($tmp instanceof $this){
            $transactionData = $packet->trData;
            foreach($transactionData->getActions() as $action){
                switch($action->sourceType){
                    case NetworkInventoryAction::SOURCE_WORLD:
                        if($action->windowId === null){
                            $ev = new PlayerDropItemEvent($who, $action->newItem->getItemStack());
                            $ev->call();
                            if($ev->isCancelled()){
                                $tmp->setItem($action->inventorySlot, $action->newItem->getItemStack());
                            }else{
                                $who->dropItem($action->newItem->getItemStack());
                            }
                        }
                        break;

                    case NetworkInventoryAction::SOURCE_CONTAINER:
                        $adjustedSlot = $action->inventorySlot - $this->getFirstVirtualSlot();
                        $ev = new InventoryTransactionEvent(new InventoryTransaction($who, [
                            new SlotChangeAction($who->getWindow($action->windowId), $action->inventorySlot, $action->oldItem->getItemStack(), $action->newItem->getItemStack()),
                            new SlotChangeAction($tmp, $adjustedSlot, $action->oldItem->getItemStack(), $action->newItem->getItemStack())
                        ]));
                        $ev->call();

                        if($action->windowId === ContainerIds::UI && in_array($action->inventorySlot, $this->getVirtualSlots(), true)){
                            $tmp->setItem($adjustedSlot, $ev->isCancelled() ? $action->oldItem->getItemStack() : $action->newItem->getItemStack());
                        }else{
                            $who->getWindow($action->windowId)->setItem($action->inventorySlot, $ev->isCancelled() ? $action->oldItem->getItemStack() : $action->newItem->getItemStack());
                        }
                }
            }
        }
    }

    public static function dealXp(Player $player, ActorEventPacket $packet) : void{
        if($packet->event === ActorEventPacket::PLAYER_ADD_XP_LEVELS && EnchantManager::equalsTemporarilyInventory($player, static::class)){
            $player->addXpLevels($packet->data);
        }
    }
}