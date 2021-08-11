<?php


namespace EloniaCore\EloniaVanilla\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaMine\IAMob;
use EloniaCore\EloniaVanilla\Inventory\EnchantInventory;
use EloniaCore\EloniaVanilla\Packets\InventoryTransactionPacket;
use EloniaCore\EloniaVanilla\Utils\EnchantManager;
use EloniaCore\EloniaVanilla\Utils\MobStacker;
use pocketmine\entity\Human;
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\entity\EntitySpawnEvent;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\network\mcpe\protocol\ActorEventPacket;
use pocketmine\network\mcpe\protocol\FilterTextPacket;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\Player;

class EntityListener implements Listener
{


	/**
	 * @param EntityDeathEvent $event
	 * @priority LOWEST
	 */
	public function onDeath(EntityDeathEvent $event): void{
		$player = $event->getEntity();
		if($player instanceof Player){
			return;
		}
		$cause = $player->getLastDamageCause();
		if($cause instanceof EntityDamageByEntityEvent){
			$damager = $cause->getDamager();
			if(!$damager instanceof Player){
				return;
			}else{
				$item = $damager->getInventory()->getItemInHand();
			}
		}else{
			return;
		}
		if($item->hasEnchantment(Enchantment::LOOTING)){
			$drops = [];
			foreach($event->getDrops() as $drop){
				$rand = rand(0, $item->getEnchantmentLevel(Enchantment::LOOTING));
				$drop->setCount($drop->getCount() + $rand);
				$drops[] = $drop;
			}
			$event->setDrops($drops);
		}
	}

    public function onSpawn(EntitySpawnEvent $event): void
    {
        if ($event->getEntity()->getLevel() != "Mine"){
            $entity = $event->getEntity();
            if (!$entity instanceof Living) return;
            if ($entity->getLevel() === null) return;
            if ($entity->getLevel()->isClosed()) return;
            if ($entity instanceof Human or !$entity instanceof Living or $entity instanceof IAMob) return;
            $mobStacker = new Mobstacker($entity);
            $mobStacker->stack();
        }
    }

    public function onDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();

        if (!$entity instanceof Living || $entity instanceof Human) {
            return;
        }
        if ($entity instanceof IAMob) return;

        $mobStacker = new Mobstacker($entity);
        if ($entity->getHealth() - $event->getFinalDamage() <= 0) {
            $cause = null;
            if($event instanceof EntityDamageByEntityEvent) {
                $player = $event->getDamager();
                if($player instanceof Player) {
                    $cause = $player;
                }
            }
            if ($mobStacker->removeStack($cause)) {
                $entity->setHealth($entity->getMaxHealth());
                $event->setCancelled(true);
            }
        }
    }

    public function onDataPacketReceive(DataPacketReceiveEvent $event) : void
    {
        $pk = $event->getPacket();
        switch(true){
            case $pk instanceof ActorEventPacket:
                EnchantInventory::dealXp($event->getPlayer(), $pk);
                break;
            case $pk instanceof InventoryTransactionPacket:
                $tmp = EnchantManager::getTemporarilyInventory($event->getPlayer());
                if($tmp instanceof EnchantInventory){
                    $tmp->listen($event->getPlayer(), $pk);
                }
                break;
            case $pk instanceof PlayerActionPacket:
                EnchantInventory::callEvent($event->getPlayer(), $pk);
        }
    }
}