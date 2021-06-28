<?php


namespace EloniaCore\EloniaMine;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaMine\Entities\CoalMob;
use EloniaCore\EloniaMine\Entities\DiamantMob;
use EloniaCore\EloniaMine\Entities\LapisMob;
use EloniaCore\EloniaMine\Entities\MercureMob;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\Server;

class Mine
{

    private static $instance = null;
    private EloniaCore $core;
    private array $coords;

    public function __construct(EloniaCore $core)
    {
        self::$instance = $this;
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaMine..........§e|");
        $this->initEntities();
        $this->initData();
        for ($number = 0; $number < 30; $number++){
            $this->spawn("coal");
            $this->spawn("lapis");
            $this->spawn("diamant");
            $this->spawn("mercure");
        }
    }
    public static function getInstance(): self
    {
        return self::$instance;
    }

    /**
     * @return EloniaCore
     */
    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    private function initEntities(): void
    {
        Entity::registerEntity(CoalMob::class, true, ["coal"]);
        Entity::registerEntity(LapisMob::class, true, ["lapis"]);
        Entity::registerEntity(DiamantMob::class, true, ["diamant"]);
        Entity::registerEntity(MercureMob::class, true, ["mercure"]);
    }

    public function spawn(string $type): void
    {
        $array =  $this->getCoords()[$type];
        $coord = array_rand($this->getCoords()[$type]);
        $xyz = explode(":", $array[$coord]);
        $coords = new Vector3((int)$xyz[0], (int)$xyz[1], (int)$xyz[2]);
        $level = Server::getInstance()->getLevelByName("Mine");
        $entity = Entity::createEntity($type, $level, Entity::createBaseNBT($coords));
        $entity->spawnToAll();
    }

    private function initData(): void
    {
        @mkdir("EloniaData/Mine");
        $path = "EloniaData/Mine/";
        $this->coords = [];
        $this->coords["coal"] = json_decode(file_get_contents($path."coal.json"), true)["coords"];
        $this->coords["lapis"] = json_decode(file_get_contents($path."lapis.json"), true)["coords"];
        $this->coords["diamant"] = json_decode(file_get_contents($path."diamant.json"), true)["coords"];
        $this->coords["mercure"] = json_decode(file_get_contents($path."mercure.json"), true)["coords"];
    }

    public function getCoords(): array
    {
        return $this->coords;
    }
}