<?php


namespace EloniaCore\EloniaBox\Utils;


use EloniaCore\EloniaBox\Box;
use EloniaCore\EloniaBox\Entities\BoxEntity;
use EloniaCore\EloniaBox\Listeners\BoxAnimation;
use pocketmine\entity\Entity;
use pocketmine\level\particle\FloatingTextParticle;
use pocketmine\math\Vector3;
use pocketmine\Player;
use pocketmine\Server;

class BoxClass
{

    private string $name;
    private array $content = [];
    private string $pos;
    private Vector3 $vector;

    public function __construct(string $name, array $content, Vector3 $pos)
    {
        $this->vector = $pos;
        $this->name = $name;
        foreach ($content as $item){
            $this->content[] = new Reward($item);
        }
        $this->pos = $pos->__toString();
        $entity = new BoxEntity(Server::getInstance()->getLevelByName("Lobby"), Box::createBaseNBT($pos), $name, $this);
        $entity->spawnToAll();
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return Vector3
     */
    public function getVector(): Vector3
    {
        return $this->vector;
    }

    /**
     * @return string
     */
    public function getPos(): string
    {
        return $this->pos;
    }

    /**
     * @return array
     */
    public function getContent(): array
    {
        return $this->content;
    }

    public function getRandomItem(): Reward
    {
        while (true){
            foreach ($this->content as $item){
                if ($this->chance($item->getChance())){
                    return $item;
                }
            }
        }
    }

    private function chance(int $chance): bool
    {
        //thanks internet
        if($chance <= 0){
            return true;
        }
        $count = strlen(substr(strrchr(strval($chance), "."), 1));
        $multiply = intval("1" . str_repeat("0", $count));

        return mt_rand(1, (100 * $multiply)) <= ($chance * $multiply);
    }

    public function lauch(Player $player): void
    {
        $entity = new BoxAnimation($this, $player);
        $entity->spawnTo($player);
    }

}