<?php


namespace EloniaCore\EloniaModded\Utils;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Entities\CauldronEntity;
use EloniaCore\EloniaModded\Forms\Mana;
use EloniaCore\EloniaModded\Items\Tools\Hammer;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Tasks\ItemReloadMana;
use EloniaCore\EloniaModded\Tasks\ManaCooldown;
use EloniaCore\EloniaModded\Tasks\ManaTask;
use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\nbt\tag\{CompoundTag, ListTag, DoubleTag, FloatTag, StringTag, ByteArrayTag};
use pocketmine\entity\Skin;

/** Quand le joueur cliquera sur la marmite ça lui affichera un UI avec 3 bouton:
 * <récupérer un objet> Permet de récupérer un objet déposer.
 * <recharger un item> Permet de recharger un item qui utilise du mana.
 * <prendre du mana> Permet de prendre du mana à l'aide d'un sceau (un sceau de mana donne les effets speed et régénération)
 * Seulement utilisable à partir du rank Warrior
 */
class ManaManager
{
    private array $ItemReload = [];
    private array $ItemDone = [];
    private array $PlayerCooldown = [];
    private array $HammerCooldown = [];
    private array $HammerMana = [];
    private int $x;
    private int $y;
    private int $z;
    public static int $id;

    public function __construct(Modded $modded)
    {
        Entity::registerEntity(CauldronEntity::class, true, ["ManaCauldron"]);
        $this->x = 81;
        $this->y = 93;
        $this->z = -28;
        self::$id = 0;

        $lobby = Server::getInstance()->getLevelByName('Lobby');
        $isAlreadySpawned = false;
        foreach ($lobby->getEntities() as $entity){
            if($entity instanceof CauldronEntity){
                $isAlreadySpawned = true;
                break;
            }
        }
        if (!$isAlreadySpawned){
            $this->spawnCauldron();
        }
        EloniaCore::getInstance()->getScheduler()->scheduleRepeatingTask(new ManaTask($this), 20*1.5);
    }

    private function spawnCauldron(): void
    {
        $level = Server::getInstance()->getLevelByName("Lobby");
        if ($level !== null) {
            $cauldronSkin = $this->getCauldronSkin();
            $skin = new Skin("CauldronSkin", $cauldronSkin[0], "", "geometry.Cauldron", $cauldronSkin[1]);
            $nbt = new CompoundTag("", [
                new ListTag("Pos", [
                    new DoubleTag("", $this->x),
                    new DoubleTag("", $this->y),
                    new DoubleTag("", $this->z)
                ]),
                new ListTag("Rotation", [
                    new FloatTag("", 0),
                    new FloatTag("", 0)
                ]),
                new ListTag("Motion", [
                    new DoubleTag("", 0),
                    new DoubleTag("", 0),
                    new DoubleTag("", 0)
                ])
            ]);
            $nbt->setTag(new CompoundTag("Skin", [
                new StringTag("Name", $skin->getSkinId()),
                new ByteArrayTag("Data", $skin->getSkinData()),
                new ByteArrayTag("CapeData", $skin->getCapeData()),
                new StringTag("GeometryName", $skin->getGeometryName()),
                new ByteArrayTag("GeometryData", $skin->getGeometryData())
            ]));
            $entity = Entity::createEntity("ManaCauldron", $level, $nbt);
            self::$id = $entity->getId();
            if ($entity instanceof CauldronEntity) {
                $entity->setSkin($skin);
                $entity->sendSkin();
                $entity->setScale(3);
                $entity->spawnToAll();
                $entity->namedtag->setFloat("Scale", 3);
                $entity->getDataPropertyManager()->setFloat(Entity::DATA_SCALE, 3);
                $entity->sendData($entity->getViewers());
            }
        }
    }

    public function getCauldronSkin(): array{
        $path = "EloniaData/skin/";
        $nameSkin = "CauldronSkin.png";
        $nameGeo = "CauldronGeo.json";
        if(!file_exists($path .$nameSkin)) return [];
        if(!file_exists($path .$nameGeo)) return [];
        $img = @\imagecreatefrompng($path.$nameSkin);
        $byte = "";
        for($y = 0, $height = imagesy($img); $y < $height; $y++){
            for($x = 0, $width = imagesx($img); $x < $width; $x++){
                $color = imagecolorat($img, $x, $y);
                $byte .= pack("c", ($color >> 16) & 0xFF) //red
                    . pack("c", ($color >> 8) & 0xFF) //green
                    . pack("c", $color & 0xFF) //blue
                    . pack("c", 255 - (($color & 0x7F000000) >> 23)); //alpha
            }
        }

        return [$byte, file_get_contents($path.$nameGeo)];
    }

    public function checkCauldronPermission(Player $player): void
    {
        if ($player instanceof Player){
            $elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
            if ($elonien !== null){
                if ($elonien->getIsland() !== null){
                    $island = $elonien->getIsland();
                    if ($island->getRank() === "Warrior"){
                        Mana::Main($player);
                    }else{
                        $player->sendMessage("[§gE§f] Vous devez avoir minimum le rang de Warrior.");
                    }
                }else{
                    $player->sendMessage("[§gE§f] Vous devez posséder une île et avoir minimum le rang de Warrior.");
                }
            }
        }
    }

