<?php


namespace EloniaCore\EloniaSkyBlock\Commands;


use EloniaCore\EloniaSkyBlock\Commands\args\AllyCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\BankCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\ChallengeCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\ChatCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\CreateCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\LeaveCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\SchematicCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\IslandSpawn;
use EloniaCore\EloniaSkyBlock\Commands\args\DisbandCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\GoCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\InviteCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\IslandCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\MembersCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\SetSpawnCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\SettingsCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\TopCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\UpgradeCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\ShopCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\VisitCommand;
use EloniaCore\EloniaSkyBlock\Commands\args\WarpCommand;
use EloniaCore\EloniaSkyBlock\Forms\MainUI;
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
        # Admin Command
        $this->registerCommand(new SchematicCommand($this));
        $this->registerCommand(new IslandSpawn($this));
        # Admin Command
        $this->registerCommand(new CreateCommand($this));
        $this->registerCommand(new DisbandCommand($this));
        $this->registerCommand(new GoCommand($this));
        $this->registerCommand(new MembersCommand($this));
        $this->registerCommand(new UpgradeCommand($this));
        $this->registerCommand(new ChallengeCommand($this));
        $this->registerCommand(new InviteCommand($this));
        $this->registerCommand(new SettingsCommand($this));
        $this->registerCommand(new BankCommand($this));
        $this->registerCommand(new IslandCommand($this));
        $this->registerCommand(new VisitCommand($this));
        $this->registerCommand(new TopCommand($this));
        $this->registerCommand(new AllyCommand($this));
        $this->registerCommand(new ChatCommand($this));
        $this->registerCommand(new WarpCommand($this));
        $this->registerCommand(new LeaveCommand($this));
        $this->registerCommand(new SetSpawnCommand($this));
        $this->registerCommand(new ShopCommand($this));
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $elonien = $this->skyblock->getElonienManager()->getElonien($sender);
            if (isset($args[0]) and $this->getCommand($args[0]) != null){
                $this->getCommand(array_shift($args))->onCommand($elonien, $args);
            }else{
                if ($elonien->hasIsland()) {
                    MainUI::MainIsland($sender);
                }else{
                    MainUI::MainNoIsland($sender);
                }
            }
        }else{
            $sender->sendMessage("Commande indisponible, merci de vous rendre en jeux.");
        }
    }

}