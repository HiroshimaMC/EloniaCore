<?php

namespace EloniaCore\Party\event\executor\farmparty;

use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\FarmPartyManager;
use EloniaCore\utils\MessageReplacer;
use pocketmine\event\block\BlockBreakEvent;

class OnFarmPartyBreakBlock
{

    public static function execute(BlockBreakEvent $event)
    {
        /** @var FarmPartyManager $farmPartyManager */
        $farmPartyManager = Loader::getInstance()->getManagerLoader()->getManager(IContent::FARM_PARTY);
        $player = $event->getPlayer();
        $levelName = $player->getLevel()->getName();
        if($levelName === $farmPartyManager->getFarmPartyWorld()){
            $farmParty = $farmPartyManager->getFarmParty();
            if($farmParty->isStart()){
                $playerName = $player->getName();
                if($farmParty->playerBreakBlock($playerName, $event->getBlock())){
                    $player->sendMessage((new MessageReplacer())->replace($farmPartyManager->getResource()->get('sendScoreToPlayer'), ['score' => $farmParty->getPlayerScore($playerName)]));
                    return;
                }
            }
            $event->setCancelled();
        }
    }
}