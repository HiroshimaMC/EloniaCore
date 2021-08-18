<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Forms\Create;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\level\Level;
use pocketmine\level\Location;
use pocketmine\nbt\BigEndianNBTStream;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\Server;
use pocketmine\utils\Config;

class IslandFactory
{
    public static function createIslandWorld(string $identifier, string $type): ?Level {
        $generator = Skyblock::getSkyblock()->getGenerator();
        $server = Server::getInstance();
        if ($generator->isExist($type)) {
            $BaseWorld = $generator->getWorldType($type);
            $server->loadLevel($BaseWorld);
            $BaseWorld = $server->getLevelByName($BaseWorld);
            if (self::copyWorld($BaseWorld, $identifier)) {
                $server->unloadLevel($BaseWorld);
                $server->loadLevel($identifier);
                return $server->getLevelByName($identifier);
            }
        }
        return null;
    }

    public static function createNetherWorld(string $identifier): ?Level {
        $server = Server::getInstance();
            $BaseWorld = "NetherIsland";
            $server->loadLevel($BaseWorld);
            $BaseWorld = $server->getLevelByName("NetherIsland");
            if (self::copyWorld($BaseWorld, $identifier)) {
                $server->unloadLevel($BaseWorld);
                $server->loadLevel($identifier);
                $loadedWorld = $server->getLevelByName($identifier);
                // add spawn manually
                $loadedWorld->setSpawnLocation(new Location(266, 79, 260));
                return $loadedWorld;
        }
        return null;
    }

    // Credit: Arcoz -> Dev Community Server -> #Partage-ton-code
    public static function copyWorld(Level $level, string $name): bool{
        $server = Server::getInstance();
        @mkdir($server->getDataPath() . "/worlds/$name/");
        @mkdir($server->getDataPath() . "/worlds/$name/region/");
        copy($server->getDataPath() . "/worlds/" . $level->getFolderName() . "/level.dat", $server->getDataPath() . "/worlds/$name/level.dat");
        $levelPath = $server->getDataPath() . "/worlds/" . $level->getFolderName() . "/level.dat";
        $levelPath = $server->getDataPath() . "/worlds/$name/level.dat";

        $nbt = new BigEndianNBTStream();
        $levelData = $nbt->readCompressed(file_get_contents($levelPath));
        $levelData = $levelData->getCompoundTag("Data");
        $levelData->setString("LevelName", $name);
		$oldName = $levelData->getString("LevelName");
        $nbt = new BigEndianNBTStream();
        file_put_contents($levelPath, $nbt->writeCompressed(new CompoundTag("", [$levelData])));
        self::copy_directory($server->getDataPath() . "/worlds/" . $level->getFolderName() . "/region/", $server->getDataPath() . "/worlds/$name/region/");
        return true;
    }

    private static function copy_directory($src,$dst) {
        $dir = opendir($src);
        @mkdir($dst);
        while(false !== ( $file = readdir($dir)) ) {
            if (( $file != '.' ) && ( $file != '..' )) {
                if ( is_dir($src . '/' . $file) ) {
                    self::copy_directory($src . '/' . $file,$dst . '/' . $file);
                }
                else {
                    copy($src . '/' . $file,$dst . '/' . $file);
                }
            }
        }
        closedir($dir);
    }

