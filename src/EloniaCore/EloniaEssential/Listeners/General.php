<?php


namespace EloniaCore\EloniaEssential\Listeners;


use EloniaCore\EloniaBoss\Entities\EloniaBoss;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\config\TreatmentAreaConfig;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaEssential\Entities\PirateEntity;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use pocketmine\entity\object\FallingBlock;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\LeavesDecayEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCommandPreprocessEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerToggleFlightEvent;
use pocketmine\network\mcpe\protocol\types\GameMode;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class General implements Listener
{

	private $playerMotionCooldown = [];

	public function __construct(Essential $essential)
    {
    }

    public function onJoin(PlayerJoinEvent $event): void
    {
        $event->setJoinMessage("");
        $rank = RanksManager::getRank($event->getPlayer());
        $group = EloniaCore::getInstance()->getGroups()->getPlayerGroup($event->getPlayer());
        $grade = $group->getName();
        $gradeColor = EloniaCore::getInstance()->getGroups()->getColorGroup($group);
        $name = $event->getPlayer()->getName();
        $event->getPlayer()->setNameTag("{$gradeColor}$grade §7|§f $name\n$rank");
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            if (!$event->getPlayer()->hasPlayedBefore()){
                $player->sendMessage("[§gE§f] Bienvenue à toi $name, bonne aventure sur Elonia !");
            }
            $player->sendPopup("[§a+§f] §a$name");
        }
    }

    public function onFLy(PlayerToggleFlightEvent $event): void
    {
        $levelName = $event->getPlayer()->getLevel()->getName();
        if ($levelName === "Lobby" or $levelName === 'Events'){
            if ($event->getPlayer()->getGamemode() !== GameMode::CREATIVE){
                $event->setCancelled(true);
                $event->getPlayer()->sendMessage("§cLe fly n'est pas autorisée dans le spawn.");
            }

        }
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $name = $event->getPlayer()->getName();
        $event->setQuitMessage("");
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            $player->sendPopup("[§4-§f] §4$name");
        }
    }

    public function EntityDamageEvent(EntityDamageByEntityEvent $event): void
    {
        if (!$event->isCancelled()){
            if ($event->getDamager()->getLevel()->getName() === "Arene"){
                if ($event->getDamager() instanceof Player && $event->getEntity() instanceof Player) {
                    foreach ([$event->getDamager(), $event->getEntity()] as $entity) {
                        Essential::setInCombat($entity);
                    }
                }
            }
        }
    }

    public function PlayerDeathEvent(PlayerDeathEvent $event): void
    {
        if (isset(Essential::$inCombat[$event->getPlayer()->getName()])) {
            unset(Essential::$inCombat[$event->getPlayer()->getName()]);
        }
        if (($cause = $event->getEntity()->getLastDamageCause()) instanceof EntityDamageByEntityEvent){
            if ($cause->getDamager() instanceof Player){
                $kill = Essential::$topkill->get($cause->getDamager()->getName());
                Essential::$topkill->set($cause->getDamager()->getName(), $kill+1);
                Essential::$topkill->save();
            }
        }
        $config = new Config("EloniaData/players/{$event->getPlayer()->getName()}.json", Config::JSON);
        $config->set("mort", $config->get("mort")+1);
        $config->save();
    }

    public function bossDead(EntityDeathEvent $event): void
    {
        if ($event->getEntity() instanceof EloniaBoss){
            if (($cause = $event->getEntity()->getLastDamageCause()) instanceof EntityDamageByEntityEvent){
                if($cause->getDamager() instanceof Player){
                    $player = $cause->getDamager();
                    $config = new Config("EloniaData/players/{$player->getName()}.json", Config::JSON);
                    $config->set("boss", $config->get("boss")+1);
                    $config->save();
                }
            }
        }
    }

    public function PlayerQuitEvent(PlayerQuitEvent $event): void
    {
        if (isset(Essential::$inCombat[$event->getPlayer()->getName()])){
            if ((time()-Essential::$inCombat[$event->getPlayer()->getName()]) < 15){
                $event->getPlayer()->kill();
            }
        }
        unset(Essential::$inCombat[$event->getPlayer()->getName()]);
        $config = new Config("EloniaData/players/{$event->getPlayer()->getName()}.json", Config::JSON);
        $config->set("timing", $config->get("timing")+time()-Essential::$time[$event->getPlayer()->getName()]);
        $config->save();
    }

    public function onCommand(PlayerCommandPreprocessEvent $event): void
    {
        $player = $event->getPlayer();
        $command = strtolower(explode(" ", $event->getMessage())[0]);
        if (isset(Essential::$inCombat[$event->getPlayer()->getName()]) && $event->getMessage()[0] === "/"){
            if ($command != "/heal") {
                if ($command != "/feed") {
                    $player->sendMessage(Essential::$combatMessage[2]);
                    $event->setCancelled(true);
                }
            }
        }
    }

    public function voidDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();
        if($event->getCause() == EntityDamageEvent::CAUSE_VOID){
            if ($entity instanceof Player){
                $entity->teleport($entity->getLevelNonNull()->getSafeSpawn());
                $entity->sendMessage("§f[§gE§f] Vous avez été téléporté au spawn du monde.");
                $event->setCancelled(true);
            }
            if($entity instanceof FallingBlock){
                $entity->flagForDespawn();
            }
        }
    }

    public function firtstJoin(PlayerJoinEvent $event): void
    {
        if (!$event->getPlayer()->hasPlayedBefore()){
            Essential::$topkill->set($event->getPlayer()->getName(), 0);
            Essential::$topkill->save();
            new Config("EloniaData/players/{$event->getPlayer()->getName()}.json", Config::JSON, [
                "name" => $event->getPlayer()->getName(),
                "time" => 0,
                "pointVote" => 0,
                "vote" => 0,
                "mort" => 0,
                "boss" => 0
            ]);
        }
        Essential::$time[$event->getPlayer()->getName()] = time();
    }

    public function onEntityInterraction(EntityDamageByEntityEvent $event): void
    {
        $player = $event->getDamager();
		$entity = $event->getEntity();
        if (($entity instanceof EasterEgg || $entity instanceof PirateEntity) && $player instanceof Player){
            $entity->onInteract($player, $player->getInventory()->getItemInHand());
			$event->setCancelled(true);
        }
    }

    public function entityDamage(EntityDamageEvent $event){
		$entity = $event->getEntity();
		if ($entity instanceof EasterEgg || $entity instanceof PirateEntity){
			$event->setCancelled(true);
		}
	}


	public function moveEvent(PlayerMoveEvent $event){
    	$essentialManager = EloniaCore::getInstance()->getEssential();
		//if (!$event->getFrom()->equals($event->getTo())) {
			$player = $event->getPlayer();
			$regions = $essentialManager->getWorldguard()->getRegionOf($player);
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if($regions === 'BlackMarket'){
				if(!RanksManager::elonienHasRank($elonien, 'Viking')){
					if (!isset($this->playerMotionCooldown[$player->getName()]) or $this->playerMotionCooldown[$player->getName()] > 3) {
						$player->setMotion($event->getFrom()->subtract($player->getLocation())->normalize()->multiply(2));
						$this->playerMotionCooldown[$player->getName()] = 0;
						$player->sendTip('§cRank Viking pour débloquer');
					} else{
						$this->playerMotionCooldown[$player->getName()] = $this->playerMotionCooldown[$player->getName()] + 1;
					}
				}
			}
			if ($regions === TreatmentAreaConfig::AREA_NAME) {
				$canJoin = false;
				$island = $elonien->getIsland();
				if($island){
					$rank = $island->getRank();
					if(in_array($rank, TreatmentAreaConfig::RANKS_CAN_ACCESS)){
						if(!$essentialManager->isOnTreatementArea($player)){
							$essentialManager->joinTreatmentArea($player);
						}
						$canJoin = true;
					}
				}
				if(!$canJoin){
					if (!isset($this->playerMotionCooldown[$player->getName()]) or $this->playerMotionCooldown[$player->getName()] > 3) {
						$player->setMotion($event->getFrom()->subtract($player->getLocation())->normalize()->multiply(2));
						$this->playerMotionCooldown[$player->getName()] = 0;
					} else{
						$this->playerMotionCooldown[$player->getName()] = $this->playerMotionCooldown[$player->getName()] + 1;
					}
				}
			} else {
				if($essentialManager->isOnTreatementArea($player)){
					$essentialManager->quitTreatementArea($player);
				}
			}
		//}
	}

	public function playerQuit(PlayerQuitEvent $event){
		$player = $event->getPlayer();
		$playerName = $player->getName();
		if(isset($this->playerMotionCooldown[$playerName])){
			unset($this->playerMotionCooldown[$playerName]);
		}
		$essentialManager = EloniaCore::getInstance()->getEssential();
		if($essentialManager->isOnTreatementArea($player)){
			$essentialManager->quitTreatementArea($player);
		}
	}

	/**
	 * @param BlockBreakEvent $event
	 * @priority HIGHEST
	 */
	public function onBreak(BlockBreakEvent $event){
		$player = $event->getPlayer();
		if (!$event->isCancelled()){
			$inv = $player->getInventory();
			$extraDrop = [];
			foreach($event->getDrops() as $drop) {
				if(!$inv->canAddItem($drop)){
				    if($player->getLevel()->getName() !== Loader::getInstance()->getResourceManager()->getResource(IContent::FARM_PARTY)->get('world')){
                        $extraDrop[] = $drop;
                    }
					$player->sendMessage('§cTon inventaire est plein');
					return;
				}
				$inv->addItem($drop);
			}
			$event->setDrops($extraDrop);
		}
	}
}