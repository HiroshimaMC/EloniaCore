<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaCore;
use pocketmine\Player;

final class RankIds
{
    public const MEMBER = 0;
    public const OFFICER = 1;
    public const LEADER = 2;
    public const FOUNDER = 3;

    public static function TranslateRank(Player $player, int $rank): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            switch ($rank){
                case 0:
                    return "Membre";
                case 1:
                    return "Officier";
                case 2:
                    return "Chef";
                case 3:
                    return "Fondateur";
            }
        }else{
            switch ($rank){
                case 0:
                    return "Member";
                case 1:
                    return "Officer";
                case 2:
                    return "Leader";
                case 3:
                    return "Founder";
            }
        }
        return "Visitor";
    }

}