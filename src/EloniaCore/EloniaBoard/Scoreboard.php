<?php


namespace EloniaCore\EloniaBoard;


use EloniaCore\EloniaBoard\commands\BoardCommand;
use EloniaCore\EloniaBoard\listener\BoardListener;
use EloniaCore\EloniaBoard\tasks\BoardTask;
use EloniaCore\EloniaCore;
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

}