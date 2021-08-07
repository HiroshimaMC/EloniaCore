<?php


namespace EloniaCore\EloniaGroups\Listeners;


use EloniaCore\EloniaGroups\Groups;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerPreLoginEvent;

class GroupsListener implements Listener
{

    /**
     * @var Groups
     */
    private Groups $manager;

    public function __construct(Groups $groups)
    {
        $this->manager = $groups;
    }

    public function loginPlayer(PlayerPreLoginEvent $ev)
    {
        $permsManager = $this->manager;
        $pl = $ev->getPlayer();
        if (!$permsManager->checkPlayerFileExist($pl)){
            $permsManager->createPlayerFile($pl);
        }
    }
}