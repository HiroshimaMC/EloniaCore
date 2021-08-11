<?php


namespace EloniaCore\EloniaGroups\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaGroups\Entities\PlayerEntity;
use EloniaCore\EloniaGroups\Groups;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCreationEvent;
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

    public function createPlayer(PlayerCreationEvent $event): void
    {
        $event->setPlayerClass(PlayerEntity::class);
    }

    public function loginPlayer(PlayerPreLoginEvent $ev)
    {
        $permsManager = $this->manager;
        $pl = $ev->getPlayer();
        $pl->addPermissions(EloniaCore::getInstance()->getGroups()->getPlayerGroup($pl)->getPermissions());
        if (!$permsManager->checkPlayerFileExist($pl)){
            $permsManager->createPlayerFile($pl);
        }
    }
}