<?php


namespace EloniaCore\EloniaSkyBlock\Entities\elonien;


use EloniaCore\EloniaSkyBlock\Listeners\ElonienListener;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\Player;
use pocketmine\Server;

class ElonienManager
{
    /**
     * @var Skyblock
     */
    private Skyblock $skyblock;

    private array $eloniens = [];

    public function __construct(Skyblock $skyblock)
    {
        $this->skyblock = $skyblock;
        Server::getInstance()->getPluginManager()->registerEvents(new ElonienListener($this), $this->skyblock->getCore());
    }

    public function getEloniens(): array
    {
        return $this->eloniens;
    }

    public function &getElonien(Player $player): Elonien
    {
        if (!$this->isElonienOpen($player)){
            $this->openElonien($player);
        }
        return $this->eloniens[$player->getName()];
    }

    public function isElonienOpen(Player $player): bool
    {
        return isset($this->eloniens[$player->getName()]);
    }

    public function getOfflineSession(string $name): ?OfflineElonien {
        return new OfflineElonien($this, strtolower($name));
    }

    public function openElonien(Player $player): void
    {
        $this->eloniens[$name = $player->getName()] = new Elonien($this, $player);
    }

    public function closeElonien(Player $player): void
    {
        if (isset($this->eloniens[$name = $player->getName()])){
            $elonien = $this->eloniens[$name];
            $elonien->save();
            unset($this->eloniens[$name]);
            if ($elonien->hasIsland()){
                $elonien->getIsland()->tryToClose();
            }
        }
    }
}