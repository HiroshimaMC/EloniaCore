<?php


namespace EloniaCore\EloniaStaff;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaStaff\commands\BanCommand;
use EloniaCore\utils\MessageReplacer;
use EloniaCore\utils\TimeUtils;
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
    public const SANCTION_TYPE = [
        'ban' => 'BAN',
        'tempban' => 'TEMPBAN',
        'kick' => 'KICK',
        'mute' => 'MUTE',
        'warn' => 'WARN'
    ];

    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    private Config $sanctionData;

    private array $allSanctions;

    public function __construct(EloniaCore $core)
    {
        date_default_timezone_set("Europe/Paris");
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaStaff.........§e|");
        $this->initData();

        Server::getInstance()->getCommandMap()->unregister(
            Server::getInstance()->getCommandMap()->getCommand('ban')
        );
        Server::getInstance()->getCommandMap()->registerAll("pocketmine", [
            //new BanCommand()
        ]);
    }

    private function initData(): void
    {
        @mkdir($this->core->getDataFolder()."Staff");
        @mkdir($this->core->getDataFolder()."Staff/data");
        $this->sanctionData = new Config($this->core->getDataFolder()."Staff/data/ban.yml", Config::YAML, []);
        $this->allSanctions = $this->sanctionData->getAll();
    }


    private function initPlayerSanction(string $playerName){
        $this->allSanctions[strtolower($playerName)] = [
            'muteTo' => 0,
            'banTo' => 0,
            'IsBanPerm' => false,
            'sanctions' => []
        ];
        $this->saveAll();
    }

    private function &getPlayerSanction(string $playerName){
        $playerName = strtolower($playerName);
        if(!isset($this->allSanctions[$playerName])){
            $this->initPlayerSanction($playerName);
        }
        return $this->allSanctions[$playerName];
    }

    private function saveAll(){
        $this->sanctionData->setAll($this->allSanctions);
        $this->sanctionData->save();
    }

    private function getSanctionsByType(string $playerName, string $type): array{
        $playerSanction = $this->getPlayerSanction($playerName);
        $byTypeSanctions = [];
        foreach ($playerSanction['sanctions'] as $sanction){
            if($sanction['type'] !== $type) continue;
            $byTypeSanctions[] = $sanction;
        }
        return $byTypeSanctions;
    }

    private function addSanctionToPlayer(string $adminName, string $playerName, string $reason = '', string $type = self::SANCTION_TYPE['kick'], $value = null){
        $playerSanction = $this->getPlayerSanction($playerName);
        $date = new \DateTime("now");
        switch ($type){
            case self::SANCTION_TYPE['ban']:
                $playerSanction['isBanPerm'] = $value;
                break;
            case self::SANCTION_TYPE['tempban']:
                $playerSanction['banTo'] = time() + $value;
                break;
        }
        $playerSanction['sanctions'][] = [
            'by' => $adminName,
            'timestamp' => $date->format('d/m/Y H:i:s'),
            'type' => $type,
            'reason' => $reason
        ];
        $this->saveAll();
    }

    public function mute(){}

    public function kick(Player $admin, Player $targetPlayer, ?string $reason = 'Raison non défini'){
        $replacer = new MessageReplacer();

        $adminName = $admin->getName();
        $targetPlayerName = $targetPlayer->getName();

        //Todo add sanction to data and count to check if he have 3 sanctions to ban

        $this->addSanctionToPlayer($adminName, $targetPlayerName, $reason);

        $targetPlayer->kick(
            $replacer->replace('§g{admin} §fvous a kick pour §g{reason}', [
                'admin' => $adminName,
                'reason' => $reason
            ])
        );
        Server::getInstance()->broadcastMessage(
            $replacer->replace('§g{player} §fs’est fait kick par §g{admin} §fpour §g{reason}', [
                'player' => $targetPlayerName,
                'admin' => $adminName,
                'reason' => $reason
            ])
        );

    }

    public function ban(Player $admin, string $targetPlayerName, $time, ?string $reason = 'Raison non défini'): bool{
        $adminName = $admin->getName();
        $replacer = new MessageReplacer();
        $response = $this->processBan($admin, $targetPlayerName, $time, $reason);
        if($response === null){
            return false;
        }
        $targetPlayer = Server::getInstance()->getPlayer($targetPlayerName);
        if($response === self::SANCTION_TYPE['ban']){
            if($targetPlayer){
                $targetPlayer->kick(
                    $replacer->replace('§g{admin} §fvous a ban définitivement §g{temps} §fpour §g{reason}', [
                        'admin' => $adminName,
                        'reason' => $reason,
                    ])
                );
            }
            Server::getInstance()->broadcastMessage(
                $replacer->replace('§g{player} §fs’est fait ban définitivement §g{temps} §fpar §g{admin} §fpour §g{reason}', [
                    'player' => $targetPlayerName,
                    'admin' => $adminName,
                    'reason' => $reason,
                ])
            );
        } else {
            $hourMinuteSecond = TimeUtils::hourMinuteSecond(time() + $response);
            if($targetPlayer){
                $targetPlayer->kick(
                    $replacer->replace('§g{admin} §fvous a ban §g{temps} §fpour §g{reason} pendant {hours} heure(s), {minutes} minute(s), {seconds} seconde(s)', [
                        'admin' => $adminName,
                        'reason' => $reason,
                        'hours' => $hourMinuteSecond[0],
                        'minutes' => $hourMinuteSecond[1],
                        'seconds' => $hourMinuteSecond[2],
                    ])
                );
            }
            Server::getInstance()->broadcastMessage(
                $replacer->replace('§g{player} §fs’est fait ban §g{temps} §fpar §g{admin} §fpour §g{reason} pendant {hours} heure(s), {minutes} minute(s)', [
                    'player' => $targetPlayerName,
                    'admin' => $adminName,
                    'reason' => $reason,
                    'hours' => $hourMinuteSecond[0],
                    'minutes' => $hourMinuteSecond[1],
                    'seconds' => $hourMinuteSecond[2],
                ])
            );
        }

        return true;
    }

    private function processBan(Player $admin, string $targetPlayerName, $time, ?string $reason = 'Raison non défini'){
        $adminName = $admin->getName();

        if($time === null){
            $this->addSanctionToPlayer($adminName, $targetPlayerName, $reason, self::SANCTION_TYPE['ban'], true);

            return self::SANCTION_TYPE['ban'];
        }
        if(!is_numeric($time)){
            $time = TimeUtils::getTimeFromStringFormat($time);
            if($time == null){
                return null;
            }
        }
        $this->addSanctionToPlayer($adminName, $targetPlayerName, $reason, self::SANCTION_TYPE['tempban'], $time);
        return $time;
    }

}