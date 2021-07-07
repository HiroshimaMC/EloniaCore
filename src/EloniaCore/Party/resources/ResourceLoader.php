<?php

namespace EloniaCore\Party\resources;

use EloniaCore\EloniaCore;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use pocketmine\utils\Config;

class ResourceLoader implements IContent
{

    /**
     * @var Config[]
     */
    private $resources = [];

    public function __construct()
    {
        $this->load();
    }

    private function load(): void
    {
        $resources = $this->getResourcesToLoad();
        $folder = EloniaCore::getInstance()->getDataFolder();
        foreach ($resources as $resource){
			EloniaCore::getInstance()->saveResource('Party/' . $resource.'.yml', Loader::DEVELOPMENT_MODE);
            $this->resources[$resource] = new Config($folder . 'Party/' . $resource.'.yml', Config::YAML);
        }
    }

    /**
     * @param string $managerName
     * @return Config
     */
    public function getResource(string $managerName): ?Config
    {
        return $this->resources[$managerName] ?? null;
    }

    /**
     * @return array
     */
    private function getResourcesToLoad(): array
    {
        return [
            self::DROPPARTY,
            self::CORE201,
            self::VOTEPARTY,
            self::FARM_PARTY
        ];
    }


}