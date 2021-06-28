<?php


namespace EloniaCore\EloniaChat;


use EloniaCore\EloniaChat\Listeners\ChatListener;
use EloniaCore\EloniaCore;
use pocketmine\Server;

class EloniaChat
{

    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaChat..........§e|");
        Server::getInstance()->getPluginManager()->registerEvents(new ChatListener($this), $this->core);
    }

}