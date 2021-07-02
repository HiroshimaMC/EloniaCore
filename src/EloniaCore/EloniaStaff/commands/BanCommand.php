<?php


namespace EloniaCore\EloniaStaff\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaGroups\Groups;
use EloniaCore\EloniaStaff\Staff;
use pocketmine\command\CommandSender;
use pocketmine\command\defaults\VanillaCommand;
use pocketmine\Player;

class BanCommand extends VanillaCommand
{
    public function __construct($name)
    {
        parent::__construct($name,
            "%pocketmine.command.ban.description",
            "%pocketmine.command.ban.usage",
            ["tempban"]
        );
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player) {
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "ban.command")) {
                Staff::TempBanUI($sender);
            }
        }
    }
}