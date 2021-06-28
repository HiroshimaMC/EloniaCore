<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Members;
use EloniaCore\EloniaSkyBlock\Skyblock;

class MembersCommand extends SkyblockCommand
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
        return "members";
    }

    public function getAliases(): array
    {
        return ["players", "membre", "member", "membres", "ban", "kick"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()) {
            Members::MembersList($elonien->getPlayer(), $elonien->getIsland());
        }else{
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "YOU-NEED-ISLAND"));
        }
    }
}