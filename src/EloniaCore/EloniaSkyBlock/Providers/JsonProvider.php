<?php


namespace EloniaCore\EloniaSkyBlock\Providers;


use EloniaCore\EloniaSkyBlock\Entities\elonien\BaseElonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\ChallengeManager;
use EloniaCore\EloniaSkyBlock\Utils\IslandFactory;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;
use pocketmine\Server;
use pocketmine\utils\Config;

class JsonProvider
{
    /**
     * @var Skyblock
     */
    private Skyblock $skyblock;

    public function __construct(Skyblock $skyblock)
    {
        $this->skyblock = $skyblock;
    }

    public function loadElonien(BaseElonien $elonien): void
    {
        $config = $this->getElonienConfig($elonien->getLowerCaseName());
        $elonien->setIslandId($config->get("island", null) ?? null);
        $elonien->setRank($config->get("rank", null) ?? RankIds::MEMBER);
        $elonien->setLastIslandCreationTime((int)$config->get("lastIsland", null) ?? null);
    }

    public function saveElonien(BaseElonien $elonien): void
    {
        $config = $this->getElonienConfig($elonien->getLowerCaseName());
        $config->set("island", $elonien->getIslandId());
        $config->set("rank", $elonien->getRank());
        $config->set("lastIsland", $elonien->getLastIslandCreationTime());
        $config->save();
    }

    public function loadIsland(string $identifier): void
    {
        $islandManager = $this->skyblock->getIslandManager();
        if ($islandManager->getIsland($identifier) != null) {
            return;
        }

        $config = $this->getIslandConfig($identifier);
        $server = Server::getInstance();
        $server->loadLevel("is-".$identifier);
        $server->loadLevel("nether-".$identifier);

        $members = [];
        foreach ($config->get("members", []) as $username) {
            $members[] = $this->skyblock->getElonienManager()->getOfflineSession($username);
        }

        if (!$server->isLevelGenerated("is-".$identifier)) {
            IslandFactory::createIslandWorld("is-".$identifier, "Basic");
        }
        if (!$server->isLevelGenerated("nether-".$identifier)) {
            IslandFactory::createNetherWorld("nether-".$identifier);
        }

        $islandManager->openIsland(
            $identifier,
            $members,
            $config->get("locked"),
            $config->get("type") ?? "basic",
            $server->getLevelByName("is-".$identifier),
            $config->get("blocks") ?? 0,
            $config->get("name"),
            $config->get("desc"),
            $config->get("members-limit"),
            $config->get("warps-limit"),
            $config->get("hoppers-limit"),
            $config->get("spawners-limit"),
            $config->get("chests-limit"),
            $config->get("minions-limit"),
            $config->get("ch-id"),
            $config->get("ch-data"),
            $config->get("bank"),
            $config->get("rank"),
            $config->get("traitement"),
            $config->get("nether"),
            $config->get("mine"),
            $config->get("end"),
            $config->get("permission-officier"),
            $config->get("permission-leader"),
            $config->get("permission-member"),
            $config->get("reset"),
            $config->get("ally"),
            $config->get("warps"),
            $config->get("ch-nether"),
            $config->get("ch-mine"),
            $config->get("data-nether"),
            $config->get("data-mine"),
            $config->get("oreUpgrade"),
            $server->getLevelByName("nether-".$identifier),
            $config->get("chest"),
            $config->get("hopper"),
            $config->get("spawner")
        );
    }

    public function saveIsland(Island $island): void
    {
        $config = $this->getIslandConfig($island->getIdentifier());
        $config->set("identifier", $island->getIdentifier());
        $config->set("locked", $island->isLocked());
        $config->set("type", $island->getType());
        $config->set("blocks", $island->getBlocksBuilt());
        $config->set("name", $island->getName());
        $config->set("desc", $island->getDesc());
        $config->set("members-limit", $island->getMembersLimit());
        $config->set("warps-limit", $island->getWarpsLimit());
        $config->set("hoppers-limit", $island->getHoppersLimit());
        $config->set("spawners-limit", $island->getSpawnersLimit());
        $config->set("chests-limit", $island->getChestLimit());
        $config->set("minions-limit", $island->getMinionsLimit());

        $config->set("ch-id", $island->getIslandChallenge());
        $config->set("ch-data", $island->getIslandChallengeProgression());
        $config->set("bank", $island->getBank());
        $config->set("rank", $island->getRank());
        $config->set("traitement", $island->isTraitement());
        $config->set("nether", $island->isNether());
        $config->set("mine", $island->isMine());
        $config->set("end", $island->isEnd());
        $config->set("permission-officier", $island->getOfficierPerm());
        $config->set("permission-leader", $island->getLeaderPerm());
        $config->set("permission-member", $island->getMemberPerm());
        $config->set("reset", $island->getReset());
        $config->set("ally", $island->getAlly());
        $config->set("warps", $island->getWarps());
        $config->set("ch-nether", $island->getNetherChallenge());
        $config->set("ch-mine", $island->getMineChallenge());
        $config->set("data-nether", $island->getNetherChallengeProgression());
        $config->set("data-mine", $island->getMineChallengeProgression());
        $config->set("oreUpgrade", $island->getOreUpgrade());

        $config->set("chest", $island->getChest());
        $config->set("hopper", $island->getHopper());
        $config->set("spawner", $island->getSpawner());

        $members = [];
        foreach($island->getMembers() as $member) {
            $members[] = $member->getLowerCaseName();
        }
        $config->set("members", $members);

        $config->save();
    }

    private function getElonienConfig(string $username): Config
    {
        return new Config($this->skyblock->getCore()->getDataFolder()."SkyBlock/data/elonien/$username.json", Config::JSON, [
            "island" => null,
            "rank" => RankIds::MEMBER
        ]);
    }

    public function getElonienIslandName(string $username): ?string{
    	$username = strtolower($username);
    	$config = $this->getElonienConfig($username);
    	$islandId = $config->get('island');
    	if(!$islandId){
    		return null;
		}
		$island = Skyblock::getSkyblock()->getIslandManager()->getIsland($islandId);
    	if(!$island){
    		return null;
		}
    	return $island->getName();
	}

    private function getIslandConfig(string $islandId): Config
    {
        return new Config($this->skyblock->getCore()->getDataFolder()."SkyBlock/data/island/$islandId.json", Config::JSON);
    }
}