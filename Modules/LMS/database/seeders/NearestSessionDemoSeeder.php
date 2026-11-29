<?php

namespace Modules\LMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\LMS\Models\BimtekEvent;
use Modules\LMS\Models\BimtekEventSession;

class NearestSessionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $events = BimtekEvent::with([
            'course.sections' => fn ($q) => $q->orderBy('position'),
            'sessions'        => fn ($q) => $q->orderBy('session_number'),
        ])
            ->whereIn('status', ['ongoing', 'open_registration'])
            ->get();

        $syncedCount = 0;

        foreach ($events as $event) {
            if (!$event->start_date) {
                continue;
            }

            $sections = ($event->course && $event->course->relationLoaded('sections'))
                ? $event->course->sections->sortBy('position')->values()
                : collect();

            $totalAgendas = max(1, $sections->count());
            $execStart = $event->start_date->copy()->startOfDay();
            $execEnd = ($event->end_date && $event->end_date->gte($execStart))
                ? $event->end_date->copy()->startOfDay()
                : $execStart->copy()->addDays(max(0, $totalAgendas - 1));
            $spanDays = (int) $execStart->diffInDays($execEnd);

            $existingByNumber = $event->sessions->keyBy('session_number');

            for ($i = 0; $i < $totalAgendas; $i++) {
                $dayNum = $i + 1;
                $offset = $totalAgendas === 1
                    ? 0
                    : (int) round(($i / ($totalAgendas - 1)) * $spanDays);
                $agendaDate = $execStart->copy()->addDays($offset);

                $rawTitle = trim((string) ($sections[$i]->name ?? ("Materi Hari ke-{$dayNum}")));
                $cleanTitle = trim((string) preg_replace('/^(?:Modul|Agenda|Hari)\s*(?:ke[\-\s]*)?\d+\s*[:\-–—]?\s*/i', '', $rawTitle));
                if ($cleanTitle === '') {
                    $cleanTitle = $rawTitle;
                }

                $startTime = $agendaDate->copy()->setTime(9, 0, 0);
                $endTime = $agendaDate->copy()->setTime(11, 0, 0);
                $sessionTitle = 'Sesi Live Zoom: ' . $cleanTitle;

                $existing = $existingByNumber->get($dayNum);
                if ($existing) {
                    $existing->update([
                        'title'               => $sessionTitle,
                        'session_date'        => $agendaDate->toDateString(),
                        'start_time'          => $startTime,
                        'end_time'            => $endTime,
                        'attendance_start_at' => $startTime->copy()->subMinutes(15),
                        'attendance_end_at'   => $endTime->copy()->addMinutes(30),
                    ]);
                } else {
                    BimtekEventSession::create([
                        'bimtek_event_id'     => $event->id,
                        'session_number'      => $dayNum,
                        'title'               => $sessionTitle,
                        'session_date'        => $agendaDate->toDateString(),
                        'start_time'          => $startTime,
                        'end_time'            => $endTime,
                        'zoom_url'            => $event->zoom_url ?: 'https://zoom.us/j/98765432100',
                        'zoom_meeting_id'     => $event->zoom_meeting_id ?: '987 6543 2100',
                        'zoom_passcode'       => $event->zoom_passcode ?: 'SIRENATA',
                        'attendance_start_at' => $startTime->copy()->subMinutes(15),
                        'attendance_end_at'   => $endTime->copy()->addMinutes(30),
                    ]);
                }

                $syncedCount++;
            }
        }

        $this->command?->info("NearestSessionDemoSeeder selesai: {$syncedCount} sesi Live Zoom disinkronkan ke tanggal masing-masing agenda.");
    }
}
