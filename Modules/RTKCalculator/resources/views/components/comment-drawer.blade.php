<aside
    id="rtkCommentDrawer"
    class="sirenata-drawer fixed top-0 right-0 bottom-0 w-[min(400px,100vw)] bg-white border-l border-slate-200 z-[120] flex flex-col"
    role="dialog"
    aria-label="Komentar proyeksi RTK"
    hidden
>
    <div class="sirenata-drawer-head px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2 bg-white">
        <h2 class="m-0 text-[15px] font-semibold text-slate-900 tracking-[-0.01em]">Komentar</h2>
        <button
            type="button"
            id="rtkCommentClose"
            class="sirenata-drawer-close inline-flex items-center justify-center w-8 h-8 rounded-md bg-transparent border border-transparent text-slate-500 cursor-pointer text-[15px] transition-colors hover:bg-slate-100 hover:text-slate-900"
            aria-label="Tutup panel komentar"
        >
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>

    <div class="sirenata-drawer-tabs flex gap-4 px-4 border-b border-slate-200 bg-white" role="tablist" aria-label="Filter status komentar">
        <button type="button" class="sirenata-dtab is-active" data-comment-filter="open">Terbuka</button>
        <button type="button" class="sirenata-dtab" data-comment-filter="resolved">Selesai</button>
        <button type="button" class="sirenata-dtab" data-comment-filter="all">Semua</button>
    </div>

    <div id="rtkCommentList" class="flex-1 overflow-y-auto bg-white"></div>

    <form id="rtkCommentForm" class="sirenata-drawer-form px-4 py-3 border-t border-slate-200 bg-slate-50 flex flex-col gap-2">
        <div class="sirenata-anchor-pill inline-flex items-center gap-1 text-[11px] text-slate-600 max-w-full overflow-hidden text-ellipsis whitespace-nowrap">
            <span>Lokasi:</span>
            <strong id="rtkAnchorLabel" class="font-semibold text-inherit">Umum</strong>
        </div>
        <label for="rtkCommentBody" class="sr-only">Tulis komentar atau catatan proyek</label>
        <textarea
            id="rtkCommentBody"
            class="w-full min-h-[68px] resize-y px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 text-[13px] leading-[1.45] focus:outline-none focus:border-[#0B5CFF] focus:ring-2 focus:ring-[#0B5CFF]/15"
            placeholder="Tulis catatan atau masukan (Alt+Klik sel untuk menandai baris/tahun)..."
            maxlength="2000"
            required
        ></textarea>
        <button
            type="submit"
            id="rtkCommentSubmit"
            class="self-end px-4 py-2 rounded-lg border-0 bg-[#13416B] text-white text-[13px] font-medium cursor-pointer transition-colors hover:bg-[#0D3254] disabled:opacity-50"
        >
            Kirim Komentar
        </button>
    </form>
</aside>

<div
    id="rtkCellPopover"
    class="sirenata-popover fixed z-[140] w-[min(360px,calc(100vw-24px))] max-h-[min(420px,70vh)] bg-white border border-slate-200 rounded-[10px] shadow-xl flex flex-col overflow-hidden"
    role="dialog"
    aria-label="Komentar pada sel"
    hidden
>
    <div class="sirenata-pop-head px-3.5 py-2.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
        <span id="rtkPopoverTitle" class="text-[13px] font-semibold text-slate-900">Komentar Sel</span>
        <button
            type="button"
            id="rtkPopoverClose"
            class="sirenata-pop-close inline-flex items-center justify-center w-7 h-7 rounded-md bg-transparent border-0 text-slate-500 cursor-pointer text-[13px] transition-colors hover:bg-slate-200 hover:text-slate-900"
            aria-label="Tutup popover komentar"
        >
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
    <div id="rtkPopoverBody" class="overflow-y-auto bg-white"></div>
</div>
