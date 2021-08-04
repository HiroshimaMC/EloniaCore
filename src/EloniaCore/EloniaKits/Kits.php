<?php


namespace EloniaCore\EloniaKits;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaKits\Commands\KitCommand;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\Player;

class Kits
{
    /**
     * @var string[]
     */
    private array $kits;
    /**
     * @var mixed
     */
    private $joueur;
    /**
     * @var mixed
     */
    private $mvp;
    /**
     * @var mixed
     */
    private $youtube;
    /**
     * @var mixed
     */
    private $hebdomadaire;
    /**
     * @var mixed
     */
    private $supreme;
    /**
     * @var mixed
     */
    private $vip;
    /**
     * @var mixed
     */
    private $druide;
    /**
     * @var mixed
     */
    private $archer;
    /**
     * @var mixed
     */
    private $viking;
    private EloniaCore $core;
    /**
     * @var mixed
     */
    private $timing;
    /**
     * @var mixed
     */
    private $mensuel;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaKits..........§e|");
        $core->getServer()->getCommandMap()->register("Elonia", new KitCommand($this->core));
        $this->kits = ["Joueur", "VIP", "MVP", "Supreme", "Youtube", "Hebdomadaire", "Mensuel", "Druide", "Archer", "Viking"];
        $this->initData();
        $this->initSave();
    }

    private function initData(): void
    {
        $path = "EloniaData/Essential/";
        @mkdir($path."Kit");
        $this->joueur = json_decode(file_get_contents($path."Kit/joueur.json"), true);
        $this->vip = json_decode(file_get_contents($path."Kit/vip.json"), true);
        $this->mvp = json_decode(file_get_contents($path."Kit/mvp.json"), true);
        $this->supreme = json_decode(file_get_contents($path."Kit/supreme.json"), true);
        $this->youtube = json_decode(file_get_contents($path."Kit/youtube.json"), true);
        $this->hebdomadaire = json_decode(file_get_contents($path."Kit/hebdomadaire.json"), true);
        $this->mensuel = json_decode(file_get_contents($path."Kit/mensuel.json"), true);
        $this->druide = json_decode(file_get_contents($path."Kit/druide.json"), true);
        $this->archer = json_decode(file_get_contents($path."Kit/archer.json"), true);
        $this->viking = json_decode(file_get_contents($path."Kit/viking.json"), true);
    }

    /**
     * @return string[]
     */
    public function getKits(): array
    {
        return $this->kits;
    }

    /**
     * @return mixed
     */
    public function getHebdomadaire()
    {
        return $this->hebdomadaire;
    }

    /**
     * @return mixed
     */
    public function getJoueur()
    {
        return $this->joueur;
    }

    /**
     * @return mixed
     */
    public function getMvp()
    {
        return $this->mvp;
    }

    /**
     * @return mixed
     */
    public function getSupreme()
    {
        return $this->supreme;
    }

    /**
     * @return mixed
     */
    public function getVip()
    {
        return $this->vip;
    }

    /**
     * @return mixed
     */
    public function getYoutube()
    {
        return $this->youtube;
    }

    /**
     * @return mixed
     */
    public function getMensuel()
    {
        return $this->mensuel;
    }

    /**
     * @return mixed
     */
    public function getDruide()
    {
        return $this->druide;
    }

    /**
     * @return mixed
     */
    public function getArcher()
    {
        return $this->archer;
    }

    /**
     * @return mixed
     */
    public function getViking()
    {
        return $this->viking;
    }


    private function initSave(): void
    {
        $this->timing = json_decode(file_get_contents($this->core->getDataFolder()."kits.json"), true);
    }

    public function save(): void
    {
        file_put_contents($this->core->getDataFolder()."kits.json", json_encode($this->timing));
    }

    public function getStatusFor(Player $player, string $kit): string
    {
        if (EloniaCore::getInstance()->getGroups()->hasPermission($player, "kit.$kit")){
            if (isset($this->timing[$player->getName()])) {
                if (isset($this->timing[$player->getName()][$kit])) {
                    if ($this->timing[$player->getName()][$kit] > time()) {
                        return $this->timeRemaining($this->timing[$player->getName()][$kit]);
                    } else {
                        unset($this->timing[$player->getName()][$kit]);
                        return "§aDisponible";
                    }
                }
            }
            return "§aDisponible";
        }else return "§cBloqué";
    }

    private function timeRemaining(int $kit): string
    {
        $timex = $kit;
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
        if ($retour["day"] != 0 && $retour["hour"] != 0 && $retour["minute"] != 0) return "{$retour["day"]}j, {$retour["hour"]}h, {$retour["minute"]}m";
        if ($retour["hour"] != 0 && $retour["minute"] != 0 ) return "{$retour["hour"]}h, {$retour["minute"]}m";
        if ($retour["minute"] != 0) return "{$retour["minute"]}m";
        return "{$retour["second"]} secondes";
    }

    public function getContenuFor($kit): string
    {
        switch (strtolower($kit)){
            case "joueur":
                return "\n\n§f- §7Outils en pierre (efficacité 3, solidité 2)\n§f- §7Armure en cuir (protection 3, solidité 3)\n§f- §764x Steaks\n§f- §76x diamants\n§f- §71x Pomme dorée";
            case "vip":
                return "\n\n§f- §7Outils en diamants (efficacité 2, solidité 1)\n§f- §7Bottes, casque en diamant et plastron jambière en fer\n§f- §7128x Steaks\n§f- §720x diamants\n§f- §79x Pomme dorée";
            case "mvp":
                return "\n\n§f- §7Outils en diamant (efficacité 3, solidité 3)\n§f- §7Armure en diamant (protection 3, solidité 2)\n§f- §7256x Steaks\n§f- §748x diamants\n§f- §716x Pomme dorée";
            case "youtube":
                return "\n\n§f- §7Outils en diamant (efficacité 3, solidité 3)\n§f- §7Armure en diamant (protection 3, solidité 2)\n§f- §7256x Steaks\n§f- §748x diamants\n§f- §716x Pomme dorée";
            case "supreme":
                return "\n\n§f- §7Outils en diamant (efficacité 4, solidité 3)\n§f- §7Armure en diamant (protection 4, solidité 3)\n§f- §7256x Steaks\n§f- §764x diamants\n§f- §732x Pomme dorée";
            case "hebdomadaire":
                return "\n\n§f- §71 soupe de combat\n§f- §71 clé rare";
            case "mensuel":
                return "\n\n§f- §715 soupe de combat\n§f- §71 clé légendaire";
            case "druide":
                return "\n\n§f- §7Epée en diamant (tranchant 5, solidité 3)\n§f- §7Armure en diamant (protection 3, solidité 3)\n§f- §7Potions de régénération, force, invisibiliter, saut, speed, soin, résistance au feu (Potion Buvable)\n§f- §7Potions de poison, régénération, speed (Potion jetable, lvl 2)\n\n§fCe kit est obtenable seulement dans le §a/boutique\n\n";
            case "archer":
                return "\n\n§f- §7Arc (puissance 7, flame 1, solidité 3, infinité 1)\n§f- §7Armure en diamant (protection 1, solidité 3)\n§f- §7128 flêches\n§f- §764 flêche de poison, speed, soin et régénération\n§f- §710 soupes de combat\n§f- §73 arcs\n§f- §71 elytre\n\n§fCe kit est obtenable seulement dans le §a/boutique\n\n";
            case "viking":
                return "\n\n§f- §7Hache en diamant (tranchant 7, solidité 3, efficacité 5)\n§f- §7Epée en diamant (tranchant 6, solidité 3)\n§f- §7Armure en fer (protection 5, solidité 3)\n§f- §75 potions de force 2\n§f- §710 soupes de combat\n\n§fCe kit est obtenable seulement dans le §a/boutique\n\n";
        }
        return "soon";
    }

    public function claimKit(Player $player, $kit): bool
    {
        if (isset($this->timing[$player->getName()])) {
            if (isset($this->timing[$player->getName()][strtolower($kit)])) {
                if ($this->timing[$player->getName()][strtolower($kit)] > time()) {
                    $timeRemaining = $this->timeRemaining($this->timing[$player->getName()][$kit]);
                    $player->sendMessage("§f[§gE§f] §cVous pourrez réutiliser votre kit dans $timeRemaining");
                    return false;
                } else {
                    $this->giveKit($player, $kit);
                    $player->sendMessage("§f[§gE§f] §aVous avez récupérer le kit $kit.");
                    $this->timing[$player->getName()][strtolower($kit)] = time()+$this->getTimeFor($kit);
                    return true;
                }
            }else {
                $this->giveKit($player, $kit);
                $player->sendMessage("§f[§gE§f] §aVous avez récupérer le kit $kit.");
                $this->timing[$player->getName()][strtolower($kit)] = time()+$this->getTimeFor($kit);
				return true;
            }
        }else{
            $this->giveKit($player, $kit);
            $player->sendMessage("§f[§gE§f] §aVous avez récupérer le kit $kit.");
            $this->timing[$player->getName()][strtolower($kit)] = time()+$this->getTimeFor($kit);
			return true;
        }
    }

    private function getTimeFor($kit): int
    {
        $kitTime = $this->getKitByName($kit);
        return (int)$kitTime["time"];
    }

    private function giveKit(Player $player, $kit)
    {
        $items = $this->getKitByName($kit);
        foreach ($items["items"] as $item){
            $itemDecomposit = explode(":", $item);
            $itemTarget = Item::get($itemDecomposit[0], $itemDecomposit[1], $itemDecomposit[2]);
            if (isset($itemDecomposit[3])){
                $itemTarget->addEnchantment(new EnchantmentInstance(Enchantment::getEnchantment($itemDecomposit[3]), $itemDecomposit[4]));
            }
            if (isset($itemDecomposit[5])){
                $itemTarget->addEnchantment(new EnchantmentInstance(Enchantment::getEnchantment($itemDecomposit[5]), $itemDecomposit[6]));
            }
            if (isset($itemDecomposit[7])){
                $itemTarget->addEnchantment(new EnchantmentInstance(Enchantment::getEnchantment($itemDecomposit[7]), $itemDecomposit[8]));
            }
            if ($player->getInventory()->canAddItem($itemTarget)){
                $player->getInventory()->addItem($itemTarget);
            }
        }
    }

    private function getKitByName($kit)
    {
        switch ($kit){
            case "joueur":
                return $this->getJoueur();
            case "vip":
                return $this->getVip();
            case "mvp":
                return $this->getMvp();
            case "supreme":
                return $this->getSupreme();
            case "hebdomadaire":
                return $this->getHebdomadaire();
            case "mensuel":
                return $this->getMensuel();
            case "youtube":
                return $this->getYoutube();
            case "druide":
                return $this->getDruide();
            case "archer":
                return $this->getArcher();
            case "viking":
                return $this->getViking();
        }
        return $this->getJoueur();
    }
}