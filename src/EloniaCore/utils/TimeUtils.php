<?php


namespace EloniaCore\utils;


class TimeUtils
{
    /**
     * @param $hoursOfTask
     * @return array
     */
    public static function getTimeBefore($hoursOfTask): array
    {
        $hourMinute = explode(":", date('H:i', time()));
        $hour = intval($hourMinute[0]);
        $minute = intval($hourMinute[1]);
        if ($hoursOfTask > $hour) {
            $hourMinute[0] = ($hoursOfTask - $hour) - 1;
            $hourMinute[1] = 60 - $minute;
        } elseif ($hoursOfTask === $hour) {
            $hourMinute[0] = 24 - ($hoursOfTask - $hour) - 1;
            $hourMinute[1] = 60 - $minute;
        } else {
            $hourMinute[0] = 24 - ($hour - $hoursOfTask) - 1;
            $hourMinute[1] = 60 - $minute;
        }
        return $hourMinute;
    }

    public static function getTimeFromStringFormat(string $formatedTime): ?int{
        $time = substr($formatedTime, 0, -1);
        if(!is_numeric($time) or $time === '') return null;
        $format = strtolower($formatedTime[strlen($formatedTime)-1]);
        switch ($format){
            case 'm':
                return 60 * $time;
            case 'h':
                return 60 * 60 * $time;
            case 'd':
                return 60 * 60 * 24 * $time;
            case 'w':
                return 60 * 60 * 24 * 7 * $time;
            default:
                return null;
        }
    }

    public static function hourMinuteSecond(int $time): array{
        $hours = floor($time / 3600);
        $minutes = floor(($time / 60) % 60);
        $seconds = $time % 60;
        return [
            $hours,
            $minutes,
            $seconds
        ];
    }
}