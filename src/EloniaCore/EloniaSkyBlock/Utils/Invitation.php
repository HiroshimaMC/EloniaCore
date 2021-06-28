<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;

class Invitation
{
    /**
     * @var Elonien
     */
    private Elonien $sender;
    /**
     * @var Elonien
     */
    private Elonien $target;
    private ?Island $island;
    /**
     * @var float|string
     */
    private $creationTime;

    public static function send(Elonien $sender, Elonien $target): void
    {
        $target->sendInvitation(new Invitation($sender, $target));
        $target->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($sender, "YOU_WERE_INVITED_TO_AN_ISLAND", [
            "name" => $sender->getName()
        ]));
        $sender->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($target,"SUCCESSFULLY_INVITED", [
            "name" => $target->getName()
        ]));
    }

    public function __construct(Elonien $sender, Elonien $target)
    {
        $this->sender = $sender;
        $this->target = $target;
        $this->island = $sender->getIsland();
        $this->creationTime = time();
    }

    public function getSender(): Elonien
    {
        return $this->sender;
    }

    public function getTarget(): Elonien
    {
        return $this->target;
    }

    public function getIsland(): Island
    {
        return $this->island;
    }

    public function getCreationTime(): float
    {
        return $this->creationTime;
    }

    public function accept(): void
    {
        $name = $this->target->getName();
        $this->island->sendMessage("§cIslandChat >>§f Le joueur $name à rejoint l'île !");
        $this->target->removeInvitation($this);
        $this->target->setIsland($this->island);
        $this->target->setRank(RankIds::MEMBER);
        $this->target->clearInvitations();
        $this->target->setLastIslandCreationTime(time());
        $this->target->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($this->target, "JOIN-ISLAND", ["island" => $this->island->getName()]));
    }

    public function deny(): void
    {
        $this->target->removeInvitation($this);
        $this->target->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($this->target,"INVITATION_DENIED"));
    }

    public function cancel(): void
    {
        $this->sender->removeInvitation($this);

        $this->sender->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($this->sender, "HAS-DENIED-INV", ["name" => $this->target->getName()]));
        $this->target->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($this->sender, "DENIED-INV", ["name" => $this->sender->getName()]));
    }
}