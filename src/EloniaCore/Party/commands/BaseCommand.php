<?php


namespace EloniaCore\Party\commands;


use EloniaCore\EloniaCore;
use EloniaCore\Party\Loader;
use pocketmine\command\PluginCommand;

abstract class BaseCommand extends PluginCommand
{

    /** @var EloniaCore */
    private $owningPlugin;

    protected const NO_PLAYER = '§cCette commande doit être effectué IG';

    /**
     * BaseCommand constructor.
     * @param Loader $loader
     * @param string $name
     * @param string $description
     * @param string $usage
     * @param string|null $permission
     */
    public function __construct(
        EloniaCore $loader,
        string $name,
        string $description,
        string $usage,
        ?string $permission
    )
    {
        parent::__construct($name, $loader);
        $this->owningPlugin = $loader;
        $this->setDescription($description);
        $this->setUsage($usage);
        if (isset($permission))
            $this->setPermission($permission);
    }

    /**
     * @param string $message
     * @return string
     */
    protected function invalidCommand(string $message): string
    {
        $message = $this->getUsage() . ' ' . $message;
        return $this->getPlugin()->getServer()->getLanguage()->translateString("commands.generic.usage", [$message]);
    }

    /**
     * @return EloniaCore
     */
    public function getPlugin(): EloniaCore
    {
        return $this->owningPlugin;
    }
}