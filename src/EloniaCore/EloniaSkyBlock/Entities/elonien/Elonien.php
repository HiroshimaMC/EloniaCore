<?php


namespace EloniaCore\EloniaSkyBlock\Entities\elonien;


use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\Invitation;
use pocketmine\Player;

class Elonien extends BaseElonien
{
    /**
     * @var Player
     */
    private Player $player;

    private string $name;

    private ?Island $island = null;

    private array $invitations = [];

    public function __construct(ElonienManager $manager, Player $player)
    {
        $this->player = $player;
        $this->name = $player->getName();
        parent::__construct($manager, $this->name);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return Player
     */
    public function getPlayer(): Player
    {
        return $this->player;
    }

    public function getIsland(): ?Island
    {
        return $this->island;
    }

    public function getIslandByLevel(): ?Island
    {
        return Skyblock::getSkyblock()->getIslandManager()->getIsland($this->player->getLevel()->getName());
    }

    public function hasIsland(): bool
    {
        return $this->island != null;
    }

    public function getOfflineElonien(): OfflineElonien
    {
        return new OfflineElonien($this->manager, $this->lowerCaseName);
    }

    public function getInvitations(): array
    {
        return $this->invitations;
    }

    public function hasInvitations(): bool
    {
        return !empty($this->invitations);
    }

    public function getInvitationFrom(string $senderName): ?Invitation
    {
        return $this->invitations[strtolower($senderName)] ?? null;
    }

    public function hasInvitationFrom(string $senderName): bool {
        return isset($this->invitations[strtolower($senderName)]);
    }

    public function getLastInvitation(): ?Invitation
    {
        $result = null;
        foreach($this->invitations as $invitation) {
            if($result == null or $invitation->getCreationTime() > $result->getCreationTime()) {
                $result = $invitation;
            }
        }
        return $result;
    }

    public function sendInvitation(Invitation $invitation): void
    {
        $this->invitations[$invitation->getSender()->getLowerCaseName()] = $invitation;
    }

    public function removeInvitation(Invitation $invitation): void
    {
        $key = array_search($invitation, $this->invitations, true);
        if($key != false) {
            unset($this->invitations[$key]);
        }
    }

    public function clearInvitations(): void
    {
        foreach($this->invitations as $invitation) {
            $invitation->cancel();
        }
    }

    public function setIslandId(?string $id): void
    {
        parent::setIslandId($id);
        if($id != null) {
            $this->provider->loadIsland($id);
            $this->island = Skyblock::getSkyblock()->getIslandManager()->getIsland($id);
        }
    }

    public function setIsland(?Island $island): void
    {
        $lastIsland = $this->island;
        $this->island = $island;
        $this->islandID = ($island != null) ? $island->getIdentifier() : null;
        if($island != null) {
            $island->addMember($this->getOfflineElonien());
        }
        if($lastIsland != null) {
            $lastIsland->updateMembers();
        }
        $this->save();
    }

    public function sendMessage(string $msg): void
    {
        $this->player->sendMessage($msg);
    }

}