<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Blocks\FarmeurChest;
use EloniaCore\EloniaModded\Blocks\MaisBlock;
use EloniaCore\EloniaModded\Blocks\TotemFarm;
use EloniaCore\EloniaModded\Forms\FarmUI;
use EloniaCore\EloniaModded\Items\Farm\FarmerHoe;
use EloniaCore\EloniaModded\Tiles\ChestTile;
use EloniaCore\EloniaModded\Tiles\FertileTile;
use EloniaCore\EloniaModded\Tiles\TotemTile;
use EloniaCore\EloniaModded\Utils\FarmManager;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\block\Block;
use pocketmine\block\Dirt;
use pocketmine\block\NetherWartPlant;
use pocketmine\block\SoulSand;
use pocketmine\block\TallGrass;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\Item;
use pocketmine\item\RottenFlesh;
use pocketmine\nbt\tag\IntTag;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\tile\Tile;

class FarmListener implements Listener
{

    private FarmManager $manager;

    public function __construct(FarmManager $manager)
    {
        $this->manager = $manager;
    }

    public function placeFarmerChestEvent(BlockPlaceEvent $event){
		$block = $event->getBlock();
		$player = $event->getPlayer();

		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
		$island = $elonien->getIsland();
		if($block instanceof FarmeurChest){
			if($island){
				$rank = $island->getRank();
				$rankLevel = isset(RanksManager::RANK_LEVEL[$rank]) ? RanksManager::RANK_LEVEL[$rank] : 0;
				if($rankLevel < RanksManager::RANK_LEVEL['Adventurer']){
					$event->setCancelled();
					$player->sendTip('§cTu dois posséder le rank Adventurer');
				}
			} else {
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Adventurer');
			}
		}
	}

	public function onPlaceSoulSand(BlockPlaceEvent $event){
    	$block = $event->getBlock();
		$player = $event->getPlayer();

		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
		$island = $elonien->getIsland();
		if($block instanceof SoulSand){
			if($island){
				$rank = $island->getRank();
				$rankLevel = isset(RanksManager::RANK_LEVEL[$rank]) ? RanksManager::RANK_LEVEL[$rank] : 0;
				if($rankLevel < RanksManager::RANK_LEVEL['Knight']){
					$event->setCancelled();
					$player->sendTip('§cTu dois posséder le rank Knight');
				}
			} else {
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Knight');
			}
		}
	}

    public function Mais(BlockBreakEvent $event): void
    {
        $block = $event->getBlock();
        $player = $event->getPlayer();
		if ($block instanceof TallGrass && $block->getDamage() === 1){
            if (mt_rand(0, 200) !== 1) return;
            $event->setDrops([Item::get(Item::NETHER_WART)]);
            $player->sendMessage("§gVous avez obtenue une graine de maïs !");
        }
        if($block instanceof SoulSand){
            if ($block->getLevel()->getBlock($block->add(0, 1, 0)) instanceof NetherWartPlant) {
                $event->setCancelled(true);
                $player->sendMessage("§4Vous ne pouvez pas casser ce block quand il y a une plante !");
            }
            return;
        }
        if ($block instanceof MaisBlock && $block->getDamage() === 3){
            if (mt_rand(0, 80) !== 1) return;
            $event->setDrops([Item::get(Item::TURTLE_SHELL_PIECE)]);
            $player->sendMessage("§gVous avez obtenue un maïs !");
            return;
        }
    }

    public function TerreFertile(PlayerInteractEvent $event)
    {
		$block = $event->getBlock();
		$player = $event->getPlayer();

		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
		$island = $elonien->getIsland();
        if ($player->isSneaking()) {
            if ($block instanceof Dirt) {
                $tile = $block->getLevel()->getTile($block);
                if ($tile instanceof FertileTile){
					if($island){
						$rank = $island->getRank();
						$rankLevel = isset(RanksManager::RANK_LEVEL[$rank]) ? RanksManager::RANK_LEVEL[$rank] : 0;
						if($rankLevel >= RanksManager::RANK_LEVEL['Knight']){
							FarmUI::Fertile($player, $tile);
						} else {
							$player->sendTip('§cTu dois posséder le rank Knight');
						}
					}
				}
            }
        }
    }

