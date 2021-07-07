<?php

namespace EloniaCore\Party\database;

use EloniaCore\EloniaCore;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use pocketmine\utils\Config;
use SQLite3;

class DatabaseLoader implements IContent
{


    /**
     * @var SQLite3[]
     */
    private $databases = [];

    /**
     * @var Config[]
     */
    private $smallDatabases = [];

    public function __construct()
    {
        $this->load();
    }

    private function load(): void
    {
        $databases = $this->getDatabases();
        $smallDatabases = $this->getSmallDatabases();
        $folder = EloniaCore::getInstance()->getDataFolder();
        $dir = $folder . 'databases/';
        if (!@is_dir($dir))
            mkdir($dir);
        foreach ($databases as $database) {
            $this->databases[$database] = new SQLite3($folder . 'databases/' . $database . '.db');
        }
        foreach ($smallDatabases as $database) {
            $this->smallDatabases[$database] = new Config($folder . 'databases/' . $database . '.yml', Config::YAML);
        }
    }


    /**
     * @param string $managerName
     * @return SQLite3 | null
     */
    public function getDatabase(string $managerName): ?SQLite3
    {
        return $this->databases[$managerName] ?? null;
    }

    /**
     * @return array
     */
    private function getDatabases(): array
    {
        return [
            self::MAIN_DB
        ];
    }

    /**
     * @return array
     */
    private function getSmallDatabases(): array
    {
        return [
            self::DROPPARTY
        ];
    }

    /**
     * @param string $managerName
     * @return Config|null
     */
    public function getSmallDatabase(string $managerName): ?Config
    {
        return $this->smallDatabases[$managerName] ?? null;
    }
}