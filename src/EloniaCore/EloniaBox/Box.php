<?php


namespace EloniaCore\EloniaBox;


use EloniaCore\EloniaBox\Entities\BoxEntity;
use EloniaCore\EloniaBox\Listeners\BoxListener;
use EloniaCore\EloniaBox\Utils\BoxClass;
use EloniaCore\EloniaCore;
use pocketmine\entity\Entity;
use pocketmine\entity\Skin;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\ByteArrayTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Server;

class Box
{
    private EloniaCore $core;
    private array $box = [];

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        Entity::registerEntity(BoxEntity::class, true, ["box"]);
        $this->initData();
        $core->getServer()->getPluginManager()->registerEvents(new BoxListener(), $core);
    }

    private function initData(): void
    {
        $path = "EloniaData/Box/";
        @mkdir($path);
        foreach (glob("EloniaData/Box/*.*") as $file){
            $data = json_decode(file_get_contents($file), true);
            $class = new BoxClass($data["name"], $data["content"], new Vector3((int)$data["x"], (int)$data["y"], (int)$data["z"]));
            $this->box[$data["name"]] = $class;
        }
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
        foreach (Server::getInstance()->getLevelByName("Lobby")->getEntities() as $entity){
            if ($entity instanceof BoxEntity) {
                $entity->kill();
            }
        }
    }

    /**
     * @return array
     */
    public function getBox(): array
    {
        return $this->box;
    }

    public static function createBaseNBT(Vector3 $vector3): CompoundTag
    {
        $nbt = Entity::createBaseNBT($vector3);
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


}