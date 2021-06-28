<?php


namespace EloniaCore\EloniaSkyBlock\Commands;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;

abstract class SkyblockCommand
{
    public function getAliases(): array
    {
        return [];
    }

    public function isFounder(Elonien $elonien): bool {
        if($elonien->getRank() == RankIds::FOUNDER) {
            return true;
        }
        $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "MUST-FOUNDER"));
        return true;
    }

    public function isLeader(Elonien $elonien): bool {
        if($elonien->getRank() == RankIds::FOUNDER or $elonien->getRank() == RankIds::LEADER) {
            return true;
        }
        $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "MUST-LEADER"));
        return false;
    }

    public function isOfficer(Elonien $elonien): bool {
        if($elonien->getRank() != RankIds::MEMBER) {
            return true;
        }
        $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "MUST-OFFICIER"));
        return false;
    }

    public function checkClone(?Elonien $elonien, ?Elonien $elonien2): bool {
        if($elonien === $elonien2) {
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "YOURSELF"));
            return true;
        }
        return false;
    }

    public abstract function getName(): string;

    public abstract function onCommand(Elonien $elonien, array $args): void;
}