    public function placeFertileBlock(BlockPlaceEvent $event): void
    {
        $block = $event->getBlock();
        $item = $event->getItem();
        if ($block instanceof Dirt) {
            if ($event->isCancelled(false)) {
                $amount = 0;
                if ($item->getNamedTagEntry("RottenAmount") !== null) {
                    $amount = $item->getNamedTagEntry("RottenAmount")->getValue();
                    $tile = $block->getLevel()->getTile($block);
                    if ($tile instanceof FertileTile) $tile->setRottenFlesh($amount);
                }
                return;
            }
        }
    }

    public function breakFertileBlock(BlockBreakEvent $event): void
    {
		$item = $event->getItem();
		if($item instanceof FarmerHoe){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Viking')){
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Viking');
				return;
			}
		}

        $block = $event->getBlock();
        if ($block instanceof SoulSand){
            if($event->getItem() instanceof FarmerHoe){
                $tile = $block->getLevel()->getTile($block);
                if ($tile !== null) {
                    $tile = $block->getLevel()->getTile($block);
                    $amount = 0;
                    if ($tile instanceof FertileTile) $amount = $tile->getRottenFlesh();
                    $item = Item::get(Item::SOUL_SAND);
                    $item->setNamedTagEntry(new IntTag("RottenAmount", $amount));
                    $event->setDrops([$item]);
                    $tile->close();
                }
            }else{
                $event->setCancelled(true);
                $event->getPlayer()->sendMessage("§f[§cE§f] §cLa terre fertile ne se casse qu'avec une houe de fermier !");
            }
        }
    }

    public function onInteractHoue(PlayerInteractEvent $event){
    	$item = $event->getItem();
		if($item instanceof FarmerHoe){
			$player = $event->getPlayer();
			$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
			if(!RanksManager::elonienHasRank($elonien, 'Viking')){
				$event->setCancelled();
				$player->sendTip('§cTu dois posséder le rank Viking');
			}
		}
	}

    public function openFarmeurChest(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $block = $event->getBlock();
        if($block instanceof FarmeurChest){
            $tile = $block->getLevel()->getTile($block);
            if ($player->isSneaking()) {
                if ($tile instanceof ChestTile){
                    $event->setCancelled(true);
                    FarmUI::FarmeurChest($player, $tile);
                }
            }else $this->farmeurChest($player, $event->getBlock(), $tile);
        }
    }

    public function onPlaceTotem(BlockPlaceEvent $event){
    	$block = $event->getBlock();
    	$player = $event->getPlayer();
		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
		if ($block->getId() === Item::DOUBLE_PLANT && $block->getDamage() === 5) {
			if(!RanksManager::elonienHasRank($elonien, 'Viking')){
				$player->sendTip('§cTu dois posséder le rank Viking');
				$event->setCancelled();
			}
		}
	}

    public function openFarmeurTotem(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $block = $event->getBlock();
		$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
        if ($block->getId() === Item::DOUBLE_PLANT && $block->getDamage() === 5) {
            $tile = $block->getLevel()->getTile($block);
            if ($tile instanceof TotemTile) {
				if(RanksManager::elonienHasRank($elonien, 'Viking')){
					$event->setCancelled();
					FarmUI::Totem($player, $tile);
				} else {
					$player->sendTip('§cTu dois posséder le rank Viking');
				}
            }
        }
    }

    private function farmeurChest(Player $player, Block $blocks, ?Tile $chest)
    {
        if ($chest instanceof ChestTile) {
            $minX = $blocks->x - 3;
            $maxX = $blocks->x + 3;
            $minZ = $blocks->z - 3;
            $maxZ = $blocks->z + 3;
            switch ($chest->getUpgrade()){
                case 1:
                    $minX = $blocks->x - 3;
                    $maxX = $blocks->x + 3;
                    $minZ = $blocks->z - 3;
                    $maxZ = $blocks->z + 3;
                    break;
                case 2:
                    $minX = $blocks->x - 7;
                    $maxX = $blocks->x + 7;
                    $minZ = $blocks->z - 7;
                    $maxZ = $blocks->z + 7;
                    break;
                case 3:
                    $minX = $blocks->x - 15;
                    $maxX = $blocks->x + 15;
                    $minZ = $blocks->z - 15;
                    $maxZ = $blocks->z + 15;
                    break;
                case 4:
                    $minX = $blocks->x - 25;
                    $maxX = $blocks->x + 25;
                    $minZ = $blocks->z - 25;
                    $maxZ = $blocks->z + 25;
                    break;
            }
            for ($x = $minX; $x <= $maxX; $x++) {
                for ($z = $minZ; $z <= $maxZ; $z++) {
                    $y = $blocks->y;
                    $block = $blocks->getLevel()->getBlockAt($x, $y, $z);

                    if ($block->getId() == 59 and $block->getDamage() == 7) {
                        $get = Block::get(Block::WHEAT_BLOCK);
                        $rand = mt_rand(1, 2);
                        $item = Item::get(Item::WHEAT, 0, $rand);
                        $block->level->setBlock($block, $get);
                        $chest->getInventory()->addItem($item);

                    } else if ($block->getId() == 142 and $block->getDamage() == 7) {
                        if($chest->getUpgrade() > 1){
                            $get = Block::get(Block::POTATO_BLOCK);
                            $rand = mt_rand(2, 3);
                            $item = Item::get(Item::POTATO, 0, $rand);
                            $block->level->setBlock($block, $get);
                            $chest->getInventory()->addItem($item);
                        }else $player->sendMessage("§f[§cE§f] §cVotre coffre du fermier n'est pas au bon niveau pour récolter ces cutlures, améliorer le pour les débloquer, oublie pas de faire en sorte que le coffre du fermier et que utilisable au rank requis");

                    } else if ($block->getId() == 141 and $block->getDamage() == 7) {
                        if ($chest->getUpgrade() > 2){
                            $get = Block::get(Block::CARROT_BLOCK);
                            $rand = mt_rand(2, 3);
                            $item = Item::get(Item::CARROT, 0, $rand);
                            $block->level->setBlock($block, $get);
                            $chest->getInventory()->addItem($item);
                        }else $player->sendMessage("§f[§cE§f] §cVotre coffre du fermier n'est pas au bon niveau pour récolter ces cutlures, améliorer le pour les débloquer, oublie pas de faire en sorte que le coffre du fermier et que utilisable au rank requis");

                    } else if ($block->getId() == 244 and $block->getDamage() == 7) {
                        if ($chest->getUpgrade() > 3){
                            $get = Block::get(Block::BEETROOT_BLOCK);
                            $rand = mt_rand(1, 2);
                            $item = Item::get(Item::BEETROOT, 0, $rand);
                            $block->level->setBlock($block, $get);
                            $chest->getInventory()->addItem($item);
                        }else $player->sendMessage("§f[§cE§f] §cVotre coffre du fermier n'est pas au bon niveau pour récolter ces cutlures, améliorer le pour les débloquer, oublie pas de faire en sorte que le coffre du fermier et que utilisable au rank requis");
                    }
                }
            }
            $player->sendMessage("§f[§aE§f] §aToutes les cultures ont été récoltées et mise dans le coffre !");
        }
    }

    public function breakChest(BlockBreakEvent $event): void
    {
        if ($event->getBlock() instanceof FarmeurChest){
            $event->setDrops([]);
        }
    }

}