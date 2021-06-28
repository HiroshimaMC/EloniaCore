<?php


namespace EloniaCore\EloniaSkyBlock\Entities\elonien;


use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\Server;

class OfflineElonien extends BaseElonien
{
    public function getOnlineElonien(): ?Elonien
    {
        $player = Server::getInstance()->getPlayerExact($this->lowerCaseName);
        if ($player != null){
            return $this->manager->getElonien($player);
        }
        return null;
    }

}