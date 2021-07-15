<?php


namespace EloniaCore\EloniaBox;


use EloniaCore\EloniaBox\commands\BoxCommand;
use EloniaCore\EloniaBox\commands\RemoveBoxCommand;
use EloniaCore\EloniaBox\Entities\BoxEntity;
use EloniaCore\EloniaBox\Listeners\BoxListener;
use EloniaCore\EloniaCore;
use pocketmine\entity\Entity;
use pocketmine\entity\Skin;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\ByteArrayTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\utils\Config;

class Box
{
    private EloniaCore $core;

	/**
	 * @var Config
	 */
	private Config $boxConfig;

	private $onRemoveBoxPlayer = [];


	public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        Entity::registerEntity(BoxEntity::class, true, ["box"]);
        $this->initData();
        $core->getServer()->getPluginManager()->registerEvents(new BoxListener(), $core);
        $core->getServer()->getCommandMap()->register('box', new BoxCommand());
        $core->getServer()->getCommandMap()->register('box', new RemoveBoxCommand());
    }

    private function initData(): void
    {
        $path = "EloniaData/Box/";
        @mkdir($this->core->getFile() . '../../' . $path);
        $this->boxConfig = new Config($this->core->getFile() . '../../' . $path . 'boxConfig.yml');
    }


    /**
     * @return EloniaCore
     */
    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    public function save(): void
    {
    	//todo
        //foreach (Server::getInstance()->getLevelByName("Lobby")->getEntities() as $entity){
        //    if ($entity instanceof BoxEntity) {
        //        $entity->kill();
        //    }
        //}
    }

    public function isOnRemoveBox(string $player){
    	return isset($this->onRemoveBoxPlayer[$player]);
	}

	public function setOnRemoveBox(string $player){
    	$this->onRemoveBoxPlayer[$player] = true;
	}

	public function cancelOnRemovebox(string $player){
    	unset($this->onRemoveBoxPlayer[$player]);
	}


    public static function createBaseNBT(Player $player): CompoundTag
    {
        $nbt = Entity::createBaseNBT($player, null, $player->getYaw(), $player->getPitch());
        $path = "EloniaData/skin/";
        $img = imagecreatefrompng($path."box.png");
        $byte = "";
        for($y = 0, $height = imagesy($img); $y < $height; $y++) {
            for ($x = 0, $width = imagesx($img); $x < $width; $x++) {
                $color = imagecolorat($img, $x, $y);
                $byte .= pack("c", ($color >> 16) & 0xFF) //red
                    . pack("c", ($color >> 8) & 0xFF) //green
                    . pack("c", $color & 0xFF) //blue
                    . pack("c", 255 - (($color & 0x7F000000) >> 23)); //alpha
            }
        }
        $skin = new Skin("BoxSkin", $byte, "", "geometry.box", file_get_contents($path."box.json"));
        $nbt->setTag(new CompoundTag("Skin", [
            new StringTag("Name", $skin->getSkinId()),
            new ByteArrayTag("Data", $skin->getSkinData()),
            new ByteArrayTag("CapeData", $skin->getCapeData()),
            new StringTag("GeometryName", $skin->getGeometryName()),
            new ByteArrayTag("GeometryData", $skin->getGeometryData())
        ]));
        return $nbt;
    }

	/**
	 * @return Config
	 */
	public function getBoxConfig() : Config{
		return $this->boxConfig;
	}


}