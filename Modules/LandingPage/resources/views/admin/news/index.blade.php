<x-dashboard::layouts.dashboard title="Manajemen Berita - SIRENATA">
    <div class="p-2 sm:p-6">
        <x-breadcrumb :home="route('super-admin.dashboard')" :items="[
            ['label' => 'Manajemen Konten'],
            ['label' => 'Berita']
        ]" />

        {{-- Ringkasan Status Cepat (Semua / Draft / Dipublikasikan) --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
            <a href="{{ route('super-admin.news.index', request()->except(['status', 'page'])) }}"
                class="flex items-center justify-between p-4 rounded-xl border transition-all {{ !request('status') ? 'bg-[#13416B] text-white border-[#13416B] shadow-md' : 'bg-white text-slate-700 border-slate-200 hover:border-[#13416B]/40' }}">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider {{ !request('status') ? 'text-blue-100' : 'text-slate-400' }}">Total Berita</p>
                    <p class="text-2xl font-extrabold mt-1">{{ $counts['all'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl flex items-center justify-center {{ !request('status') ? 'bg-white/15 text-white' : 'bg-slate-100 text-[#13416B]' }}">
                    <i class="fas fa-newspaper text-lg"></i>
                </span>
            </a>

            <a href="{{ route('super-admin.news.index', array_merge(request()->except(['page']), ['status' => 'draft'])) }}"
                class="flex items-center justify-between p-4 rounded-xl border transition-all {{ request('status') === 'draft' ? 'bg-amber-500 text-white border-amber-500 shadow-md' : 'bg-white text-slate-700 border-slate-200 hover:border-amber-400' }}">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider {{ request('status') === 'draft' ? 'text-amber-50' : 'text-slate-400' }}">Draft (Belum Tayang)</p>
                    <p class="text-2xl font-extrabold mt-1">{{ $counts['draft'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl flex items-center justify-center {{ request('status') === 'draft' ? 'bg-white/20 text-white' : 'bg-amber-50 text-amber-600' }}">
                    <i class="fas fa-file-pen text-lg"></i>
                </span>
            </a>

            <a href="{{ route('super-admin.news.index', array_merge(request()->except(['page']), ['status' => 'published'])) }}"
                class="flex items-center justify-between p-4 rounded-xl border transition-all {{ request('status') === 'published' ? 'bg-emerald-600 text-white border-emerald-600 shadow-md' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-400' }}">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider {{ request('status') === 'published' ? 'text-emerald-50' : 'text-slate-400' }}">Dipublikasikan</p>
                    <p class="text-2xl font-extrabold mt-1">{{ $counts['published'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl flex items-center justify-center {{ request('status') === 'published' ? 'bg-white/20 text-white' : 'bg-emerald-50 text-emerald-600' }}">
                    <i class="fas fa-globe text-lg"></i>
                </span>
            </a>
        </div>

        <x-dashboard::filter-card
            title="Daftar Berita & Informasi"
            :total="$news->total() . ' Berita'"
            :resetUrl="route('super-admin.news.index')">

            <x-slot name="actions">
                <x-button :href="route('landingpage.news.index')" target="_blank" variant="white" icon="fas fa-external-link-alt">
                    <span class="hidden sm:inline">Lihat Publik</span>
                </x-button>
                <x-button :href="route('super-admin.news.create')" variant="primary" icon="fas fa-plus">
                    Tulis Berita
                </x-button>
            </x-slot>

            <x-slot name="filter_inputs">
                {{-- Filter Status --}}
                <div class="w-full sm:w-44">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="published" @selected(request('status') === 'published')>Dipublikasikan</option>
                    </select>
                </div>

                {{-- Filter Kategori --}}
                <div class="w-full sm:w-52">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Kategori Divisi</label>
                    <select name="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Per Page --}}
                <div class="w-full sm:w-36">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Per Halaman</label>
                    <select name="per_page" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach ([10, 20, 50] as $page)
                            <option value="{{ $page }}" @selected((int) request('per_page', 10) === $page)>{{ $page }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Search --}}
                <div class="flex-1 min-w-[220px] w-full">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Pencarian</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau tag..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th align="left">No.</x-table.th>
                        <x-table.th>Berita</x-table.th>
                        <x-table.th>Kategori</x-table.th>
                        <x-table.th>Tanggal</x-table.th>
                        <x-table.th>Status</x-table.th>
                        <x-table.th align="center">Dibaca</x-table.th>
                        <x-table.th align="center">Aksi</x-table.th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($news as $idx => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <x-table.td>
                                {{ $idx + $news->firstItem() }}
                            </x-table.td>
                            <x-table.td>
                                <div class="flex items-start gap-3 max-w-md">
                                    <div class="w-16 h-12 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0 flex items-center justify-center">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover" loading="lazy">
                                        @else
                                            <i class="far fa-newspaper text-slate-400 text-base"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('super-admin.news.edit', $item) }}"
                                            class="font-semibold text-slate-800 hover:text-[#13416B] line-clamp-2 leading-snug block">
                                            {{ $item->title }}
                                        </a>
                                        <span class="text-xs text-slate-400 mt-0.5 block truncate">
                                            {{ $item->author_name ?? ($item->creator?->name ?? 'Pusrenaker') }}
                                        </span>
                                    </div>
                                </div>
                            </x-table.td>
                            <x-table.td>
                                <x-badge color="blue" :text="$item->category" />
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap text-slate-600">
                                {{ $item->display_date->locale('id')->translatedFormat('d M Y') }}
                            </x-table.td>
                            <x-table.td>
                                @if ($item->isPublished())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Dipublikasikan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Draft
                                    </span>
                                @endif
                            </x-table.td>
                            <x-table.td align="center" class="text-slate-600 font-medium">
                                {{ number_format((int) $item->views, 0, ',', '.') }}
                            </x-table.td>
                            <x-table.td align="center">
                                <x-table.action>
                                    <li>
                                        <a href="{{ route('landingpage.news.show', $item->slug) }}{{ $item->isPublished() ? '' : '?preview=1' }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-2 w-full p-2 hover:bg-slate-100 rounded text-slate-700 text-xs">
                                            <i class="fas fa-eye w-3.5 text-slate-400"></i>
                                            {{ $item->isPublished() ? 'Lihat Berita' : 'Pratinjau Draft' }}
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('super-admin.news.toggle-status', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center gap-2 w-full p-2 hover:bg-slate-100 rounded text-xs font-semibold cursor-pointer {{ $item->isPublished() ? 'text-amber-600' : 'text-emerald-600' }}">
                                                <i class="fas {{ $item->isPublished() ? 'fa-file-pen' : 'fa-paper-plane' }} w-3.5"></i>
                                                {{ $item->isPublished() ? 'Kembalikan ke Draft' : 'Publikasikan Sekarang' }}
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <a href="{{ route('super-admin.news.edit', $item) }}"
                                            class="inline-flex items-center gap-2 w-full p-2 hover:bg-slate-100 rounded text-slate-700 text-xs">
                                            <i class="fas fa-edit w-3.5 text-slate-400"></i>
                                            Ubah Berita
                                        </a>
                                    </li>
                                    <li>
                                        <div class="inline-flex items-center w-full p-2 hover:bg-slate-100 rounded text-slate-700 text-xs">
                                            <x-modal-delete
                                                :id="'delete-news-' . $item->id"
                                                message="Apakah Anda yakin ingin menghapus berita ini secara permanen?"
                                                :item-name="Str::limit($item->title, 50)"
                                                buttonText="Hapus"
                                                buttonClass="w-full text-left text-red-600 outline-none cursor-pointer"
                                                :route="route('super-admin.news.destroy', $item)" />
                                        </div>
                                    </li>
                                </x-table.action>
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="7" align="center" class="py-14">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="w-12 h-12 flex items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i class="far fa-newspaper text-xl"></i>
                                    </div>
                                    <p class="text-base font-medium text-slate-700">Belum ada berita yang ditemukan.</p>
                                    <a href="{{ route('super-admin.news.create') }}"
                                        class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-[#13416B] hover:underline">
                                        <i class="fas fa-plus text-xs"></i> Tulis Berita Pertama
                                    </a>
                                </div>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            @if ($news->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $news->links('pagination::tailwind') }}
                </div>
            @endif
        </x-dashboard::filter-card>
    </div>
</x-dashboard::layouts.dashboard>
