<?php


namespace EloniaCore\EloniaSkyBlock\Generator;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use libs\BlockHorizons\libschematic\Schematic;
use pocketmine\level\Position;

class GeneratorManager
{
    /**
     * @var Skyblock
     */
    private Skyblock $skyblock;
    /**
     * @var string[]
     */
    private array $type;

    public function __construct(Skyblock $skyblock)
    {
        $this->type = ["Basic" => "basic-island", "Easy" => "basic2-island", "Hard" => "hard-island", "VIP" => "vip-island", "MVP" => "mvp-island", "Supreme" => "supreme-island", "SupremeHardcore" => "supreme-hardcore-island"];
        $this->skyblock = $skyblock;
    }

    public static function generateStarter(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(255, 13, 130, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
            case "Easy":
                self::generateSchem(new Position(234, 16, 181, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
            case "Hard":
                self::generateSchem(new Position(241, 16, 162, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
            case "VIP":
                self::generateSchem(new Position(235, 9, 177, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
            case "MVP":
                self::generateSchem(new Position(244, 10, 184, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
            case "Supreme":
                self::generateSchem(new Position(261, 16, 202, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(242, 16, 175, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de l'île de départ !");
                break;
        }
    }

    public static function generateAdventurer(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(258, -4, 237, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
            case "Easy":
                self::generateSchem(new Position(248, 0, 311, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
            case "Hard":
                self::generateSchem(new Position(241, -1, 299, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
            case "VIP":
                self::generateSchem(new Position(251, -3, 301, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
            case "MVP":
                self::generateSchem(new Position(238, -3, 314, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
            case "Supreme":
                self::generateSchem(new Position(245, -3, 350, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(251, -4, 301, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île de départ !");
                break;
        }
    }

    public static function generateViking(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(307, 10, 186, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
            case "Easy":
                self::generateSchem(new Position(319, 10, 219, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
            case "Hard":
                self::generateSchem(new Position(312, 8, 216, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
            case "VIP":
                self::generateSchem(new Position(313, 8, 219, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
            case "MVP":
                self::generateSchem(new Position(314, 8, 234, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
            case "Supreme":
                self::generateSchem(new Position(332, 12, 256, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(325, 8, 220, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de départ !");
                break;
        }
    }

    public static function generateKnight(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(222, 21, 193, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;
            case "Easy":
                self::generateSchem(new Position(194, 19, 246, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;
            case "Hard":
                self::generateSchem(new Position(212, 21, 239, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;
            case "VIP":
                self::generateSchem(new Position(221, 18, 237, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;
            case "MVP":
                self::generateSchem(new Position(212, 18, 247, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;
            case "Supreme":
                self::generateSchem(new Position(221, 23, 262, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;

            case "SupremeHardcore":
                self::generateSchem(new Position(225, 22, 235, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de départ !");
                break;
        }
    }

    public static function generateExpert(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(262, 20, 312, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
            case "Easy":
                self::generateSchem(new Position(268, 27, 385, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
            case "Hard":
                self::generateSchem(new Position(244, 16, 373, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
            case "VIP":
                self::generateSchem(new Position(265, 24, 375, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
            case "MVP":
                self::generateSchem(new Position(253, 20, 383, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
            case "Supreme":
                self::generateSchem(new Position(261, 20, 414, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(268, 24, 363, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Désert !");
                break;
        }
    }

    public static function generateWarrior(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(251, 7, 43, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
            case "Easy":
                self::generateSchem(new Position(231, 7, 113, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
            case "Hard":
                self::generateSchem(new Position(224, 11, 89, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
            case "VIP":
                self::generateSchem(new Position(228, 3, 102, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
            case "MVP":
                self::generateSchem(new Position(247, 4, 127, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
            case "Supreme":
                self::generateSchem(new Position(275, 8, 127, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(235, 3, 98, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Forêt !");
                break;
        }
    }

    public static function generateKing(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(386, -1, 195, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
            case "Easy":
                self::generateSchem(new Position(409, -10, 215, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
            case "Hard":
                self::generateSchem(new Position(397, 1, 201, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
            case "VIP":
                self::generateSchem(new Position(410, -4, 225, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
            case "MVP":
                self::generateSchem(new Position(420, -4, 222, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
            case "Supreme":
                self::generateSchem(new Position(431, -4, 241, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(431, -4, 199, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Mushroom !");
                break;
        }
    }

    public static function generateLord(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(116, 0, 175, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
            case "Easy":
                self::generateSchem(new Position(130, 0, 244, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
            case "Hard":
                self::generateSchem(new Position(119, 0, 232, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
            case "VIP":
                self::generateSchem(new Position(127, 0, 231, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
            case "MVP":
                self::generateSchem(new Position(130, 0, 230, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
            case "Supreme":
                self::generateSchem(new Position(141, 0, 265, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(140, 0, 234, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Mesa !");
                break;
        }
    }

    public static function generateWizard(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(261, -4, -39, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
            case "Easy":
                self::generateSchem(new Position(229, 0, 39, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
            case "Hard":
                self::generateSchem(new Position(215, -4, 15, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
            case "VIP":
                self::generateSchem(new Position(214, -4, 12, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
            case "MVP":
                self::generateSchem(new Position(232, -4, 43, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
            case "Supreme":
                self::generateSchem(new Position(257, -4, 60, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(225, -4, 25, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Jungle !");
                break;
        }
    }

    public static function generateLegend(Island $island): void
    {
        switch ($island->getType()){
            case "Basic":
                self::generateSchem(new Position(525, 0, 214, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
            case "Easy":
                self::generateSchem(new Position(529, -4, 209, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
            case "Hard":
                self::generateSchem(new Position(516, -2, 201, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
            case "VIP":
                self::generateSchem(new Position(523, -2, 202, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
            case "MVP":
                self::generateSchem(new Position(530, -2, 198, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
            case "Supreme":
                self::generateSchem(new Position(560, -2, 216, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
            case "SupremeHardcore":
                self::generateSchem(new Position(543, -2, 196, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Marécage !");
                break;
        }
    }

    private static function generateSchem(Position $pos, string $name): void
    {
        $schematic = new Schematic();
        $schematic->parse(EloniaCore::getInstance()->getDataFolder()."SkyBlock/data/schem/$name.schematic");
        foreach($schematic->blocks() as $block){
            $pos->level->setBlock($pos->add($block), $block);
        }

    }

    public static function getPos1X(Island $island): int
    {
        $type = $island->getType();
        switch ($type){
            case "Basic":
                switch ($island->getRank()){
                    case "...":
                        return 303;
                    case "Starter":
                    case "Adventurer":
                        return 313;
                    case "Viking":
                        return 364;

                }
        }
        return 0;
    }

    public static function getPos2X(Island $island): int
    {
        $type = $island->getType();
        switch ($type){
            case "Basic":
                switch ($island->getRank()){
                    case "...":
                    case "Starter":
                    case "Adventurer":
                    case "Viking":
                        return 252;

                }
        }
        return 0;
    }

    public static function getPos1Z(Island $island): int
    {
        $type = $island->getType();
        switch ($type){
            case "Basic":
                switch ($island->getRank()){
                    case "...":
                        return 190;
                    case "Starter":
                    case "Aventurer":
                    case "Viking":
                        return 121;

                }
        }
        return 0;
    }

    public static function getPos2Z(Island $island): int
    {
        $type = $island->getType();
        switch ($type){
            case "Basic":
                switch ($island->getRank()){
                    case "...":
                    case "Starter":
                        return 226;
                    case "Adventurer":
                    case "Viking":
                        return 286;

                }
        }
        return 0;
    }

    public function isExist(string $type): bool
    {
        return $this->type[$type] ?? false;
    }

    public function getWorldType(string $type): string
    {
        $name = $this->type[$type] ?? "basic-island";
        return $name;
    }
}