<?php


namespace EloniaCore\EloniaEvents\Task;


use EloniaCore\EloniaEvents\Events;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class ChatGame extends Task
{
    private int $game;
    private Events $manager;

    public function __construct(Events $events)
    {
        $this->game = 0;
        $this->manager = $events;
    }

    public function onRun(int $currentTick)
    {
        switch ($this->game){
            case 0:
                $this->manager->chat = 0;
                $this->manager->answer = $this->manager->word[array_rand($this->manager->word)];
                $answer = $this->manager->answer;
                $randomString = str_shuffle($answer);
                foreach (Server::getInstance()->getOnlinePlayers() as $player){
                    $player->sendMessage("§cEvents >> §fRemettez ce mot dans le bon ordre: $randomString");
                }
                break;
            case 1:
                $this->manager->chat = 1;
                $this->manager->answer = $this->manager->phrase[array_rand($this->manager->phrase)];
                $answer = $this->manager->answer;
                foreach (Server::getInstance()->getOnlinePlayers() as $player){
                    $player->sendMessage("§cEvents >> §fRecopiez le plus vite possible cette phrase: $answer");
                }
                break;
            case 2:
                $this->game = 0;
                $this->manager->chat = 2;
                $x = mt_rand(1, 9);
                $y = mt_rand(1, 9);
                $a = mt_rand(1, 99);
                $this->manager->answer = $x*$y+$a;
                foreach (Server::getInstance()->getOnlinePlayers() as $player){
                    $player->sendMessage("§cEvents >> §fCalculer le plus vite possible: {$x}x{$y}+$a !");
                }
        }
        $this->game++;
    }
}