<?php


namespace EloniaCore\EloniaModded\Items\Farm;


use EloniaCore\EloniaModded\Utils\TieredTool;
use pocketmine\block\Block;
use pocketmine\block\BlockIds;
use pocketmine\item\Hoe;
use pocketmine\item\Item;
use pocketmine\item\ItemIds;
use pocketmine\math\Vector3;
use pocketmine\Player;

class FarmerHoe extends Hoe
{
    public function __construct()
    {
        parent::__construct(Item::GOLDEN_HOE, 0, "FarmerHoe", TieredTool::TIER_DIAMOND);
    }

    public function isUnbreakable(): bool
    {
        return true;
    }

    public function onActivate(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector): bool
    {
        if($player->getLevel()->getName() !== "Spawn"){
            for ($i = -1; $i < 2; ++$i) {
                for ($j = -1; $j < 2; ++$j) {
                    $block = $blockClicked->level->getBlock($blockClicked->add($i, 0, $j));
                    if ($block->getId() == BlockIds::DIRT || $block->getId() == BlockIds::GRASS) {
                        $block->level->setBlockIdAt($block->x, $block->y, $block->z, BlockIds::FARMLAND);
                        $this->putSeeds($block, $player);
                    }
                    if ($block->getId() == BlockIds::FARMLAND && $block->level->getBlock($block->add(0, 1, 0))->getId() == BlockIds::AIR) {
                        $this->putSeeds($block, $player);
                    }
                }
            }
        }else{
            $player->sendMessage("Cet item n'est pas autorisé dans ce monde !");
        }
        return true;
    }

    public function putSeeds(Block $block, Player $player)
    {
        $inv = $player->getInventory();
        $seed = null;
        if ($inv->contains(Item::get(ItemIds::WHEAT_SEEDS))) {
            $int = $inv->first(Item::get(ItemIds::WHEAT_SEEDS));
            $item = $inv->getItem($int)->setCount($inv->getItem($int)->getCount() - 1);
            $inv->setItem($int, $item);
            $seed = Block::get(BlockIds::WHEAT_BLOCK);
        } else if ($inv->contains(Item::get(ItemIds::POTATO))) {
            $int = $inv->first(Item::get(ItemIds::POTATO));
            $item = $inv->getItem($int)->setCount($inv->getItem($int)->getCount() - 1);
            $inv->setItem($int, $item);
            $seed = Block::get(BlockIds::POTATO_BLOCK);
        } else if ($inv->contains(Item::get(ItemIds::CARROT))) {
            $int = $inv->first(Item::get(ItemIds::CARROT));
            $item = $inv->getItem($int)->setCount($inv->getItem($int)->getCount() - 1);
            $inv->setItem($int, $item);
            $seed = Block::get(BlockIds::CARROT_BLOCK);
        } else if ($inv->contains(Item::get(ItemIds::BEETROOT_SEEDS))) {
            $int = $inv->first(Item::get(ItemIds::BEETROOT_SEEDS));
            $item = $inv->getItem($int)->setCount($inv->getItem($int)->getCount() - 1);
            $inv->setItem($int, $item);
            $seed = Block::get(BlockIds::BEETROOT_BLOCK);
        }
        if ($seed != null) {
            $block->level->setBlock($block->add(0, 1, 0), $seed);
        }
    }

}