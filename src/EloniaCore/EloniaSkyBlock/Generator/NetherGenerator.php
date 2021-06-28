<?php


namespace EloniaCore\EloniaSkyBlock\Generator;


use pocketmine\block\Block;
use pocketmine\level\biome\Biome;
use pocketmine\level\generator\Generator;
use pocketmine\math\Vector3;

class NetherGenerator extends Generator
{
    private array $options;

    public function getName(): string
    {
        return "nethergenerator";
    }

    public function __construct(array $settings = [])
    {
        $this->options = $settings;
    }

    public function getSettings(): array
    {
        return [];
    }

    /**
     * @return array
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    public function generateChunk(int $chunkX, int $chunkZ): void
    {
        $chunk  = $this->level->getChunk($chunkX, $chunkZ);
        $biome = Biome::getBiome(Biome::HELL);
        for($x = 0; $x < 16; ++$x) {
            for ($z = 0; $z < 16; ++$z) {
                $chunk->setBiomeId($x, $z, $biome->getId());
                for ($y = 0; $y < 256; ++$y) {
                    $chunk->setBlockId($x, $y, $z, Block::AIR);
                }
            }
        }
    }

    public function populateChunk(int $chunkX, int $chunkZ): void
    {
        // -_- nop
    }

    public function getSpawn(): Vector3
    {
        return new Vector3(0, 65, 0);
    }

}