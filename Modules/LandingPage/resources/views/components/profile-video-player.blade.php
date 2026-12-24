@props([
    'video' => null,
    'containerClass' => 'h-[280px] sm:h-[400px] md:h-[450px]',
])

@php
    $videoUrl = $video?->video_url ?? null;
    $thumbnailUrl = !empty($video?->poster_url)
        ? $video->poster_url
        : asset('images/gedung_kemnaker_bg.webp');
    $videoTitle = $video?->title ?? 'Video Profil SIRENATA';
    $videoDesc = $video?->description ?? '';
@endphp

<div {{ $attributes->merge(['class' => "relative group rounded-xl overflow-hidden border border-white/15 w-full bg-slate-950 {$containerClass}"]) }}
    x-data="{
        started: false,
        playing: false,
        muted: false,
        duration: 0,
        currentTime: 0,
        isSeeking: false,

        init() {
            this.$watch('started', (val) => {
                if (!val && this.$refs.player) {
                    this.$refs.player.pause();
                    this.playing = false;
                }
            });
        },
        start() {
            this.started = true;
            this.$nextTick(() => {
                const v = this.$refs.player;
                if (!v) return;
                v.play().then(() => { this.playing = true; }).catch(() => {});
            });
        },
        stop() {
            const v = this.$refs.player;
            if (v) {
                v.pause();
                v.currentTime = 0;
            }
            this.playing = false;
            this.currentTime = 0;
            this.started = false;
        },
        togglePlay() {
            const v = this.$refs.player;
            if (!v) return;
            if (v.paused || v.ended) {
                v.play().then(() => { this.playing = true; }).catch(() => {});
            } else {
                v.pause();
                this.playing = false;
            }
        },
        skip(seconds) {
            const v = this.$refs.player;
            if (!v || !isFinite(v.duration)) return;
            const target = Math.max(0, Math.min(v.duration, v.currentTime + seconds));
            v.currentTime = target;
            this.currentTime = target;
        },
        seekTo(val) {
            const v = this.$refs.player;
            if (!v) return;
            const target = parseFloat(val);
            if (!isNaN(target)) {
                v.currentTime = target;
                this.currentTime = target;
            }
        },
        toggleMute() {
            const v = this.$refs.player;
            if (!v) return;
            v.muted = !v.muted;
            this.muted = v.muted;
        },
        toggleFullscreen() {
            const box = this.$refs.container;
            if (!box) return;
            if (document.fullscreenElement) {
                document.exitFullscreen?.();
            } else {
                box.requestFullscreen?.();
            }
        },
        formatTime(sec) {
            if (!isFinite(sec) || sec < 0) return '0:00';
            const m = Math.floor(sec / 60);
            const s = Math.floor(sec % 60);
            return m + ':' + String(s).padStart(2, '0');
        },
        get progressPercent() {
            if (!this.duration || this.duration <= 0) return 0;
            return Math.min(100, Math.max(0, (this.currentTime / this.duration) * 100));
        }
    }"
    x-ref="container"
    @keydown.escape.window="if (started && !document.fullscreenElement) stop()">

    @if ($videoUrl)
        {{-- Pemutar Video Profil Khusus Landing Page (Bebas Skip & Seek Durasi) --}}
        <video x-ref="player"
            src="{{ $videoUrl }}"
            poster="{{ $thumbnailUrl }}"
            preload="metadata"
            playsinline
            @loadedmetadata="duration = $el.duration || 0"
            @durationchange="duration = $el.duration || 0"
            @timeupdate="if (!isSeeking) currentTime = $el.currentTime"
            @play="playing = true"
            @pause="playing = false"
            @ended="playing = false"
            @click="if (started) togglePlay()"
            class="absolute inset-0 w-full h-full object-contain bg-black cursor-pointer"
            x-show="started"
            x-cloak></video>

        {{-- Tampilan Thumbnail & Tombol Play Sebelum Diputar --}}
        <button type="button" x-show="!started" @click="start()"
            aria-label="Putar video {{ $videoTitle }}"
            class="absolute inset-0 w-full h-full text-left cursor-pointer z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-amber-400">
            <img src="{{ $thumbnailUrl }}"
                alt="{{ $videoTitle }}"
                loading="lazy"
                class="absolute inset-0 w-full h-full object-cover object-[78%_20%] transition-transform duration-500 group-hover:scale-[1.02]">
            <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/30 transition-colors" aria-hidden="true"></div>

            {{-- Tombol Play Tengah --}}
            <div class="absolute inset-0 flex items-center justify-center z-20 pb-14 sm:pb-0">
                <span class="w-14 h-14 sm:w-16 sm:h-16 md:w-[72px] md:h-[72px] bg-[#0B5CFF] group-hover:bg-[#094EE0] rounded-full flex items-center justify-center text-white shadow-lg transition-colors duration-200">
                    <i class="fas fa-play text-base sm:text-xl ml-1" aria-hidden="true"></i>
                </span>
            </div>

            {{-- Judul & Deskripsi Bawah --}}
            <div class="absolute bottom-0 left-0 p-4 sm:p-6 md:p-8 w-full bg-gradient-to-t from-slate-950/95 via-slate-950/55 to-transparent z-10">
                <h3 class="font-['Oswald',sans-serif] text-lg sm:text-2xl md:text-[28px] font-semibold text-white mb-1 sm:mb-1.5 leading-snug line-clamp-2">
                    {{ $videoTitle }}
                </h3>
                @if ($videoDesc !== '')
                    <p class="text-slate-200 text-xs sm:text-sm md:text-[15px] line-clamp-2 max-w-2xl leading-relaxed">
                        {{ $videoDesc }}
                    </p>
                @endif
            </div>
        </button>

        {{-- Tombol Tutup (Kembali ke Thumbnail) --}}
        <button type="button" x-show="started" x-cloak @click="stop()"
            class="absolute top-3 right-3 z-30 w-9 h-9 rounded-lg bg-slate-950/80 hover:bg-slate-950 text-white flex items-center justify-center border border-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 transition-colors cursor-pointer"
            title="Tutup pemutar video"
            aria-label="Tutup pemutar video">
            <i class="fas fa-times text-sm" aria-hidden="true"></i>
        </button>

        {{-- Kontrol Pemutar Kustom (Bebas Seek / Skip -10d & +10d) --}}
        <div x-show="started" x-cloak
            class="absolute inset-x-0 bottom-0 z-30 bg-gradient-to-t from-slate-950/95 via-slate-950/80 to-transparent px-3.5 sm:px-5 pt-6 pb-3 space-y-2">
            {{-- Timeline Scrub Bar --}}
            <div class="relative flex items-center">
                <input type="range"
                    min="0"
                    :max="duration || 100"
                    step="0.1"
                    :value="currentTime"
                    @mousedown="isSeeking = true"
                    @touchstart.passive="isSeeking = true"
                    @input="seekTo($event.target.value)"
                    @mouseup="isSeeking = false"
                    @touchend="isSeeking = false"
                    @change="seekTo($event.target.value); isSeeking = false"
                    aria-label="Pindahkan durasi video"
                    class="w-full h-1.5 rounded-full appearance-none cursor-pointer accent-[#0B5CFF] bg-white/30">
            </div>

            {{-- Baris Tombol Kontrol --}}
            <div class="flex items-center justify-between gap-2 text-white">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <button type="button" @click="togglePlay()"
                        :aria-label="playing ? 'Jeda video' : 'Putar video'"
                        class="w-8 h-8 rounded-md hover:bg-white/15 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fas text-xs" :class="playing ? 'fa-pause' : 'fa-play'" aria-hidden="true"></i>
                    </button>

                    <button type="button" @click="skip(-10)"
                        title="Mundur 10 detik"
                        aria-label="Mundur 10 detik"
                        class="px-2 h-8 rounded-md hover:bg-white/15 inline-flex items-center gap-1 text-xs font-semibold tabular-nums transition-colors cursor-pointer">
                        <i class="fas fa-rotate-left text-[11px]" aria-hidden="true"></i>
                        <span>10d</span>
                    </button>

                    <button type="button" @click="skip(10)"
                        title="Maju 10 detik"
                        aria-label="Maju 10 detik"
                        class="px-2 h-8 rounded-md hover:bg-white/15 inline-flex items-center gap-1 text-xs font-semibold tabular-nums transition-colors cursor-pointer">
                        <span>10d</span>
                        <i class="fas fa-rotate-right text-[11px]" aria-hidden="true"></i>
                    </button>

                    <span class="text-xs font-medium text-slate-200 tabular-nums ml-1">
                        <span x-text="formatTime(currentTime)">0:00</span>
                        <span class="text-slate-400 mx-0.5">/</span>
                        <span x-text="formatTime(duration)">0:00</span>
                    </span>
                </div>

                <div class="flex items-center gap-1">
                    <button type="button" @click="toggleMute()"
                        :aria-label="muted ? 'Aktifkan suara' : 'Bisukan suara'"
                        class="w-8 h-8 rounded-md hover:bg-white/15 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fas text-xs" :class="muted ? 'fa-volume-xmark' : 'fa-volume-high'" aria-hidden="true"></i>
                    </button>

                    <button type="button" @click="toggleFullscreen()"
                        aria-label="Layar penuh"
                        class="w-8 h-8 rounded-md hover:bg-white/15 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fas fa-expand text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="absolute inset-0 flex flex-col items-center justify-center bg-[#13416B]/25 text-slate-300">
            <i class="fas fa-play-circle text-4xl mb-2.5 text-slate-400" aria-hidden="true"></i>
            <span class="text-sm font-semibold">Video profil belum tersedia</span>
        </div>
    @endif
</div>
