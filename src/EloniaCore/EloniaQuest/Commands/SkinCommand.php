<?php


namespace EloniaCore\EloniaQuest\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\entity\Entity;
use pocketmine\entity\Skin;
use pocketmine\Player;
use pocketmine\Server;
use slapper\entities\SlapperHuman;

class SkinCommand extends PluginCommand
{
    private array $skinData;

    public function __construct(EloniaCore $core)
    {
        $this->skinData = [];
        parent::__construct("skin", $core);
        $this->setDescription("test skin");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        //$this->buildImage();
        if ($sender instanceof Player) {
            $level = Server::getInstance()->getLevelByName("Lobby");
            $count = 0;
            $count2 = 0;
            $tilecount = 0;
            foreach ($level->getEntities() as $entity) {
                if ($entity instanceof SlapperHuman) {
                    $count++;
                }else{
                    $entity->flagForDespawn();
                    $count2++;
                }
                /*$nbt = Entity::createBaseNBT($sender->asVector3(), null, $sender->getYaw() ?? 0, $sender->getPitch() ?? 0);
                $skinTag = $sender->namedtag->getCompoundTag("Skin");
                assert($skinTag !== null);
                $nbt->setTag($skinTag);
                $entity = Entity::createEntity("TestSkin", $sender->getLevel(), $nbt);
                $entity->getDataPropertyManager()->setFloat(Entity::DATA_SCALE, 1);
                $entity->setSkin(new Skin("SkinTest", $this->skinData[0], "", "geometry.test", $this->skinData[1]));
                $entity->sendSkin();
                $entity->setNameTag("testSkin");
                $entity->saveNBT();
                $entity->spawnToAll();
                $entity->sendData($entity->getViewers());*/
            }
            EloniaCore::getInstance()->getLogger()->info("Slapper présent => {$level->getName()} ({$count})");
            EloniaCore::getInstance()->getLogger()->info("Entity kill => {$level->getName()} ({$count2})");
            foreach ($level->getTiles() as $tile) {
                    $tilecount++;
                    $tile->close();
                /*$nbt = Entity::createBaseNBT($sender->asVector3(), null, $sender->getYaw() ?? 0, $sender->getPitch() ?? 0);
                $skinTag = $sender->namedtag->getCompoundTag("Skin");
                assert($skinTag !== null);
                $nbt->setTag($skinTag);
                $entity = Entity::createEntity("TestSkin", $sender->getLevel(), $nbt);
                $entity->getDataPropertyManager()->setFloat(Entity::DATA_SCALE, 1);
                $entity->setSkin(new Skin("SkinTest", $this->skinData[0], "", "geometry.test", $this->skinData[1]));
                $entity->sendSkin();
                $entity->setNameTag("testSkin");
                $entity->saveNBT();
                $entity->spawnToAll();
                $entity->sendData($entity->getViewers());*/
            }
            EloniaCore::getInstance()->getLogger()->info("Tile kill => {$level->getName()} ({$tilecount})");
        }
    }

    public function buildImage(): bool{
        $path = "EloniaData/skin/";
        $image = imagecreatefrompng($path . "mug.png");
        $l = (int)@getimagesize($path . "mug.png")[1];
        if(!$l || !$image) return false;
        $bytes = "";
        for($y = 0; $y < $l; $y++){
            for($x = 0; $x < 64; $x++){
                $rgba = @imagecolorat($image, $x, $y);
                $a = ((~((int)($rgba >> 24))) << 1) & 0xff;
                $r = ($rgba >> 16) & 0xff;
                $g = ($rgba >> 8) & 0xff;
                $b = $rgba & 0xff;
                $bytes .= chr($r) . chr($g) . chr($b) . chr($a);
            }
        }
        @imagedestroy($image);
        $this->skinData = [$bytes, file_get_contents($path . "mug.geo.json")];
        var_dump($this->skinData);
        return true;
    }
}