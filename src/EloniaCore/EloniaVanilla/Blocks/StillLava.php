<?php

namespace EloniaCore\EloniaVanilla\Blocks;

class StillLava extends Lava {

    /** @var int $id */
    protected $id = self::STILL_LAVA;

    /**
     * @return string
     */
    public function getName(): string{
        return "Still Lava";
    }
}