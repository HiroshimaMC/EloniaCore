<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Bank;
use EloniaCore\EloniaSkyBlock\Skyblock;

class BankCommand extends SkyblockCommand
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
        return "bank";
    }

    public function getAliases(): array
    {
        return ["money"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()){
            Bank::Bank($elonien->getPlayer(), $elonien->getIsland());
        }else{
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NEED-ISLAND"));
        }
    }
}