<?php


namespace EloniaCore\EloniaEssential\Tasks;


use EloniaCore\EloniaBox\Listeners\BoxAnimation;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaModded\Entities\CauldronEntity;
use pocketmine\block\Lava;
use pocketmine\entity\Creature;
use pocketmine\entity\Human;
use pocketmine\entity\Monster;
use pocketmine\entity\object\ItemEntity;
use pocketmine\scheduler\Task;
use pocketmine\Server;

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
        if ($this->second === 0){
            $clear = 0;
            foreach (Server::getInstance()->getLevels() as $level){
                foreach ($level->getEntities() as $entity){
                    if (
                        $entity instanceof CauldronEntity
                        OR $entity instanceof Monster
                        OR $entity instanceof BoxAnimation
                        OR $entity instanceof EasterEgg
                    ){
                        continue;
                    }
                    if($entity instanceof ItemEntity){
                        $entity->close();
                        $clear++;
                    }else if($entity instanceof Creature && !$entity instanceof Human){
                         $entity->close();
                         $clear++;
                    }
                }
            }
            Server::getInstance()->broadcastMessage(str_replace("{clear}", $clear, $this->message[0]));
			$this->second = 300;
        }elseif (in_array($this->second, $this->time)){
            Server::getInstance()->broadcastMessage(str_replace("{time}", $this->second, $this->message[1]));
        }
    }

}