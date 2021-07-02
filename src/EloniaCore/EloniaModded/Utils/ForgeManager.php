<?php


namespace EloniaCore\EloniaModded\Utils;

use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaModded\Blocks\Forge;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Tasks\AssemblageTask;
use EloniaCore\EloniaModded\Tasks\SmeltTask;
use pocketmine\block\BlockFactory;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\utils\Config;

/** 3 boutons => "Alimenter", "Fondre un fragment", "Assembler"
 * Alimenter => bouton qui permet d'ajouter un sceau de lave, une fois à 5 la forge sera alimenter pour faire fondre un fragment
 * Assembler => bouton qui donne la liste des items qui s'assemble, en cliquant sur l'item il y aura la liste des composant
 * Fondre un fragment => le joueur choisira son fragment, et si la forge est alimenter il pourra récupérer une goute de mercure dans 4H;
 */
class ForgeManager
{
    private array $ItemDone = [];
    private array $ItemCraft = [];
    private array $Alimenter = [];
    private array $CraftsForge = ["moule-ingot" => "Moule à Lingot", "stick-reinforced" => "Stick Renforcé", "mercure-plastron" => "Plastron en Mercure", "mercure-leggings" => "Jambière en Mercure", "mercure-helmet" => "Casque en Mercure", "mercure-boots" => "Bottes en Mercure", "mercure-sword" => "Epee en Mercure", "mercure-pickaxe" => "Pioche en Mercure", "mercure-axe" => "Hache en Mercure", "mercure-hammer" => "Marteau Magnétique"];
    private array $AssemblageCraft = [];
    private array $Upgrade = [];

    public function __construct(Modded $modded)
    {
        BlockFactory::registerBlock(new Forge(), true);
        $this->load();
    }

    public function addLavaBucket(Player $player): void
    {
        if (isset($this->Alimenter[$player->getName()])){
            $this->Alimenter[$player->getName()] = $this->Alimenter[$player->getName()]+1;
        }else{
            $this->Alimenter[$player->getName()] = 1;
        }
    }

    public function getLavaBucket(Player $player): int
    {
        if (isset($this->Alimenter[$player->getName()])){
            return $this->Alimenter[$player->getName()];
        }else{
            return 0;
        }
    }

    public function getStatus(Player $player): string
    {
        if (isset($this->ItemCraft[$player->getName()])){
            $time = $this->getTimeRemaining($player, $this->getItemLoad($player)[0] ?? 0);
            return "{$time} minutes restante";
        }
        if ($this->getLavaBucket($player) < 5){
            return "Alimentation requise";
        }else{
            return "Alimenter !";
        }
    }

    public function getTimeRemaining(Player $player, int $number): int
    {
        $timex = $number;
        if ($timex === 0){
            return 0;
        }
        $diff = abs($timex - time());
        $retour = array();

        $tmp = $diff;
        $retour['second'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['second']) /60 );
        $retour['minute'] = $tmp % 60;

        $tmp = floor( ($tmp - $retour['minute'])/60 );
        $retour['hour'] = $tmp % 24;

        $tmp = floor( ($tmp - $retour['hour'])  /24 );
        $retour['day'] = $tmp;

