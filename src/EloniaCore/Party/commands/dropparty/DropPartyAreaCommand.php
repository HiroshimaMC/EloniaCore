<?php


namespace EloniaCore\Party\commands\dropparty;


use EloniaCore\EloniaCore;
use EloniaCore\Party\commands\BaseCommand;
use EloniaCore\Party\Core201;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\DropPartyManager;
use MihaiChirculete\WorldGuard\WorldGuard;
use pocketmine\command\CommandSender;
use pocketmine\command\utils\InvalidCommandSyntaxException;

class DropPartyAreaCommand extends BaseCommand
{
    /**
     * DropPartyAreaCommand constructor.
     * @param Loader $loader
     * @param string $name
     * @param string $description
     * @param string $usage
     * @param string|null $permission
     */
    public function __construct(EloniaCore $loader, string $name, string $description, string $usage, ?string $permission)
    {
        parent::__construct($loader, $name, $description, $usage, $permission);
    }

    /**
     * @param CommandSender $sender
     * @param string $commandLabel
     * @param array $args
     * @return bool|mixed|void
     */
    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if (!$this->testPermission($sender)) {
            return true;
        }
        if (empty($args[0])) {
            throw new InvalidCommandSyntaxException();
        }
        $option = array_shift($args);
        /** @var DropPartyManager $manager */
        $manager = Loader::getInstance()->getManagerLoader()->getManager(IContent::DROPPARTY);
        if ($option === 'list') {
            $sender->sendMessage(
                Core201::$prefix .
                ' Liste des areas Wg de DropParty: ' .
                implode(', ', $manager->getAreas())
            );
            return;
        }
        if (empty($args[0])) {
            $sender->sendMessage($this->invalidCommand('[WorldGuard area name]'));
            return;
        }
        $areaName = array_shift($args);
        switch ($option) {
            case 'add':
                /** @var WorldGuard $wg */
                $wg = $this->getPlugin()->getServer()->getPluginManager()->getPlugin('WorldGuard');
                if ($wg->regionExists($areaName)) {
                    $manager->addArea($areaName);
                    $sender->sendMessage(
                        Core201::$prefix .
                        Core201::$successColor .
                        " Vous avez bien ajouté l'area $areaName"
                    );
                } else {
                    $sender->sendMessage(
                        Core201::$prefix .
                        Core201::$failColor .
                        " L'area $areaName n'existe pas. Veillez la créer avant !"
                    );
                }
                return;
            case 'remove':
                if ($manager->removeArea($areaName)) {
                    $sender->sendMessage(
                        Core201::$prefix .
                        Core201::$successColor .
                        " Vous avez bien supprimé l'area $areaName"
                    );
                } else {
                    $sender->sendMessage(
                        Core201::$prefix .
                        Core201::$failColor .
                        " L'area $areaName n'est pas un area de DropParty"
                    );
                }
                return;
        }
        throw new InvalidCommandSyntaxException();
    }
}