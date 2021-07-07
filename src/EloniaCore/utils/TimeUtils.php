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
}