    public function getItemDone(Player $player): array
    {
        return $this->ItemDone[$player->getName()] ?? [];
    }

    public function getItemLoad(Player $player): array
    {
        return $this->ItemReload[$player->getName()] ?? [];
    }

    public function removeItemDone(Player $player, Item $ItemDone): void
    {
        $itemvalue = 0;
        $count = 0;
        foreach ($this->ItemDone[$player->getName()] as $item){
            if ($item === $ItemDone) $count = $itemvalue; else $itemvalue++;
        }
        unset($this->ItemDone[$player->getName()][$count]);
    }

    public function removeItemLoad(Player $player, Item $ItemLoad): void
    {
        $itemvalue = 0;
        $count = 0;
        foreach ($this->ItemReload[$player->getName()] as $item){
            if ($item === $ItemLoad) $count = $itemvalue; else $itemvalue++;
        }
        var_dump($this->ItemReload[$player->getName()][$count]);
        unset($this->ItemReload[$player->getName()][$count]);
        $this->addItemDone($player, $ItemLoad);
    }

    public function addItemLoad(Player $player, Item $ItemLoad): void
    {
        if (isset($this->ItemReload[$player->getName()])) {
            $iteminreload = $this->ItemReload[$player->getName()];
            $iteminreload[time()] = $ItemLoad;
            $this->ItemReload[$player->getName()] = $iteminreload;
            } else {
            $this->ItemReload[$player->getName()] = [time()+40*60 => $ItemLoad];
        }
        EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new ItemReloadMana($this, $player, $ItemLoad), 20*40*60);
    }

    public function addItemDone(Player $player, Item $ItemDone): void
    {
        if (isset($this->ItemDone[$player->getName()])) {
            $iteminreload = $this->ItemDone[$player->getName()];
            $iteminreload[] = $ItemDone;
            $this->ItemDone[$player->getName()] = $iteminreload;
        } else {
            $this->ItemDone[$player->getName()] = [$ItemDone];
        }
    }

    public function checkFillBucket(Player $player): bool
    {
        return isset($this->PlayerCooldown[$player->getName()]);
    }

    public function addToCoolDown(Player $player): void
    {
        $this->PlayerCooldown[$player->getName()] = time()+1800;
        EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new ManaCooldown($this, $player), 20*1800);
    }

    public function removePlayerToCooldown(Player $player): void
    {
        unset($this->PlayerCooldown[$player->getName()]);
    }

    public function checkHammerPower(Player $player, Item $item): bool
    {
        if (isset($this->HammerCooldown[$player->getName()]) === false){
            if ($item instanceof Hammer) {
                if ($this->getHammerUse($player) !== 0) {
                    return true;
                }else{
                    $player->sendTip("§cVotre marteau ne contient plus de mana, veuillez l'emmener au §4chaudron !");
                    return false;
                }
            }else{
                return false;
            }
        }else{
            $time =  $this->calculateTime((int)$this->HammerCooldown[$player->getName()]);
            $player->sendTip("§cVous devez attendre §4{$time} §csecondes avant de pouvoir utiliser le marteau !");
            return false;
        }
    }

    public function addToHammerCooldown(Player $player): void
    {
        $this->HammerCooldown[$player->getName()] = time()+40;
    }

    public function removeToHammerCooldown(Player $player): void
    {
        unset($this->HammerCooldown[$player->getName()]);
    }

    private function calculateTime(int $time): int
    {
        $second = time()-$time;
        return abs($second);
    }

    public function getHammerUse(Player $player): int
    {
        if (!isset($this->HammerMana[$player->getName()])) return 100;
        return $this->HammerMana[$player->getName()];
    }

    public function removeManaHammer(Player $player): void
    {
        if (!isset($this->HammerMana[$player->getName()])) {
            $this->HammerMana[$player->getName()] = 90;
        }else{
            $this->HammerMana[$player->getName()] = $this->HammerMana[$player->getName()]-10;
        }
    }

    public function getTimeRemainingCooldown(Player $player): array
    {
        $timex = $this->PlayerCooldown[$player->getName()];
        $diff = abs($timex - time());
        $retour = array();

        $tmp = $diff;
        $retour['second'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['second']) /60 );
        $retour['minute'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['minute'])/60 );
        $retour['hour'] = $tmp % 24;

        $tmp = floor( ($tmp - $retour['hour'])  /24 );
        $retour['day'] = $tmp;

        return $retour;
    }

    public function getTimeRemaining(Player $player, Item $item): int
    {
        $items = $this->ItemReload[$player->getName()];
        $timex = 0;
        foreach ($items as $time => $iteminreload){
            if ($iteminreload === $item) $timex = $time;
        }
        if ($timex === 0){
            return 0;
        }
        $diff = abs($timex - time());
        $retour = array();

        $tmp = $diff;
        $retour['second'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['second']) /60 );
        $retour['minute'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['minute'])/60 );
        $retour['hour'] = $tmp % 24;

        $tmp = floor( ($tmp - $retour['hour'])  /24 );
        $retour['day'] = $tmp;

        return $retour["minute"];
    }

    public function setHammerUse(Player $player): void
    {
        $this->HammerMana[$player->getName()] = 100;
    }
}