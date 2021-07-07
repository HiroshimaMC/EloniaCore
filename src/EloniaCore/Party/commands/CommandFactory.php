<?php

namespace EloniaCore\Party\commands;

use EloniaCore\EloniaCore;
use EloniaCore\Party\commands\dropparty\DropPartyAreaCommand;
use EloniaCore\Party\commands\dropparty\DropPartyCommand;
use EloniaCore\Party\commands\farmparty\FarmPartyCommand;
use EloniaCore\Party\commands\utilities\DessousCommand;
use EloniaCore\Party\Loader;
use pocketmine\utils\Config;

class CommandFactory
{
    /**
     * @var Loader
     */
    private $loader;

    /**
     * @var Config
     */
    private $plugin;

    /**
     * CommandFactory constructor.
     * @param Loader $loader
     * @param Config $plugin
     */
    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $this->plugin = EloniaCore::getInstance()->getPluginConfig();
        $this->init();
    }


    public function init(): void
    {
        $commands = $this->getCommandClass();
        $allCommands = [];
        foreach ($commands as $commandName => $commandInstance)
        {
            $commandInfo = $this->getCommandInfo($commandName);
            if($commandInfo){
                /** @var BaseCommand $commandInstance */
                array_push($allCommands, new $commandInstance(
                    EloniaCore::getInstance(),
                    $commandName,
                    $commandInfo['description'],
                    $commandInfo['usage'],
                    $commandInfo['permission'],
                ));
            } else {
				EloniaCore::getInstance()->alert(
                    "[Core201 | ERROR] The command $commandName cannot be load. Please verify plugin.yml !"
                );
            }
        }
		EloniaCore::getInstance()->getServer()->getCommandMap()->registerAll(
            'Core201', $allCommands
        );
    }

    /**
     * @param string $commandName
     * @return ?array<'description': string, 'usage': string, 'permission': ?string>
     */
    private function getCommandInfo(string $commandName): ?array
    {
        $content = $this->plugin->get('party');
        $target = array_filter($content,
            function ($one) use ($commandName) {
                if(isset($one['commands'][$commandName])) return true;
        });
        if(empty($target)){
            return null;
        }
        $command = array_shift($target);
        return [
            'description' => $command['commands'][$commandName]['description'],
            'usage' => $command['commands'][$commandName]['usage'],
            'permission' => isset($command['commands'][$commandName]['permission']) ? $command['commands'][$commandName]['permission'] : null
        ];
    }

    /**
     * @return string[]
     */
    private function getCommandClass(): array
    {
        return [
            'dropparty' => DropPartyCommand::class,
            'droppartyarea' => DropPartyAreaCommand::class,
            'farmparty' => FarmPartyCommand::class,
            'dessous' => DessousCommand::class
        ];
    }
}