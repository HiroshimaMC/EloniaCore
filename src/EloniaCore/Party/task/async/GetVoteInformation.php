<?php

namespace EloniaCore\Party\task\async;

use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\VotePartyManager;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;
use pocketmine\utils\Utils;

class GetVoteInformation extends AsyncTask
{
    /**
     * @var string
     */
    private $apiKey;

    /**
     * GetVoteInformation constructor.
     * @param string $apiKey
     */
    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function onRun()
    {
        $result = Utils::simpleCurl("https://minecraftpocket-servers.com/api/?object=servers&element=detail&key=$this->apiKey");
        $result = isset($result[0]) ? json_decode($result[0], true) : [];
        $this->setResult($result);
    }

    public function onCompletion(Server $server)
    {
        /** @var Loader $loader */
        $loader = $server->getPluginManager()->getPlugin(Core201::NAME);
        /** @var VotePartyManager $voteparty */
        $voteparty = $loader->getManagerLoader()->getManager(IContent::VOTEPARTY);
        $voteAmount = $this->getResult()['votes'] ?? 0;
        $voteparty->taskCallback($voteAmount);
    }
}