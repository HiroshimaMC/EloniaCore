<?php


namespace EloniaCore\events;


use EloniaCore\Main;
use pocketmine\block\Block;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\math\Vector3;
use pocketmine\Server;

class IslandPortal implements Listener
{
    private $c;

    public function __construct(Main $main)
    {
        $this->c = $main;
    }

    public function TpIsland(PlayerMoveEvent $ev)
    {
        if ($ev->getTo()->distance($ev->getFrom()) >= 0.1) {
            $player = $ev->getPlayer();
            $config = $this->c->config;
            $level = $config->get("monde");
            if ($player->getLevel()->getName() == $level) {
                $x = $player->getX();
                $y = $player->getY();
                $z = $player->getZ();
                $block = Server::getInstance()->getLevelByName($level)->getBlock(new Vector3($x, $y -1, $z));
                $dungeons = Server::getInstance()->getLevelByName($level)->getBlock(new Vector3($x, $y, $z));
                if ($block->getId() === 119) {
                    $cmd = $config->get("portal")["command"];
                    Server::getInstance()->dispatchCommand($player, $cmd);
                }
                if ($dungeons->getId() === 90){
                    Server::getInstance()->dispatchCommand($player, "warp Donjon");
                }
            }
        }
    }

}