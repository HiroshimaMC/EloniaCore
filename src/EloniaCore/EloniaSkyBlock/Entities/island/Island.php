<?php


namespace EloniaCore\EloniaSkyBlock\Entities\island;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\elonien\OfflineElonien;
use EloniaCore\EloniaSkyBlock\Generator\GeneratorManager;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\Ally;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use pocketmine\level\Level;
use pocketmine\level\Position;
use pocketmine\math\Vector3;

class Island
{
    /**
     * @var IslandManager
     */
    private IslandManager $manager;
    private string $identifier;
    private bool $locked;
    private string $type;
    private int $blocksBuilt;
    /**
     * @var Level
     */
    private Level $level;
    private array $members = [];
    private bool $closed = false;
    private string $name;
    private string $desc;
    private int $membersLimit;
    private int $warpsLimit;
    private int $hoppersLimit;
    private int $chestLimit;
    private int $spawnersLimit;
    private int $minionsLimit;
    private int $bank;
    private string $rank;
    private bool $traitement;
    private bool $nether;
    private bool $mine;
    private bool $end;
    private array $officierPerm;
    private array $memberPerm;
    private array $leaderPerm;
    private int $reset;
    private array $ally;
    private array $allyinvitation = [];
    private array $warps;
    private int $oreUpgrade;
    private int $IslandChallenge;
    private int $IslandChallengeProgression;
    private int $NetherChallenge;
    private int $NetherChallengeProgression;
    private string $MineChallenge;
    private int $MineChallengeProgression;
    private Level $netherLevel;
    private int $spawner;
    private int $chest;
    private int $hopper;

    public function __construct(IslandManager $manager, string $identifier, array $members, bool $locked, string $type, Level $level, int $blocksBuilt, string $name, string $desc, int $membersLimit, int $warpsLimit, int $hoppersLimit, int $spawnersLimit,  int $chestsLimit, int $minionsLimit, int $IslandChallenge, int $IslandChallengeProgression, int $bank, string $rank, bool $traitement, bool $nether, bool $mine, bool $end, array $OfficierPerm, array $LeaderPerm, array $MemberPerm, int $reset, array $ally, array $warps, int $NetherChallenge, string $MineChallenge, int $NetherChallengeProgression, int  $MineChallengeProgression, int $oreUpgrade, Level $netherLevel, int $chest, int $hopper, int $spawner) {
        $this->manager = $manager;
        $this->identifier = $identifier;
        $this->locked = $locked;
        $this->type = $type;
        $this->level = $level;
        $this->blocksBuilt = $blocksBuilt;
        $this->name = $name;
        $this->desc = $desc;
        $this->membersLimit = $membersLimit;
        $this->warpsLimit = $warpsLimit;
        $this->hoppersLimit = $hoppersLimit;
        $this->chestLimit = $chestsLimit;
        $this->spawnersLimit = $spawnersLimit;
        $this->minionsLimit = $minionsLimit;

        $this->hopper = $hopper;
        $this->chest = $chest;
        $this->spawner = $spawner;

        $this->bank = $bank;
        $this->rank = $rank;
        $this->traitement = $traitement;
        $this->nether = $nether;
        $this->mine = $mine;
        $this->end = $end;
        $this->officierPerm = $OfficierPerm;
        $this->leaderPerm = $LeaderPerm;
        $this->memberPerm = $MemberPerm;
        $this->reset = $reset;
        $this->ally = $ally;
        $this->warps = $warps;
        $this->oreUpgrade = $oreUpgrade;
        $this->netherLevel = $netherLevel;

        // Challenge
        $this->IslandChallenge = $IslandChallenge;
        $this->IslandChallengeProgression = $IslandChallengeProgression;
        $this->NetherChallenge = $NetherChallenge;
        $this->NetherChallengeProgression = $NetherChallengeProgression;
        $this->MineChallenge = $MineChallenge;
        $this->MineChallengeProgression = $MineChallengeProgression;

        foreach($members as $member) {
            $this->addMember($member);
        }
    }

