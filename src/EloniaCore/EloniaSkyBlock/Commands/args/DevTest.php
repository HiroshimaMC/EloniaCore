<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Generator\GeneratorManager;
use libs\BlockHorizons\libschematic\Schematic;

class DevTest extends SkyblockCommand
{
    /**
     * @var CommandMap
     */
    private CommandMap $map;

    public function __construct(CommandMap $map)
    {
        $this->map = $map;
    }
    public function getName(): string
    {
        return "devtest";
    }

    public function getAliases(): array
    {
        return ["devtest"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        GeneratorManager::generateStarter($elonien->getIsland());
        GeneratorManager::generateAdventurer($elonien->getIsland());
        GeneratorManager::generateExpert($elonien->getIsland());
        GeneratorManager::generateKing($elonien->getIsland());
        GeneratorManager::generateKnight($elonien->getIsland());
        GeneratorManager::generateViking($elonien->getIsland());
        GeneratorManager::generateWarrior($elonien->getIsland());
        GeneratorManager::generateLegend($elonien->getIsland());
        GeneratorManager::generateLord($elonien->getIsland());
        GeneratorManager::generateWizard($elonien->getIsland());
    }

}