    public static function createIslandFor(Elonien $elonien, string $type, string $name, string $desc = ""): void {
        $id = uniqid();
        $identifier = "is-".$id;
        $netherId = "nether-".$id;
        $islandManager = SkyBlock::getSkyblock()->getIslandManager();
        $netherLevel = self::createNetherWorld($netherId);
        $islandManager->openIsland($id, [$elonien->getOfflineElonien()], true, $type, self::createIslandWorld($identifier, $type), 0, $name, $desc, 3, 2, 50, 2, 64, 2, 1, 0, 0, "...", false, false, false, false, ["interact" => true, "place" => true, "break" => true, "deposit-money" => true, "recup-money" => false, "name" => false, "desc" => false, "status" => false, "reset" => false, "kick" => false, "promote" => true, "perms" => false, "invite" => true, "warps" => true, "setspawn" => true], ["interact" => true, "place" => true, "break" => true, "deposit-money" => true, "recup-money" => true, "name" => false, "desc" => true, "status" => true, "reset" => false, "kick" => true, "promote" => true, "perms" => true, "invite" => true, "warps" => true, "setspawn" => true], ["interact" => true, "place" => true, "break" => true, "deposit-money" => true, "recup-money" => false, "name" => false, "desc" => false, "status" => false, "reset" => false, "kick" => false, "promote" => false, "perms" => false, "invite" => false, "warps" => false, "setspawn" => true], 0, [], [], 1, 0, 0, 0, 1, $netherLevel, 1, 0, 0);

        $elonien->setIsland($island = $islandManager->getIsland($id));
        $elonien->setRank(RankIds::FOUNDER);
        $elonien->setLastIslandCreationTime(time());
        Create::Create3($elonien->getPlayer(), $island);
        $elonien->save();
        $island->save();
    }

    public static function disbandIsland(Island $island): void {
        foreach($island->getLevel()->getPlayers() as $player) {
            $player->teleport($player->getServer()->getDefaultLevel()->getSpawnLocation());
        }
        foreach ($island->getElonienOnline() as $elonien){
            $player1 = $elonien->getPlayer();
            ChallengeManager::removeBossBarIsland($player1);
            ChallengeManager::removeBossBarMine($player1);
            ChallengeManager::removeBossBarNether($player1);
        }
        foreach($island->getMembers() as $offlineMember) {
            $onlineElonien = $offlineMember->getOnlineElonien();
            if(!is_null($onlineElonien)) {
                $onlineElonien->setIsland(null);
                $onlineElonien->setRank(RankIds::MEMBER);
                $onlineElonien->setInChat(false);
                $onlineElonien->save();
                $onlineElonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($onlineElonien, "ISLAND-DISBAND"));
            }else {
                $offlineMember->setIslandID(null);
                $offlineMember->setRank(RankIds::MEMBER);
                $offlineMember->save();
            }
        }
        $island->setMembers([]);
        $island->save();
        $data = $island->getIdentifier();

		$ally = $island->getAlly();
		if(count($ally) !== 0){
			$allyId = isset($ally['id']) ? $ally['id'] : 'non';
			$allyIsland = Skyblock::getSkyblock()->getIslandManager()->getIsland($allyId);
			if($allyIsland){
				$allyIsland->setAlly([]);
			} else {
				$allyData = new Config(Skyblock::getSkyblock()->getCore()->getDataFolder()."SkyBlock/data/island/$allyId.json", Config::JSON);
				$allyData->set("ally", []);
				$allyData->save();
			}
		}

        SkyBlock::getSkyblock()->getIslandManager()->closeIsland($island);
        unlink(Skyblock::getSkyblock()->getCore()->getDataFolder()."SkyBlock/data/island/$data.json");
        Server::getInstance()->removeLevel($island->getLevel());
    }

    public static function resetIsland(Island $island): void
    {
        if ($island->getReset() < 4) {
            foreach ($island->getLevel()->getPlayers() as $player) {
                $player->teleport($player->getServer()->getDefaultLevel()->getSpawnLocation());
            }
            foreach ($island->getElonienOnline() as $elonien){
                $player1 = $elonien->getPlayer();
                ChallengeManager::removeBossBarIsland($player1);
                ChallengeManager::removeBossBarMine($player1);
                ChallengeManager::removeBossBarNether($player1);
            }
            Server::getInstance()->removeLevel($island->getLevel());
            self::createIslandWorld($island->getIdentifier(), $island->getType());
            $island->addReset($island->getReset()+1);
        }
    }
}