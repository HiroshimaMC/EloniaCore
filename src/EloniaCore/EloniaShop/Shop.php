<?php


namespace EloniaCore\EloniaShop;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaShop\Commands\BoutiqueCommand;
use EloniaCore\EloniaShop\Commands\ShopCommand;
use EloniaCore\EloniaSkyBlock\Utils\ShopManager;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\Server;

class Shop
{
    private EloniaCore $core;

    private array $block;
    private array $decoration;
    private array $teinture;
    private array $nourriture;
    private array $speciaux;
    private array $minerais;
    private array $farm;
    private array $spawner;
    private array $loot;
    /**
     * @var string[]
     */
    private array $category;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $this->initData();
        Server::getInstance()->getCommandMap()->registerAll("Elonia", [
            new ShopCommand($core),
			new BoutiqueCommand($core)
        ]);
        $this->category = ["Block", "Decoration", "Teinture", "Nourriture", "Speciaux", "Minerais", "Farm", "Spawner", "Loot"];
    }

    /**
     * @return string[]
     */
    public function getCategory(): array
    {
        return $this->category;
    }

    private function initData()
    {
        @mkdir("EloniaData/Shop");
        $path = "EloniaData/Shop/";
        $this->block = json_decode(file_get_contents($path."block.json"), true)["item"];
        $this->decoration = json_decode(file_get_contents($path."decoration.json"), true)["item"];
        $this->teinture = json_decode(file_get_contents($path."teinture.json"), true)["item"];
        $this->nourriture = json_decode(file_get_contents($path."nourriture.json"), true)["item"];
        $this->speciaux = json_decode(file_get_contents($path."speciaux.json"), true)["item"];
        $this->minerais = json_decode(file_get_contents($path."minerais.json"), true)["item"];
        $this->farm = json_decode(file_get_contents($path."farm.json"), true)["item"];
        $this->spawner = json_decode(file_get_contents($path."spawner.json"), true)["item"];
        $this->loot = json_decode(file_get_contents($path."loot.json"), true)["item"];

        ShopManager::$block = json_decode(file_get_contents($path."Is-block.json"), true)["item"];
        ShopManager::$farm = json_decode(file_get_contents($path."Is-farm.json"), true)["item"];
        ShopManager::$minerais = json_decode(file_get_contents($path."Is-minerais.json"), true)["item"];
        ShopManager::$loot = json_decode(file_get_contents($path."Is-loot.json"), true)["item"];
    }

    /**
     * @return array
     */
    public function getBlock(): array
    {
        return $this->block;
    }

    /**
     * @return EloniaCore
     */
    public function getCore(): EloniaCore
    {
        return $this->core;
    }

    /**
     * @return array
     */
    public function getSpawner(): array
    {
        return $this->spawner;
    }

    /**
     * @return array
     */
    public function getFarm(): array
    {
        return $this->farm;
    }

    /**
     * @return array
     */
    public function getDecoration(): array
    {
        return $this->decoration;
    }

    /**
     * @return array
     */
    public function getLoot(): array
    {
        return $this->loot;
    }

    /**
     * @return array
     */
    public function getMinerais(): array
    {
        return $this->minerais;
    }

    /**
     * @return array
     */
    public function getNourriture(): array
    {
        return $this->nourriture;
    }

    /**
     * @return array
     */
    public function getSpeciaux(): array
    {
        return $this->speciaux;
    }

    /**
     * @return array
     */
    public function getTeinture(): array
    {
        return $this->teinture;
    }

    public function decodeItem(string $value): array
    {
        $explode = explode(":", $value);
        if (isset($explode[4])) $name = $explode[4]; else $name = Item::get($explode[0], $explode[1])->getName();
        return ["id" => $explode[0], "meta" => $explode[1], "buy" => $explode[2], "sell" => $explode[3], "name" => $name];
    }

    public function getCategoryByName(string $category): array
    {
        switch ($category){
            case "block":
                return $this->getBlock();
            case "decoration":
                return $this->getDecoration();
            case "teinture":
                return $this->getTeinture();
            case "nourriture":
                return $this->getNourriture();
            case "speciaux":
                return $this->getSpeciaux();
            case "minerais":
                return $this->getMinerais();
            case "farm":
                return $this->getFarm();
            case "spawner":
                return $this->getSpawner();
            case "loot":
                return $this->getLoot();
        }
        return $this->getBlock(); // defaullt category
    }

    public function transaction(Player $player, array $item, bool $transaction, int $amount): void
    {
        $inventory = $player->getInventory();
        var_dump($item);
        if ($transaction) { // Vente
            $count = 0;
            foreach ($inventory->getContents() as $content) {
                if ($content->getId() === $item["id"] && $content->getDamage() === $item["meta"]) $count+=$content->getCount();
            }
            if ($count >= $amount) {
                $inventory->removeItem(Item::get($item["id"], $item["meta"], $amount));
                Economy::addMoneyMember($player->getName(), $amount * $item["sell"]);
                $number = $amount * $item["sell"];
                $player->sendMessage("[§gE§f] Vous avez vendu §fx$amount {$item["name"]} pour {$number}.");
            } else $player->sendMessage("§f[§gE§f] Vous n'avez pas la quantité nécessaire."); // pas assez d'item
            return;
        } else { // achat
            $number = $amount * $item["buy"];
            if (Economy::getMoneyMember($player) >= $number){
                $inventory->addItem(Item::get($item["id"], $item["meta"], $amount));
                Economy::remMoneyMember($player->getName(), $number);
                $player->sendMessage("[§gE§f] Vous avez acheter §fx$amount {$item["name"]} pour {$number}.");
            }else $player->sendMessage("§f[§gE§f] Vous n'avez pas l'argent nécessaire.");
        }
    }

    public function isInShop(Item $item): bool
    {
        foreach ($this->getCategory() as $category){
            $cate = $this->getCategoryByName($category);
            foreach ($cate as $value){
                $explode = explode(":", $value);
                if ($item->getId() === $explode[0] && $item->getDamage() === $explode[1]){
                    return true;
                }
            }
        }
        return false;
    }

    public function sell(Player $player, Item $item): int
    {
        $int = 0;
        foreach ($this->getCategory() as $category){
            $cate = $this->getCategoryByName($category);
            foreach ($cate as $value){
                $explode = explode(":", $value);
                if ($item->getId() === $explode[0] && $item->getDamage() === $explode[1]){
                    $int = $item->getCount()*$explode[3];
                    Economy::addMoneyMember($player->getName(), $item->getCount() * $explode[3]);
                }
            }
        }
        return $int;
    }
}