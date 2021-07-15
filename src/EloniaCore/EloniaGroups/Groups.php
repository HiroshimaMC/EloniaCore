<?php


namespace EloniaCore\EloniaGroups;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaGroups\Commands\SetGroup;
use EloniaCore\EloniaGroups\Entities\GroupsEntity;
use EloniaCore\EloniaGroups\Listeners\GroupsListener;
use pocketmine\OfflinePlayer;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class Groups
{

    /**
     * @var EloniaCore
     */
    private EloniaCore $core;
    private array $groups;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaGroups........§e|");
        Server::getInstance()->getPluginManager()->registerEvents(new GroupsListener($this), $this->core);
        Server::getInstance()->getCommandMap()->register("Elonia", new SetGroup($this->core));
        $this->initData();
        $this->loadGroups();
    }

    private function initData(): void
    {
        @mkdir(EloniaCore::getInstance()->getDataFolder()."Groups");
        @mkdir(EloniaCore::getInstance()->getDataFolder()."Groups/data");
        @mkdir(EloniaCore::getInstance()->getDataFolder()."Groups/data/players");
        @mkdir(EloniaCore::getInstance()->getDataFolder()."Groups/data/groups");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/elonien.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/administrateur.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/développeur.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/fondateur.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/guide.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/modérateur.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/mvp.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/responsable.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/suprême.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/vip.yml");
        EloniaCore::getInstance()->saveResource("Groups/data/groups/you§ftubeur.yml");
    }

    public function checkPlayerFileExist(Player $player): bool
    {
        $DataFolder = $this->core->getDataFolder();
        $name = strtolower($player->getName());
        return file_exists($DataFolder."Groups/data/players/$name.json");
    }

    public function createPlayerFile(Player $player): void
    {
        $DataFolder = $this->core->getDataFolder();
        $name = strtolower($player->getName());
        $data = new Config($DataFolder."Groups/data/players/$name.json", Config::JSON, [
            "name" => $player->getName(),
            "group" => $this->getDefaultGroup(),
        ]);
        $group = $this->getGroup($this->getDefaultGroup());
    }

    public function getPlayerGroup(Player $player): GroupsEntity
    {
        $DataFolder = $this->core->getDataFolder();
        $name = strtolower($player->getName());
        $data = new Config($DataFolder."Groups/data/players/$name.json", Config::JSON);
        return $this->groups[$data->get("group")];
    }

    public function getOfflinePlayerGroup(string $playerName): string{
		$DataFolder = $this->core->getDataFolder();
		if(!file_exists($DataFolder."Groups/data/players/$playerName.json")){
			return $this->getDefaultGroup();
		}
		$data = new Config($DataFolder."Groups/data/players/$playerName.json", Config::JSON);
		return $data->get('group');
	}

    public function setPlayerGroup($player, GroupsEntity $groups): void
    {
        $DataFolder = $this->core->getDataFolder();
        $name = strtolower($player->getName());
        $data = new Config($DataFolder."Groups/data/players/$name.json", Config::JSON);
        $data->set("group", $groups->getName());
        $data->save();
        Server::getInstance()->broadcastMessage("[§gE§f]§f §g{$player->getName()} §fà reçu le grade §g{$groups->getName()} §f!");
    }

    public function hasPermission(Player $player, string $permission): bool
    {
        if (!$player->isOp()) {
            $groups = $this->getPlayerGroup($player);
            return $groups->getPermission($permission);
        }else{
            return true;
        }
    }

    private function getDefaultGroup(): string
    {
        return "Elonien";
    }

    public function openGroups(string $NameGroup, string $color, array $permissions = []): void
    {
        $this->groups[$NameGroup] = new GroupsEntity($this, $NameGroup, $color, $permissions);
    }

    public function getGroup(string $name): ?GroupsEntity
    {
        return $this->groups[$name] ?? null;
    }

    private function loadGroups(): void
    {
        $path = EloniaCore::getInstance()->getDataFolder()."Groups/data/groups";
        $Files = scandir($path, SCANDIR_SORT_NONE);
        foreach ($Files as $file){
            if (pathinfo($path."/$file", PATHINFO_EXTENSION) == "yml") {
                $FileData = new Config($path . "/$file", Config::YAML);
                $this->openGroups($FileData->get("name"), $FileData->get("color"), $FileData->get("permissions"));
            }
        }
    }

    public function saveGroups(): void
    {
        foreach ($this->groups as $group){
            $this->saveGroup($group);
        }
    }

    public function saveGroup(GroupsEntity $groups): void
    {
        $name = strtolower($groups->getName());
        $path = EloniaCore::getInstance()->getDataFolder()."Groups/data/groups";
        $FileData = new Config($path . "/$name.yml", Config::YAML);
        $FileData->set("name", $groups->getName());
        $FileData->set("permissions", $groups->getPermissions());
        $FileData->set("color", $groups->getColor());
        $FileData->save();
    }

    public function getColorGroup(GroupsEntity $group): string
    {
        return $group->getColor();
    }

}