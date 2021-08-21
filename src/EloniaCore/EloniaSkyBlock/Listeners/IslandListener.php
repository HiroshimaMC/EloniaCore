<?php


namespace EloniaCore\EloniaSkyBlock\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Entities\island\IslandManager;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;
use EloniaCore\EloniaSkyBlock\Utils\UpgradeManager;
use pocketmine\block\Air;
use pocketmine\block\Block;
use pocketmine\block\BlockIds;
use pocketmine\block\Cobblestone;
use pocketmine\block\Solid;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockFormEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\Cancellable;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerBedEnterEvent;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCommandPreprocessEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\Player;
use pocketmine\Server;

class IslandListener implements Listener
{
    /**
     * @var IslandManager
     */
    private IslandManager $manager;
    /**
     * @var Skyblock
     */
    private Skyblock $plugin;

    private const BLOCK_POINT = [
    	'173' => 2,
		'42' => 5,
		'41' => 4,
		'152' => 1,
		'22' => 1,
		'57' => 7,
		'133' => 9,
		'138' => 20,
		'52' => 100,
		'88' =>  500,
		'232' => 5000,
		'221' => 250,
		'146' => 450
	];

    public function __construct(IslandManager $manager)
    {
        $this->manager = $manager;
        $this->plugin = Skyblock::getSkyblock();
    }
    public function onBreak(BlockBreakEvent $event): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($event->getPlayer());
        if(($island = Skyblock::getSkyblock()->getIslandManager()->getIslandByLevel($elonien->getPlayer()->getLevel())) == null) {
            return;
        }
        $this->checkPermissionToBreak($island, $elonien, $event);
		if($event->isCancelled()) return;
        switch ($event->getBlock()->getId()){
            case BlockIds::CHEST:
                    $island->setChest($island->getChest()-1);
                break;
            case BlockIds::HOPPER_BLOCK:
                    $island->setHopper($island->getHopper()-1);
                break;
            case BlockIds::MOB_SPAWNER:
                    $island->setSpawner($island->getSpawner()-1);
                break;
        }

