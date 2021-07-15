<?php


namespace EloniaCore\EloniaBoss;


use EloniaCore\EloniaBoss\Commands\SpawnBossCommand;
use EloniaCore\EloniaBoss\Entities\EloniaBoss;
use EloniaCore\EloniaBoss\Tasks\SpawnTask;
use EloniaCore\EloniaCore;
use pocketmine\entity\Entity;
use pocketmine\entity\Skin;
use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\DoubleTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\Server;
use pocketmine\utils\Config;

class Boss
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;
    /**
     * @var Config
     */
    private Config $config;
    private array $skinData;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaBoss..........§e|");
        Server::getInstance()->getCommandMap()->registerAll("Elonia", [
            new SpawnBossCommand($core)
        ]);
        $this->initData();
        Entity::registerEntity(EloniaBoss::class, true, ["EloniaBoss"]);
        $core->getScheduler()->scheduleRepeatingTask(new SpawnTask($this->core), 20*60);
    }

    private function initData()
    {
        @mkdir("EloniaData/Boss");
        @mkdir("EloniaData/Boss/skin");
        $this->config = new Config("EloniaData/Boss/boss.yml", Config::YAML, [
            "statut" => false,
            "nom" => "EloniaBoss - {vie}❤",
            "vie" => 20,
            "degat" => 5,
            "taille" => 1,
            "skin" => "boss.png",
            "skinGeometry" => "bossGem.json",
            "spawn" => "x:y:z:LevelName",
            "heure" => ["14:00", "18:00"],
            "drop" => ["id:meta:nombre"],
            "effect" => "EffectId:EffectLevel:DurationEffect",
            "item-hand" => "id:meta",
            "item-helmet" => "id:meta",
            "item-plastron" => "id:meta",
            "item-leggins" => "id:meta",
            "item-boot" => "id:meta",
            "knockback" => 1,
            "speed" => 1
        ]);
    }

    /**
     * @return Config
     */
    public function getConfig(): Config
    {
        return $this->config;
    }

    public function getName(): string
    {
        return (string)$this->config->get("nom");
    }

    public function getKnockback(): int
    {
        return (int)$this->config->get("knockback");
    }

    public function getDrops(): array
    {
        return (array)$this->config->get("drop");
    }

    public function getSpeed(): int
    {
        return (int)$this->config->get("speed");
    }

    public function getHealth(): int
    {
        return (int)$this->config->get("vie");
    }

    public function getPos(): Vector3
    {
        $pos = explode(":", $this->config->get("spawn"));
        return new Vector3($pos[0], $pos[1], $pos[2]);
    }

    public function getLevel(): Level
    {
        $level = explode(":", $this->config->get("spawn"));
        return Server::getInstance()->getLevelByName($level[3]);
    }

    public function getDamage(): int
    {
        return (int)$this->config->get("degat");
    }

    public function getEffect(): string
    {
        return (string)$this->config->get("effect");
    }

    public function getNameSkin(): string
    {
        return (string)$this->config->get("skin");
    }

    public function getNameGeo(): string
    {
        return (string)$this->config->get("skinGeometry");
    }

    public function getScale(): int
    {
        return (int)$this->config->get("taille");
    }

    public function spawn(): void
    {
        if (count($this->core->getServer()->getOnlinePlayers()) === 0) return;
        $player = Server::getInstance()->getOnlinePlayers()[array_rand(Server::getInstance()->getOnlinePlayers())];
        $this->setStatus(true);
        $skin = $this->buildSkin();
        $nbt = new CompoundTag("", [
            new ListTag("Pos", [
                new DoubleTag("", $this->getPos()->getX()),
                new DoubleTag("", $this->getPos()->getY()),
                new DoubleTag("", $this->getPos()->getZ())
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
        /*$skinTag = $player->namedtag->getCompoundTag("Skin");
        assert($skinTag !== null);
        $nbt->setTag($skinTag);*/
        $entity = Entity::createEntity("EloniaBoss", $this->getLevel(), $nbt);
        if ($entity instanceof EloniaBoss) {
           # $entity->setSkin(new Skin("BossSkin", $skin[0], "", "geometry.boss", $skin[1]));
            #$entity->sendSkin();
            $entity->setHealth(2500);
            $entity->setMaxHealth(2500);
            $entity->setScale($this->getScale());
            $entity->spawnToAll();
            $entity->sendData($entity->getViewers());
        }
    }
    
    public function despawn(): void
    {
        $this->setStatus(false);
        foreach(Server::getInstance()->getLevels() as $level) {
            foreach ($level->getEntities() as $entity) {
                if ($entity instanceof EloniaBoss) {
                    $entity->flagForDespawn();
                }
            }
        }
    }

    public function buildSkin(): array{
        $path = "EloniaData/Boss/skin/";
        $nameSkin = $this->getNameSkin();
        $nameGeo = $this->getNameGeo();
        if(!file_exists($path .$nameSkin)) return [];
        if(!file_exists($path .$nameGeo)) return [];
        $image = imagecreatefrompng($path .$nameSkin);
        $l = (int)@getimagesize($path .$nameSkin)[1];
        if(!$l or !$image) return [];
        $bytes = "";
        for($y = 0; $y < $l; $y++){
            for($x = 0; $x < 64; $x++){
                $rgba = @imagecolorat($image, $x, $y);
                $a = ((~((int)($rgba >> 24))) << 1) & 0xff;
                $r = ($rgba >> 16) & 0xff;
                $g = ($rgba >> 8) & 0xff;
                $b = $rgba & 0xff;
                $bytes .= chr($r) . chr($g) . chr($b) . chr($a);
            }
        }
        @imagedestroy($image);
        return [$bytes, file_get_contents($path.$nameGeo)];
    }

    private function setStatus(bool $value): void
    {
        $this->config->set("statut", $value);
        $this->config->save();
    }

    public function isAlive(): bool
    {
        return (bool)$this->config->get("statut");
    }

}