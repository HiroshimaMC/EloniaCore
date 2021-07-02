<?php


namespace EloniaCore\EloniaBoard\tasks;


use EloniaCore\EloniaBoard\Scoreboard;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class BoardTask extends Task
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
    }

    public function onRun(int $currentTick)
    {
        foreach (Scoreboard::$scoreboards as $player){
            $player = Server::getInstance()->getPlayer($player);
            $grade = $this->core->getGroups()->getPlayerGroup($player)->getName();
            $money = Economy::getMoneyMember($player);
            $PlNumber = count(Server::getInstance()->getOnlinePlayers());
            $ping = $player->getPing();
            $credit = Economy::getCreditMember($player);
            $rank = RanksManager::getRank($player);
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
            Scoreboard::setLine($player, 10, "  §fVoteParty: §dSoon/Soon");
            Scoreboard::setLine($player, 11, "  §fPing: §b{$ping}");
            Scoreboard::setLine($player, 12, "");
        }
    }
}