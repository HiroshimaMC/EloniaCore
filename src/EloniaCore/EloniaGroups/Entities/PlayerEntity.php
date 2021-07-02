<?php


namespace EloniaCore\EloniaGroups\Entities;


use EloniaCore\EloniaCore;
use pocketmine\Player;

class PlayerEntity extends Player
{
    public function addPermissions(array $permissions): void
    {
        foreach ($permissions as $permission){
            $this->addAttachment(EloniaCore::getInstance())->setPermission($permission, true);
            $this->addAttachment(EloniaCore::getInstance(), $permission);
        }
    }

    public function removePermissions(array $permissions): void
    {
        foreach ($permissions as $permission){
            $this->addAttachment(EloniaCore::getInstance())->unsetPermission($permission);
            $this->addAttachment(EloniaCore::getInstance(), $permission);
        }
    }

}