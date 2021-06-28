<?php


namespace EloniaCore\EloniaQuest\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Entities\other\NPC;
use EloniaCore\EloniaQuest\Quest;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\NpcRequestPacket;
use pocketmine\Server;

class NPCListener implements Listener
{
    /**
     * @var Quest
     */
    private Quest $quest;
    private array $NPC;

    public function __construct(Quest $quest)
    {
        $this->quest = $quest;
    }

    public function DataPacketReceive(DataPacketReceiveEvent $event)
    {
        if ($event->getPacket() instanceof NpcRequestPacket) {
            $packet = $event->getPacket();
            if (($entity = Server::getInstance()->findEntity($packet->entityRuntimeId)) === null) {
                return;
            };
            if (!$entity instanceof NPC) {
                return;
            }
            switch ($packet->requestType) {
                case NpcRequestPacket::REQUEST_EXECUTE_ACTION:
                    //Wait for the reception of "REQUEST_EXECUTE_CLOSING_COMMANDS".
                    $this->NPC[$event->getPlayer()->getName()] = $packet->actionType;
                    break;
                case NpcRequestPacket::REQUEST_EXECUTE_CLOSING_COMMANDS:
                    $player = $event->getPlayer();
                    $response = $this->npc[$player->getName()] ?? null;
                    unset($this->NPC[$player->getName()]);
                    $entity->handleResponse($player, $response);
                    break;
            }
        }
    }

    public function onJoin(PlayerJoinEvent $ev): void
    {
        if (!$ev->getPlayer()->hasPlayedBefore()){
            $this->quest->getProvider()->getUserQuest($ev->getPlayer());
        }
    }

}