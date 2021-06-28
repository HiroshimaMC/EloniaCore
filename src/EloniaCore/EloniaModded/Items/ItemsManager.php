<?php


namespace EloniaCore\EloniaModded;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Blocks\Dirt;
use EloniaCore\EloniaModded\Blocks\ExpBank;
use EloniaCore\EloniaModded\Blocks\Forge;
use EloniaCore\EloniaModded\Blocks\MaisBlock;
use EloniaCore\EloniaModded\Blocks\TotemFarm;
use EloniaCore\EloniaModded\Entities\arrow\ChangeArrow;
use EloniaCore\EloniaModded\Entities\arrow\TpArrow;
use EloniaCore\EloniaModded\Entities\arrow\WitherArrow;
use EloniaCore\EloniaModded\Entities\GrappinEntity;
use EloniaCore\EloniaModded\Entities\MercureBoss;
use EloniaCore\EloniaModded\Items\Farm\FarmBoots;
use EloniaCore\EloniaModded\Items\Farm\FarmChestplate;
use EloniaCore\EloniaModded\Items\Farm\FarmerHoe;
use EloniaCore\EloniaModded\Blocks\FarmeurChest;
use EloniaCore\EloniaModded\Items\Farm\FarmHelmet;
use EloniaCore\EloniaModded\Items\Farm\FarmLegging;
use EloniaCore\EloniaModded\Items\Food\ManaBucket;
use EloniaCore\EloniaModded\Items\Food\Orange;
use EloniaCore\EloniaModded\Items\Food\Plum;
use EloniaCore\EloniaModded\Items\Food\Pomme;
use EloniaCore\EloniaModded\Items\Mercure\AxeMercure;
use EloniaCore\EloniaModded\Items\Mercure\BootsMercure;
use EloniaCore\EloniaModded\Items\Mercure\ChestPlateMercure;
use EloniaCore\EloniaModded\Items\Mercure\HelmetMercure;
use EloniaCore\EloniaModded\Items\Mercure\LeggingMercure;
use EloniaCore\EloniaModded\Items\Mercure\PickaxeMercure;
use EloniaCore\EloniaModded\Items\Mercure\SwordMercure;
use EloniaCore\EloniaModded\Items\Tools\Bow;
use EloniaCore\EloniaModded\Items\Food\Peach;
use EloniaCore\EloniaModded\Items\Tools\Grappin;
use EloniaCore\EloniaModded\Items\Tools\Hammer;
use EloniaCore\EloniaModded\Listeners\ArmorListener;
use EloniaCore\EloniaModded\Listeners\FarmListener;
use EloniaCore\EloniaModded\Listeners\FoodListener;
use EloniaCore\EloniaModded\Listeners\ModdedListener;
use EloniaCore\EloniaModded\Listeners\PacketListener;
use EloniaCore\EloniaModded\Listeners\ToolListener;
use EloniaCore\EloniaModded\Tasks\PickaxeUse;
use EloniaCore\EloniaModded\Tiles\ChestTile;
use EloniaCore\EloniaModded\Tiles\ExpBankTile;
use EloniaCore\EloniaModded\Tiles\FertileTile;
use EloniaCore\EloniaModded\Tiles\TotemTile;
use EloniaCore\EloniaModded\Utils\CraftManager;
use EloniaCore\EloniaModded\Utils\FarmManager;
use EloniaCore\EloniaModded\Utils\ForgeManager;
use EloniaCore\EloniaModded\Utils\ManaManager;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\level\Level;
use pocketmine\level\Position;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\tile\Tile;
use pocketmine\utils\Config;

class Modded
{
    public static array $Pickaxe = [];
    public static array $MercureBoss = [];
    public static array $PvpLevel = ["Arene" => true];
    private static array $Grappin = [];
    private static array $Fly = [];
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public array $pickaxeMod = [];
    /**
     * @var ManaManager
     */
    private ManaManager $mana;
    private ForgeManager $forge;
    private FarmManager $farm;

