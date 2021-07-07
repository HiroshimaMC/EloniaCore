<?php


namespace EloniaCore\Party\managers;


use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;

class ManagerLoader implements IContent
{
    /**
     * @var Loader
     */
    private $loader;

    private $managers = [];

    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->load();
    }

    private function load()
    {
        $managers = [
            self::DROPPARTY => new DropPartyManager($this->getLoader()),
            self::VOTEPARTY => new VotePartyManager($this->getLoader()),
            self::FARM_PARTY => new FarmPartyManager($this->getLoader())

        ];
        foreach ($managers as $reference => $manager) {
            $this->managers[$reference] = $manager;
        }
    }

    /**
     * @return Loader
     */
    public function getLoader(): Loader
    {
        return $this->loader;
    }

    /**
     * @param string $managerName
     * @return Manager|null
     */
    public function getManager(string $managerName)
    {
        return $this->managers[$managerName] ?? null;
    }
}