<?php


namespace EloniaCore\EloniaSkyBlock\Entities\island;



use EloniaCore\EloniaSkyBlock\Listeners\IslandListener;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\level\Level;
use pocketmine\Server;

class IslandManager
{
    private array $islands = [];

    public function __construct(Skyblock $skyblock)
    {
        Server::getInstance()->getPluginManager()->registerEvents(new IslandListener($this), $skyblock->getCore());
    }

    public function getIslands(): array
    {
        return $this->islands;
    }

    public function getIsland(string $id): ?Island
    {
        return $this->islands[$id] ?? null;
    }

    public function getIslandByLevel(Level $level): ?Island
    {
        $id = explode("-", $level->getName());
        if(isset($id[1])) {
            return $this->getIsland($id[1]);
        }
        return null;
    }

    public function openIsland(string $identifier, array $members, bool $locked, string $type, Level $level, int $blocksBuilt, string $name, string $desc, int $membersLimit, int $warpsLimit, int $hoppersLimit, int $spawnersLimit,  int $chestsLimit, int $minionsLimit, int $chId, int $chData, int $bank, string $rank, bool $traitement, bool $nether, bool $mine, bool $end, array $Officierperm, array $LeaderPerm, array $MemberPerm, int $reset, array $ally, array $warps, int $chNether, string $chMine, int $netherData, int $MineData, int $oreUpgrade, Level $netherLevel, int $chest, int $hopper, int $spawner): void
    {
        $this->islands[$identifier] = new Island($this, $identifier, $members, $locked, $type, $level, $blocksBuilt, $name, $desc, $membersLimit, $warpsLimit, $hoppersLimit, $spawnersLimit,  $chestsLimit, $minionsLimit, $chId, $chData, $bank, $rank, $traitement, $nether, $mine, $end, $Officierperm, $LeaderPerm, $MemberPerm, $reset, $ally, $warps, $chNether, $chMine, $netherData, $MineData, $oreUpgrade, $netherLevel, $chest, $hopper, $spawner);
    }

    public function closeIsland(Island $island): void
    {
        $island->save();
        $server = Server::getInstance();
        $server->unloadLevel($island->getLevel());
        unset($this->islands[$island->getIdentifier()]);
    }

}