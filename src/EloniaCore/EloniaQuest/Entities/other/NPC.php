<?php


namespace EloniaCore\EloniaQuest\Entities\other;


use libs\brokiem\snpc\entity\BaseNPC;
use libs\brokiem\snpc\entity\CustomHuman;
use libs\brokiem\snpc\manager\emote\EmoteIds;
use pocketmine\entity\Entity;
use pocketmine\entity\Human;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\level\Level;
use pocketmine\level\Position;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\EmotePacket;
use pocketmine\Player;
use pocketmine\Server;

class NPC extends CustomHuman
{
    public $chat = null;
    private $lastEmote = 20.0;
    /**
     * @var CompoundTag
     */
    private CompoundTag $nbt;

    private string $checkpointId;

    public function __construct(Level $level, CompoundTag $nbt, $chat = null){//?BaseChat
        $this->nbt = $nbt;
        parent::__construct($level, $nbt);
        $this->setChat($chat);
        $this->saveNBT();
    }
    
    public function getCheckpointId(): string 
    {
        return $this->nbt->getString("CheckpointId");
    }

    /**
     * @param string $checkpointId
     */
    public function setCheckpointId(string $checkpointId): void
    {
        $this->nbt->setString("CheckpointId", $checkpointId);
    }

    protected function initEntity(): void{
        parent::initEntity();

        $this->setChatEnable(true);
    }

    public function setChatEnable(bool $enable){
        $this->propertyManager->setByte(self::DATA_HAS_NPC_COMPONENT, (int) $enable);
    }

    public function isChatEnable(): bool{
        return (bool) ($this->propertyManager->getByte(self::DATA_HAS_NPC_COMPONENT));
    }

    public function setText(string $text){
        $this->propertyManager->setString(self::DATA_INTERACTIVE_TAG, $text);
    }

    public function getText(): string{
        return $this->propertyManager->getString(self::DATA_INTERACTIVE_TAG);
    }

    public function setChat($chat){//?BaseChat
        $this->chat = $chat;
        if($chat !== null){
            $this->setText($chat->getContents());
            #$this->setNameTag($chat->getTitle());
            $this->setActionJson($chat->getActionJson());
        }
        $this->saveNBT();
    }

    public function getChat(){//: ?BaseChat
        return $this->chat;
    }

    public function setActionJson(string $json){//
        $this->propertyManager->setString(self::DATA_NPC_ACTIONS, $json);
    }

    public function getActionJson(): string{//
        return $this->propertyManager->getString(self::DATA_NPC_ACTIONS);
    }

    public function getName(): string{
        return "NPC";
    }

    protected function sendSpawnPacket(Player $player): void{
        parent::sendSpawnPacket($player);
    }

    public static function create(Vector3 $pos, ?Level $level, $chat, string $name, Player $player, string $checkpointID): self{
        if($pos instanceof Position){
            $level = $pos->getLevel();
        }
        $nbt = self::createBaseNBT($pos, null, lcg_value() * 360, 0);
        $inventoryTag = $player->namedtag->getListTag("Inventory");
        assert($inventoryTag !== null);
        $nbt->setTag(clone $inventoryTag);
        $skinTag = $player->namedtag->getCompoundTag("Skin");
        assert($skinTag !== null);
        $nbt->setTag(clone $skinTag);
        $nbt->setString("CheckpointId", $checkpointID);
        $entity = new static($level, $nbt, $chat);
        $entity->setNameTag($name);
        return $entity;
    }

    public function onUpdate(int $currentTick): bool{
        if((20.0 + $this->lastEmote) > microtime(true)){
            return parent::onUpdate($currentTick);
        }

        $this->lastEmote = microtime(true);

        $pk = EmotePacket::create($this->getId(), EmoteIds::WAVE, 0);
        Server::getInstance()->broadcastPacket($this->getViewers(), $pk);
        return parent::onUpdate($currentTick);
    }

    public function handleResponse(Player $player, ?int $response){
        $chat = $this->getChat();
        if($chat !== null){
            $chat->handleResponse($player, $response);
        }
    }

    public function attack(EntityDamageEvent $source): void{
        if($source->getCause() === EntityDamageEvent::CAUSE_VOID){
            parent::attack($source);
        }
    }

}