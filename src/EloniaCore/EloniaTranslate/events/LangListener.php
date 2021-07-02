<?php


namespace EloniaCore\EloniaTranslate\events;


use EloniaCore\EloniaTranslate\Translate;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;

class LangListener implements Listener
{
    /**
     * @var Translate
     */
    private Translate $translate;

    public function __construct(Translate $translate)
    {
        $this->translate = $translate;
    }

    public function FirstJoin(PlayerJoinEvent $event)
    {
        $player = $event->getPlayer();
        if (!$player->hasPlayedBefore()){
            $this->translate->LanguageForm($player);
        }
    }

}