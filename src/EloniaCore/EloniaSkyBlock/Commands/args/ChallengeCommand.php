<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Challenge;
use EloniaCore\EloniaSkyBlock\Forms\Create;
use EloniaCore\EloniaSkyBlock\Skyblock;

class ChallengeCommand extends \EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand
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
        return "challenge";
    }

    public function getAliases(): array
    {
        return ["ch"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()) {
            Challenge::Challenge($elonien->getPlayer(), $elonien->getIsland());
        }else{
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NEED-ISLAND"));
        }
    }

}