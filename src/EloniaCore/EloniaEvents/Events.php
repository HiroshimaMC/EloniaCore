<?php


namespace EloniaCore\EloniaEvents;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEvents\Listeners\ListenerChat;
use EloniaCore\EloniaEvents\Task\ChatGame;

class Events
{
    private EloniaCore $core;
    /** @var null | int */
    public $chat = null;
    public array $word = [];
    public array $phrase = [];
    public $answer;

    public function __construct(EloniaCore $core)
    {
        $this->initData();
        $this->core = $core;
        $core->getScheduler()->scheduleRepeatingTask(new ChatGame($this), 20*60*30);
        $core->getServer()->getPluginManager()->registerEvents(new ListenerChat(), $core);
    }

    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    private function initData(): void
    {
        $path = "EloniaData/Essential/events/";
        @mkdir($path);
        $this->word = json_decode(file_get_contents($path."chatGame.json"), true)["mots"];
        $this->phrase = json_decode(file_get_contents($path."chatGame.json"), true)["phrases"];
    }
}