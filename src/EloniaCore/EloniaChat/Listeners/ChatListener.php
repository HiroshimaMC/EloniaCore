<?php


namespace EloniaCore\EloniaChat\Listeners;


use EloniaCore\EloniaChat\EloniaChat;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCommandPreprocessEvent;

class ChatListener implements Listener
{

    /**
     * @var EloniaChat
     */
    private EloniaChat $chat;

    public function __construct(EloniaChat $chat)
    {
        $this->chat = $chat;
    }
    
    public function onChat(PlayerChatEvent $event): void
    {
        $msg = $event->getMessage();
        $rank = RanksManager::getRank($event->getPlayer());
        $group = EloniaCore::getInstance()->getGroups()->getPlayerGroup($event->getPlayer());
        $grade = $group->getName();
        $gradeColor = EloniaCore::getInstance()->getGroups()->getColorGroup($group);
        $name = $event->getPlayer()->getName();
        $event->setFormat("$rank §7|§f {$gradeColor}$grade §f{$name}§7:{$gradeColor} $msg");
    }

}