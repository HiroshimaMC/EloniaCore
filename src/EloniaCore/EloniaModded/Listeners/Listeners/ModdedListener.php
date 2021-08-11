<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Blocks\ExpBank;
use EloniaCore\EloniaModded\Blocks\Forge;
use EloniaCore\EloniaModded\Entities\CauldronEntity;
use EloniaCore\EloniaModded\Forms\ExpBankUI;
use EloniaCore\EloniaModded\Items\Tools\MouleFill;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Tasks\PickaxeMod;
use EloniaCore\EloniaModded\Tiles\ExpBankTile;
use EloniaCore\EloniaModded\Utils\CustomItem;
use EloniaCore\EloniaModded\Utils\ItemsManager;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\block\Block;
use pocketmine\block\Chest;
use pocketmine\entity\Effect;
use pocketmine\entity\EffectInstance;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJumpEvent;
use pocketmine\event\player\PlayerToggleSneakEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\level\Level;
use pocketmine\level\Position;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\IntTag;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\Player;
use pocketmine\Server;

class ModdedListener implements Listener
{

    /**
     * @var Modded
     */
    private Modded $modded;

    public function __construct(Modded $modded)
    {
        $this->modded = $modded;
    }

    public function ActivatePickaxe(PlayerInteractEvent $event): void
    {
        if ($event->getPlayer()->isSneaking()) {
            if ($event->getItem()->getId() === Item::GOLD_PICKAXE) {
				$player = $event->getPlayer();
				$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
				if(!RanksManager::elonienHasRank($elonien, 'Legend')){
					$player->sendTip('§cTu dois posséder le rank Legend');
					return;
				}
                if (!$this->modded->PickaxePowerAvaible($event->getPlayer())) {
                    EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new PickaxeMod($event->getPlayer(), $this->modded), 20 * 60 * 5);
                    $this->modded->pickaxeMod[$event->getPlayer()->getName()] = time() + 60 * 5;
                    $event->getPlayer()->addEffect(new EffectInstance(Effect::getEffect(Effect::HASTE), 15 * 20, 2));
                    $event->getPlayer()->sendTip("§cBoost mod activé !");
                } else {
                    $time = $this->calculTimeRemaining($this->modded->pickaxeMod[$event->getPlayer()->getName()]);
                    $event->getPlayer()->sendTip("§cBoost mod disponible dans $time[0]s");
                }
            }
        }
    }

    private function calculTimeRemaining(int $time): array
    {
        $second = time() - $time;
        $second = abs($second);
        return [$second];
    }

    public function blockBreak(BlockBreakEvent $event): void
    {
        if ($event->getItem()->getId() === Item::GOLD_AXE) {
            $event->setDrops([]);
        }
        if ($event->getItem()->getId() === Item::GOLD_PICKAXE) {
            $event->setDrops([]);
        }
    }

    // Mana

    public function CauldronInteraction(EntityDamageByEntityEvent $event): void
    {
        if ($event->getEntity() instanceof CauldronEntity) {
            $event->setCancelled(true);
            $damager = $event->getDamager();
            if ($damager instanceof Player) {
                $this->modded->getMana()->checkCauldronPermission($damager);
            }
        }
    }

    // Forge
	public function onPlaceForge(BlockPlaceEvent $event){
		if ($event->getBlock() instanceof Forge){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Wizard')){
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Wizard');
			}
		}
	}
    public function ForgeInteraction(PlayerInteractEvent $event): void
    {
        if ($event->getBlock() instanceof Forge){
            if (!$event->getPlayer()->isSneaking()){
                $event->setCancelled(true);
                \EloniaCore\EloniaModded\Forms\Forge::Forge($event->getPlayer());
            }
        }
    }

    // Elevator

	public function onPlaceElevator(BlockPlaceEvent $event){
    	$block = $event->getBlock()->getPickedItem();
		if($block->getId() === Item::ORANGE_GLAZED_TERRACOTTA){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Expert')){
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Expert');
			}
		}
	}

    public function onJump(PlayerJumpEvent $event): void
    {
        $player = $event->getPlayer();
        $x = $player->getFloorX();
        $y = $player->getFloorY()-1;
        $z = $player->getFloorZ();
        $atDownBlock = $player->getLevel()->getBlockAt($x, $y, $z)->getPickedItem();
        if($atDownBlock->getId() === Item::ORANGE_GLAZED_TERRACOTTA){
            for ($i = $y+1; $i <= 256; $i++){
                $atUpBlock = $player->getLevel()->getBlockAt($x, $i, $z)->getPickedItem();
                if($atUpBlock->getId() === Item::ORANGE_GLAZED_TERRACOTTA){
                    $player->teleport(new Vector3($x+0.5, $i+1, $z+0.5));
                    return;
                }
            }
            $player->sendPopup("§cIl y a aucun ascenseur plus haut.");
        }
    }

    public function onSneak(PlayerToggleSneakEvent $event): void
    {
        $player = $event->getPlayer();
        $x = $player->getFloorX();
        $y = $player->getFloorY()-1;
        $z = $player->getFloorZ();
        $atPlayerDownBlock = $player->getLevel()->getBlockAt($x, $y, $z)->getPickedItem();
        if($atPlayerDownBlock->getId() === Item::ORANGE_GLAZED_TERRACOTTA){
            for ($i = $y-1; $i >= 0; $i--){
                $atDownBlock = $player->getLevel()->getBlockAt($x, $i, $z)->getPickedItem();
                if($atDownBlock->getId() === Item::ORANGE_GLAZED_TERRACOTTA){
                    $player->teleport(new Vector3($x+0.5, $i+1, $z+0.5));
                    return;
                }
            }
            $player->sendPopup("§cIl y a aucun ascenseur plus bas.");
        }
    }

    // Moule remplit

    public function demoulage(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $item = $event->getItem();
        if ($item->getId() === Item::MAGMA_CREAM) {
            $amount = 3;
            if ($item->getNamedTagEntry("utilisation") !== null) $amount = $item->getNamedTagEntry("utilisation")->getValue();
            if ($amount - 1 !== 0) {
                $moule = Item::get(Item::EMPTY_MAP);
                $moule->setNamedTagEntry(new IntTag("utilisation", $amount - 1));
                $newamount = $amount - 1;
                $moule->setLore(["Utilisation restante: {$newamount}"]);
                $player->getInventory()->addItem($moule);
            }else{
                $player->sendMessage("§f[§cE§f] §cVotre moule n'est désormais plus utilisable !");
                $player->getInventory()->remove(Item::get(395, 0, 1));
            }
            $player->getInventory()->addItem(Item::get(415, 0, 1));
            $player->sendMessage("§f[§aE§f] §aVous avez bien retiré le lingot de son moule !");
            $player->getInventory()->remove(Item::get(378, 0, 1));
        }
    }

    public function onCraft(CraftItemEvent $event): void
    {
        foreach($event->getOutputs() as $item){
            if ($item->getId() === Item::MAGMA_CREAM){
                foreach ($event->getInputs() as $input){
                    if ($input->getId() === Item::EMPTY_MAP){
                        $amount = 3;
                        if ($input->getNamedTagEntry("utilisation") !== null) $amount = $input->getNamedTagEntry("utilisation")->getValue();
                        $item->setNamedTagEntry(new IntTag("utilisation", $amount));
                        $item->setLore(["Utilisation restante: $amount"]);
                        $event->getPlayer()->getInventory()->addItem($item);
                        $event->getPlayer()->getInventory()->removeItem(Item::get(Item::EMPTYMAP, 0, 1));
                        $event->getPlayer()->getInventory()->removeItem(Item::get(Item::RABBIT_FOOT, 0, 8));
                        $event->setCancelled(true);
                        return;
                    }
                }
            }
        }
    }

    // ExpBank && SellWand

	public function onPlaceExpBank(BlockPlaceEvent $event){
    	$block = $event->getBlock();
    	$player = $event->getPlayer();
		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
    	if($block instanceof ExpBank){
			if(!RanksManager::elonienHasRank($elonien, 'King')){
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank King');
			}
		}
	}

    public function ExpBank(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $block = $event->getBlock();
        $item = $event->getItem();

		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);

        if ($block instanceof ExpBank){
            if (!$player->isSneaking()){
                $tile = $block->getLevel()->getTile($block);
                if (!$tile instanceof ExpBankTile) return;
				if(RanksManager::elonienHasRank($elonien, 'King')){
					ExpBankUI::Main($player, $tile);

				} else {
					$player->sendTip('§cTu dois posséder le rank King');
				}
                return;
            }
        }
        if ($item->getId() === Item::EXPERIENCE_BOTTLE){
            $event->setCancelled(true);
            if (strpos($item->getCustomName(), "(") !== false){
                $lvl = explode("§fBouteille d'expérience §a(", $item->getCustomName());
                $lvl = explode(")", $lvl[1]);
                $lvl = intval($lvl[0]);
                $player->sendMessage("§f[§gE§f] Vous avez reçu §a{$lvl} §fniveaux d'expérience grâce à votre bouteille d'expérience !");
                $player->addXpLevels($lvl);
                $oldItem = Item::get($item->getId(), $item->getDamage(), $item->getCount() - 1);
                $oldItem->setCustomName($item->getName());
                $player->getInventory()->setItemInHand($oldItem);
            }else{
                $player->sendMessage("§f[§cE§f] §cCette bouteille d'expérience ne contient aucun niveaux d'expérience.");
                $player->getInventory()->removeItem(Item::get(Item::EXPERIENCE_BOTTLE, 0, 1));
                    $player->addXp(rand(3, 10));
            }
            return;
        }


        if ($item->getId() === 445) {
            if ($block instanceof Chest) {
                $tile = $block->getLevel()->getTile($block);
                $count = 0;
                if ($tile instanceof \pocketmine\tile\Chest) {
                    $content = $tile->getInventory()->getContents();
                    foreach ($content as $value) {
                        if (EloniaCore::getInstance()->getShop()->isInShop($value)) {
                            $count += EloniaCore::getInstance()->getShop()->sell($player, $value);
                            $tile->getInventory()->removeItem($value);
                        }
                    }
                }
                if ($item->getDamage() < 99) {
                    $item->setDamage($item->getDamage()+1);
                    $damage = 100-$item->getDamage();
                    $item->setLore(["Utilisation: $damage"]);
                } else {
                    $player->getInventory()->removeItem($item);
                }
                $player->sendMessage("§f[§gE§f] Vous avez vendu tout les items possible de ce coffre pour un total de $count$.");
            }
        }
    }

    public function drop(BlockBreakEvent $event): void
    {
        if ($event->getBlock()->getId() === 231){
            if(mt_rand(0, 20) === 1){
                $event->setDrops([Item::get(467, 0, 1)]);
            }else $event->setDrops([]);
        }
    }

    public function bowInteract(PlayerInteractEvent $event){
    	$item = $event->getItem();
    	if($item->getId() === Item::BOW){
    		$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Warrior')){
				$player->sendTip('§cTu dois posséder le rank Warrior');
				$event->setCancelled();
			}
		}
	}

	/**
	 * @param BlockBreakEvent $event
	 */
	public function blockBreakEvent(BlockBreakEvent $event){
		$block = $event->getBlock();
		if($block->getId() === 231){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Lord')){
				$player->sendTip('§cTu dois posséder le rank Lord');
				$event->setCancelled();
			}
		}
	}

	public function goldSwordInteractEvent(PlayerInteractEvent $event){
		if($event->getItem()->getId() === Item::GOLD_SWORD){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Legend')){
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Legend');
			}
		}

	}
}