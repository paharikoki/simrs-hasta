<?php

namespace App\Libraries;

class BpjsService
{
    public function paginate(array $data, int $start, int $length, ?string $search = null, array $searchableKeys = [])
    {
        if (!empty($search)) {
            $data = array_filter($data, function ($item) use ($search, $searchableKeys) {
                foreach ($searchableKeys as $key) {
                    if (stripos($item[$key] ?? '', $search) !== false) {
                        return true;
                    }
                }
                return false;
            });
        }

        $recordsFiltered = count($data);
        $pagedData = array_slice($data, $start, $length);

        return [
            'recordsFiltered' => $recordsFiltered,
            'pagedData' => $pagedData
        ];
    }

    function convertSecondsToMinutes($seconds)
    {
        if (!is_numeric($seconds) || $seconds < 0) {
            return "Invalid input. Please provide a non-negative number.";
        }

        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        return "{$minutes} menit {$remainingSeconds} detik";
    }

    function getIdHariBpjs($dayName)
    {
        $days = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            7 => 'minggu',
            8 => 'hari libur nasional'
        ];
        $dayName = strtolower($dayName);
        $dayId = array_search($dayName, $days);
        return $dayId !== false ? $dayId : null;
    }
}