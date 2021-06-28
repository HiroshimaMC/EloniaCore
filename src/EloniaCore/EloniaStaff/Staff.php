<?php


namespace EloniaCore\EloniaStaff;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaStaff\commands\BanCommand;
use libs\CortexPE\DiscordWebhookAPI\Embed;
use libs\CortexPE\DiscordWebhookAPI\Message;
use libs\CortexPE\DiscordWebhookAPI\Webhook;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class Staff
{
    /**
     * @var Config
     */
    private static Config $banData;
    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaStaff.........§e|");
        $this->initData();
        $ban = new BanCommand("ban");
        Server::getInstance()->getCommandMap()->unregister(Server::getInstance()->getCommandMap()->getCommand($ban->getName()));
        Server::getInstance()->getCommandMap()->register("pocketmine", $ban);
    }

    public static function TempBanUI(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, int $data){
            if (isset($data)){
                if ($data === 0){
                    self::OnlineBanUI($player);
                }else{
                    self::OfflineBanUI($player);
                }
            }
        });
        $form->setTitle("Elonia - TempBan - 1/3");
        $form->addButton("En ligne");
        $form->addButton("Hors ligne");
        $form->sendToPlayer($player);
    }

    private static function OnlineBanUI(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, $target = null){
            if ($target != null){
                self::BanPlayerUI($player, $target);
            }
        });
        $form->setTitle("Elonia - TempBan - 2/3");
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            $form->addButton($player->getName(), -1, "", $player->getName());
        }
        $form->sendToPlayer($player);
    }

    private static function OfflineBanUI(Player $player): void
    {
        $form = new CustomForm(function(Player $player, array $data = null){
            if ($data != null){
                $offlineUser = Server::getInstance()->getOfflinePlayer($data[0]);
                if ($offlineUser != null){
                    self::BanPlayerUI($player, $offlineUser->getName());
                }else{
                    $player->sendMessage("§f[§gE§f] Joueur inconnu");
                }
            }
        });
        $form->setTitle("Elonia - TempBan - 2/3");
        $form->addInput("Name");
        $form->sendToPlayer($player);
    }

    private static function BanPlayerUI(Player $player, string $targetName): void
    {
        $form = new CustomForm(function(Player $player, array $data = null) use($targetName){
            if ($data != null){
                $day = $data[1];
                $hours = $data[2];
                if ($day != "infinity"){
                    $day = ((int)$day * 86400);
                    $hours = ($hours * 3600);
                    $time = time();
                    $banTime = $time + $hours + $day;
                    self::$banData->set($targetName, ["reason" => $data[0], "staff" => $player->getName(), "time" => $banTime]);
                    self::$banData->save();
                    $target = Server::getInstance()->getPlayer($targetName);
                    $playerName = $player->getName();
                    if ($target != null){
                        $target->kick("§gElonia - Ban\n§gRaison:§f $data[0]\n§gTemps: $hours heure(s) et $day jour(s)\n§gPar: $playerName");
                    }
                    $webHook = new Webhook("https://discord.com/api/webhooks/827576303463956490/wZivWEwmRpjavg0eAEbFDqp2Bh249HmJHb0uIpB-bnZBJfhTMqkEm_JfDOuEr7wrQXZt");
                    $msg = new Message();

                    $msg->setUsername("EloniaBan");

                    $embed = new Embed();
                    $embed->setTitle("Elonia - Ban Temp");
                    $embed->setDescription("Joueur: $targetName\nTemps: $hours heure(s) et $day jour(s)\nRaison: $data[0]\nPar: $playerName");
                    $embed->setColor(0xFF0000);
                    $msg->addEmbed($embed);
                    $webHook->send($msg);
                }else{
                    $banTime = "permanent";
                    self::$banData->set($targetName, ["reason" => $data[0], "staff" => $player->getName(), "time" => $banTime]);
                    self::$banData->save();
                    $target = Server::getInstance()->getPlayer($targetName);
                    $playerName = $player->getName();
                    if ($target != null){
                        $target->kick("§gElonia - Ban\n§gRaison:§f $data[0]\n§gTemps: Permanent\n§gPar: $playerName");
                    }
                    $webHook = new Webhook("https://discord.com/api/webhooks/827576303463956490/wZivWEwmRpjavg0eAEbFDqp2Bh249HmJHb0uIpB-bnZBJfhTMqkEm_JfDOuEr7wrQXZt");
                    $msg = new Message();

                    $msg->setUsername("EloniaBan");

                    $embed = new Embed();
                    $embed->setTitle("Elonia - Ban Permanent");
                    $embed->setDescription("Joueur: $targetName\nTemps: Permanent \nRaison: $data[0]\nPar: $playerName");
                    $embed->setColor(0xFF0000);
                    $msg->addEmbed($embed);
                    $webHook->send($msg);
                }
            }
        });
        $jours = ["5", "10", "15", "20", "30", "40", "60", "infinity"];
        $form->setTitle("Elonia - TempBan - 3/3");
        $form->addInput("Raison");
        $form->addStepSlider("Jours", $jours);
        $form->addSlider("Heures", 0, 24);
        $form->sendToPlayer($player);
    }

    private function initData(): void
    {
        @mkdir($this->core->getDataFolder()."Staff");
        @mkdir($this->core->getDataFolder()."Staff/data");
        self::$banData = new Config($this->core->getDataFolder()."Staff/data/ban.json", Config::JSON);
    }

}