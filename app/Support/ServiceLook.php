<?php

namespace App\Support;

use App\Models\Service;

/**
 * Icon shown for a service on the patient-facing pages.
 * Chosen from the service name, so new services get a sensible look without configuration.
 */
class ServiceLook
{
    private const LOOKS = [
        ['match' => ['counsel', 'psycho', 'support'], 'icon' => 'chat-heart'],
        ['match' => ['lab', 'test', 'sample', 'blood'], 'icon' => 'flask'],
        ['match' => ['research', 'study', 'trial', 'prevention'], 'icon' => 'people'],
        ['match' => ['medic', 'refill', 'pharm', 'drug', 'prescription'], 'icon' => 'capsule'],
        ['match' => ['review', 'follow'], 'icon' => 'clipboard2-check'],
        ['match' => ['consult', 'clinic', 'doctor', 'general'], 'icon' => 'stethoscope'],
    ];

    /** @return array{icon: string} */
    public static function for(Service $service): array
    {
        $name = mb_strtolower($service->name);

        foreach (self::LOOKS as $look) {
            foreach ($look['match'] as $word) {
                if (str_contains($name, $word)) {
                    return ['icon' => $look['icon']];
                }
            }
        }

        return ['icon' => 'heart-pulse'];
    }

    /**
     * Short opening-hours summary such as "Mon to Fri, 08:00 to 17:00".
     * Needs the service's availabilityWindows; returns null when there are none.
     */
    public static function hours(Service $service): ?string
    {
        $windows = $service->availabilityWindows ?? collect();
        if ($windows->isEmpty()) {
            return null;
        }

        $names = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 0 => 'Sun'];
        $days = $windows->pluck('day_of_week')->unique()->sortBy(fn ($d) => ($d + 6) % 7)->values();
        $first = $names[$days->first()];
        $last = $names[$days->last()];
        $span = $days->count() === 1 ? $first : $first.' to '.$last;

        $start = substr($windows->min('start_time'), 0, 5);
        $end = substr($windows->max('end_time'), 0, 5);

        return $span.', '.self::time($start).' to '.self::time($end);
    }

    /** "14:30" becomes "2:30 PM". */
    public static function time(string $hhmm): string
    {
        return \Carbon\Carbon::createFromFormat('H:i', $hhmm)->format('g:i A');
    }
}
