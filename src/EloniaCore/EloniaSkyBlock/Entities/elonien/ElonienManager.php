<?php


namespace EloniaCore\EloniaSkyBlock\Entities\elonien;


use EloniaCore\EloniaSkyBlock\Skyblock;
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
}