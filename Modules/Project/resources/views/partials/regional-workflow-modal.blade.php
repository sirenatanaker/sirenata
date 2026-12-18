@php
    $workflowNoticeKey = 'sirenata_regional_workflow_' . (auth()->id() ?? 'guest') . '_' . session()->getId();
@endphp

<div x-data="{
        open: false,
        storageKey: @js($workflowNoticeKey),
        init() {
            try {
                if (!localStorage.getItem(this.storageKey)) {
                    this.open = true;
                }
            } catch (e) {}
        },
        close() {
            this.open = false;
            try {
                localStorage.setItem(this.storageKey, '1');
            } catch (e) {}
        }
    }" class="inline-flex">
    <button type="button" @click="open = true"
        class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 hover:border-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors cursor-pointer whitespace-nowrap"
        title="Lihat alur tahapan dan arti status proyek daerah">
        <i class="fas fa-circle-info text-[#0B5CFF] text-sm" aria-hidden="true"></i>
        <span>Alur &amp; Status</span>
    </button>

    <template x-teleport="body">
        <div x-show="open" x-cloak
            @keydown.escape.window="close()"
            role="dialog" aria-modal="true" aria-labelledby="workflowModalTitle"
            class="fixed inset-0 z-50 flex items-center justify-center p-4">
            {{-- Backdrop --}}
            <div x-show="open"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="close()"
                class="fixed inset-0 bg-slate-900/50"></div>

            {{-- Panel Modal --}}
            <div x-show="open"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative z-10 w-full max-w-3xl bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden max-h-[90vh] flex flex-col">

                {{-- Header Modal --}}
                <div class="px-6 py-4 border-b border-slate-200 flex items-start justify-between gap-4">
                    <div>
                        <h2 id="workflowModalTitle" class="text-lg font-bold text-[#13416B] tracking-tight">
                            Alur Tahapan &amp; Status Proyek Daerah
                        </h2>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Ringkasan proses persetujuan, penyusunan tim, hingga pelaksanaan proyek RTK daerah.
                        </p>
                    </div>
                    <button type="button" @click="close()" aria-label="Tutup panduan alur dan status"
                        class="w-9 h-9 inline-flex items-center justify-center rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors cursor-pointer shrink-0">
                        <i class="fas fa-times text-sm" aria-hidden="true"></i>
                    </button>
                </div>

                {{-- Konten Modal --}}
                <div class="p-6 overflow-y-auto space-y-5">
                    <ol class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <li class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="text-xs font-semibold text-slate-500 tabular-nums">
                                    01 <span class="mx-1 text-slate-300" aria-hidden="true">|</span> Admin Pusat
                                </span>
                                <i class="fas fa-chevron-right text-[10px] text-slate-400" aria-hidden="true"></i>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-500 text-white">
                                Menunggu Persetujuan
                            </span>
                            <p class="text-[13px] text-slate-600 leading-relaxed mt-2">
                                Daerah mengajukan usulan proyek dan dokumen SK. Admin Pusat meninjau usulan, mengatur prasyarat kursus LMS, lalu menyetujui.
                            </p>
                        </li>

                        <li class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="text-xs font-semibold text-slate-500 tabular-nums">
                                    02 <span class="mx-1 text-slate-300" aria-hidden="true">|</span> Admin Daerah
                                </span>
                                <i class="fas fa-chevron-right text-[10px] text-slate-400" aria-hidden="true"></i>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-sky-600 text-white">
                                Menunggu Tim
                            </span>
                            <p class="text-[13px] text-slate-600 leading-relaxed mt-2">
                                Setelah disetujui Pusat, Admin Daerah menyusun Ketua dan Anggota Tim yang memenuhi prasyarat dalam batas waktu <strong class="font-semibold text-slate-800">14 hari</strong>.
                            </p>
                        </li>

                        <li class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="text-xs font-semibold text-slate-500 tabular-nums">
                                    03 <span class="mx-1 text-slate-300" aria-hidden="true">|</span> Tim Daerah
                                </span>
                                <i class="fas fa-chevron-right text-[10px] text-slate-400" aria-hidden="true"></i>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-blue-600 text-white">
                                On Progress
                            </span>
                            <p class="text-[13px] text-slate-600 leading-relaxed mt-2">
                                Tim kerja telah ditetapkan dan proyek RTK mulai berjalan sesuai periode pelaksanaan yang ditentukan.
                            </p>
                        </li>

                        <li class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="text-xs font-semibold text-slate-500 tabular-nums">
                                    04 <span class="mx-1 text-slate-300" aria-hidden="true">|</span> Tahap Akhir
                                </span>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-600 text-white">
                                Selesai
                            </span>
                            <p class="text-[13px] text-slate-600 leading-relaxed mt-2">
                                Seluruh tahapan pelaksanaan proyek RTK daerah telah selesai dilakukan.
                            </p>
                        </li>
                    </ol>

                    {{-- Catatan Cabang Pengecualian: Kedaluwarsa --}}
                    <div class="p-4 rounded-xl bg-rose-50/60 border border-rose-200/80 flex flex-col sm:flex-row sm:items-start gap-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-600 text-white self-start shrink-0 mt-0.5">
                            Kedaluwarsa
                        </span>
                        <p class="text-[13px] text-slate-700 leading-relaxed">
                            Terjadi apabila tahap <strong class="font-semibold text-slate-900">02 Menunggu Tim</strong> melewati batas 14 hari sebelum tim ditentukan. Admin Pusat perlu memilih <strong class="font-semibold text-slate-900">Buka Kembali</strong> agar daerah dapat menyusun tim kembali.
                        </p>
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="px-6 py-3.5 border-t border-slate-200 bg-slate-50/60 flex justify-end">
                    <button type="button" @click="close()"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                        Mengerti, Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
