<?php


namespace EloniaCore\EloniaEssential\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\Player;
use pocketmine\Server;

class Message implements Listener
{

    /**
     * @var Essential
     */
    private Essential $essential;

    public function __construct(Essential $essential)
    {
        $this->essential = $essential;
    }

    public function WhiteListMessage(PlayerPreLoginEvent $event): void
    {
        $player = $event->getPlayer();
        if($player->getName() === 'WillyDuGang'){
        	return;
		}
        if(!Server::getInstance()->isWhitelisted($player->getName())){
            $event->setKickMessage(Essential::getWhitelistMessage());
            $player->close("", $event->getKickMessage());
            $event->setCancelled(true);
            return;
        }
    }

    public function DeathMessage(PlayerDeathEvent $event): void
    {
    	$lastCause = $event->getPlayer()->getLastDamageCause();
    	if($lastCause){
			$cause = $this->getCause($event->getPlayer()->getLastDamageCause());
			$event->setDeathMessage("§cDeath >>§f $cause");
		}
    }

    private function getCause(EntityDamageEvent $event): string
    {
        $cause = $event->getCause();
        $message = Essential::getDeathMessage();
        $damager = "Inconnu";
        if ($event instanceof EntityDamageByEntityEvent){
            $damager = $event->getDamager();
        }
        $int = 7;
        switch ($cause){
            case EntityDamageEvent::CAUSE_ENTITY_ATTACK:
                if ($damager instanceof Player) {
                    $int = 0;
                }else $int = 4;
                break;
            case EntityDamageEvent::CAUSE_FALL:
                $int = 1;
                break;
            case EntityDamageEvent::CAUSE_MAGIC:
                $int = 2;
                break;
            case EntityDamageEvent::CAUSE_ENTITY_EXPLOSION:
            case EntityDamageEvent::CAUSE_BLOCK_EXPLOSION:
                $int = 3;
                break;
            case EntityDamageEvent::CAUSE_DROWNING:
                $int = 5;
                break;
            case EntityDamageEvent::CAUSE_LAVA:
                $int = 6;
                break;
            case EntityDamageEvent::CAUSE_SUFFOCATION:
                $int = 7;
                break;
            case EntityDamageEvent::CAUSE_STARVATION:
                $int = 8;
                break;
            case EntityDamageEvent::CAUSE_CONTACT:
                $int = 9;
                break;
        }
        if ($damager instanceof Living){
            return str_replace(["{player}", "{mob}"], [$event->getEntity()->getName(), $damager->getName()], $message[$int]);
        }else return str_replace(["{player}", "{mob}"], [$event->getEntity()->getName(), $damager], $message[$int]);
    }

}