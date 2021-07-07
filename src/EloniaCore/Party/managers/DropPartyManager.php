<?php


namespace EloniaCore\Party\managers;


use EloniaCore\Party\IContent;
use EloniaCore\Party\instance\DropPartyInstance;
use EloniaCore\Party\Loader;
use pocketmine\utils\Config;

class DropPartyManager
{
    private $id = IContent::DROPPARTY;

    /**
     * @var Loader
     */
    private $loader;

    /**
     * @var Config
     */
    private $db;

    /**
     * @var array
     */
    private $areas = [];

    /**
     * @var DropPartyInstance
     */
    private $dropPartyInstance;

    public const AREAS = 'areas';

    /**
     * DropPartyManager constructor.
     * @param Loader $loader
     */
    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->db = $loader->getDbManager()->getSmallDatabase($this->id);
        $this->areas = $this->db->get(self::AREAS) !== false ? $this->db->get(self::AREAS) : [];
        $this->dropPartyInstance = new DropPartyInstance($loader);
    }

    /**
     * @param string $areaName
     */
    public function addArea(string $areaName)
    {
        array_push($this->areas, $areaName);
        $this->db->set(self::AREAS ,$this->areas);
        $this->db->save();
    }

    /**
     * @param string $areaName
     * @return bool
     */
    public function removeArea(string $areaName): bool
    {
        if(($key = array_search($areaName, $this->areas)) !== false){
            unset($this->areas[$key]);
            $this->db->set(self::AREAS ,$this->areas);
            $this->db->save();
            return true;
        } else
            return false;
    }

    /**
     * @return array
     */
    public function getAreas(): array
    {
        return $this->areas;
    }

    /**
     * @return DropPartyInstance
     */
    public function getDropPartyInstance(): DropPartyInstance
    {
        return $this->dropPartyInstance;
    }

}