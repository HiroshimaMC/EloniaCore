<?php


namespace EloniaCore\EloniaMob;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaMob\Entities\Damager\Blaze;
use EloniaCore\EloniaMob\Entities\Damager\Creeper;
use EloniaCore\EloniaMob\Entities\Damager\Enderman;
use EloniaCore\EloniaMob\Entities\Damager\Pigmen;
use EloniaCore\EloniaMob\Entities\Damager\Skeleton;
use EloniaCore\EloniaMob\Entities\Damager\Spider;
use EloniaCore\EloniaMob\Entities\Damager\Vindicator;
use EloniaCore\EloniaMob\Entities\Damager\Zombie;
use EloniaCore\EloniaMob\Entities\Passif\Cow;
use EloniaCore\EloniaMob\Entities\Passif\Pig;
use EloniaCore\EloniaMob\Entities\Passif\Sheep;
use pocketmine\entity\Entity;

class Mob
{
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaMob...........§e|");
        $this->initEntities();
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
        Entity::registerEntity(Cow::class, true, ["minecraft:cow", "cow"]);
        Entity::registerEntity(Pig::class, true, ["minecraft:pig", "pig"]);
        Entity::registerEntity(Sheep::class, true, ["minecraft:sheep", "sheep"]);

        Entity::registerEntity(Zombie::class, true, ["minecraft:zombie", "zombie"]);
        Entity::registerEntity(Creeper::class, true, ["minecraft:creeper", "creeper"]);
        Entity::registerEntity(Enderman::class, true, ["minecraft:enderman", "enderman"]);
        Entity::registerEntity(Pigmen::class, true, ["minecraft:pigmen", "pigmen"]);
        Entity::registerEntity(Skeleton::class, true, ["minecraft:skeleton", "skeleton"]);
        Entity::registerEntity(Spider::class, true, ["minecraft:spider", "spider"]);
        Entity::registerEntity(Blaze::class, true, ["minecraft:blaze", "blaze"]);
        Entity::registerEntity(Vindicator::class, true,["minecraft:vindicator", "vindicator"]);
    }
}