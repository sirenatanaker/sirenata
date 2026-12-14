@php
    $agendaPct = $totalTopicsCount > 0 ? (int) round(($completedTopicsCount / $totalTopicsCount) * 100) : 0;
@endphp

<div class="mb-5 pb-4 border-b border-slate-200/80 reader-sidebar-divider"
    :class="{ '!border-[#263346]': isDark }">
    @if ($cleanAgendaName !== '')
        <h2 class="text-sm font-semibold text-slate-800 leading-snug"
            :class="{ '!text-slate-100': isDark }">
            {{ $cleanAgendaName }}
        </h2>
    @endif

    @if ($totalTopicsCount > 0)
        <div class="{{ $cleanAgendaName !== '' ? 'mt-3' : '' }} w-full h-1 bg-slate-200/80 rounded-full overflow-hidden"
            :class="{ '!bg-[#263346]': isDark }"
            role="progressbar"
            aria-valuenow="{{ $agendaPct }}"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="Progres topik agenda {{ $agendaPct }} persen">
            <div class="h-full rounded-full transition-all duration-300 bg-slate-700"
                :class="{ '!bg-slate-300': isDark }"
                style="width: {{ $agendaPct }}%"></div>
        </div>
    @endif
</div>

<nav class="flex-1 space-y-1" aria-label="Daftar topik pada agenda saat ini">
    @php $isPrevTopicDone = true; @endphp
    @forelse ($sectionTopics as $topicItem)
        @php
            $topicId = (string) data_get($topicItem, 'id');
            $topicName = data_get($topicItem, 'name', 'Topik');
            $isTopicCompleted = (bool) data_get($topicItem, 'is_completed', false);
            $isCurrentTopic = $topicId === $currentContentId;
            $isTopicLocked = $canReviewAllTopics
                ? false
                : ($isWaitingForCourseStart || (!$isPrevTopicDone && !$isTopicCompleted && !$isCurrentTopic));
            $topicUrl = route('user.course.content.show', ['slug' => $courseSlugVal, 'content' => $topicId]);
        @endphp

        @if ($isTopicLocked)
            <div class="reader-topic-locked min-h-[44px] flex items-start gap-3 px-3 py-2.5 rounded-lg text-[13px] text-slate-500 cursor-not-allowed select-none opacity-70"
                :class="{ '!text-slate-400': isDark }"
                title="Selesaikan topik sebelumnya terlebih dahulu">
                <span class="w-5 h-5 rounded-full border border-slate-200 bg-slate-100 text-slate-400 text-[9px] flex items-center justify-center shrink-0 mt-0.5"
                    :class="{ '!bg-[#1e2837] !border-[#263346] !text-slate-400': isDark }"
                    aria-hidden="true">
                    <i class="fas fa-lock"></i>
                </span>
                <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
            </div>
        @else
            <a href="{{ $topicUrl }}"
                class="reader-topic-item min-h-[44px] group flex items-start gap-3 px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ $isCurrentTopic ? 'reader-topic-active bg-slate-200/65 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-200/40 hover:text-slate-900 font-medium' }}"
                :class="{
                    '{{ $isCurrentTopic ? '!bg-[#263346] !text-white' : '!text-slate-300 hover:!bg-[#1e2837] hover:!text-white' }}': isDark
                }"
                @if ($isCurrentTopic) aria-current="page" @endif>
                @if ($isTopicCompleted && !$isCurrentTopic)
                    <span class="w-5 h-5 rounded-full bg-slate-200/90 text-slate-600 text-[9px] flex items-center justify-center shrink-0 mt-0.5"
                        :class="{ '!bg-[#263346] !text-slate-300': isDark }"
                        aria-hidden="true"
                        title="Selesai">
                        <i class="fas fa-check"></i>
                    </span>
                @elseif ($isCurrentTopic)
                    <span class="w-5 h-5 rounded-full bg-slate-800 text-white text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums"
                        :class="{ '!bg-slate-200 !text-slate-900': isDark }">
                        {{ $loop->iteration }}
                    </span>
                @else
                    <span class="w-5 h-5 rounded-full border border-slate-300 bg-white text-slate-600 group-hover:border-slate-400 group-hover:text-slate-800 text-[10px] font-semibold flex items-center justify-center shrink-0 mt-0.5 tabular-nums transition-colors"
                        :class="{ '!bg-[#131A26] !border-[#334155] !text-slate-300 group-hover:!border-slate-400 group-hover:!text-white': isDark }">
                        {{ $loop->iteration }}
                    </span>
                @endif

                <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
            </a>
        @endif

        @php $isPrevTopicDone = $isTopicCompleted; @endphp
    @empty
        <p class="px-3 py-2 text-xs text-slate-600" :class="{ '!text-slate-400': isDark }">Belum ada topik lainnya.</p>
    @endforelse
</nav>
