<?php

namespace EloniaCore\EloniaEssential\Tasks;

use EloniaCore\EloniaEssential\Entities\PirateEntity;
use pocketmine\entity\Human;
use pocketmine\entity\object\ExperienceOrb;
use pocketmine\entity\object\ItemEntity;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use pocketmine\entity\Monster;

use EloniaCore\EloniaBox\Listeners\BoxAnimation;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaModded\Entities\CauldronEntity;

class ClearLag extends Task
{
    private static ClearLag $instance;

    private array $message;
    /**
     * @var int[]
     */
    private array $time;
    /**
     * @var float|int
     */
    public $second;

    public function __construct(array $message)
    {
        $this->message = $message;
        $this->time = [60, 10, 3, 2, 1]; // peut être une config plus tard ?
        $this->second = 300; // 5min
        self::$instance = $this;
    }

    /**
     * @return ClearLag
     */
    public static function getInstance(): ClearLag
    {
        return self::$instance;
    }

    public function onRun(int $currentTick)
    {
        $this->second--;
        if ($this->second === 0) {
            $clear = 0;
            foreach (Server::getInstance()->getLevels() as $level) {
                foreach ($level->getEntities() as $entity) {
                    if (
                        ($entity instanceof ItemEntity or
                        $entity instanceof ExperienceOrb) and
                        !($entity instanceof Human) and
                        !($entity instanceof CauldronEntity) and
                        !($entity instanceof Monster) and
                        !($entity instanceof BoxAnimation) and
                        !($entity instanceof EasterEgg) and
                        !($entity instanceof PirateEntity))  {
						$entity->x = (int) $entity->x;
						$entity->y = (int) $entity->y;
						$entity->z = (int) $entity->z;
                        $entity->flagForDespawn();
                        $clear++;
                    }
                }
            }
            foreach (Server::getInstance()->getOnlinePlayers() as $player) {
                $player->sendMessage(str_replace("{clear}", $clear, $this->message[0]));
            }
            $this->second = 300;
        } elseif (in_array($this->second, $this->time)) {
            foreach (Server::getInstance()->getOnlinePlayers() as $player) {
                $player->sendMessage(str_replace("{time}", $this->second, $this->message[1]));
            }
        }
    }
}