		if(!$event->isCancelled()){
			$id = strval($event->getBlock()->getId());
			if(isset(self::BLOCK_POINT[$id])){
				$island->destroyBlock(self::BLOCK_POINT[$id]);
			}
		}
    }

    private function checkPermissionToInteract(Island $island, Elonien $elonien, Cancellable $event)
    {
        if($island->canInteract($elonien)) {
            return;
        }
        $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
        $event->setCancelled(true);
    }

    private function checkPermissionToPlace(Island $island, Elonien $elonien, Cancellable $event)
    {
        if($island->canPlace($elonien)) {
            return;
        }
        $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
        $event->setCancelled(true);
    }

    private function checkPermissionToBreak(Island $island, Elonien $elonien, Cancellable $event)
    {
        if($island->canbreak($elonien)) {
            return;
        }
        $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
        $event->setCancelled(true);
    }

    /**
     * @param BlockPlaceEvent $event
     * @priority HIGHEST
     */
    public function onPlace(BlockPlaceEvent $event): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($event->getPlayer());
        if(($island = Skyblock::getSkyblock()->getIslandManager()->getIslandByLevel($elonien->getPlayer()->getLevel())) == null) {
            return;
        }
        $this->checkPermissionToPlace($island, $elonien, $event);
        if($event->isCancelled()) return;

        $name = $event->getBlock()->getName();
        switch ($event->getBlock()->getId()){
            case BlockIds::CHEST:
                if ($island->getChest() >= $island->getChestLimit()){
                    $event->setCancelled(true);
                    $elonien->sendMessage("§cIslandChat >> §fVous devez améliorer votre limite pour poser plus de {$name}.");
                    return;
                }else{
                    $island->setChest($island->getChest()+1);
                }
                break;
            case BlockIds::HOPPER_BLOCK:
                if ($island->getHopper() >= $island->getHoppersLimit()){
                    $event->setCancelled(true);
                    $elonien->sendMessage("§cIslandChat >> §fVous devez améliorer votre limite pour poser plus de {$name}.");
                    return;
                }else{
                    $island->setHopper($island->getHopper()+1);
                }
                break;
            case BlockIds::MOB_SPAWNER:
                if ($island->getSpawner() >= $island->getSpawnersLimit()){
                    $event->setCancelled(true);
                    $elonien->sendMessage("§cIslandChat >> §fVous devez améliorer votre limite pour poser plus de {$name}.");
                    return;
                }else{
                    $island->setSpawner($island->getSpawner()+1);
                }
                break;
        }
        if(!$event->isCancelled()){
        	$id = strval($event->getBlock()->getId());
        	if(isset(self::BLOCK_POINT[$id])){
				$island->addBlock(self::BLOCK_POINT[$id]);
			}
		}
    }


    public function onBlockForm(BlockFormEvent $event): void
    {
        $block = $event->getBlock();
        $island = $this->manager->getIslandByLevel($block->getLevel());
        if($island != null and !($block instanceof Solid) and ($event->getNewState() instanceof Solid)) {
            $newblock = new Air();
            switch ($island->getOreUpgrade()){
                case 1:
                    $newblock = UpgradeManager::OreLvl1($island);
                    break;
                case 2:
                    $newblock = UpgradeManager::OreLvl2($island);
                    break;
                case 3:
                    $newblock = UpgradeManager::OreLvl3($island);
                    break;
                case 4:
                    $newblock = UpgradeManager::OreLvl4($island);
                    break;
                case 5:
                    $newblock = UpgradeManager::OreLvl5($island);
                    break;
            }
            $event->setCancelled(true);
            $island->getLevel()->setBlock($event->getBlock(), $newblock, true, true);
			$id = strval($event->getBlock()->getId());
			if(isset(self::BLOCK_POINT[$id])){
				$island->addBlock(self::BLOCK_POINT[$id]);
			}
            return;
        }
    }

    public function onInteract(PlayerInteractEvent $event): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($event->getPlayer());
        if(($island = Skyblock::getSkyblock()->getIslandManager()->getIslandByLevel($elonien->getPlayer()->getLevel())) != null) {
            $this->checkPermissionToInteract($island, $elonien, $event);
        }
    }

    public function onEnterBed(PlayerBedEnterEvent $event): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($event->getPlayer());
        if($elonien->getIslandByLevel() != null) {
            $event->setCancelled();
        }
    }

    public function onChat(PlayerChatEvent $event): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($event->getPlayer());
        if(!$elonien->hasIsland() or !$elonien->isInChat()) {
            return;
        }
        $chatFormat = $this->plugin->getChatFormat();
        $chatFormat = str_replace("{name}", $elonien->getName(), $chatFormat);
        $chatFormat = str_replace("{msg}", $event->getMessage(), $chatFormat);
        $chatFormat = str_replace("{rank}", RankIds::TranslateRank($event->getPlayer(), $elonien->getRank()), $chatFormat);
        $event->setFormat($chatFormat);
        $event->setRecipients($elonien->getIsland()->getChattingPlayers());
    }

    public function onCommand(PlayerCommandPreprocessEvent $event): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($event->getPlayer());
        $message = $event->getMessage();
        if($elonien->getIslandByLevel() == null or $message[0] != "/") {
            return;
        }
    }

    public function onDamage(EntityDamageEvent $event): void {
        $entity = $event->getEntity();
        $level = $entity->getLevel();

        if($level == null) {
            return;
        }

        $island = $this->manager->getIslandByLevel($level);
        if($island == null) {
            return;
        }

        if($event instanceof EntityDamageByEntityEvent) {
            $this->onDamageByEntityInIsland($island, $event);
        } elseif($event->getCause() == EntityDamageByEntityEvent::CAUSE_VOID) {
            $spawn = $island->getSpawnLocation();
            $spawn->y += 5;
            $entity->teleport($spawn);
            $event->setCancelled();
        }
    }

    private function onDamageByEntityInIsland(Island $island, EntityDamageByEntityEvent $event): void
    {
        $entity = $event->getEntity();
        $damager = $event->getDamager();

        if($entity instanceof Player) {
            $event->setCancelled();
        } elseif($damager instanceof Player) {
            $this->checkPermissionToInteract($island, Skyblock::getSkyblock()->getElonienManager()->getElonien($damager), $event);
        }
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();
        if(!Skyblock::getSkyblock()->getElonienManager()->isElonienOpen($player)) {
            return;
        }

        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);

        $island = $elonien->getIslandByLevel();
        if($island != null) {
            $elonien->getPlayer()->teleport(Server::getInstance()->getDefaultLevel()->getSpawnLocation());
            $island->tryToClose();
        } else {
            $elonien->clearInvitations();
        }
    }
}