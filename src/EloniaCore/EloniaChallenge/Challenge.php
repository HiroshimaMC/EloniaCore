<?php


namespace EloniaCore\EloniaChallenge;


use EloniaCore\EloniaChallenge\listeners\ChallengeEvents;
use EloniaCore\EloniaChallenge\utils\IslandAPI;
use EloniaCore\EloniaChallenge\utils\MineAPI;
use EloniaCore\EloniaChallenge\utils\NetherAPI;
use EloniaCore\EloniaCore;
use libs\xenialdan\apibossbar\DiverseBossBar;
use pocketmine\level\Level;
use pocketmine\Player;
use pocketmine\scheduler\ClosureTask;

class Challenge
{
    private static IslandAPI $islandAPI;
    private static NetherAPI $netherAPI;
    private static MineAPI $mineAPI;
    public static DiverseBossBar $islandBar;
    public static DiverseBossBar $netherBar;
    public static DiverseBossBar $mineBar;
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $this->initData();
        $core->getServer()->getPluginManager()->registerEvents(new ChallengeEvents(), $this->core);
        self::$islandAPI = new IslandAPI();
        self::$netherAPI = new NetherAPI();
        self::$mineAPI = new MineAPI();
        self::$islandBar = (new DiverseBossBar());
        self::$netherBar = (new DiverseBossBar());
        self::$mineBar = (new DiverseBossBar());
    }

    /**
     * @return IslandAPI
     */
    public static function getIslandAPI(): IslandAPI
    {
        return self::$islandAPI;
    }

    public static function updateBossBar(Player $player, ?Level $level = null): void
    {
    	if(!$level){
    		$level = $player->getLevel();
		}
        $elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
        if ($elonien->getIsland() !== null){
            $island = $elonien->getIsland();
            if ($level->getName() === "Mine"){
                if ($island->getMineChallenge() != 0) $chId = explode("-", $island->getMineChallenge())[1]; else return;
                $ch = $island->getMineChallenge();
                if ($elonien->getIsland()->getMineChallengeProgression() === 0) $pourcent = 1; else $pourcent = ($elonien->getIsland()->getMineChallengeProgression()/self::getMineAPI()->getCountChallenge($ch))*100;
                $event = self::getMineAPI()->TranslateEvent($player, $ch);
                $number =  self::getMineAPI()->getCountChallenge($ch);
                $block = self::getMineAPI()->getBlockChallenge($ch);
				$count = $elonien->getIsland()->getMineChallengeProgression();
				if($count >= $number){
					$manager = Challenge::getMineAPI();
					$manager->sendReward($player, $island, $ch);
					return;
				}
                $subtitle = "§g$event §f{$number}x §g$block";
				$players = [];
				foreach ($island->getElonienOnline() as $member){
				    $players[] = $member->getPlayer();
                }
                self::$islandBar->removePlayers($players);
                self::$netherBar->removePlayers($players);
                self::$mineBar->setTitleFor($players,"§gElonia §f- §gChallenge n°$chId §f- §g{$count}§f/§g$number")->setPercentageFor($players, $pourcent/100)->setSubTitleFor($players, $subtitle)->addPlayers($players);
                self::$mineBar->setTitleFor([$player],"§gElonia §f- §gChallenge n°$chId §f- §g{$count}§f/§g$number")->setPercentageFor([$player], $pourcent/100)->setSubTitleFor([$player], $subtitle)->addPlayer($player);
                return;
            }
            if ($level->getName() === $island->getNetherLevel()->getName()){
                if ($island->getNetherChallenge() != 0) $chId = $island->getNetherChallenge(); else return;
                $ch = $island->getNetherChallenge();
                if ($elonien->getIsland()->getNetherChallengeProgression() === 0) $pourcent = 1; else $pourcent = ($elonien->getIsland()->getNetherChallengeProgression()/self::getNetherAPI()->getCountChallenge($ch))*100;
                $event = self::getNetherAPI()->TranslateEvent($player, $ch);
                $number =  self::getNetherAPI()->getCountChallenge($ch);
                $block = self::getNetherAPI()->getBlockChallenge($ch);
				$count = $elonien->getIsland()->getNetherChallengeProgression();
				if($count >= $number){
					$manager = Challenge::getNetherAPI();
					$manager->sendReward($player, $island, $ch);
					return;
				}
                $subtitle = "§g$event §f{$number}x §g$block";
                $players = [];
                foreach ($island->getElonienOnline() as $member){
                    $players[] = $member->getPlayer();
                }
				self::$islandBar->removePlayers($players);
				self::$mineBar->removePlayers($players);
				self::$netherBar->setTitleFor($players,"§gElonia §f- §gChallenge n°$chId §f- §g{$count}§f/§g$number")->setPercentageFor($players, $pourcent/100)->setSubTitleFor($players, $subtitle)->addPlayers($players);
				self::$netherBar->setTitleFor([$player],"§gElonia §f- §gChallenge n°$chId §f- §g{$count}§f/§g$number")->setPercentageFor([$player], $pourcent/100)->setSubTitleFor([$player], $subtitle)->addPlayer($player);
                return;
            }
            $chId = $island->getIslandChallenge();
			if ($island->getRank() !== "...") $ch = strtolower($island->getRank())."-".$chId; else $ch = "no-".$chId;
            if ($elonien->getIsland()->getIslandChallengeProgression() === 0) $pourcent = 1; else $pourcent = ($elonien->getIsland()->getIslandChallengeProgression()/self::getIslandAPI()->getCountChallenge($ch))*100;
            $event = self::getIslandAPI()->TranslateEvent($player, $ch);
            $number =  self::getIslandAPI()->getCountChallenge($ch);
            $block = self::getIslandAPI()->getBlockChallenge($ch);
			$count = $elonien->getIsland()->getIslandChallengeProgression();
            if($count >= $number){
				$manager = Challenge::getIslandAPI();
				$manager->sendReward($player, $island, $ch);
				return;
			}
            $players = [];
            foreach ($island->getElonienOnline() as $member){
                $players[] = $member->getPlayer();
            }
            $subtitle = "§g$event §f{$number}x §g$block";
			self::$mineBar->removePlayers($players);
			self::$netherBar->removePlayers($players);
			self::$islandBar->setTitleFor($players,"§gElonia §f- §gChallenge n°$chId §f- §g{$count}§f/§g$number")->setPercentageFor($players, $pourcent/100)->setSubTitleFor($players, $subtitle)->addPlayers($players);
			self::$islandBar->setTitleFor([$player],"§gElonia §f- §gChallenge n°$chId §f- §g{$count}§f/§g$number")->setPercentageFor([$player], $pourcent/100)->setSubTitleFor([$player], $subtitle)->addPlayer($player);
            return;
        }
        return; // meskine il a pas d'island
    }

    public static function getMineAPI(): MineAPI
    {
        return self::$mineAPI;
    }

    public static function getNetherAPI(): NetherAPI
    {
        return self::$netherAPI;
    }

    private function initData()
    {
        @mkdir($this->core->getDataFolder()."Challenge");
        @mkdir($this->core->getDataFolder()."Challenge/Island");
        @mkdir($this->core->getDataFolder()."Challenge/Nether");
        @mkdir($this->core->getDataFolder()."Challenge/Mine");
    }

}