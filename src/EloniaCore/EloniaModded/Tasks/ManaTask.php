<?php


namespace EloniaCore\EloniaModded\Tasks;


use EloniaCore\EloniaModded\Utils\ManaManager;
use pocketmine\item\Item;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class ManaTask extends Task
{

    private ManaManager $manager;

    public function __construct(ManaManager $manager)
    {
        $this->manager = $manager;
    }

    public function onRun(int $currentTick)
    {
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            $item = $player->getInventory()->getItemInHand();
            if ($item->getId() === Item::GOLD_SHOVEL) {
                $mana = $this->manager->getHammerUse($player);
                $player->sendTip("§d{$mana}§7/§d100 §dMana");
            }
        }
    }

}