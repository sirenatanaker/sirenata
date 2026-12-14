<div class="mb-5">
    <div class="flex items-center justify-between gap-2">
        <span class="reader-sidebar-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/70 text-slate-700"
            :class="{ '!bg-[#263346] !text-slate-200': isDark }">
            Topik Lainnya
        </span>
        @if ($totalTopicsCount > 0)
            <span class="text-xs font-semibold text-slate-600 tabular-nums"
                :class="{ '!text-slate-300': isDark }">
                {{ $completedTopicsCount }}/{{ $totalTopicsCount }}
            </span>
        @endif
    </div>
    @if ($cleanAgendaName !== '')
        <h2 class="text-sm font-bold text-slate-800 leading-snug mt-2.5"
            :class="{ '!text-slate-100': isDark }">
            {{ $cleanAgendaName }}
        </h2>
    @endif
</div>

<nav class="flex-1 space-y-2.5" aria-label="Daftar topik pada agenda saat ini">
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
            <div class="reader-topic-locked min-h-[44px] flex items-start gap-3 px-3.5 py-3 rounded-xl text-[13px] text-slate-500 cursor-not-allowed select-none"
                :class="{ '!text-slate-400': isDark }"
                title="Selesaikan topik sebelumnya terlebih dahulu">
                <span class="reader-topic-num-locked w-6 h-6 rounded-full border border-slate-200 bg-slate-100/80 text-slate-500 text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5"
                    :class="{ '!bg-[#1e2837] !border-[#263346] !text-slate-400': isDark }">
                    {{ $loop->iteration }}
                </span>
                <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
                <i class="reader-topic-lock fas fa-lock text-[11px] text-slate-400 shrink-0 mt-1"
                    :class="{ '!text-slate-400': isDark }"
                    aria-hidden="true"></i>
            </div>
        @else
            <a href="{{ $topicUrl }}"
                class="reader-topic-item min-h-[44px] {{ $isCurrentTopic ? 'reader-topic-active bg-[#13416B]/10 text-[#13416B] font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:text-slate-900 font-medium' }} group flex items-start gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-colors"
                :class="{
                    '{{ $isCurrentTopic ? '!bg-[#263346] !text-white' : '!text-slate-300 hover:!bg-[#1e2837] hover:!text-white' }}': isDark
                }"
                @if ($isCurrentTopic) aria-current="page" @endif>
                <span class="reader-topic-num w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5 {{ $isCurrentTopic ? 'bg-[#13416B] text-white' : 'bg-slate-200/80 text-slate-600 group-hover:bg-slate-300/80' }}"
                    :class="{
                        '{{ $isCurrentTopic ? '!bg-blue-500 !text-white' : '!bg-[#263346] !text-slate-300' }}': isDark
                    }">
                    {{ $loop->iteration }}
                </span>
                <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
                @if ($isTopicCompleted)
                    <i class="reader-topic-check fas fa-check text-[11px] text-emerald-600 shrink-0 mt-1"
                        :class="{ '!text-emerald-400': isDark }"
                        aria-hidden="true"
                        title="Selesai"></i>
                @endif
            </a>
        @endif

        @php $isPrevTopicDone = $isTopicCompleted; @endphp
    @empty
        <p class="px-3 py-2 text-xs text-slate-600" :class="{ '!text-slate-400': isDark }">Belum ada topik lainnya.</p>
    @endforelse
</nav>
