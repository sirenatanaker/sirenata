<x-dashboard::layouts.dashboard :title="($isEdit ? 'Ubah Berita' : 'Tulis Berita Baru') . ' - SIRENATA'">
    @push('styles')
        <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
        <style>
            .ql-toolbar.ql-snow {
                border-radius: 0.75rem 0.75rem 0 0;
                border-color: #cbd5e1;
                background-color: #f8fafc;
                padding: 10px 14px;
            }
            .ql-container.ql-snow {
                border-radius: 0 0 0.75rem 0.75rem;
                border-color: #cbd5e1;
                font-family: inherit;
                font-size: 15px;
                min-height: 360px;
                background-color: #ffffff;
            }
            .ql-editor {
                min-height: 360px;
                line-height: 1.75;
                color: #1e293b;
                padding: 18px 20px;
            }
            .ql-editor.ql-blank::before {
                font-style: normal;
                color: #94a3b8;
            }
            .ql-editor img {
                max-width: 100%;
                border-radius: 0.5rem;
                margin: 0.75rem 0;
            }
        </style>
    @endpush

    <div class="p-2 sm:p-6">
        <x-breadcrumb :home="route('super-admin.dashboard')" :items="[
            ['label' => 'Manajemen Konten'],
            ['label' => 'Berita', 'url' => route('super-admin.news.index')],
            ['label' => $isEdit ? 'Ubah Berita' : 'Tulis Berita Baru'],
        ]" />

        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    {{ $isEdit ? 'Ubah Berita' : 'Tulis Berita Baru' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Simpan terlebih dahulu sebagai <strong>Draft</strong> untuk ditinjau, lalu publikasikan kapan saja ke halaman publik SIRENATA.
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if ($isEdit)
                    <a href="{{ route('landingpage.news.show', $news->slug) }}{{ $news->isPublished() ? '' : '?preview=1' }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-colors">
                        <i class="fas fa-eye text-xs"></i>
                        <span>{{ $news->isPublished() ? 'Lihat di Publik' : 'Pratinjau Draft' }}</span>
                    </a>
                @endif
                <a href="{{ route('super-admin.news.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-colors">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-bold mb-1"><i class="fas fa-exclamation-circle mr-1.5"></i> Mohon periksa kembali formulir Anda:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="news-editor-form"
            action="{{ $isEdit ? route('super-admin.news.update', $news) : route('super-admin.news.store') }}"
            method="POST"
            enctype="multipart/form-data"
            x-data="{
                title: @js(old('title', $news->title ?? '')),
                slug: @js(old('slug', $news->slug ?? '')),
                slugManual: {{ $isEdit ? 'true' : 'false' }},
                previewUrl: @js($news->image_url),
                removeImage: false,
                makeSlug(text) {
                    return String(text || '')
                        .toLowerCase()
                        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                        .replace(/[^a-z0-9\s-]/g, '')
                        .trim()
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                },
                onTitleInput() {
                    if (!this.slugManual) {
                        this.slug = this.makeSlug(this.title);
                    }
                },
                onFileChange(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.removeImage = false;
                    this.previewUrl = URL.createObjectURL(file);
                }
            }">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <input type="hidden" name="submit_action" id="submit-action-input" value="{{ old('status', $news->status ?? 'draft') }}">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- Kolom Kiri (8): Judul, Ringkasan, Teks Editor Quill --}}
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-6 space-y-5">
                        {{-- Judul --}}
                        <div>
                            <label for="news-title" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Judul Berita <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="news-title" name="title" x-model="title" @input="onTitleInput()" required
                                placeholder="Masukkan judul berita yang informatif..."
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm sm:text-base font-medium text-slate-900 focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                        </div>

                        {{-- Slug URL --}}
                        <div>
                            <label for="news-slug" class="block text-xs font-semibold text-slate-500 mb-1">
                                Tautan URL (Slug)
                            </label>
                            <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50 overflow-hidden focus-within:border-[#13416B] focus-within:bg-white transition-colors">
                                <span class="px-3 py-2 text-xs text-slate-400 border-r border-slate-200 shrink-0 select-none">/berita/</span>
                                <input type="text" id="news-slug" name="slug" x-model="slug" @input="slugManual = true"
                                    placeholder="otomatis-dari-judul"
                                    class="w-full px-3 py-2 text-xs sm:text-sm text-slate-700 bg-transparent border-0 focus:ring-0">
                            </div>
                        </div>

                        {{-- Ringkasan (Opsional) --}}
                        <div>
                            <label for="news-excerpt" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Ringkasan Singkat <span class="text-xs font-normal text-slate-400">(opsional — otomatis dari isi jika dikosongkan)</span>
                            </label>
                            <textarea id="news-excerpt" name="excerpt" rows="2"
                                placeholder="Ringkasan 1-2 kalimat yang tampil pada kartu berita di halaman depan..."
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-700 focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">{{ old('excerpt', $news->excerpt) }}</textarea>
                        </div>

                        {{-- Teks Editor Quill --}}
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Isi Berita <span class="text-red-500">*</span>
                                </label>
                                <span id="editor-upload-status" class="text-xs font-medium text-[#13416B] hidden">
                                    <i class="fas fa-circle-notch fa-spin mr-1"></i> Mengunggah gambar...
                                </span>
                            </div>
                            <div id="quill-news-editor">{!! old('content', $news->content) !!}</div>
                            <textarea name="content" id="news-content-input" class="hidden">{{ old('content', $news->content) }}</textarea>
                            <p class="text-xs text-slate-400 mt-1.5">
                                Mendukung judul sub-bagian, daftar poin, kutipan, tautan, serta unggah gambar langsung di dalam artikel.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan (4): Publikasi, Tanggal Manual, Kategori, Penulis, Sampul --}}
                <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">

                    {{-- Kartu Pengaturan Publikasi & Sistem Draft --}}
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Publikasi &amp; Draft</h2>
                            @if ($isEdit)
                                @if ($news->isPublished())
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Dipublikasikan</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Draft</span>
                                @endif
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Baru (Draft)</span>
                            @endif
                        </div>

                        {{-- Input Manual Tanggal Berita --}}
                        <div>
                            <label for="news-published-at" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Tanggal Berita (Manual) <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="news-published-at" name="published_at" required
                                value="{{ old('published_at', optional($news->published_at)->format('Y-m-d') ?? now()->toDateString()) }}"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                            <p class="text-[11px] text-slate-400 mt-1">Tanggal yang ditampilkan pada kartu dan halaman baca berita.</p>
                        </div>

                        {{-- Kategori Divisi --}}
                        <div>
                            <label for="news-category" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Kategori / Divisi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="news-category" name="category" list="news-category-options" required
                                value="{{ old('category', $news->category ?? 'Tim Makro') }}"
                                placeholder="Pilih atau ketik kategori..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                            <datalist id="news-category-options">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}"></option>
                                @endforeach
                            </datalist>
                        </div>

                        {{-- Penulis --}}
                        <div>
                            <label for="news-author" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Nama Penulis / Tim
                            </label>
                            <input type="text" id="news-author" name="author_name"
                                value="{{ old('author_name', $news->author_name) }}"
                                placeholder="Contoh: Tim Makro · Pusrenaker"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                        </div>

                        {{-- Tags --}}
                        <div>
                            <label for="news-tags" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Tag Artikel <span class="text-xs font-normal text-slate-400">(pisahkan dengan koma)</span>
                            </label>
                            <input type="text" id="news-tags" name="tags"
                                value="{{ old('tags', $news->tags) }}"
                                placeholder="RTK Makro, Pusrenaker, SIRENATA"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 focus:ring-2 focus:ring-[#13416B]/25 focus:border-[#13416B]">
                        </div>

                        {{-- Tombol Aksi Simpan Draft / Publikasikan --}}
                        <div class="pt-3 border-t border-slate-100 flex flex-col gap-2.5">
                            <button type="button" onclick="submitNewsForm('draft')"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-sm transition-colors cursor-pointer">
                                <i class="fas fa-file-pen"></i>
                                <span>Simpan sebagai Draft</span>
                            </button>
                            <button type="button" onclick="submitNewsForm('published')"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#13416B] hover:bg-[#0f3457] text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                                <i class="fas fa-paper-plane"></i>
                                <span>{{ $isEdit && $news->isPublished() ? 'Simpan Perubahan (Tayang)' : 'Simpan & Publikasikan' }}</span>
                            </button>
                        </div>
                    </div>

                    {{-- Kartu Gambar Sampul --}}
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 space-y-3">
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                            Gambar Sampul
                        </h2>

                        <input type="hidden" name="remove_image" :value="removeImage ? '1' : '0'">

                        <div x-show="previewUrl && !removeImage" class="relative rounded-xl overflow-hidden border border-slate-200 aspect-[16/10] bg-slate-100">
                            <img :src="previewUrl" alt="Preview Sampul" class="w-full h-full object-cover">
                            <button type="button" @click="removeImage = true; previewUrl = null; $refs.coverInput.value = ''"
                                class="absolute top-2 right-2 w-8 h-8 rounded-full bg-red-600/90 hover:bg-red-700 text-white flex items-center justify-center shadow-md cursor-pointer"
                                title="Hapus gambar">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>

                        <label class="flex flex-col items-center justify-center w-full px-4 py-5 border-2 border-dashed border-slate-300 hover:border-[#13416B] rounded-xl bg-slate-50 hover:bg-slate-100/70 transition-colors cursor-pointer text-center">
                            <i class="far fa-image text-2xl text-slate-400 mb-1.5"></i>
                            <span class="text-xs font-semibold text-slate-700">Pilih Gambar Sampul</span>
                            <span class="text-[11px] text-slate-400 mt-0.5">JPG, PNG, atau WEBP (maks. 4 MB)</span>
                            <input type="file" name="image" x-ref="coverInput" accept="image/jpeg,image/png,image/webp" @change="onFileChange($event)" class="hidden">
                        </label>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const uploadUrl = @js(route('super-admin.news.upload-image'));
                const csrfToken = @js(csrf_token());
                const statusEl = document.getElementById('editor-upload-status');

                const quill = new Quill('#quill-news-editor', {
                    theme: 'snow',
                    placeholder: 'Tulis isi berita secara lengkap di sini...',
                    modules: {
                        toolbar: {
                            container: [
                                [{ header: [1, 2, 3, false] }],
                                ['bold', 'italic', 'underline', 'strike'],
                                [{ align: [] }],
                                [{ list: 'ordered' }, { list: 'bullet' }],
                                ['blockquote', 'link', 'image'],
                                ['clean']
                            ],
                            handlers: {
                                image: function () {
                                    const input = document.createElement('input');
                                    input.setAttribute('type', 'file');
                                    input.setAttribute('accept', 'image/jpeg,image/png,image/webp,image/gif');
                                    input.click();

                                    input.onchange = async () => {
                                        const file = input.files && input.files[0];
                                        if (!file) return;

                                        const formData = new FormData();
                                        formData.append('image', file);

                                        if (statusEl) statusEl.classList.remove('hidden');
                                        try {
                                            const res = await fetch(uploadUrl, {
                                                method: 'POST',
                                                headers: {
                                                    'X-CSRF-TOKEN': csrfToken,
                                                    'Accept': 'application/json',
                                                },
                                                body: formData,
                                            });
                                            if (!res.ok) throw new Error('Upload gagal');
                                            const data = await res.json();
                                            const range = quill.getSelection(true) || { index: quill.getLength() };
                                            quill.insertEmbed(range.index, 'image', data.url);
                                            quill.setSelection(range.index + 1);
                                        } catch (err) {
                                            alert('Gagal mengunggah gambar. Pastikan format JPG/PNG/WEBP dan ukuran maksimal 4 MB.');
                                        } finally {
                                            if (statusEl) statusEl.classList.add('hidden');
                                        }
                                    };
                                }
                            }
                        }
                    }
                });

                window.submitNewsForm = function (action) {
                    const form = document.getElementById('news-editor-form');
                    const contentInput = document.getElementById('news-content-input');
                    const actionInput = document.getElementById('submit-action-input');

                    const plainText = quill.getText().trim();
                    const hasImage = quill.root.querySelector('img') !== null;

                    if (!plainText && !hasImage) {
                        alert('Isi berita tidak boleh kosong.');
                        quill.focus();
                        return;
                    }

                    contentInput.value = quill.root.innerHTML;
                    actionInput.value = action;
                    form.requestSubmit();
                };
            });
        </script>
    @endpush
</x-dashboard::layouts.dashboard>