        return $retour["minute"];
    }

    public function getItemDone(Player $player): array
    {
        return $this->ItemDone[$player->getName()] ?? [];
    }

    public function getItemLoad(Player $player): array
    {
        return $this->ItemCraft[$player->getName()] ?? [];
    }

    public function removeItemDone(Player $player, int $count): void
    {
        unset($this->ItemDone[$player->getName()][$count]);
    }

    public function removeItemLoad(Player $player, int $time): void
    {
        $itemvalue = 0;
        $count = 0;
        foreach ($this->ItemCraft[$player->getName()] as $item){
            if ($item === $time) $count = $itemvalue; else $itemvalue++;
        }
        unset($this->ItemCraft[$player->getName()][$count]);
        if ($this->getItemLoad($player) === []) unset($this->ItemCraft[$player->getName()]);
        $this->addItemDone($player);
    }

    public function addItemLoad(Player $player): void
    {
        $timeupgrade = $this->getUpgrade($player)["time"];
        if (isset($this->ItemCraft[$player->getName()])) {
            $iteminreload = $this->ItemCraft[$player->getName()];
            $iteminreload[count($this->ItemCraft[$player->getName()])+1] = time()+20*60*$timeupgrade;
            $this->ItemCraft[$player->getName()] = $iteminreload;
        } else {
            $this->ItemCraft[$player->getName()] = [0 => time()+20*60*$timeupgrade];
        }
        EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new SmeltTask($this, $player, time()+20*60), 20*60*$timeupgrade);
        unset($this->Alimenter[$player->getName()]);
    }

    public function addItemDone(Player $player): void
    {
        if (isset($this->ItemDone[$player->getName()])) {
            $iteminreload = $this->ItemDone[$player->getName()];
            $iteminreload[] = count($this->ItemDone[$player->getName()]);
            $this->ItemDone[$player->getName()] = $iteminreload;
        } else {
            $this->ItemDone[$player->getName()] = [0];
        }
    }

    public function getAssemblagesCrafts(): array
    {
        return $this->CraftsForge;
    }

    public function getAssemblageContent(Player $player, $data): array
    {
        switch ($data){
            case "moule-ingot":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["moule-ingot"]; else $time = 30;
                return ["name" => "Moule à Lingot", "necessity" => "\n   - 8x Planche de bois\n   - 3x Stick Renforcé", "time" => $time, "status" => $status];
            case "stick-reinforced":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["stick-reinforced"]; else $time = 20;
                return ["name" => "Stick Renforcé", "necessity" => "\n   - 32x bâtons\n   - 16x Ficelles", "time" => $time, "status" => $status];
            case "mercure-plastron":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-plastron"]; else $time = 40;
                return ["name" => "Plastron en Mercure", "necessity" => "\n   - 8x lingots de Mercure", "time" => $time, "status" => $status];
            case "mercure-leggings":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-leggings"]; else $time = 35;
                return ["name" => "Jambière en Mercure", "necessity" => "\n   - 7x lingots de Mercure", "time" => $time, "status" => $status];
            case "mercure-helmet":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-helmet"]; else $time = 20;
                return ["name" => "Casque en Mercure", "necessity" => "\n   - 5x lingots de Mercure", "time" => $time, "status" => $status];
            case "mercure-boots":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-boots"]; else $time = 15;
                return ["name" => "Bottes en Mercure", "necessity" => "\n   -  4x lingots de Mercure", "time" => $time, "status" => $status];
            case "mercure-sword":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-sword"]; else $time = 10;
                return ["name" => "Epee en Mercure", "necessity" => "\n   -  2x lingots de Mercure\n   - 1x Stick Renforcé", "time" => $time, "status" => $status];
            case "mercure-pickaxe":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-pickaxe"]; else $time = 12;
                return ["name" => "Pioche en Mercure", "necessity" => "\n   -  3x lingots de Mercure\n   - 2x Stick Renforcé", "time" => $time, "status" => $status];
            case "mercure-axe":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-axe"]; else $time = 12;
                return ["name" => "Hache en Mercure", "necessity" => "\n   -  3x lingots de Mercure\n   - 2x Stick Renforcé", "time" => $time, "status" => $status];
            case "mercure-hammer":
                $status = $this->getStatusAssemblage($player, $data);
                if ($status) $time = $this->AssemblageCraft[$player->getName()]["mercure-hammer"]; else $time = 30;
                return ["name" => "Hache en Mercure", "necessity" => "\n   -  5x lingots de Mercure\n   - 1x Stick Renforcé\n   - 1x Sceau de Mana", "time" => $time, "status" => $status];
        }
    }

    private function getStatusAssemblage(Player $player, $data): bool
    {
        return isset($this->AssemblageCraft[$player->getName()][$data]);
    }

    public function AssembleItem(Player $player, $dataCraft): void
    {
        switch ($dataCraft){
            case "moule-ingot":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*30);
                $player->sendMessage("§f[§gE§f] Votre Moule à lingot est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*30);
                break;
            case "stick-reinforced":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*20);
                $player->sendMessage("§f[§gE§f] Votre Stick Renforcé est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*20);
                break;
            case "mercure-plastron":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*40);
                $player->sendMessage("§f[§gE§f] Votre Plastron en Mercure est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*40);
                break;
            case "mercure-leggings":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*35);
                $player->sendMessage("§f[§gE§f] Vos Jambières en Mercure est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*35);
                break;
            case "mercure-helmet":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*20);
                $player->sendMessage("§f[§gE§f] Votre Casque en Mercure est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*20);
                break;
            case "mercure-boots":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*15);
                $player->sendMessage("§f[§gE§f] Vos Bottes en Mercure est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*15);
                break;
            case "mercure-sword":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*10);
                $player->sendMessage("§f[§gE§f] Votre Epee en Mercure est en entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*10);
                break;
            case "mercure-pickaxe":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*12);
                $player->sendMessage("§f[§gE§f] Votre Pioche en Mercure est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*12);
                break;
            case "mercure-axe":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*12);
                $player->sendMessage("§f[§gE§f] Votre Hache en Mercure est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*12);
                break;
            case "mercure-hammer":
                if (!$this->hasMaterial($player, $dataCraft)) {
                    $player->sendMessage("§f[§gE§f] Vous n'avez pas tout les items nécessaires !");
                    return;
                }
                $this->setInAssemblage($player, $dataCraft, time()+60*30);
                $player->sendMessage("§f[§gE§f] Votre Marteau Magnétique est entrain de s'assembler.");
                EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new AssemblageTask($this, $player, $dataCraft), 20*60*30);
                break;
        }
    }

    private function hasMaterial(Player $player, $dataCraft): bool
    {
        switch ($dataCraft){
            case "moule-ingot":
                $planks = false;
                $stick = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === Item::WOODEN_PLANKS && $item->getCount() > 7) $planks = true;
                    if ($item->getId() === Item::PRISMARINE_SHARD && $item->getCount() > 2) $stick = true;
                }
                if (!$planks or !$stick) return false;
                $player->getInventory()->removeItem(Item::get(Item::WOODEN_PLANKS, 0, 8));
                $player->getInventory()->removeItem(Item::get(Item::PRISMARINE_SHARD, 0, 3));
                return true;
            case "stick-reinforced":
                $string = false;
                $sticks = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === Item::STRING && $item->getCount() > 15) $string = true;
                    if ($item->getId() === Item::STICK && $item->getCount() > 31) $sticks = true;
                }
                if (!$string or !$sticks) return false;
                $player->getInventory()->removeItem(Item::get(Item::STRING, 0, 16));
                $player->getInventory()->removeItem(Item::get(Item::STICK, 0, 32));
                return true;
            case "mercure-plastron":
                $mercure = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 7) $mercure = true;
                }
                if (!$mercure) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 8));
                return true;
            case "mercure-leggings":
                $mercure = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 6) $mercure = true;
                }
                if (!$mercure) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 7));
                return true;
            case "mercure-helmet":
                $mercure = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 4) $mercure = true;
                }
                if (!$mercure) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 5));
                return true;
            case "mercure-boots":
                $mercure = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 3) $mercure = true;
                }
                if (!$mercure) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 4));
                return true;
            case "mercure-sword":
                $mercure = false;
                $sticks = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 1) $mercure = true;
                    if ($item->getId() === Item::PRISMARINE_SHARD && $item->getCount() > 0) $sticks = true;
                }
                if (!$mercure or !$sticks) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 2));
                $player->getInventory()->removeItem(Item::get(Item::PRISMARINE_SHARD, 0, 1));
                return true;
            case "mercure-pickaxe":
            case "mercure-axe":
                $mercure = false;
                $sticks = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 2) $mercure = true;
                    if ($item->getId() === Item::PRISMARINE_SHARD && $item->getCount() > 1) $sticks = true;
                }
                if (!$mercure or !$sticks) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 3));
                $player->getInventory()->removeItem(Item::get(Item::PRISMARINE_SHARD, 0, 2));
                return true;
            case "mercure-hammer":
                $mercure = false;
                $sticks = false;
                $sceau = false;
                foreach ($player->getInventory()->getContents(false) as $item){
                    if ($item->getId() === 415 && $item->getCount() > 4) $mercure = true;
                    if ($item->getId() === Item::PRISMARINE_SHARD && $item->getCount() > 0) $sticks = true;
                    if ($item->getId() === Item::PRISMARINE_SHARD && $item->getDamage() === 5 && $item->getCount() > 0) $sceau = true;
                }
                if (!$mercure or !$sticks or !$sceau) return false;
                $player->getInventory()->removeItem(Item::get(415, 0, 5));
                $player->getInventory()->removeItem(Item::get(Item::PRISMARINE_SHARD, 0, 1));
                $player->getInventory()->removeItem(Item::get(Item::BUCKET, 5, 1));
                return true;
        }
        return false;
    }

    private function setInAssemblage(Player $player, $dataCraft, int $time): void
    {
        unset($this->Alimenter[$player->getName()]);
        if (isset($this->AssemblageCraft[$player->getName()])){
            $data = $this->AssemblageCraft[$player->getName()];
            $data[$dataCraft] = $time;
            $this->AssemblageCraft[$player->getName()] = $data;
        }else{
            $this->AssemblageCraft[$player->getName()] = [$dataCraft => $time];
        }
    }

    public function sendAssemblage(Player $player, $dataCraft): void
    {
        switch ($dataCraft){
            case "moule-ingot":
                $player->getInventory()->addItem(Item::get(Item::EMPTY_MAP, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Moule à Lingot !");
                break;
            case "stick-reinforced":
                $player->getInventory()->addItem(Item::get(Item::PRISMARINE_SHARD, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Stick renforcé !");
                break;
            case "mercure-plastron":
                $player->getInventory()->addItem(Item::get(Item::GOLD_CHESTPLATE, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Plastron en Mercure !");
                break;
            case "mercure-leggings":
                $player->getInventory()->addItem(Item::get(Item::GOLD_LEGGINGS, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Jambières en Mercure !");
                break;
            case "mercure-helmet":
                $player->getInventory()->addItem(Item::get(Item::GOLD_HELMET, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Casque en Mercure!");
                break;
            case "mercure-boots":
                $player->getInventory()->addItem(Item::get(Item::GOLD_BOOTS, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez vos Bottes en Mercure !");
                break;
            case "mercure-sword":
                $player->getInventory()->addItem(Item::get(Item::GOLD_SWORD, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Epée en Mercure !");
                break;
            case "mercure-pickaxe":
                $player->getInventory()->addItem(Item::get(Item::GOLD_PICKAXE, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Pioche en Mercure !");
                break;
            case "mercure-axe":
                $player->getInventory()->addItem(Item::get(Item::GOLD_AXE, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Hache en Mercure !");
                break;
            case "mercure-hammer":
                $player->getInventory()->addItem(Item::get(Item::GOLD_SHOVEL, 0, 1));
                unset($this->AssemblageCraft[$player->getName()][$dataCraft]);
                $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Marteau Magnétique !");
                break;

        }
    }

    public function getForgeAmelioration(Player $player): int
    {
        return $this->Upgrade[$player->getName()] ?? 1;
    }

    public function getInfoUpgrade(Player $player): array
    {
        switch ($this->Upgrade[$player->getName()] ?? 1){
            case 1:
                return ["price" => 420000, "nombre" => 6, "time" => 15];
            case 2:
                return ["price" => 650000, "nombre" => 9, "time" => 10];
            case 3:
                return ["price" => 930000, "nombre" => 12, "time" => 5];
        }
        return [];
    }

    public function upgrade(Player $player): void
    {
        if (Economy::getMoneyMember($player) >= $this->getInfoUpgrade($player)["price"]){
            Economy::remMoneyMember($player->getName(), $this->getInfoUpgrade($player)["price"]);
            $this->Upgrade[$player->getName()] = $this->getForgeAmelioration($player)+1;
            $player->sendMessage("[§gE§f] La forge a été améliorée au niveau supérieur.");
        }else $player->sendMessage("§f[§gE§f] Vous n'avez pas les fonds nécessaire.");
    }

    public function getUpgrade(Player $player): array
    {
        switch ($this->Upgrade[$player->getName()] ?? 1) {
            case 1:
                return ["count" => 3, "time" => 20];
            case 2:
                return ["count" => 6, "time" => 15];
            case 3:
                return ["count" => 9, "time" => 10];
            case 4:
                return ["count" => 12, "time" => 5];
        }
    }

    public function save(): void
    {
        $upgrade = new Config(EloniaCore::getInstance()->getDataFolder()."Modded/data/upgrade.json", Config::JSON);
        $upgrade->setAll($this->Upgrade);
        $upgrade->save();

        $done = [];
        foreach ($this->ItemDone as $item => $value){
            $done[$item] = $value;
        }
        foreach ($this->ItemCraft as $item => $value){
            $done[$item] = $value;
    }
        $craft = new Config(EloniaCore::getInstance()->getDataFolder()."Modded/data/done.json", Config::JSON);
        $craft->setAll($done);
        $craft->save();

        $assemblage = new Config(EloniaCore::getInstance()->getDataFolder()."Modded/data/assemblage.json", Config::JSON);
        $assemblage->setAll($this->AssemblageCraft);
        $assemblage->save();
    }

    public function load(): void
    {
        $this->Upgrade = json_decode(file_get_contents(EloniaCore::getInstance()->getDataFolder()."Modded/data/upgrade.json"), true);
        $this->ItemDone = json_decode(file_get_contents(EloniaCore::getInstance()->getDataFolder()."Modded/data/done.json"), true);
        $this->AssemblageCraft = json_decode(file_get_contents(EloniaCore::getInstance()->getDataFolder()."Modded/data/assemblage.json"), true);
    }
}