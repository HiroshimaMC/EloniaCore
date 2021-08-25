<?php

namespace EloniaCore\Party\instance;

use EloniaCore\EloniaCore;
use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\task\TaskToDo;
use EloniaCore\utils\MessageReplacer;
use EloniaCore\utils\TimeUtils;
use pocketmine\block\Block;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;

class FarmPartyInstance implements TaskToDo
{

    private $loader;
    private $resource;
    private $replacer;

    private $hourToStart;
    private $isStart = false;
    private $partyDuration;
    private $timer;

    private $playerScore = [];
    private $block = [];
    private $lastDayOfParty = -1;


    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->resource = $loader->getResourceManager()->getResource(IContent::FARM_PARTY);
        $this->hourToStart = $this->resource->get('hourToStart');
        $this->resetTimer();
        $this->replacer = new MessageReplacer();
    }

    public function isStart()
    {
        return $this->isStart;
    }

    /**
     * @param $playerName
     *
     * @return int
     */
    public function getPlayerScore($playerName): int
    {
        return $this->playerScore[$playerName] ?? 0;
    }

    /**
     * @param bool $isStart
     */
    private function setStart(bool $isStart): void
    {
        if ($isStart)
            $this->resetStartTimer();
        $this->isStart = $isStart;
    }

    private function resetStartTimer(): void
    {
        $this->partyDuration = $this->resource->get('partyDuration');
    }

    /**
     * @param string $playerName
     * @param Block $block
     *
     * @return bool
     */
    public function playerBreakBlock(string $playerName, Block $block): bool
    {
        $blockIdMeta = $block->getId() . ':' . $block->getDamage();
        if (in_array($blockIdMeta, $this->resource->get('farmBlocks'))) {
            if (isset($this->playerScore[$playerName]))
                $this->playerScore[$playerName]++;
            else
                $this->playerScore[$playerName] = 1;
            $this->block[] = [
                'block' => $block,
                'time' => time() + mt_rand($this->resource->get('minTimeRestoreBlock'), $this->resource->get('maxTimeRestoreBlock'))
            ];
            return true;
        }
        return false;
    }

    public function taskRestoreBlock(): void
    {
        if (!empty($this->block)) {
            $timeNow = time();
            foreach ($this->block as $index => $blockData) {
                if ($blockData['time'] - $timeNow <= 0) {
                    /** @var Block $block */
                    $block = $blockData['block'];
                    $block->getLevel()->setBlock($block, $block);
                    unset($this->block[$index]);
                }
            }
        }
    }

    private function restoreAllBlocks()
    {
        $i = 0;
        foreach ($this->block as $blockData) {
            /** @var Block $block */
            $block = $blockData['block'];
            $block->getLevel()->setBlock($block, $block);
            $i++;
        }
        $this->block = [];
    }

    private function endFarmParty(): void
    {
        $this->setStart(false);
        $this->resetTimer();

        if (empty($this->playerScore)) {
            foreach (Server::getInstance()->getOnlinePlayers() as $player) {
                $player->sendMessage($this->replacer->replace($this->resource->get('broadcastNoWinner'), ['prefix' => Core201::$prefix,]));
            }
        } else {
            $maxVal = max($this->playerScore);
            $winner = array_search($maxVal, $this->playerScore);
            foreach (Server::getInstance()->getOnlinePlayers() as $player) {
                $player->sendMessage($this->replacer->replace($this->resource->get('broadcastWinner'),
                    [
                        'prefix' => Core201::$prefix,
                        'player' => $winner,
                        'score' => $maxVal
                    ]));
            }
            $winnerPlayer = Server::getInstance()->getPlayer($winner);
            if ($winnerPlayer instanceof Player) {
                $items = array_map(function ($idMetaAmount) {
                    $idMetaAmount = explode(':', $idMetaAmount);
                    return Item::get($idMetaAmount[0], $idMetaAmount[1], $idMetaAmount[2]);
                }, $this->resource->get('winnerReward'));
                $winnerPlayer->getInventory()->addItem(...$items);

            }
        }
        $this->playerScore = [];
        $this->restoreAllBlocks();

        /*
        $level = Server::getInstance()->getLevelByName($this->resource->get('world'));
        foreach ($level->getPlayers() as $player){
            Server::getInstance()->dispatchCommand($player, 'hub');
        }*/
    }

    public function getWorldName(): string{
        return $this->resource->get('world');
    }

    public function taskToDo(): void
    {
        if ($this->isStart()) {
            if ($this->partyDuration <= 0) {
                $this->endFarmParty();
                return;
            }
            $this->partyDuration--;
        } else {
            $hourDay = explode(":", date("H:d", time()));
            if (intval($hourDay[0]) === $this->hourToStart && intval($hourDay[1]) !== $this->lastDayOfParty) {
                $this->setStart(true);
                $this->lastDayOfParty = intval($hourDay[1]);

                foreach (Server::getInstance()->getOnlinePlayers() as $player) {
                    $player->sendMessage($this->replacer->replace($this->resource->get('broadcastStart'), ['prefix' => Core201::$prefix,]));
                }
                Server::getInstance()->loadLevel($this->resource->get('world'));
            } else {
                $this->timer--;
                if ($this->timer <= 0) {
                    $time = $this->getRemainingTime();
                    foreach (Server::getInstance()->getOnlinePlayers() as $player) {
                        $player->sendMessage($this->replacer->replace($this->resource->get('broadcastFarmParty'),
                            [
                                'prefix' => Core201::$prefix,
                                'hour' => $time[0],
                                'minute' => $time[1]
                            ]));
                    }
                    $this->resetTimer();
                }
            }
        }
    }

    /**
     * @return array
     */
    public function getRemainingTime(): array
    {
        return TimeUtils::getTimeBefore($this->resource->get('hourToStart'));
    }

    private function resetTimer(): void
    {
        $this->timer = $this->resource->get('timerToBroadcast');
    }

    /**
     * @return MessageReplacer
     */
    public function getReplacer(): MessageReplacer
    {
        return $this->replacer;
    }
}