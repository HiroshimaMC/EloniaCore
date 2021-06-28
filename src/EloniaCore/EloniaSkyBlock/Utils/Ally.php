<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;

class Ally
{
    private ?Island $island;
    /**
     * @var float|string
     */
    private $creationTime;
    /**
     * @var Island|null
     */
    private ?Island $islandTarget;
    private array $perms;
    private $time;
    private int $timeSend;

    public static function send(Island $islandSender, Island $islandTarget, array $perms, int $time, int $timeSend): void
    {
        $islandTarget->sendInvitationAlly(new Ally($islandSender, $islandTarget, $perms, $time, $timeSend));
        $nameSender = $islandSender->getName();
        $nameTarget = $islandTarget->getName();
        $islandSender->sendMessage("§cIslandChat >> §fUne demande d'alliance a été faite à $nameTarget!");
        $islandTarget->sendMessage("§cIslandChat >> $nameSender nous a envoyé une demande d'alliance !");
    }

    public function __construct(Island $senderIsland, Island $senderTarget, array $perms, $time, int $timeSend)
    {
        $this->timeSend = $timeSend;
        $this->time = $time;
        $this->perms = $perms;
        $this->island = $senderIsland;
        $this->islandTarget = $senderTarget;
    }

    /**
     * @return mixed
     */
    public function getTime()
    {
        return $this->time;
    }

    /**
     * @return int
     */
    public function getTimeSend(): int
    {
        return $this->timeSend;
    }

    /**
     * @return array
     */
    public function getPerms(): array
    {
        return $this->perms;
    }

    public function getIsland(): Island
    {
        return $this->island;
    }

    public function getIslandTarget(): ?Island
    {
        return $this->islandTarget;
    }

    public function accept(): void
    {
        $this->islandTarget->removeInvitationAlly($this);
        $this->islandTarget->clearAlly();
        $this->island->setAlly(["id" => $this->islandTarget->getIdentifier(), "perm" => $this->perms, "time" => $this->time, "time-send" => $this->timeSend]);
        $this->island->clearAlly();
        $this->islandTarget->setAlly(["id" => $this->island->getIdentifier(), "perm" => $this->perms, "time" => $this->time, "time-send" => $this->timeSend]);
        $nameSender = $this->island->getName();
        $nameTarget = $this->islandTarget->getName();
        $this->island->sendMessage("§cIslandChat >> §f$nameTarget est maintenant un allié ! !");
        $this->islandTarget->sendMessage("§cIslandChat >> §f$nameSender est maintenant un allié !");
    }

    public function deny(): void
    {
        $this->islandTarget->removeInvitationAlly($this);
    }
    public function cancel(): void
    {
        $this->islandTarget->removeInvitationAlly($this);
    }
}