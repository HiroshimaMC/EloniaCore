<?php

namespace HiroTeam\ElevatorBlock;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJumpEvent;
use pocketmine\event\player\PlayerToggleSneakEvent;
use pocketmine\math\Vector3;

class ElevatorListener implements Listener
{
    /**
     * @var ElevatorBlockMain
     */
    private $main;

    public function __construct(ElevatorBlockMain $main)
    {
        $this->main = $main;
    }

    public function onJump(PlayerJumpEvent $event){
        $player = $event->getPlayer();
        $x = $player->getFloorX();
        $y = $player->getFloorY()-1;
        $z = $player->getFloorZ();
        $atDownBlock = $player->getLevel()->getBlockAt($x, $y, $z)->getPickedItem();
        $elevatorBlock = $this->main->getConfig()->get('block');
        if($atDownBlock->getId().':'.$atDownBlock->getDamage() === $elevatorBlock){
            for ($i = $y+1; $i <= 256; $i++){
                $atUpBlock = $player->getLevel()->getBlockAt($x, $i, $z)->getPickedItem();
                if($atUpBlock->getId().':'.$atUpBlock->getDamage() === $elevatorBlock){
                    $player->teleport(new Vector3($x+0.5, $i+1, $z+0.5));
                    return;
                }
            }
            $player->sendPopup($this->main->getConfig()->get('notBlockUp'));
        }
    }

    public function onSneak(PlayerToggleSneakEvent $event){
        $player = $event->getPlayer();
        $x = $player->getFloorX();
        $y = $player->getFloorY()-1;
        $z = $player->getFloorZ();
        $atPlayerDownBlock = $player->getLevel()->getBlockAt($x, $y, $z)->getPickedItem();
        $elevatorBlock = $this->main->getConfig()->get('block');
        if($atPlayerDownBlock->getId().':'.$atPlayerDownBlock->getDamage() === $elevatorBlock){
            for ($i = $y-1; $i >= 0; $i--){
                $atDownBlock = $player->getLevel()->getBlockAt($x, $i, $z)->getPickedItem();
                if($atDownBlock->getId().':'.$atDownBlock->getDamage() === $elevatorBlock){
                    $player->teleport(new Vector3($x+0.5, $i+1, $z+0.5));
                    return;
                }
            }
            $player->sendPopup($this->main->getConfig()->get('notBlockDown'));
        }
    }
}