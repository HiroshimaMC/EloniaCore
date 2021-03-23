<?php


namespace EloniaCore;


use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaTranslate\Translate;
use pocketmine\plugin\PluginBase;

class EloniaCore extends PluginBase
{
    /**
     * @var EloniaCore
     */
    private static EloniaCore $instance;

    /**
     * @var Skyblock
     */
    private Skyblock $skyblock;

    /**
     * @var Translate
     */
    private Translate $translate;


    public function onEnable(): void
    {
        self::$instance = $this;
        #$this->skyblock = new Skyblock($this);
        $this->translate = new Translate($this);
    }

    /**
     * @return EloniaCore
     */
    public static function getInstance(): EloniaCore
    {
        return self::$instance;
    }

    /**
     * @return Skyblock
     */
    public function getSkyblock(): Skyblock
    {
        return $this->skyblock;
    }

    /**
     * @return Translate
     */
    public function getTranslate(): Translate
    {
        return $this->translate;
    }
}