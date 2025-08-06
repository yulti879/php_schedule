<?php

declare(strict_types=1);

function getMonthTitle(int $year, int $month): string
{
    $timestamp = mktime(0, 0, 0, $month, 1, $year);
    return date('F Y', $timestamp);
}

function generateSchedule(int $startYear, int $startMonth, int $monthsToGenerate): void
{
    $currentYear = $startYear;
    $currentMonth = $startMonth;

    $nextShiftTimestamp = mktime(0, 0, 0, $startMonth, 1, $startYear);

    for ($i = 0; $i < $monthsToGenerate; $i++) {
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        echo "\n" . getMonthTitle($currentYear, $currentMonth) . PHP_EOL;
        echo str_repeat('-', 32) . PHP_EOL;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = mktime(0, 0, 0, $currentMonth, $day, $currentYear);
            $dateStr = date('Y-m-d (D)', $currentDate);
            $isWorkDay = false;

            if ($currentDate === $nextShiftTimestamp) {                
                $dow = date('w', $currentDate); // 0 = Sun, 6 = Sat
                if ($dow == 0) {
                    $nextShiftTimestamp = strtotime('+1 day', $currentDate); // Пн
                    $isWorkDay = false;
                } elseif ($dow == 6) {
                    $nextShiftTimestamp = strtotime('+2 day', $currentDate); // Пн
                    $isWorkDay = false;
                } else {
                    $isWorkDay = true;
                    $nextShiftTimestamp = strtotime('+3 day', $currentDate);
                }
            }

            echo $isWorkDay
                ? "\033[32m+ $dateStr\033[0m" . PHP_EOL
                : "  $dateStr" . PHP_EOL;
        }

        echo str_repeat('=', 32) . PHP_EOL;
        
        $currentMonth++;
        if ($currentMonth > 12) {
            $currentMonth = 1;
            $currentYear++;
        }
    }
}

// Аргументы из командной строки
$startYear = isset($argv[1]) ? (int)$argv[1] : (int)date('Y');
$startMonth = isset($argv[2]) ? (int)$argv[2] : (int)date('n');
$monthsToGenerate = isset($argv[3]) ? (int)$argv[3] : 1;

generateSchedule($startYear, $startMonth, $monthsToGenerate);

/* Примеры запуска
php schedule.php          # текущий месяц
php schedule.php 2025 8   # август 2025
php schedule.php 2025 8 3 # с августа на 3 месяца
*/