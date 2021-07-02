<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Invite;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;

class InviteCommand extends SkyblockCommand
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
        return "invite";
    }

    public function getAliases(): array
    {
        return ["inv"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()) {
            if (PermManager::hasPerm($elonien->getPlayer(), "invite")) {
                Invite::Invite($elonien->getPlayer());
            }else{
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
            }
        }else{
            Invite::Invitation($elonien->getPlayer());
        }
    }
}