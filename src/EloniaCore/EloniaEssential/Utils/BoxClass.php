<?php


namespace EloniaCore\EloniaEssential\Utils;


use EloniaCore\EloniaCore;
use pocketmine\item\Item;
use pocketmine\level\particle\FloatingTextParticle;
use pocketmine\math\Vector3;
use pocketmine\Player;

class BoxClass
{
    private string $name;
    private Vector3 $pos;
    private FloatingTextParticle $floatingText;
    private array $content;

    public function __construct(string $name, Vector3 $pos, FloatingTextParticle $floatingText, array $content)
    {
        $this->name = $name;
        $this->pos = $pos;
        $this->floatingText = $floatingText;
        $this->content = $content;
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
    public function getPos(): Vector3
    {
        return $this->pos;
    }

    /**
     * @return FloatingTextParticle
     */
    public function getFloatingText(): FloatingTextParticle
    {
        return $this->floatingText;
    }

    /**
     * @return array
     */
    public function getContent(): array
    {
        return $this->content;
    }

    public function openBox(Player $player): void
    {
        EloniaCore::getInstance()->getScheduler()->scheduleRepeatingTask(new BoxTask($this, $player, $this->getContent()),20);
    }
}