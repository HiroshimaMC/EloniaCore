<?php


namespace EloniaCore\EloniaVanilla;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaVanilla\Blocks\Beacon;
use EloniaCore\EloniaVanilla\Blocks\Cacao;
use EloniaCore\EloniaVanilla\Blocks\CacaoSeed;
use EloniaCore\EloniaVanilla\Blocks\crops\Melon;
use EloniaCore\EloniaVanilla\Blocks\crops\Netherwart;
use EloniaCore\EloniaVanilla\Blocks\EnchantTable;
use EloniaCore\EloniaVanilla\Blocks\Hopper;
use EloniaCore\EloniaVanilla\Blocks\Obsidian;
use EloniaCore\EloniaVanilla\Blocks\ore\CoalOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\DiamondOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\EmeraldOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\GlowstoneBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\GoldOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\IronOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\LapisOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\NetherQuartzOreBlock;
use EloniaCore\EloniaVanilla\Blocks\ore\RedstoneOreBlock;
use EloniaCore\EloniaVanilla\Blocks\Portal;
use EloniaCore\EloniaVanilla\Blocks\ShulkerBox;
use EloniaCore\EloniaVanilla\Blocks\SpawnerBlock;
use EloniaCore\EloniaVanilla\Entities\Other\SpawnerEntity;
use EloniaCore\EloniaVanilla\Inventory\Beacon\BeaconInventory;
use EloniaCore\EloniaVanilla\Items\SpawnEgg;
use EloniaCore\EloniaVanilla\Listeners\BlockListener;
use EloniaCore\EloniaVanilla\Listeners\EntityListener;
use EloniaCore\EloniaVanilla\Packets\InventoryTransactionPacket;
use EloniaCore\EloniaVanilla\Tiles\BeaconTile;
use EloniaCore\EloniaVanilla\Tiles\HopperTile;
use EloniaCore\EloniaVanilla\Blocks\Lava;
use EloniaCore\EloniaVanilla\Blocks\StillLava;
use EloniaCore\EloniaVanilla\Tiles\ShulkerTile;
use EloniaCore\EloniaVanilla\Tiles\SpawnerTile;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\block\CoalOre;
use pocketmine\entity\Entity;
use pocketmine\inventory\ShapedRecipe;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\item\ItemFactory;
use pocketmine\network\mcpe\protocol\PacketPool;
use pocketmine\Player;
use pocketmine\tile\Tile;

class Vanilla
{
    protected static $inventories = [];
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $this->initBlock();
        $this->initTile();
        $this->initEntity();
        $this->initPacket();
        $this->initCraft();
        $core->getServer()->getPluginManager()->registerEvents(new EntityListener(), $core);
        $core->getServer()->getPluginManager()->registerEvents(new BlockListener(), $core);
    }

    private function initBlock(): void
    {
        BlockFactory::registerBlock(new Beacon(), true);
        BlockFactory::registerBlock(new Obsidian(), true);
        BlockFactory::registerBlock(new Portal(), true);
        BlockFactory::registerBlock(new Beacon(), true);
        BlockFactory::registerBlock(new ShulkerBox(), true);
        BlockFactory::registerBlock(new ShulkerBox(Item::UNDYED_SHULKER_BOX), true);
        BlockFactory::registerBlock(new Hopper(), true);
        BlockFactory::registerBlock(new SpawnerBlock(), true);
        BlockFactory::registerBlock(new Cacao(), true);
        BlockFactory::registerBlock(new CoalOreBlock(), true);
        BlockFactory::registerBlock(new Lava(), true);
        BlockFactory::registerBlock(new StillLava(), true);
        BlockFactory::registerBlock(new DiamondOreBlock(), true);
        BlockFactory::registerBlock(new EmeraldOreBlock(), true);
        BlockFactory::registerBlock(new GlowstoneBlock(), true);
        #BlockFactory::registerBlock(new GoldOreBlock(), true);
        #BlockFactory::registerBlock(new IronOreBlock(), true);
        BlockFactory::registerBlock(new LapisOreBlock(), true);
        BlockFactory::registerBlock(new NetherQuartzOreBlock(), true);
        BlockFactory::registerBlock(new RedstoneOreBlock(), true);
        BlockFactory::registerBlock(new Netherwart(), true);
        BlockFactory::registerBlock(new Melon(), true);
        #BlockFactory::registerBlock(new EnchantTable(), true);
        ItemFactory::registerItem(new SpawnEgg(), true);
        ItemFactory::registerItem(new CacaoSeed(), true);
        Item::addCreativeItem(new ItemBlock(Block::BEACON));
        Item::addCreativeItem(new ItemBlock(Block::HOPPER_BLOCK));
        Item::addCreativeItem(new ItemBlock(Block::OBSERVER));
        Item::addCreativeItem(new Item(Item::EMPTYMAP));
        Item::initCreativeItems();
    }

    private function initTile(): void
    {
        Tile::registerTile(BeaconTile::class, [BeaconTile::BEACON, "minecraft:beacon"]);
        Tile::registerTile(ShulkerTile::class, ["ShulkerTile"]);
        Tile::registerTile(HopperTile::class, ["HopperTile"]);
        Tile::registerTile(SpawnerTile::class, ["SpawnerTile"]);
    }

    private function initPacket(): void
    {
        PacketPool::registerPacket(new InventoryTransactionPacket());
    }

    public static function getBeaconInventory(Player $player) : ?BeaconInventory {
        return self::$inventories[$player->getName()] ?? null;
    }

    /**
     * @param Player $player
     * @param BeaconTile $beacon
     */
    public static function setBeaconInventory(Player $player, BeaconTile $beacon) {
        self::$inventories[$player->getName()] = $beacon->getInventory();
    }

    private function initCraft(): void
    {
        $this->core->getServer()->getCraftingManager()->registerShapedRecipe(
            new ShapedRecipe(
                [
                    "aaa",
                    "aba",
                    "ccc"
                ],
                [
                    "a" => ItemFactory::get(Item::GLASS),
                    "b" => ItemFactory::get(Item::NETHER_STAR),
                    "c" => ItemFactory::get(Item::OBSIDIAN)
                ],
                [ItemFactory::get(Item::BEACON)]
            )
        );
    }

    private function initEntity(): void
    {
        Entity::registerEntity(SpawnerEntity::class, true, ["SpawnerEntity"]);
    }
}