<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Utils\ManaManager;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\scheduler\Task;

class ItemReloadMana extends Task
{
    /**
     * @var ManaManager
     */
    private ManaManager $manager;
    /**
     * @var Player
     */
    private Player $player;
    /**
     * @var Item
     */
    private Item $item;

    public function __construct(ManaManager $manager, Player $player, Item $item)
    {
        $this->manager = $manager;
        $this->player = $player;
        $this->item = $item;
    }

    public function onRun(int $currentTick)
    {
        if ($this->player->isOnline()){
            $itemName = $this->item->getName();
            $this->player->sendMessage("[§gE§f] L'item $itemName a terminé de se recharger ! récupérez le au chaudron.");
        }
       $this->manager->removeItemLoad($this->player, $this->item);
        EloniaCore::getInstance()->getScheduler()->cancelTask($this->getTaskId());
    }
}