    public function __construct(EloniaCore $core)
    {
        $core->getLogger()->info("§e|§r......EloniaModded........§e|");
        $this->core = $core;
        $this->initData();
        $this->initItem();
        $this->initEntities();
        $this->initTiles();
        $this->mana = new ManaManager($this);
        $this->forge = new ForgeManager($this);
        $this->farm = new FarmManager($this);
        new CraftManager();

        Server::getInstance()->getPluginManager()->registerEvents(new ModdedListener($this), $this->core);
        Server::getInstance()->getPluginManager()->registerEvents(new ArmorListener(), $this->core);
        Server::getInstance()->getPluginManager()->registerEvents(new ToolListener(), $this->core);
        Server::getInstance()->getPluginManager()->registerEvents(new PacketListener(), $this->core);
        Server::getInstance()->getPluginManager()->registerEvents(new FoodListener(), $this->core);
        Server::getInstance()->getPluginManager()->registerEvents(new FarmListener($this->farm), $this->core);
        $core->getScheduler()->scheduleRepeatingTask(new PickaxeUse($this), 1);
    }

    private function initData(): void
    {
        $DataFolder = $this->getCore()->getDataFolder();
        @mkdir($DataFolder."Modded");
        @mkdir($DataFolder."Modded/data");
        @mkdir("EloniaData/Modded");
        $items = new Config($this->core->getDataFolder()."items.json", Config::JSON);
         new Config($this->core->getDataFolder()."Modded/data/upgrade.json", Config::JSON);
         new Config($this->core->getDataFolder()."Modded/data/done.json", Config::JSON);
         new Config($this->core->getDataFolder()."Modded/data/assemblage.json", Config::JSON);
    }

    public static function setFlyEffect(Player $player, $value = true): void
    {
        if ($value) {
            self::$Fly[$player->getName()] = time() + 60 * 5;
        }else{
            unset(self::$Fly[$player->getName()]);
        }
    }

    public static function getFlyEffect(Player $player): ?int
    {
        return self::$Fly[$player->getName()] ?? null;
    }

    public function getModdedFile(): string
    {
        return "EloniaData/Modded/items.json";
    }

    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    /**
     * @return FarmManager
     */
    public function getFarm(): FarmManager
    {
        return $this->farm;
    }

    public function PickaxePowerAvaible(Player $player): bool
    {
        return isset($this->pickaxeMod[$player->getName()]);
    }

    /**
     * @return ManaManager
     */
    public function getMana(): ManaManager
    {
        return $this->mana;
    }

    /**
     * @return ForgeManager
     */
    public function getForge(): ForgeManager
    {
        return $this->forge;
    }

    public function usePickaxe(): void
    {
        if(empty(self::$Pickaxe)) return;
        foreach(self::$Pickaxe as $name => $value){
            $player = Server::getInstance()->getPlayer($name);
            if($player instanceof Player){
                $item = $player->getInventory()->getItemInHand();
                if($item->getId() == Item::GOLD_PICKAXE or $item->getId() === Item::GOLD_AXE) {
                    $value = explode(":", $value);
                    $time = $value[0];
                    $x = $value[1];
                    $y = $value[2];
                    $z = $value[3];
                    if (intval($time) == 0) {
                        if ($item->getId() === Item::GOLD_AXE){
                            $block = $player->getLevel()->getBlockAt($x, $y, $z);
                            if ($block->getId() === 17) {
                                for ($y = $block->y; $block->getLevel()->getBlockAt($block->x, $y, $block->z)->getId() === 17; $y++) {
                                    $this->destroyBlock($block->x, $y, $block->z, $block->getLevel(), Item::get(17, $block->getDamage()));
                                }
                            }
                            if ($block->getId() === 162) {
                                for ($y = $block->y; $block->getLevel()->getBlockAt($block->x, $y, $block->z)->getId() === 162; $y++) {
                                    $this->destroyBlock($block->x, $y, $block->z, $block->getLevel(), Item::get(162, $block->getDamage()));
                                }
                            }
                        $item = $player->getInventory()->getItemInHand();
                        $block = $player->getLevel()->getBlockAt($x, $y, $z);
                        $item = Item::get(Item::GOLD_PICKAXE);
                        $block->getLevel()->useBreakOn($block, $item , $player, true);
                        $block->getLevel()->dropExperience($block, $block->getXpDropForTool($item));
                        $item = $player->getInventory()->getItemInHand();
                        }
                        if ($item->getId() === Item::GOLD_PICKAXE){
                            $block = $player->getLevel()->getBlockAt($x, $y, $z);
                            EloniaCore::getInstance()->getLogger()->info("casser");
                            $drops = $this->smeltBlock($block);
                            $block->getLevel()->dropItem($block, $drops);
                            $item = $player->getInventory()->getItemInHand();
                            $block = $player->getLevel()->getBlockAt($x, $y, $z);
                            $item = Item::get(Item::GOLD_PICKAXE);
                            $block->getLevel()->useBreakOn($block, $item , $player, true);
                            $block->getLevel()->dropExperience($block, $block->getXpDropForTool($item));
                            $item = $player->getInventory()->getItemInHand();
                        }
                        unset(self::$Pickaxe[$name]);
                    } else {
                        $newtime = $time - 1;
                        self::$Pickaxe[$name] = "{$newtime}:{$x}:{$y}:{$z}";
                    }
                }
            } else {
                unset(self::$Pickaxe[$name]);
            }
        }
    }