    public function getIdentifier(): string {
        return $this->identifier;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDesc(): string
    {
        return $this->desc;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setDesc(string $desc): void
    {
        $this->desc = $desc;
    }

    public function getMembers(): array {
        return $this->members;
    }

    public function getPlayersOnline(): array {
        return $this->level->getPlayers();
    }

    public function getElonienOnline(): array {
        $eloniens = [];
        foreach($this->members as $member) {
            $elonien = $member->getOnlineElonien();
            if($elonien != null) {
                $eloniens[] = $elonien;
            }
        }
        return $eloniens;
    }

    public function getChattingPlayers(): array
    {
        $players = [];
        foreach($this->getElonienOnline() as $elonien) {
            if($elonien->isInChat()) {
                $players[] = $elonien->getPlayer();
            }
        }
        return $players;
    }

    public function isLocked(): bool
    {
        return $this->locked;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getLevel(): Level
    {
        return $this->level;
    }

    public function getSpawnLocation(): Position
    {
        return $this->level->getSpawnLocation();
    }

    public function getBlocksBuilt(): int
    {
        return $this->blocksBuilt;
    }

    public function isClosed(): bool
    {
        return $this->closed;
    }

    public function canInteract(Elonien $elonien): bool
    {
        $pos = $elonien->getPlayer();
        if ($elonien->getIsland() === $this){
            if ((min(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) <= $pos->getX()) && (max(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) >= $pos->getX()) && (min(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) <= $pos->getZ()) && (max(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) >= $pos->getZ())){
                return PermManager::hasPerm($elonien->getPlayer(), "interact");
            }else{
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "AREA"));
                return false;
            }
        }else {
            if ($elonien->hasIsland() === true) {
                $ally = $elonien->getIsland()->getAlly();
                if ($ally !== []) {
                    if ($ally["id"] == $this->getIdentifier()) {
                        $perms = $ally["perm"];
                        if ((min(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) <= $pos->getX()) && (max(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) >= $pos->getX()) && (min(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) <= $pos->getZ()) && (max(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) >= $pos->getZ())) {
                            return $perms["interact"];
                        } else {
                            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "AREA"));
                            return false;
                        }
                    }
                }
            }
        }
        return false;
    }

    public function canbreak(Elonien $elonien): bool
    {
        $pos = $elonien->getPlayer();
        if ($elonien->getIsland() === $this){
            if ((min(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) <= $pos->getX()) && (max(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) >= $pos->getX()) && (min(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) <= $pos->getZ()) && (max(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) >= $pos->getZ())){
                return PermManager::hasPerm($elonien->getPlayer(), "break");
            }else{
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "AREA"));
                return false;
            }
        }else {
            if ($elonien->hasIsland() === true) {
                $ally = $elonien->getIsland()->getAlly();
                if ($ally !== []) {
                    if ($ally["id"] == $this->getIdentifier()) {
                        $perms = $ally["perm"];
                        if ((min(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) <= $pos->getX()) && (max(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) >= $pos->getX()) && (min(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) <= $pos->getZ()) && (max(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) >= $pos->getZ())) {
                            return $perms["break"];
                        } else {
                            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "AREA"));
                            return false;
                        }
                    }
                }
            }
        }
        return false;
    }

    public function canPlace(Elonien $elonien): bool
    {
        $pos = $elonien->getPlayer();
        if ($elonien->getIsland() === $this){
            if ((min(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) <= $pos->getX()) && (max(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) >= $pos->getX()) && (min(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) <= $pos->getZ()) && (max(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) >= $pos->getZ())){
                return PermManager::hasPerm($elonien->getPlayer(), "place");
            }else{
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "AREA"));
                return false;
            }
        }else {
            if ($elonien->hasIsland() === true) {
                $ally = $elonien->getIsland()->getAlly();
                if ($ally !== []) {
                    if ($ally["id"] == $this->getIdentifier()) {
                        $perms = $ally["perm"];
                        if ((min(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) <= $pos->getX()) && (max(GeneratorManager::getPos1X($this), GeneratorManager::getPos2X($this)) >= $pos->getX()) && (min(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) <= $pos->getZ()) && (max(GeneratorManager::getPos1Z($this), GeneratorManager::getPos2Z($this)) >= $pos->getZ())) {
                            return $perms["place"];
                        } else {
                            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "AREA"));
                            return false;
                        }
                    }
                }
            }
        }
        return false;
    }

    public function setLocked(bool $locked = true): void
    {
        $this->locked = $locked;
    }

    public function setMembers(array $members): void
    {
        $this->members = $members;
    }

    public function remMember(OfflineElonien $elonien): void
    {
        unset($this->members[strtolower($elonien->getLowerCaseName())]);
    }

    public function setSpawnLocation(Vector3 $position): void
    {
        $this->level->setSpawnLocation($position);
    }

    public function setBlocksBuilt(int $blocksBuilt): void
    {
        $this->blocksBuilt = max(0, $blocksBuilt);
    }

    public function addBlock($amount = 1): void
    {
        $this->setBlocksBuilt($this->blocksBuilt + $amount);
    }

    public function destroyBlock($amount = 1): void
    {
        $this->setBlocksBuilt($this->blocksBuilt - $amount);
    }

    public function addMember(OfflineElonien $elonien): void
    {
        $this->members[strtolower($elonien->getLowerCaseName())] = $elonien;
    }


    public function save(): void
    {
        Skyblock::getSkyblock()->getProvider()->saveIsland($this);
    }

    public function updateMembers(): void
    {
		foreach($this->getElonienOnline() as $member) {
            if($member->getIsland() !== $this) {
                unset($this->members[$member->getLowerCaseName()]);
            }
        }
    }

    // UPGRADE

    /**
     * @return int
     */
    public function getMembersLimit(): int
    {
        return $this->membersLimit;
    }

    /**
     * @return int
     */
    public function getChestLimit(): int
    {
        return $this->chestLimit;
    }

    /**
     * @return int
     */
    public function getHoppersLimit(): int
    {
        return $this->hoppersLimit;
    }

    /**
     * @return int
     */
    public function getMinionsLimit(): int
    {
        return $this->minionsLimit;
    }

    /**
     * @return int
     */
    public function getSpawnersLimit(): int
    {
        return $this->spawnersLimit;
    }

    /**
     * @return int
     */
    public function getWarpsLimit(): int
    {
        return $this->warpsLimit;
    }

    /**
     * @param int $chestLimit
     */
    public function setChestLimit(int $chestLimit): void
    {
        $this->chestLimit = $chestLimit;
    }

    /**
     * @param int $hoppersLimit
     */
    public function setHoppersLimit(int $hoppersLimit): void
    {
        $this->hoppersLimit = $hoppersLimit;
    }

    /**
     * @param int $membersLimit
     */
    public function setMembersLimit(int $membersLimit): void
    {
        $this->membersLimit = $membersLimit;
    }

    /**
     * @param int $minionsLimit
     */
    public function setMinionsLimit(int $minionsLimit): void
    {
        $this->minionsLimit = $minionsLimit;
    }

    /**
     * @param int $spawnersLimit
     */
    public function setSpawnersLimit(int $spawnersLimit): void
    {
        $this->spawnersLimit = $spawnersLimit;
    }


    /**
     * @param int $warpsLimit
     */
    public function setWarpsLimit(int $warpsLimit): void
    {
        $this->warpsLimit = $warpsLimit;
    }

    /**
     * @return int
     */
    public function getBank(): int
    {
        return $this->bank;
    }

    /**
     * @param int $bank
     */
    public function setBank(int $bank): void
    {
        $this->bank = $bank;
    }

    public function addBank(int $bank): void
    {
        $this->bank = $this->getBank() + $bank;
    }

    public function remBank(int $bank): void
    {
        $this->bank = $this->getBank() - $bank;
    }

    /**
     * @param string $rank
     */
    public function setRank(string $rank): void
    {
        $this->rank = $rank;
    }

    /**
     * @return string
     */
    public function getRank(): string
    {
        return $this->rank;
    }

    /**
     * @return bool
     */
    public function isTraitement(): bool
    {
        return $this->traitement;
    }

    /**
     * @return bool
     */
    public function isEnd(): bool
    {
        return $this->end;
    }

    /**
     * @return bool
     */
    public function isMine(): bool
    {
        return $this->mine;
    }

    /**
     * @return bool
     */
    public function isNether(): bool
    {
        return $this->nether;
    }

    /**
     * @param bool $end
     */
    public function setEnd(bool $end): void
    {
        $this->end = $end;
    }

    /**
     * @param bool $mine
     */
    public function setMine(bool $mine): void
    {
        $this->mine = $mine;
    }

    /**
     * @param bool $nether
     */
    public function setNether(bool $nether): void
    {
        $this->nether = $nether;
    }

    /**
     * @param bool $traitement
     */
    public function setTraitement(bool $traitement): void
    {
        $this->traitement = $traitement;
    }

    /**
     * @return array
     */
    public function getLeaderPerm(): array
    {
        return $this->leaderPerm;
    }

    /**
     * @return array
     */
    public function getMemberPerm(): array
    {
        return $this->memberPerm;
    }

    /**
     * @return array
     */
    public function getOfficierPerm(): array
    {
        return $this->officierPerm;
    }

    /**
     * @return IslandManager
     */
    public function getManager(): IslandManager
    {
        return $this->manager;
    }

    /**
     * @param array $leaderPerm
     */
    public function setLeaderPerm(array $leaderPerm): void
    {
        $this->leaderPerm = $leaderPerm;
    }

    /**
     * @param array $officierPerm
     */
    public function setOfficierPerm(array $officierPerm): void
    {
        $this->officierPerm = $officierPerm;
    }

    /**
     * @param array $memberPerm
     */
    public function setMemberPerm(array $memberPerm): void
    {
        $this->memberPerm = $memberPerm;
    }

    public function hasMemberPerm(string $perm): bool
    {
        return $this->memberPerm[$perm] ?? false;
    }

    public function hasOfficierPerm(string $perm): bool
    {
        return $this->officierPerm[$perm] ?? false;
    }

    public function hasLeaderPerm(string $perm): bool
    {
        return $this->leaderPerm[$perm] ?? false;
    }

    /**
     * @return array
     */
    public function getAlly(): array
    {
        return $this->ally;
    }

    /**
     * @param array $ally
     */
    public function setAlly(array $ally): void
    {
        $this->ally = $ally;
    }

    public function hasAlly(): bool
    {
        return !empty($this->ally);
    }

    public function getInvitationAllyFrom(string $senderName): ?Ally
    {
        return $this->allyinvitation[strtolower($senderName)] ?? null;
    }

    public function hasAllyInvitationFrom(string $senderName): bool {
        return isset($this->allyinvitation[strtolower($senderName)]);
    }

    public function getLastInvitationAlly(): ?Ally
    {
        $result = null;
        foreach($this->allyinvitation as $ally) {
            if($result == null or $ally->getCreationTime() > $result->getCreationTime()) {
                $result = $ally;
            }
        }
        return $result;
    }

    /**
     * @return array
     */
    public function getAllyinvitation(): array
    {
        return $this->allyinvitation;
    }

    public function sendInvitationAlly(Ally $ally): void
    {
        $this->allyinvitation[$ally->getIsland()->getIdentifier()] = $ally;
    }

    public function removeInvitationAlly(Ally $ally): void
    {
        $key = array_search($ally, $this->allyinvitation);
        if($key != false) {
            unset($this->allyinvitation[$key]);
        }
    }

    public function clearAlly(): void
    {
        foreach($this->allyinvitation as $ally) {
            $ally->cancel();
        }
    }

    /**
     * @return int
     */
    public function getReset(): int
    {
        return $this->reset;
    }

    public function addReset(int $int): void
    {
        $this->reset = $int;
    }

    /**
     * @return array
     */
    public function getWarps(): array
    {
        return $this->warps;
    }

    public function getWarpByName(string $name): ?array
    {
        foreach ($this->warps as $warp){
            if ($warp["name"] === $name){
                return $warp;
            }
        }
    }

    public function removeWarpByName(string $name): void
    {
        $int = 0;
        foreach ($this->warps as $warp){
            if ($warp["name"] === $name){
                unset($this->warps[$int]);
                $int++;
            }
        }
    }

    public function setWarp(string $name, Position $position, bool $lock): void
    {
        $this->warps[] = ["name" => $name, "x" => $position->getX(), "y" => $position->getY(), "z" => $position->getZ(), "lock" => $lock];
    }

    /**
     * @return int
     */
    public function getOreUpgrade(): int
    {
        return $this->oreUpgrade;
    }

    public function getNetherLevel(): Level
    {
        return $this->netherLevel;
    }


    /**
     * @param int $oreUpgrade
     */
    public function setOreUpgrade(int $oreUpgrade): void
    {
        $this->oreUpgrade = $oreUpgrade;
    }

    // Challenge

    /**
     * @return int
     */
    public function getIslandChallenge(): int
    {
        return $this->IslandChallenge;
    }

    /**
     * @return int
     */
    public function getNetherChallenge(): int
    {
        return $this->NetherChallenge;
    }

    /**
     * @return string
     */
    public function getMineChallenge(): string
    {
        return $this->MineChallenge;
    }

    /**
     * @param int $IslandChallenge
     */
    public function setIslandChallenge(int $IslandChallenge): void
    {
        $this->IslandChallenge = $IslandChallenge;
    }

    /**
     * @param int $NetherChallenge
     */
    public function setNetherChallenge(int $NetherChallenge): void
    {
        $this->NetherChallenge = $NetherChallenge;
    }

    /**
     * @param string $MineChallenge
     */
    public function setMineChallenge(string $MineChallenge): void
    {
        $this->MineChallenge = $MineChallenge;
    }

    /**
     * @return int
     */
    public function getIslandChallengeProgression(): int
    {
        return $this->IslandChallengeProgression;
    }

    /**
     * @return int
     */
    public function getNetherChallengeProgression(): int
    {
        return $this->NetherChallengeProgression;
    }

    /**
     * @return int
     */
    public function getMineChallengeProgression(): int
    {
        return $this->MineChallengeProgression;
    }

    /**
     * @param int $IslandChallengeProgression
     */
    public function setIslandChallengeProgression(int $IslandChallengeProgression): void
    {
        $this->IslandChallengeProgression = $IslandChallengeProgression;
    }

    /**
     * @param int $NetherChallengeProgression
     */
    public function setNetherChallengeProgression(int $NetherChallengeProgression): void
    {
        $this->NetherChallengeProgression = $NetherChallengeProgression;
    }

    /**
     * @param int $MineChallengeProgression
     */
    public function setMineChallengeProgression(int $MineChallengeProgression): void
    {
        $this->MineChallengeProgression = $MineChallengeProgression;
    }

    public function addMineChallenge(int $amount): void
    {
        $ch = explode("-", $this->MineChallenge);
        $this->MineChallenge = $ch[0] . "-" . ($ch[1] + $amount);
    }

    public function sendMessage(string $msg): void
    {
        foreach ($this->getElonienOnline() as $elonien){
            $elonien->sendMessage($msg);
        }
    }

    public function tryToClose(): void
    {
        $this->updateMembers();
        if(!$this->closed and empty($this->getPlayersOnline()) and empty($this->getElonienOnline())) {
            $this->closed = true;
            $this->manager->closeIsland($this);
        }
    }


    /**
     * @return int
     */
    public function getChest(): int
    {
        return $this->chest;
    }

    /**
     * @return int
     */
    public function getHopper(): int
    {
        return $this->hopper;
    }

    /**
     * @return int
     */
    public function getSpawner(): int
    {
        return $this->spawner;
    }

    /**
     * @param int $chest
     */
    public function setChest(int $chest): void
    {
        $this->chest = $chest;
    }

    /**
     * @param int $hopper
     */
    public function setHopper(int $hopper): void
    {
        $this->hopper = $hopper;
    }

    /**
     * @param int $spawner
     */
    public function setSpawner(int $spawner): void
    {
        $this->spawner = $spawner;
    }

}