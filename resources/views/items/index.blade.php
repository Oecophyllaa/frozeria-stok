<x-layouts._app>
    @push('styles')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @endpush

    {{-- Stats Cards --}}
    <div class="row row-cards mb-3">
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0">{{ $totalItems }}</div>
                    <div class="text-muted mb-2">Total Barang</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0">{{ $totalCategories }}</div>
                    <div class="text-muted mb-2">Total Kategori</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0 text-warning">{{ $lowStockCount }}</div>
                    <div class="text-muted mb-2">Stok Menipis</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0 text-danger">{{ $outOfStockCount }}</div>
                    <div class="text-muted mb-2">Stok Habis</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search, Filter & Add Button --}}
    <div
        x-data="{
            isOpen: false,
            deleteUrl: '',
            itemName: '',
            open(id, name, url) {
                this.itemName = name;
                this.deleteUrl = url;
                this.isOpen = true;
            },
            close() { this.isOpen = false; }
        }"
    >
        {{-- Delete Modal --}}
        @include('items._delete_modal')

        <div class="card">
            <div class="card-header">
                <div class="row align-items-center w-100">
                    {{-- Search --}}
                    <div class="col-12 col-md-5 mb-2 mb-md-0">
                        <form method="GET" action="{{ route('items.index') }}" id="search-form">
                            <div class="input-group">
                                <div class="input-icon w-100">
                                    <span class="input-icon-addon">
                                        <i class="fa fa-search"></i>
                                    </span>
                                    <input type="text"
                                           name="search"
                                           id="search"
                                           class="form-control"
                                           placeholder="Cari barang..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Category Filter --}}
                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                        <form method="GET" action="{{ route('items.index') }}" id="filter-form">
                            @if (request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            <select name="category_id"
                                    id="category_id"
                                    class="form-control"
                                    onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    {{-- Add Button --}}
                    <div class="col-12 col-md-3 text-md-right">
                        <a href="{{ route('items.create') }}" class="btn btn-primary w-100">
                            + Tambah Barang
                        </a>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>
                                    @if ($item->stock === 0)
                                        <span class="badge badge-danger">Habis</span>
                                    @elseif ($item->stock < 20)
                                        <span class="badge badge-warning">{{ $item->stock }}</span>
                                    @else
                                        <span class="badge badge-success">{{ $item->stock }}</span>
                                    @endif
                                </td>
                                <td>{{ $item->unit }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('items.show', $item) }}"
                                       class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('items.edit', $item) }}"
                                       class="btn btn-info btn-sm">Edit</a>
                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            @click="open({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ route('items.destroy', $item) }}')">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    @if (request('search') || request('category_id'))
                                        Tidak ada barang yang sesuai filter.
                                        <a href="{{ route('items.index') }}">Reset filter</a>
                                    @else
                                        Belum ada data barang.
                                        <a href="{{ route('items.create') }}">Tambah barang pertama</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="card-footer d-flex justify-content-center">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts._app>
