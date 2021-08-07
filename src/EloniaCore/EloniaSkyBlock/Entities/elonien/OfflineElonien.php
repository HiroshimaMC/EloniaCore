<?php


namespace EloniaCore\EloniaSkyBlock\Entities\elonien;


use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\Server;

class OfflineElonien extends BaseElonien
{
    public function &getOnlineElonien(): ?Elonien
    {
        $player = Server::getInstance()->getPlayer($this->lowerCaseName);
        if ($player != null){
            return $this->manager->getElonien($player);
        }
        $null = null;
        return $null;
    }

}