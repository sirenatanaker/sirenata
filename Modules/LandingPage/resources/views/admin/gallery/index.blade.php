<x-dashboard::layouts.dashboard title="Manajemen Galeri - SIRENATA">
    <div class="p-2 sm:p-6 space-y-6">
        <x-breadcrumb :home="route('super-admin.dashboard')" :items="[
            ['label' => 'Manajemen Konten'],
            ['label' => 'Galeri']
        ]" />

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-bold mb-1"><i class="fas fa-exclamation-circle mr-1.5"></i> Mohon periksa kembali isian Anda:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Bagian 1: Manajemen Video Utama (Khusus Video Utama memiliki Judul & Deskripsi) --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 bg-slate-50/70">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Video Utama Galeri</h2>
                    <p class="text-xs text-slate-500">Video sorotan yang tampil pada landing page dan bagian atas halaman Galeri (memiliki judul &amp; deskripsi).</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-button :href="route('landingpage.gallery.index')" target="_blank" variant="white" icon="fas fa-external-link-alt">
                        <span class="hidden sm:inline">Lihat Publik</span>
                    </x-button>
                    <x-button x-data x-on:click="$dispatch('open-modal', 'edit-main-video')" variant="primary" icon="fas fa-video">
                        Ubah Video Utama
                    </x-button>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
                <div class="lg:col-span-5">
                    @if ($video?->video_url)
                        <div class="rounded-xl overflow-hidden bg-slate-950 border border-slate-200 aspect-video shadow-xs">
                            <video src="{{ $video->video_url }}" poster="{{ $video->thumbnail_url }}" controls preload="metadata" class="w-full h-full object-contain"></video>
                        </div>
                    @else
                        <div class="rounded-xl border-2 border-dashed border-slate-200 aspect-video flex flex-col items-center justify-center text-slate-400 bg-slate-50">
                            <i class="fas fa-video-slash text-2xl mb-2"></i>
                            <span class="text-xs font-medium">Belum ada video utama</span>
                        </div>
                    @endif
                </div>
                <div class="lg:col-span-7 space-y-2.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#13416B]/10 text-[#13416B]">
                        <i class="fas fa-play-circle text-xs"></i> Aktif di Landing Page &amp; /galeri
                    </span>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                        {{ $video->title ?? 'Belum diatur' }}
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ $video->description ?? 'Tambahkan deskripsi singkat mengenai video utama ekosistem SIRENATA.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Bagian 2: Koleksi Foto Galeri (Tanpa Judul & Deskripsi, Hanya Kategori + Tanggal + Status) --}}
        <x-dashboard::filter-card
            title="Koleksi Foto Galeri"
            :total="$counts['all'] . ' Foto (' . $counts['published'] . ' Tayang · ' . $counts['draft'] . ' Draft)'"
            :resetUrl="route('super-admin.gallery.index')">

            <x-slot name="actions">
                <x-button x-data x-on:click="$dispatch('open-modal', 'upload-gallery-photos')" variant="primary" icon="fas fa-cloud-upload-alt">
                    Unggah Foto
                </x-button>
            </x-slot>

            <x-slot name="filter_inputs">
                {{-- Filter Kategori --}}
                <div class="w-full sm:w-56">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Kategori Foto</label>
                    <select name="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status --}}
                <div class="w-full sm:w-44">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="published" @selected(request('status') === 'published')>Dipublikasikan</option>
                    </select>
                </div>

                {{-- Per Page --}}
                <div class="w-full sm:w-36">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Per Halaman</label>
                    <select name="per_page" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach ([12, 24, 48] as $page)
                            <option value="{{ $page }}" @selected((int) request('per_page', 12) === $page)>{{ $page }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot>

            <div class="p-5">
                @if ($photos->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($photos as $photo)
                            <div class="group rounded-xl border border-slate-200 bg-white overflow-hidden shadow-2xs hover:shadow-md transition-all flex flex-col">
                                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                                    <img src="{{ $photo->image_url }}" alt="{{ $photo->category }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                                    {{-- Status Badge --}}
                                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold shadow-sm {{ $photo->isPublished() ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }}">
                                        {{ $photo->isPublished() ? 'Tayang' : 'Draft' }}
                                    </span>

                                    {{-- Label Kecil Kategori --}}
                                    <span class="absolute bottom-2.5 left-2.5 max-w-[85%] truncate px-2.5 py-0.5 rounded-full bg-black/60 backdrop-blur-sm border border-white/15 text-white text-[11px] font-medium">
                                        {{ $photo->category }}
                                    </span>
                                </div>

                                <div class="p-3 flex items-center justify-between gap-2 text-xs text-slate-500 border-t border-slate-100">
                                    <span class="truncate">
                                        <i class="far fa-calendar-alt mr-1 text-slate-400"></i>
                                        {{ ($photo->taken_at ?? $photo->created_at)->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <form action="{{ route('super-admin.gallery.photos.toggle-status', $photo) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                title="{{ $photo->isPublished() ? 'Kembalikan ke Draft' : 'Publikasikan' }}"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors cursor-pointer {{ $photo->isPublished() ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }}">
                                                <i class="fas {{ $photo->isPublished() ? 'fa-file-pen' : 'fa-paper-plane' }} text-[11px]"></i>
                                            </button>
                                        </form>
                                        <button type="button" x-data x-on:click="$dispatch('open-modal', 'edit-photo-{{ $photo->id }}')"
                                            title="Ubah Foto"
                                            class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-[#13416B] text-slate-600 hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                                            <i class="fas fa-pen text-[11px]"></i>
                                        </button>
                                        <x-modal-delete
                                            :id="'delete-photo-' . $photo->id"
                                            title="Hapus Foto Galeri"
                                            message="Apakah Anda yakin ingin menghapus foto ini dari galeri?"
                                            :item-name="'Foto kategori ' . $photo->category"
                                            buttonText=""
                                            buttonIcon="fas fa-trash text-[11px]"
                                            buttonClass="w-7 h-7 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white flex items-center justify-center transition-colors cursor-pointer"
                                            :route="route('super-admin.gallery.photos.destroy', $photo)" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-14 text-center">
                        <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-3">
                            <i class="far fa-images text-xl"></i>
                        </div>
                        <p class="text-base font-medium text-slate-700">Belum ada foto galeri pada filter ini.</p>
                    </div>
                @endif
            </div>

            @if ($photos->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $photos->links('pagination::tailwind') }}
                </div>
            @endif
        </x-dashboard::filter-card>
    </div>

    {{-- Modal Edit Video Utama --}}
    <x-modal name="edit-main-video" title="Pengaturan Video Utama Galeri" maxWidth="sm:max-w-xl">
        <form action="{{ route('super-admin.gallery.video.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Video Utama <span class="text-red-500">*</span></label>
                <input type="text" name="title" required value="{{ old('title', $video->title ?? '') }}"
                    placeholder="Contoh: Mengenal Ekosistem SIRENATA Kemnaker RI"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Video</label>
                <textarea name="description" rows="3"
                    placeholder="Penjelasan singkat isi video utama..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">{{ old('description', $video->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    File Video (MP4 / WEBM) <span class="text-xs font-normal text-slate-400">{{ $video ? '(kosongkan jika tidak mengganti video)' : '*' }}</span>
                </label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime" {{ $video ? '' : 'required' }}
                    class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#13416B]/10 file:text-[#13416B] hover:file:bg-[#13416B]/20 cursor-pointer border border-slate-300 rounded-xl p-1.5">
                <p class="text-[11px] text-slate-500 mt-1">Ukuran maksimal 50 MB (MP4, WEBM, atau MOV).</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Thumbnail Video (JPG / PNG / WEBP) <span class="text-xs font-normal text-slate-400">(opsional, default: Gedung Kemnaker RI)</span>
                </label>
                @if ($video?->thumbnail_url)
                    <div class="mb-2 rounded-lg overflow-hidden border border-slate-200 aspect-video max-h-32 bg-slate-100">
                        <img src="{{ $video->thumbnail_url }}" alt="Preview Thumbnail Video" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="thumbnail_file" accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#13416B]/10 file:text-[#13416B] hover:file:bg-[#13416B]/20 cursor-pointer border border-slate-300 rounded-xl p-1.5">
                <p class="text-[11px] text-slate-500 mt-1">Disarankan rasio 16:9, ukuran maksimal 5 MB.</p>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <x-button type="button" x-on:click="$dispatch('close-modal', 'edit-main-video')" variant="white">Batal</x-button>
                <x-button type="submit" variant="primary">Simpan Video</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Unggah Foto Baru (Bisa Banyak Foto Sekaligus) --}}
    <x-modal name="upload-gallery-photos" title="Unggah Foto ke Galeri" maxWidth="sm:max-w-xl">
        <form action="{{ route('super-admin.gallery.photos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori Foto <span class="text-red-500">*</span></label>
                    <input type="text" name="category" list="gallery-category-options" required
                        value="{{ old('category', $categories[0] ?? 'Rencana Tenaga Kerja') }}"
                        placeholder="Pilih atau ketik kategori baru..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                    <datalist id="gallery-category-options">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Kegiatan (Manual) <span class="text-red-500">*</span></label>
                    <input type="date" name="taken_at" required value="{{ old('taken_at', now()->toDateString()) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Status Publikasi <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                        <option value="draft" selected>Simpan sebagai Draft dulu</option>
                        <option value="published">Langsung Publikasikan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Rasio Tampilan Masonry</label>
                    <select name="aspect" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                        <option value="">Otomatis Bervariasi</option>
                        @foreach ($aspectOptions as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Foto (Bisa lebih dari 1) <span class="text-red-500">*</span></label>
                <input type="file" name="photos[]" multiple required accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#13416B]/10 file:text-[#13416B] hover:file:bg-[#13416B]/20 cursor-pointer border border-slate-300 rounded-xl p-1.5">
                <p class="text-[11px] text-slate-400 mt-1">Format JPG, PNG, atau WEBP (maks. 5 MB per foto, hingga 20 foto sekaligus).</p>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <x-button type="button" x-on:click="$dispatch('close-modal', 'upload-gallery-photos')" variant="white">Batal</x-button>
                <x-button type="submit" variant="primary">Unggah Foto</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit per Foto --}}
    @foreach ($photos as $photo)
        <x-modal name="edit-photo-{{ $photo->id }}" title="Ubah Detail Foto Galeri" maxWidth="sm:max-w-lg">
            <form action="{{ route('super-admin.gallery.photos.update', $photo) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/9] bg-slate-100">
                    <img src="{{ $photo->image_url }}" alt="{{ $photo->category }}" class="w-full h-full object-cover">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                        <input type="text" name="category" list="gallery-category-options" required value="{{ $photo->category }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="taken_at" required value="{{ optional($photo->taken_at ?? $photo->created_at)->format('Y-m-d') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            <option value="draft" @selected(!$photo->isPublished())>Draft</option>
                            <option value="published" @selected($photo->isPublished())>Dipublikasikan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Rasio Masonry</label>
                        <select name="aspect" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            @foreach ($aspectOptions as $val => $label)
                                <option value="{{ $val }}" @selected($photo->aspect === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Ganti File Foto <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#13416B]/10 file:text-[#13416B] cursor-pointer border border-slate-300 rounded-xl p-1.5">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <x-button type="button" x-on:click="$dispatch('close-modal', 'edit-photo-{{ $photo->id }}')" variant="white">Batal</x-button>
                    <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                </div>
            </form>
        </x-modal>
    @endforeach
</x-dashboard::layouts.dashboard>
