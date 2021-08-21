<?php


namespace EloniaCore\EloniaEconomy;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\commands\AddCredit;
use EloniaCore\EloniaEconomy\commands\AdminCommand;
use EloniaCore\EloniaEconomy\commands\MoneyCommand;
use EloniaCore\EloniaEconomy\commands\PayCommand;
use EloniaCore\EloniaEconomy\commands\TopCommand;
use EloniaCore\EloniaEconomy\listeners\MoneyListener;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class Economy
{
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaEconomy.......§e|");
        Server::getInstance()->getCommandMap()->registerAll("EloniaSkyblock", [
            new MoneyCommand($this->core),
            new PayCommand($this->core),
            new TopCommand($this->core),
            new AdminCommand($this->core),
            new AddCredit($this->core)
        ]);
        Server::getInstance()->getPluginManager()->registerEvents(new MoneyListener($this), $this->core);
        $this->initData();
    }

    private function initData(): void
    {
        @mkdir(EloniaCore::getInstance()->getDataFolder() . "Economy");
        @mkdir(EloniaCore::getInstance()->getDataFolder() . "Economy/data");
    }

    public static function getAllMoney(): array
    {
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
        return $data->getAll();
    }

    public static function MoneyUI(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) {
            if (!isset($data)) return;
            switch ($data) {
                case 0:
                    self::PayUI($player);
                    break;
                case 1:
                    self::TopUI($player);
                    break;
            }
        });
        $money = self::getMoneyMember($player);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Monnaie");
            $form->setContent("§g> §fVotre argent:§g $money ");
            $form->addButton("Payer un joueur");
            $form->addButton("Top Monnaie");
            $form->addButton("§4Quitter");
        } else {
            $form->setTitle("Elonia | Money");
            $form->setContent("§g> §fYour money:§g $money ");
            $form->addButton("Pay a player");
            $form->addButton("Top Money");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    public static function PayUI(Player $player): void
    {
        $members = [];
        foreach (Server::getInstance()->getOnlinePlayers() as $onlinePlayer) {
            $members[] = $onlinePlayer->getName();
        }
        $form = new CustomForm(function (Player $player, $data) use ($members) {
            if ($data === null) {
                return;
            }
            if ($data[0] !== null || !is_numeric($data[0])) {
                if ($data[1] !== null) {
                    $receiver = Server::getInstance()->getPlayer($members[$data[1]]);
                    if (!($receiver instanceof Player)) return;
                    self::payMoneyMember($player, (int) $data[0], $receiver);
                } else {
                    $player->sendMessage("No player");
                }
            } else {
                $player->sendMessage("No amount");
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Payer un Joueur");
            $form->addInput("Montant");
            $form->addDropdown("Joueurs", $members);
        } else {
            $form->setTitle("Elonia | Pay a player");
            $form->addInput("Amount");
            $form->addDropdown("Players", $members);
        }
        $form->sendToPlayer($player);
    }

    public static function payMoneyMember(Player $sender, int $num, Player $receiver): void
    {
        if($num < 0){
            $num = 0;
        }
        $SenderName = $sender->getName();
        $ReceiverName = $receiver->getName();
        if ($num <= self::getMoneyMember($sender)) {
            self::remMoneyMember($SenderName, $num);
            self::addMoneyMember($ReceiverName, $num);
            if (EloniaCore::getInstance()->getTranslate()->getLanguage($sender) == "fr") {
                $sender->sendMessage("§f[§gE§f] Vous avez envoyé $num à $ReceiverName.");
            } else {
                $sender->sendMessage("§f[§gE§f] You have sent $num to $ReceiverName.");
            }
            if (EloniaCore::getInstance()->getTranslate()->getLanguage($receiver) == "fr") {
                $receiver->sendMessage("§f[§gE§f] Vous avez reçu $num de $SenderName.");
            } else {
                $receiver->sendMessage("§f[§gE§f] You received $num from $SenderName.");
            }
        } else {
            if (EloniaCore::getInstance()->getTranslate()->getLanguage($sender) == "fr") {
                $sender->sendMessage("§f[§gE§f] Vous n'avez pas les fonds pour lui envoyer $num.");
            } else {
                $sender->sendMessage("§f[§gE§f] You don't have the funds to send him $num.");
            }
        }
    }

    public static function getMoneyMember(Player $player): int
    {
        $member = $player->getName();
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
        return (int)$data->get($member);
    }

    public static function remMoneyMember(string $name, int $num): void
    {
        if($num < 0){
            $num = 0;
        }
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
        $money = $data->get($name);
        $data->set($name, $money - $num);
        $data->save();
    }

    public static function addMoneyMember(string $name, float $num): void
    {
        if($num < 0){
            $num = 0;
        }
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
        $money = $data->get($name);
        $data->set($name, $money + $num);
        $data->save();
    }

    public static function getOfflineMoney(string $playerName): int{
		$data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
		return $data->get($playerName) ?? 0;
	}

	public static function getOfflineCredit(string $playerName): int{
		$data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/credit.json", Config::JSON);
		return $data->get($playerName) ?? 0;
	}

    public static function TopUI(Player $player)
    {
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
        $data = $data->getAll();
        arsort($data);
        $TopMoney = 1;
        $f = new SimpleForm(function (Player $player, ?int $data) {
            if (!isset($data)) return;
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $f->setTitle("Elonia | Top Monnaie");
            $f->setContent("§g> §fTop 10 des joueurs les plus riches.");
            foreach ($data as $TopName => $money) {
                if ($TopMoney == 11) break;
                $f->addButton("§g$TopName - Top $TopMoney\n§8$money ");
                $TopMoney++;
            }
        } else {
            $f->setTitle("Elonia | Top Money");
            $f->setContent("§g> §fTop 10 richest players");
            foreach ($data as $TopName => $money) {


                if ($TopMoney == 11) break;
                $f->addButton("§8$TopName - Top $TopMoney\n§g$money ");
                $TopMoney++;
            }
        }
        $f->sendToPlayer($player);
    }

    public static function AdminUI(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) {
            if (!isset($data)) return;
            switch ($data) {
                case 0:
                    self::GiveMoney($player);
                    break;
                case 1:
                    self::TakeMoney($player);
                    break;
                case 2:
                    self::SetMoney($player);
                    break;
            }
        });
        $form->setTitle("Elonia - Admin - Skyblock");
        $form->addButton("GiveMoney");
        $form->addButton("TakeMoney");
        $form->addButton("SetMoney");
        $form->sendToPlayer($player);
    }

    public static function GiveMoney(Player $player)
    {
        $f = new CustomForm(function (Player $player, $data) {
            if ($data === null) {
                return;
            }
            if (!$data[0] == null) {
                if (!$data[1] == null) {
                    self::addMoneyMember($data[0], $data[1]);
                }
            }
        });

        $f->setTitle("Elonia - GiveMoney - Skyblock");
        $f->addInput("Joueur");
        $f->addInput("Somme d'argent");
        $f->sendToPlayer($player);
    }

    public static function TakeMoney(Player $player)
    {
        $f = new CustomForm(function (Player $player, $data) {
            if ($data === null) {
                return;
            }
            if (!$data[0] == null) {
                if (!$data[1] == null) {
                    self::remMoneyMember($data[0], $data[1]);
                }
            }
        });

        $f->setTitle("Elonia - TakeMoney - Skyblock");
        $f->addInput("Joueur");
        $f->addInput("Somme d'argent");
        $f->sendToPlayer($player);
    }

    public static function SetMoney(Player $player)
    {
        $f = new CustomForm(function (Player $player, $data) {
            if ($data === null) {
                return;
            }
            if (!$data[0] == null) {
                if (!$data[1] == null) {
                    self::setMoneyMember($data[0], $data[1]);
                }
            }
        });
        $f->setTitle("Elonia - SetMoney - Skyblock");
        $f->addInput("Joueur");
        $f->addInput("Somme d'argent");
        $f->sendToPlayer($player);
    }

    public static function setMoneyMember($player, int $num): void
    {
        if($num < 0){
            $num = 0;
        }
        $name = $player;
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/money.json", Config::JSON);
        $data->set($name, $num);
        $data->save();
    }

    // CREDIT API

    public static function remCreditMember($player, int $num): void
    {
        if($num < 0){
            $num = 0;
        }
        $name = $player;
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/credit.json", Config::JSON);
        $money = (int)$data->get($name);
        $data->set($name, $money - $num);
        $data->save();
    }

    public static function addCreditMember(Player $player, int $num): void
    {
        if($num < 0){
            $num = 0;
        }
        $name = $player->getName();
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/credit.json", Config::JSON);
        $money = $data->get($name);
        $data->set($name, $money + $num);
        $data->save();
    }

    public static function setCreditMember($player, int $num): void
    {
        if($num < 0){
            $num = 0;
        }
        $name = $player;
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/credit.json", Config::JSON);
        $data->set($name, $num);
        $data->save();
    }

    public static function getCreditMember(Player $player): int
    {
        $member = $player->getName();
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/credit.json", Config::JSON);
        return (int)$data->get($member);
    }

    public static function getAllCredit(): array
    {
        $data = new Config(EloniaCore::getInstance()->getDataFolder() . "Economy/data/credit.json", Config::JSON);
        return $data->getAll();
    }

}