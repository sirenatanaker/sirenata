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

            // Hapus sesi berlebih jika jumlah sesi melebihi jumlah agenda kursus
            BimtekEventSession::where('bimtek_event_id', $event->id)
                ->where('session_number', '>', $totalAgendas)
                ->delete();

            $hasTodaySession = false;
            $firstStart = null;
            $firstAttStart = null;
            $lastEnd = null;
            $lastAttEnd = null;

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

                if ($agendaDate->isToday()) {
                    $now = now()->copy()->second(0);
                    $startTime = $now->copy()->subMinutes(30);
                    if (!$startTime->isSameDay($now)) {
                        $startTime = $now->copy()->startOfDay();
                    }

                    $endTime = $now->copy()->addHours(6);
                    if (!$endTime->isSameDay($now)) {
                        $endTime = $now->copy()->setTime(23, 30, 0);
                        if ($endTime->lte($now->copy()->addMinutes(45))) {
                            $endTime = $now->copy()->addHours(3);
                        }
                    }

                    $attendanceStart = $startTime->copy()->subMinutes(15);
                    if (!$attendanceStart->isSameDay($startTime)) {
                        $attendanceStart = $startTime->copy()->startOfDay();
                    }
                    $attendanceEnd = $endTime->copy()->addMinutes(25);
                } else {
                    $startTime = $agendaDate->copy()->setTime(9, 0, 0);
                    $endTime = $agendaDate->copy()->setTime(11, 0, 0);
                    $attendanceStart = $startTime->copy()->subMinutes(15);
                    $attendanceEnd = $endTime->copy()->addMinutes(30);
                }

                if ($i === 0) {
                    $firstStart = $startTime;
                    $firstAttStart = $attendanceStart;
                }
                $lastEnd = $endTime;
                $lastAttEnd = $attendanceEnd;

                $sessionTitle = 'Sesi Live Zoom: ' . $cleanTitle;

                $existing = $existingByNumber->get($dayNum);
                if ($existing) {
                    $existing->update([
                        'title'               => $sessionTitle,
                        'session_date'        => $agendaDate->toDateString(),
                        'start_time'          => $startTime,
                        'end_time'            => $endTime,
                        'attendance_start_at' => $attendanceStart,
                        'attendance_end_at'   => $attendanceEnd,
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
                        'attendance_start_at' => $attendanceStart,
                        'attendance_end_at'   => $attendanceEnd,
                    ]);
                }

                if ($agendaDate->isToday()) {
                    $hasTodaySession = true;
                    $event->update([
                        'zoom_scheduled_at'        => $startTime,
                        'zoom_end_at'              => $endTime,
                        'zoom_attendance_start_at' => $attendanceStart,
                        'zoom_attendance_end_at'   => $attendanceEnd,
                    ]);
                }

                $syncedCount++;
            }

            if (!$hasTodaySession && $firstStart && $lastEnd) {
                $event->update([
                    'zoom_scheduled_at'        => $firstStart,
                    'zoom_end_at'              => $lastEnd,
                    'zoom_attendance_start_at' => $firstAttStart,
                    'zoom_attendance_end_at'   => $lastAttEnd,
                ]);
            }
        }

        $this->command?->info("NearestSessionDemoSeeder selesai: {$syncedCount} sesi Live Zoom disinkronkan ke tanggal masing-masing agenda.");
    }
}
