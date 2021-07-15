<?php


namespace EloniaCore\EloniaBoard;


use EloniaCore\EloniaBoard\commands\BoardCommand;
use EloniaCore\EloniaBoard\listener\BoardListener;
use EloniaCore\EloniaBoard\tasks\BoardTask;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\VotePartyManager;
use pocketmine\network\mcpe\protocol\RemoveObjectivePacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\Player;
use pocketmine\Server;

class Scoreboard
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        Server::getInstance()->getPluginManager()->registerEvents(new BoardListener($this), $this->core);
        Server::getInstance()->getCommandMap()->register("Elonia", new BoardCommand($this->core));
        $core->getScheduler()->scheduleRepeatingTask(new BoardTask($this->core), 20*8);
        $core->getLogger()->info("§e|§r......EloniaBoard.........§e|");
    }

    public static array $scoreboards = [];

    public static function new(Player $player, string $objectiveName, string $displayName): void
    {
        if(isset(self::$scoreboards[$player->getName()])){
            self::remove($player);
        }
        $pk = new SetDisplayObjectivePacket();
        $pk->displaySlot = "sidebar";
        $pk->objectiveName = $objectiveName;
        $pk->displayName = $displayName;
        $pk->criteriaName = "dummy";
        $pk->sortOrder = 0;
        $player->sendDataPacket($pk);
        self::$scoreboards[$player->getName()] = $objectiveName;
    }


    public static function remove(Player $player): void {

        $objectiveName = self::getObjectiveName($player);
        $pk = new RemoveObjectivePacket();
        $pk->objectiveName = $objectiveName;
        $player->sendDataPacket($pk);
        unset(self::$scoreboards[$player->getName()]);
    }


    public static function setLine(Player $player, int $score, string $message): void
    {
        $objectiveName = self::getObjectiveName($player);
        $entry = new ScorePacketEntry();
        $entry->objectiveName = $objectiveName;
        $entry->type = $entry::TYPE_FAKE_PLAYER;
        $entry->customName = $message;
        $entry->score = $score;
        $entry->scoreboardId = $score;
        $pk = new SetScorePacket();
        $pk->type = $pk::TYPE_CHANGE;
        $pk->entries[] = $entry;
        $player->sendDataPacket($pk);
    }


    public static function getObjectiveName(Player $player): ?string
    {
        return isset(self::$scoreboards[$player->getName()]) ? self::$scoreboards[$player->getName()] : null;
    }

    public static function updateScoreboard(string $player){
		$player = Server::getInstance()->getPlayer($player);
		$grade = EloniaCore::getInstance()->getGroups()->getPlayerGroup($player)->getName();
		$money = Economy::getMoneyMember($player);
		$PlNumber = count(Server::getInstance()->getOnlinePlayers());
		$ping = $player->getPing();
		$credit = Economy::getCreditMember($player);
		$rank = RanksManager::getRank($player);
		/** @var VotePartyManager $votePartyManager */
		$votePartyManager = Loader::getInstance()->getManagerLoader()->getManager(IContent::VOTEPARTY);
		Scoreboard::new($player, $player->getName(), "§gElonia §7| §fV5");
		Scoreboard::setLine($player, 1, "");
		Scoreboard::setLine($player, 2, "§7» §gJoueur");
		Scoreboard::setLine($player, 3, "  §fGrade: §d{$grade}");
		Scoreboard::setLine($player, 4, "  §fMoney: §g{$money}");
		Scoreboard::setLine($player, 5, "  §fCrédits: §a{$credit}");
		Scoreboard::setLine($player, 6, "  §fRank: §c{$rank}");
		Scoreboard::setLine($player, 7, "");
		Scoreboard::setLine($player, 8, "§7» §gServeur");
		Scoreboard::setLine($player, 9, "  §fJoueurs: §g{$PlNumber}");
		Scoreboard::setLine($player, 10, "  §fVoteParty: §d".$votePartyManager->getActualVoteAmount()."/".$votePartyManager->getVoteAmountToStart()."");
		Scoreboard::setLine($player, 11, "  §fPing: §b{$ping}");
		Scoreboard::setLine($player, 12, "");
	}

}