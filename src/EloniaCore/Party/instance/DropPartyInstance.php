<?php

namespace EloniaCore\Party\instance;

use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\DropPartyManager;
use EloniaCore\Party\task\TaskToDo;
use EloniaCore\utils\MessageReplacer;
use EloniaCore\utils\TimeUtils;
use MihaiChirculete\WorldGuard\Region;
use MihaiChirculete\WorldGuard\WorldGuard;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\math\Vector3;
use pocketmine\Server;
use pocketmine\utils\Config;

class DropPartyInstance implements TaskToDo
{

    /**
     * @var Loader
     */
    private $loader;

    /**
     * @var int
     */
    private $hourToDrop;

    /**
     * @var array
     */
    private $itemsList;

    /**
     * @var Config
     */
    private $database;

    /**
     * @var Config
     */
    private $resource;

    /**
     * @var int
     */
    private $timer;

    /**
     * @var MessageReplacer
     */
    private $replacer;

    private const LAST_TIME = 'lasttime';

    /**
     * DropPartyInstance constructor.
     * @param Loader $loader
     */
    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->resource = $loader->getResourceManager()->getResource(IContent::DROPPARTY);
        $this->hourToDrop = $this->resource->get('hourToDrop');
        $this->itemsList = $this->resource->get('items');
        $this->resetTimer();
        $this->replacer = new MessageReplacer();
        $this->database = $loader->getDbManager()->getSmallDatabase(IContent::DROPPARTY);
    }

    public function taskToDo(): void
    {
        $lastTime = $this->database->get(self::LAST_TIME) ?? -1;
        $hourDay = explode(":", date("H:d", time()));
        if (intval($hourDay[0]) === $this->hourToDrop && $hourDay[1] !== $lastTime) {
            $this->spawnItems();
            Server::getInstance()->broadcastMessage(
                $this->replacer->replace($this->resource->get('broadcastDropParty'),
                    [
                        'prefix' => Core201::$prefix
                    ]));
            $this->database->set(self::LAST_TIME, $hourDay[1]);
            $this->database->save();
        } else {
            $this->timer--;
            if ($this->timer <= 0) {
                $time = $this->getRemainingTime();
                Server::getInstance()->broadcastMessage(
                    $this->replacer->replace($this->resource->get('broadcastTimer'),
                        [
                            'prefix' => Core201::$prefix,
                            'hour' => $time[0],
                            'minute' => $time[1]
                        ])
                );
                $this->resetTimer();
            }
        }
    }

    private function spawnItems(): void
    {
        $areas = is_array($this->database->get(DropPartyManager::AREAS)) ? $this->database->get(DropPartyManager::AREAS): [];
        /** @var WorldGuard $worldguard */
        $worldguard = Server::getInstance()->getPluginManager()->getPlugin('WorldGuard');
        $allXZLevel = [];
        foreach ($areas as $area) {
            /** @var Region $region */
            if (($region = $worldguard->getRegions()[$area] ?? '') !== '') {
                $xyz1 = $region->getPos1();
                $xyz2 = $region->getPos2();
                $level = $region->getLevel();
                if ($level) {
                    array_push($allXZLevel,
                        [
                            'minX' => min($xyz1[0], $xyz2[0]),
                            'maxX' => max($xyz1[0], $xyz2[0]),
                            'minZ' => min($xyz1[2], $xyz2[2]),
                            'maxZ' => max($xyz1[2], $xyz2[2]),
                            'level' => $level
                        ]);
                }
            }
        }
        if (empty($allXZLevel)) {
            return;
        }
        foreach ($this->itemsList as $item) {
            $oneChanceOn = $item['oneChanceOn'];
            if (mt_rand(1, $oneChanceOn) === 1) {
                $idMetaAmount = explode(':', $item['item']);
                $area = $allXZLevel[mt_rand(0, count($allXZLevel) - 1)];
                $x = mt_rand($area['minX'], $area['maxX']);
                $z = mt_rand($area['minZ'], $area['maxZ']);
                /** @var Level $level */
                $level = $area['level'];
                $itemEntity = $level->dropItem($level->getSafeSpawn(
                    new Vector3(
                        $x, $level->getWorldHeight(), $z
                    )
                ), Item::get($idMetaAmount[0], $idMetaAmount[1], $idMetaAmount[2]));
                $itemEntity->namedtag->setInt('DropPartyItem', 1);
            }
        }
    }


    private function resetTimer(): void
    {
        $this->timer = $this->resource->get('TimerToBroadcast');
    }

    /**
     * @return array
     */
    public function getRemainingTime(): array
    {
        return TimeUtils::getTimeBefore($this->resource->get('hourToDrop'));
    }
}