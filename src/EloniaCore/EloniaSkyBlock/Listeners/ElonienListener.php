<?php


namespace EloniaCore\EloniaSkyBlock\Listeners;


use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\elonien\ElonienManager;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\ChallengeManager;
use EloniaCore\EloniaSkyBlock\Utils\ShopManager;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\inventory\FurnaceInventory;
use pocketmine\Player;
use pocketmine\tile\Furnace;

class ElonienListener implements Listener
{
    /**
     * @var ElonienManager
     */
    private ElonienManager $manager;

    public function __construct(ElonienManager $manager)
    {
        $this->manager = $manager;
    }

    public function Login(PlayerLoginEvent $event): void
    {
        $this->manager->openElonien($event->getPlayer());
        if (!isset(ShopManager::$players[$event->getPlayer()->getName()])){
            ShopManager::$players[$event->getPlayer()->getName()] = [];
        }
    }

    public function Quit(PlayerQuitEvent $event): void
    {
        $this->manager->closeElonien($event->getPlayer());
    }


    public function blockBreakEvent(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer()->getName();
        $block = $event->getBlock();
        if(in_array($event->getBlock()->getId(), ShopManager::$id)){
                $amount = ShopManager::getAvancedFor($event->getPlayer(), $block->getId(), $block->getDamage());
                ShopManager::$players[$player][$block->getId().":".$block->getDamage()] = $amount+1;
        }
    }

    public function onDamage(EntityDamageByEntityEvent $event){
    	$damager = $event->getDamager();
    	$victim = $event->getEntity();

    	foreach([$damager, $victim] as $player){
    		if(!($player instanceof Player)) return;
		}

    	$damagerElonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($damager);
    	$victimElonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($victim);

    	$damagerIsland = $damagerElonien->getIsland();
    	$victimIsland = $victimElonien->getIsland();

    	$canAttack = true;

    	if($damagerIsland and $victimIsland){
    		$victimIslandId = $victimIsland->getIdentifier();
    		if(
    			$damagerIsland->getIdentifier() === $victimIslandId
			){
    			$canAttack = false;
			}
    		$damagerAlly = 	$damagerIsland->getAlly();
    		if(isset($damagerAlly['id'])){
				if($damagerAlly['id'] === $victimIslandId){
					$canAttack = false;
				}
			}
		}

    	if(!$canAttack){
    		$event->setCancelled();
		}
	}
}