<?php


namespace EloniaCore\Party\managers;


use EloniaCore\Party\IContent;
use EloniaCore\Party\instance\FarmPartyInstance;
use EloniaCore\Party\Loader;
use pocketmine\utils\Config;

class FarmPartyManager
{
    private $id = IContent::FARM_PARTY;

    /**
     * @var Loader
     */
    private $loader;

    /**
     * @var Config
     */
    private $resource;

    /**
     * @var FarmPartyInstance
     */
    private $farmParty;

    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->resource = $loader->getResourceManager()->getResource($this->id);
        $this->farmParty = new FarmPartyInstance($loader);
    }


    /**
     * @return FarmPartyInstance
     */
    public function getFarmParty(): FarmPartyInstance
    {
        return $this->farmParty;
    }

    public function getFarmPartyWorld(): string
    {
        return $this->resource->get('world');
    }

    /**
     * @return Config|null
     */
    public function getResource(): ?Config
    {
        return $this->resource;
    }

}