<?php


namespace EloniaCore\Party\managers;


use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\task\async\GetVoteInformation;
use EloniaCore\Party\task\TaskToDo;
use EloniaCore\utils\MessageReplacer;
use pocketmine\item\Item;
use pocketmine\Server;
use pocketmine\utils\Config;
use SQLite3;

class VotePartyManager implements TaskToDo
{
    private $id = IContent::VOTEPARTY;
    private $database_id = IContent::MAIN_DB;

    /**
     * @var Loader
     */
    private $loader;

    /**
     * @var SQLite3
     */
    private $db;

    /**
     * @var Config
     */
    private $resource;

    /**
     * @var int
     */
    private $timer;

	/**
	 * @var int
	 */
	private $actualVoteAmount = 0;

	public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->db = $this->loader->getDbManager()->getDatabase($this->database_id);
        $this->resource = $this->loader->getResourceManager()->getResource($this->id);
        $this->initDataBase();
        $this->resetTimer();
        $this->taskToDo();
    }

    private function initDataBase()
    {
        $this->db->query('CREATE TABLE IF NOT EXISTS voteParty (id INTEGER PRIMARY KEY, voteAmount integer);');
    }

    public function taskToDo(): void
    {
        Server::getInstance()->getAsyncPool()->submitTask(
            new GetVoteInformation(
                $this->resource->get('serverApiKey')
            )
        );
    }

    public function taskCallback(int $voteAmount): void {
        if($this->timer > 0){
            $this->timer--;
            return;
        }
        $day = (int) date("d", time());
        if($day === 1){
            $this->setLastVoteAmount(0);
            return;
        }
        $lastVoteAmount = $this->getLastVoteAmount();
        $replacer = new MessageReplacer();
		$this->actualVoteAmount = $voteAmount - $lastVoteAmount;
        if($this->actualVoteAmount < ($voteToParty = $this->resource->get('voteAmountToParty'))){
           foreach (Server::getInstance()->getOnlinePlayers() as $player)
            {
                $player->sendMessage($replacer->replace(
                $this->resource->get('broadcastVoteParty'),
                [
                    'prefix' => Core201::$prefix,
                    'amount' => $voteToParty - $this->actualVoteAmount
                ]
            ));
            }
        } else {
            foreach (Server::getInstance()->getOnlinePlayers() as $player)
            {
                $player->sendMessage($replacer->replace(
                $this->resource->get('broadcastStart'),
                [
                    'prefix' => Core201::$prefix,
                ]
            ));
            }
            $this->setLastVoteAmount($voteAmount);
			$this->actualVoteAmount = 0;
            $items = array_map(function ($idMetaAmount){
                $idMetaAmount = explode(':', $idMetaAmount);
                return Item::get($idMetaAmount[0], $idMetaAmount[1],$idMetaAmount[2]);
            }, $this->resource->get('items'));
            foreach (Server::getInstance()->getOnlinePlayers() as $player)
            {
                $player->getInventory()->addItem(...$items);
            }
        }
        $this->resetTimer();
    }

    public function getLastVoteAmount()
    {
        $result = $this->db->query('SELECT voteAmount FROM voteParty WHERE id = 0;');
        $resultArr = $result->fetchArray(SQLITE3_ASSOC);
        return $resultArr['voteAmount'] ?? 0;
    }

    public function getActualVoteAmount(){
		return $this->actualVoteAmount;
	}

    public function getVoteAmountToStart(){
		return $this->resource->get('voteAmountToParty');
	}

    private function setLastVoteAmount(int $voteAmount)
    {
        $result = $this->db->prepare('INSERT OR REPLACE INTO voteParty (id, voteAmount) VALUES (:id, :voteAmount);');
        $result->bindValue(':id', 0);
        $result->bindValue(':voteAmount', $voteAmount);
        $result->execute();
    }

    private function resetTimer(){
        $this->timer = $this->resource->get('timerToBroadcast');
    }
}