    public function destroyBlock(int $x, int $y, int $z, Level $level, Item $item) : void
    {
        $position = new Position($x, $y, $z, $level);
        $level->setBlock($position, Block::get(Block::AIR));
        $level->dropItem($position, $item);
    }

    private function smeltBlock(Block $block): Item
    {
        $recipe = Server::getInstance()->getCraftingManager()->matchFurnaceRecipe(new Item($block->getId(), $block->getDamage()));
        if($recipe != null && $block->getId() != 337 && $recipe->getResult()->getId() > -1) {
            return new Item($recipe->getResult()->getId(), $recipe->getResult()->getDamage());
        }else{
            return new Item($block->getId(), $block->getDamage());
        }
    }

    private function initEntities(): void
    {
        Entity::registerEntity(MercureBoss::class, true, ["MercureBoss"]);
        Entity::registerEntity(WitherArrow::class, true, ["WitherArrow"]);
        Entity::registerEntity(TpArrow::class, true, ["TpArrow"]);
        Entity::registerEntity(ChangeArrow::class, true, ["ChangeArrow"]);
        Entity::registerEntity(GrappinEntity::class, true, ["Grappin"]);
    }

    public function initItem(): void
    {
        // mercure
        ItemFactory::registerItem(new HelmetMercure(), true);
        ItemFactory::registerItem(new ChestPlateMercure(), true);
        ItemFactory::registerItem(new LeggingMercure(), true);
        ItemFactory::registerItem(new BootsMercure(), true);
        ItemFactory::registerItem(new SwordMercure(), true);
        ItemFactory::registerItem(new PickaxeMercure(), true);
        ItemFactory::registerItem(new AxeMercure(), true);
        // farm
        ItemFactory::registerItem(new FarmBoots(), true);
        ItemFactory::registerItem(new FarmLegging(), true);
        ItemFactory::registerItem(new FarmChestplate(), true);
        ItemFactory::registerItem(new FarmHelmet(), true);
        ItemFactory::registerItem(new FarmerHoe(), true);
        // fruit
        ItemFactory::registerItem(new Peach(400, 0, "Pêche"), true);
        ItemFactory::registerItem(new Pomme(), true);
        ItemFactory::registerItem(new Orange(), true);
        ItemFactory::registerItem(new Plum(), true);
        ItemFactory::registerItem(new ManaBucket(), true);
        // autre
        ItemFactory::registerItem(new Bow(), true);
        ItemFactory::registerItem(new Hammer(), true);
        ItemFactory::registerItem(new Grappin(), true);
        BlockFactory::registerBlock(new MaisBlock(), true);
        BlockFactory::registerBlock(new FarmeurChest(), true);
        BlockFactory::registerBlock(new TotemFarm(), true);
        BlockFactory::registerBlock(new Dirt(), true);
        BlockFactory::registerBlock(new ExpBank(), true);
    }

    public static function getFishingHook(Player $player) : ?GrappinEntity
    {
        return self::$Grappin[$player->getName()] ?? null;
    }

    public static function setFishingHook(?GrappinEntity $grappin, Player $player)
    {
        self::$Grappin[$player->getName()] = $grappin;
    }

    private function initTiles(): void
    {
        Tile::registerTile(ChestTile::class, ["FarmeurChestTile"]);
        Tile::registerTile(TotemTile::class, ["FarmeurTotemTile"]);
        Tile::registerTile(FertileTile::class, ["FertileTile"]);
        Tile::registerTile(ExpBankTile::class, ["ExpBankTile"]);
    }
}