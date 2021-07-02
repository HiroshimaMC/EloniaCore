<?php


namespace EloniaCore\EloniaSkyBlock\Entities\elonien;


use EloniaCore\EloniaSkyBlock\Providers\JsonProvider;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;

abstract class BaseElonien
{
    /**
     * @var ElonienManager
     */
    protected ElonienManager $manager;

    protected string $lowerCaseName;

    protected JsonProvider $provider;

    protected ?string $islandID = null;

    protected bool $inChat = false;

    protected $rank = false;
    protected ?int $lastIslandCreationTime;

    public function __construct(ElonienManager $manager, string $name)
    {
        $this->manager = $manager;
        $this->lowerCaseName = strtolower($name);
        $this->provider = Skyblock::getSkyblock()->getProvider();
        $this->provider->loadElonien($this);
    }

    /**
     * @return string
     */
    public function getLowerCaseName(): string
    {
        return $this->lowerCaseName;
    }

    public function getIslandId(): ?string
    {
        return $this->islandID;
    }

    /**
     * @return bool
     */
    public function isInChat(): bool
    {
        return $this->inChat;
    }

    public function getRank(): int
    {
        return $this->rank;
    }

    public function setIslandID(?string $id): void
    {
        $this->islandID = $id;
    }

    public function setRank(int $rank = RankIds::MEMBER): void
    {
        $this->rank = $rank;
    }

    /**
     * @param bool $inChat
     */
    public function setInChat(bool $inChat): void
    {
        $this->inChat = $inChat;
    }

    public function hasLastIslandCreationTime(): bool {
        return $this->lastIslandCreationTime != null;
    }

    public function getLastIslandCreationTime(): ?int {
        return $this->lastIslandCreationTime;
    }

    public function setLastIslandCreationTime(?int $lastIslandCreationTime): void {
        $this->lastIslandCreationTime = $lastIslandCreationTime;
    }

    public function save(): void
    {
        $this->provider->saveElonien($this);
    }
}