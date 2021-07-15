<?php


namespace EloniaCore\EloniaBoard\listener;


use EloniaCore\EloniaBoard\Scoreboard;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;

class BoardListener implements Listener
{
    /**
     * @var Scoreboard
     */
    private Scoreboard $board;

    public function __construct(Scoreboard $board)
    {
        $this->board = $board;
    }

    public function onQuit(PlayerQuitEvent $event): void {
        if(isset(Scoreboard::$scoreboards[($player = $event->getPlayer()->getName())])) unset(Scoreboard::$scoreboards[$player]);
    }

    public function onJoin(PlayerJoinEvent $event): void {
        Scoreboard::$scoreboards[$event->getPlayer()->getName()] = $event->getPlayer()->getName();
        Scoreboard::updateScoreboard($event->getPlayer()->getName());
    }



}