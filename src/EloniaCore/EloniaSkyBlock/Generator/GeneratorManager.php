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
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(359, 14, 187, $island->getLevel()), "Starter");
                $island->sendMessage("§cIslandChat >> §fL'île Forêt est apparu au large de la limite sud !");
                break;
        }
    }

    public static function generateAdventurer(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(359, -6, 237, $island->getLevel()), "Adventurer");
                $island->sendMessage("§cIslandChat >> §fL'île Déserte est apparu au large de l'île forêt !");
                break;
        }
    }

    public static function generateViking(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(358, 9, 124, $island->getLevel()), "Viking");
                $island->sendMessage("§cIslandChat >> §fL'île Mushroom est apparu au large de l'île de Forêt !");
                break;
        }
    }

    public static function generateKnight(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(306, 19, 88, $island->getLevel()), "Knight");
                $island->sendMessage("§cIslandChat >> §fL'île Mesa est apparu au large de l'île de Mushroom !");
                break;
        }
    }

    public static function generateExpert(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(266, 12, 88, $island->getLevel()), "Expert");
                $island->sendMessage("§cIslandChat >> §fL'île Glace est apparu au large de l'île Mesa !");
                break;
        }
    }

    public static function generateWarrior(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(205, 6, 70, $island->getLevel()), "Warrior");
                $island->sendMessage("§cIslandChat >> §fL'île Jungle est apparu au large de l'île Glace !");
                break;
        }
    }

    public static function generateKing(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(118, -5, 131, $island->getLevel()), "King");
                $island->sendMessage("§cIslandChat >> §fL'île Marécage est apparu au large de l'île Jungle !");
                break;
        }
    }

    public static function generateLord(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(118, -4, 218, $island->getLevel()), "Lord");
                $island->sendMessage("§cIslandChat >> §fL'île Mine est apparu au large de l'île Marécage !");
                break;
        }
    }

    public static function generateWizard(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(205, -7, 283, $island->getLevel()), "Wizard");
                $island->sendMessage("§cIslandChat >> §fL'île Montagne est apparu au large de l'île Mine !");
                break;
        }
    }

    public static function generateLegend(Island $island): void
    {
        switch ($island->getType()){
            case "Easy":
            case "Hard":
            case "VIP":
            case "MVP":
            case "Supreme":
            case "SupremeHardcore":
            case "Basic":
                self::generateSchem(new Position(287, -6, 283, $island->getLevel()), "Legend");
                $island->sendMessage("§cIslandChat >> §fL'île Savane est apparu au large de l'île Montagne !");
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
                switch ($island->getRank()){
                    case "...":
                        return 341;
                    case "Starter":
                    case "Adventurer":
                    case "Viking":
                        return 404;
                    case "King":
                        return 404;
                    case "Wizard":
                        return 404;

                }
        return 0;
    }

    public static function getPos2X(Island $island): int
    {
        $type = $island->getType();
                switch ($island->getRank()){
                    case "...":
                        return 201;
                    case "Starter":
                        return 201;
                    case "Adventurer":
                    case "Viking":
                        return 201;
                    case "King":
                        return 126;
                    case "Wizard":
                        return 126;
                }
        return 0;
    }

    public static function getPos1Z(Island $island): int
    {
        $type = $island->getType();
                switch ($island->getRank()){
                    case "...":
                        return 274;
                    case "Starter":
                        return 134;
                    case "Aventurer":
                    case "Viking":
                        return 77;
                    case "King":
                        return 77;
                    case "Wizard":
                        return 77;

                }
        return 0;
    }

    public static function getPos2Z(Island $island): int
    {
        $type = $island->getType();
                switch ($island->getRank()){
                    case "...":
                        return 134;
                    case "Starter":
                        return 274;
                    case "Adventurer":
                    case "Viking":
                        return 274;
                    case "King":
                        return 27;
                    case "Wizard":
                        return 354;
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