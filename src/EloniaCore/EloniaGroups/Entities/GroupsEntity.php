<?php


namespace EloniaCore\EloniaGroups\Entities;


use EloniaCore\EloniaGroups\Groups;
use pocketmine\Player;

class GroupsEntity
{
    /**
     * @var Groups
     */
    private Groups $manager;

    private string $name;

    private array $permissions;
    private string $color;

    public function __construct(Groups $manager, string $name, string $color, array $permissions = [])
    {
        $this->manager = $manager;
        $this->name = $name;
        $this->permissions = $permissions;
        $this->color = $color;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return array
     */
    public function getPermissions(): array
    {
        return $this->permissions;
    }

    public function getPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions);
    }


    /**
     * @param array $permissions
     */
    public function setPermissions(array $permissions): void
    {
        $this->permissions = $permissions;
    }

    public function removePermission(string $permission): void
    {
        unset($this->permissions[$permission]);
    }

    public function addPermission(string $permission): void
    {
        $this->permissions[$permission] = $permission;
    }

    public function save(): void
    {
        $this->manager->saveGroup($this);
    }

    public function getColor(): string
    {
        return $this->color;
    }

}