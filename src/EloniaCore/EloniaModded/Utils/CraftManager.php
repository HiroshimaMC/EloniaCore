<?php


namespace EloniaCore\EloniaModded\Utils;


use EloniaCore\EloniaModded\Items\Tools\Grappin;
use pocketmine\inventory\ShapedRecipe;
use pocketmine\item\Item;
use pocketmine\network\mcpe\protocol\BatchPacket;
use pocketmine\network\mcpe\protocol\CraftingDataPacket;
use pocketmine\Server;
use raklib\protocol\Packet;

class CraftManager
{
    public static BatchPacket $packet;
    private array $BlockedCraft;

    public function __construct()
    {
        $this->BlockedCraft = ["251:2","251:0", "371:0", "262:8", "262:10", "409:0", "395:0", "232:0", "233:0", "221:0", "231:0", "285:0", "286:0", "317:0", "316:0", "315:0", "314:0", "283:0", "357:0", "175:5", "284:0", "294:0", "302:0", "303:0", "304:0", "305:0", "146:0", "346:0", "464:0", "445:0", "411:0", "400:0", "413:0", "132:0"];
        $this->initCraft();
    }

    private function initCraft(): void
    {
        $datas = Server::getInstance()->getCraftingManager();
        $pk = new CraftingDataPacket();
        $pk->cleanRecipes = true;
        foreach ($datas->getShapelessRecipes() as $list) {
            foreach ($list as $recipe) {

				$delete = false;
				$results = $recipe->getResults();
				foreach ($results as $result) {
					if (in_array($result->getID().":".$result->getDamage(), $this->BlockedCraft)) {
						$delete = true;
					}
				}
				if (!$delete) $pk->addShapelessRecipe($recipe);
            }
        }
        foreach ($datas->getFurnaceRecipes() as $recipe) {
            $pk->addFurnaceRecipe($recipe);
        }
        foreach ($datas->getShapedRecipes() as $list) {
            foreach ($list as $recipe) {
                $delete = false;
                $results = $recipe->getResults();
                foreach ($results as $result) {
                    if (in_array($result->getID().":".$result->getDamage(), $this->BlockedCraft)) {
                        $delete = true;
                    }
                }
                if (!$delete) $pk->addShapedRecipe($recipe);
            }
        }
        // farm craft
        $popcornBlock = new ShapedRecipe(["aaa", "aaa", "aaa"], ["a" => Item::get(Item::CHORUS_FRUIT_POPPED)], [Item::get(Item::BROWN_GLAZED_TERRACOTTA)]);
        $casqueFarm = new ShapedRecipe(["aaa", "aba", "bbb"], ["a" => Item::get(Item::BROWN_GLAZED_TERRACOTTA), "b" => Item::get(Item::AIR)], [Item::get(Item::CHAINMAIL_HELMET)]);
        $plastronFarm = new ShapedRecipe(["aba", "aaa", "aaa"], ["a" => Item::get(Item::BROWN_GLAZED_TERRACOTTA), "b" => Item::get(Item::AIR)], [Item::get(Item::CHAIN_CHESTPLATE)]);
        $leggingsFarm = new ShapedRecipe(["aaa", "aba", "aba"], ["a" => Item::get(Item::BROWN_GLAZED_TERRACOTTA), "b" => Item::get(Item::AIR)], [Item::get(Item::CHAIN_LEGGINGS)]);
        $bootsFarm = new ShapedRecipe(["bbb", "aba", "aba"], ["a" => Item::get(Item::BROWN_GLAZED_TERRACOTTA), "b" => Item::get(Item::AIR)], [Item::get(Item::CHAIN_BOOTS)]);
        $hoeFarm = new ShapedRecipe(["abb", "aca", "aca"], ["a" => Item::get(Item::AIR), "b" => Item::get(Item::BROWN_GLAZED_TERRACOTTA), "c" => Item::get(Item::STICK)], [Item::get(Item::GOLDEN_HOE)]);
        $farmerchest = new ShapedRecipe(["aaa", "aba", "aaa"], ["a" => Item::get(Item::CHORUS_FRUIT_POPPED), "b" => Item::get(Item::CHEST)], [Item::get(Item::TRAPPED_CHEST)]);

        // mercure craft
        $mercureFragment = new ShapedRecipe(["aaa", "aaa", "aaa"], ["a" => Item::get(Item::HEART_OF_THE_SEA)], [Item::get(Item::NAUTILUS_SHELL)]);

        //autre
        $mercureIngot =new ShapedRecipe(["aaa", "aba", "aaa"], ["a" => Item::get(414), "b" => Item::get(Item::EMPTY_MAP)], [Item::get(Item::MAGMA_CREAM)]);
        $magicSoup = new ShapedRecipe(["aba", "bcb", "ada"], ["a" => Item::get(Item::FEATHER), "b" => Item::get(Item::TURTLE_SHELL_PIECE), "c" => Item::get(Item::NETHER_STAR), "d" => Item::get(Item::BOWL)], [Item::get(Item::DRIED_KELP)]);
        $totemFarm = new ShapedRecipe(["aaa", "bcb", "ccc"], ["a" => Item::get(Item::WHEAT), "b" => Item::get(Item::TURTLE_SHELL_PIECE), "c" => Item::get(Item::SOUL_SAND)], [Item::get(Item::DOUBLE_PLANT, 5)]);
        $elevator = new ShapedRecipe(["aba", "bcb", "aba"], ["a" => Item::get(Item::EMERALD_BLOCK), "b" => Item::get(Item::FEATHER), "c" => Item::get(Item::ENDER_PEARL)], [Item::get(Item::ORANGE_GLAZED_TERRACOTTA)]);
        $pvpSoup = new ShapedRecipe(["aba", "cdc", "aea"], ["a" => Item::get(Item::POTION, 5), "b" => Item::get(Item::NETHER_WART), "c" => Item::get(Item::TURTLE_SHELL_PIECE), "d" => Item::get(Item::CHORUS_FRUIT_POPPED), "e" => Item::get(Item::BOWL)], [Item::get(Item::ENCHANTED_GOLDEN_APPLE)]);
        $tpArrow = new ShapedRecipe(["aba", "cdc", "cec"], ["a" => Item::get(Item::ENDER_PEARL), "b" => Item::get(Item::FEATHER), "c" => Item::get(Item::AIR), "d" => Item::get(Item::FLINT), "e" => Item::get(Item::STICK)], [Item::get(Item::ARROW, 8)]);
        $witherArrow = new ShapedRecipe(["aba", "cdc", "cec"], ["a" => Item::get(Item::MOB_HEAD, 1), "b" => Item::get(Item::FEATHER), "c" => Item::get(Item::AIR), "d" => Item::get(Item::FLINT), "e" => Item::get(Item::STICK)], [Item::get(Item::ARROW, 6)]);
        $exchangeArrow = new ShapedRecipe(["aba", "cdc", "cec"], ["a" => Item::get(Item::NETHER_STAR), "b" => Item::get(Item::FEATHER), "c" => Item::get(Item::AIR), "d" => Item::get(Item::FLINT), "e" => Item::get(Item::STICK)], [Item::get(Item::ARROW, 10)]);
        $shulker = new ShapedRecipe(["aba", "aca", "aba"], ["a" => Item::get(Item::PURPUR_BLOCK), "b" => Item::get(Item::NETHER_STAR), "c" => Item::get(Item::ENDER_CHEST)], [Item::get(Item::SHULKER_BOX)]);
        $xpBank = new ShapedRecipe(["aba", "aca", "aba"], ["a" => Item::get(Item::OBSIDIAN), "b" => Item::get(Item::EXPERIENCE_BOTTLE), "c" => Item::get(Item::ENDER_CHEST)], [Item::get(Item::GRAY_GLAZED_TERRACOTTA)]);
        $grappin = new ShapedRecipe(["aab", "abc", "bac"], ["a" => Item::get(Item::AIR), "b" => Item::get(Item::PRISMARINE_SHARD), "c" => Item::get(Item::STRING)], [new Grappin()]);

        $pk->addShapedRecipe($popcornBlock);
        $pk->addShapedRecipe($casqueFarm);
        $pk->addShapedRecipe($plastronFarm);
        $pk->addShapedRecipe($leggingsFarm);
        $pk->addShapedRecipe($bootsFarm);
        $pk->addShapedRecipe($hoeFarm);
        $pk->addShapedRecipe($farmerchest);

        $pk->addShapedRecipe($mercureFragment);
        $pk->addShapedRecipe($mercureIngot);

        $pk->addShapedRecipe($magicSoup);
        $pk->addShapedRecipe($pvpSoup);
        $pk->addShapedRecipe($totemFarm);
        $pk->addShapedRecipe($elevator);
        $pk->addShapedRecipe($tpArrow);
        $pk->addShapedRecipe($witherArrow);
        $pk->addShapedRecipe($exchangeArrow);
        $pk->addShapedRecipe($shulker);
        $pk->addShapedRecipe($xpBank);
        $pk->addShapedRecipe($grappin);

        $server = Server::getInstance();
        $server->getCraftingManager()->registerRecipe($popcornBlock);
        $server->getCraftingManager()->registerRecipe($casqueFarm);
        $server->getCraftingManager()->registerRecipe($plastronFarm);
        $server->getCraftingManager()->registerRecipe($leggingsFarm);
        $server->getCraftingManager()->registerRecipe($bootsFarm);
        $server->getCraftingManager()->registerRecipe($hoeFarm);
        $server->getCraftingManager()->registerRecipe($mercureFragment);
        $server->getCraftingManager()->registerRecipe($mercureIngot);
        $server->getCraftingManager()->registerRecipe($magicSoup);
        $server->getCraftingManager()->registerRecipe($pvpSoup);
        $server->getCraftingManager()->registerRecipe($totemFarm);
        $server->getCraftingManager()->registerRecipe($elevator);
        $server->getCraftingManager()->registerRecipe($tpArrow);
        $server->getCraftingManager()->registerRecipe($witherArrow);
        $server->getCraftingManager()->registerRecipe($exchangeArrow);
        $server->getCraftingManager()->registerRecipe($shulker);
        $server->getCraftingManager()->registerRecipe($xpBank);
        $server->getCraftingManager()->registerRecipe($grappin);
        $server->getCraftingManager()->registerRecipe($farmerchest);

        $pk->encode();

        $batch = new BatchPacket();
        $batch->addPacket($pk);
        $batch->setCompressionLevel(Server::getInstance()->networkCompressionLevel);
        $batch->encode();

        self::$packet = $batch;
    }
}