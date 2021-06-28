<?php


namespace EloniaCore\EloniaEssential\Tasks;


use pocketmine\scheduler\Task;
use pocketmine\Server;

class BroadcastMessage extends Task
{
    private array $message;
    private int $number;
    private int $default;

    public function __construct(array $message)
    {
        $this->message = $message;
        $this->number = count($message)-1;
        $this->default = 0;
    }

    public function onRun(int $currentTick)
    {
        back:
        if ($this->default < $this->number){
            Server::getInstance()->broadcastMessage($this->message[$this->default]);
            $this->default++;
        }else{
            $this->default = 0;
            goto back;
        }
    }
}