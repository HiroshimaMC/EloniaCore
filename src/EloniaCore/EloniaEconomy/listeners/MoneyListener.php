<?php


namespace EloniaCore\EloniaEconomy\listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\utils\Config;

class MoneyListener implements Listener
{

    /**
     * @var Economy
     */
    private Economy $economy;

    public function __construct(Economy $economy)
    {
        $this->economy = $economy;
    }

    public function CreateData(PlayerJoinEvent $ev)
    {
        $player = $ev->getPlayer();
        if (!$player->hasPlayedBefore()) {
            $data = new Config(EloniaCore::getInstance()->getDataFolder()."Economy/data/money.json", Config::JSON);
            $data2 = new Config(EloniaCore::getInstance()->getDataFolder()."Economy/data/credit.json", Config::JSON);
            $data->set($player->getName(), 5000);
            $data->save();
            $data2->set($player->getName(), 0);
            $data2->save();
        }
    }
}