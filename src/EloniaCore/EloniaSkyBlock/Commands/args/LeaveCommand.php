<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;

class LeaveCommand extends SkyblockCommand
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
        return "leave";
    }

    public function getAliases(): array
    {
        return ["quit"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()){
            if ($elonien->getRank() === 3){
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "FOUNDER-NOT-LEAVE"));
            }else{
                $name = $elonien->getName();
                $leftisland = $elonien->getIsland();
                $elonien->setRank(RankIds::MEMBER);
                $elonien->setInChat(false);
                $elonien->setIsland(null);
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "LEFT-ISLAND"));
                $leftisland->sendMessage("§cIslandChat >>§f $name a quitté l'île.");
                $leftisland->remMember($elonien->getOfflineElonien());
                $leftisland->save();
                $elonien->save();
            }
        }else{
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "YOU-NEED-ISLAND"));
        }
    }
}