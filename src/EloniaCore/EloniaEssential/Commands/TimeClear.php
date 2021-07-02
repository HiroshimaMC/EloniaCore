<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaEssential\Tasks\ClearLag;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\plugin\Plugin;

class TimeClear extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("timeclear", $core);
        $this->setDescription("Prochain ClearLag");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        $time = ClearLag::getInstance()->second;
        $sender->sendMessage("§f[§gE§f] Le prochain clearlag est dans $time secondes.");
    }

}