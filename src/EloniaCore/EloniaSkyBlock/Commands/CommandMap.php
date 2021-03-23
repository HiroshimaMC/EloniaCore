<?php


namespace EloniaCore\EloniaSkyBlock\Commands;


use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use EloniaCore\EloniaSkyBlock\Commands\args\HelpCommand;
use pocketmine\command\PluginIdentifiableCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class CommandMap extends Command implements PluginIdentifiableCommand
{
    /**
     * @var Skyblock
     */
    private Skyblock $skyblock;

    private array $commands = [];

    public function __construct(Skyblock $skyblock)
    {
        $this->skyblock = $skyblock;
        parent::__construct("is", "EloniaSkyblock >> Commandes", "/is", ["island", "sb", "is"]);
        Server::getInstance()->getCommandMap()->register("EloniaSkyBlock", $this);
    }

    public function getPlugin(): Plugin
    {
        return $this->skyblock->getCore();
    }

    public function getCommands(): array
    {
        return $this->commands;
    }

    public function getCommand(string $name): ?SkyblockCommand
    {
        $name = strtolower($name);
        foreach($this->commands as $index => $cmd) {
            if(in_array($name, $cmd->getAliases()) or $name == strtolower($cmd->getName())) {
                return $cmd;
            }
        }
        return null;
    }

    public function registerCommand(SkyblockCommand $command): void
    {
        $this->commands[strtolower($command->getName())] = $command;
    }

    public function registerCommands(): void
    {
        $this->registerCommand(new HelpCommand($this));
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $elonien = $this->skyblock->getElonienManager()->getElonien($sender);
            if (isset($args[0]) and $this->getCommand($args[0]) != null){
                $this->getCommand(array_shift($args))->onCommand($elonien, $args);
            }else{
                $this->skyblock->getFormManager()->sendForm("MAIN-UI");
            }
        }else{
            $sender->sendMessage("En jeux ! pas dans la console....");
        }
    }

}