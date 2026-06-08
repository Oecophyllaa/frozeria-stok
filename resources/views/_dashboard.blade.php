<x-layouts._app>

    <div class="row row-cards">
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0">{{ $totalItems }}</div>
                    <div class="text-muted mb-4">Total barang</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0">{{ $totalCategories }}</div>
                    <div class="text-muted mb-4">Total kategori</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0 text-warning">{{ $lowStockCount }}</div>
                    <div class="text-muted mb-4">Stok menipis</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="card">
                <div class="card-body p-3 text-center">
                    <div class="h1 m-0 text-danger">{{ $outOfStockCount }}</div>
                    <div class="text-muted mb-4">Stok habis</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 mb-2 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Ringkasan Stok</h4>
        <a href="{{ route('items.index') }}" class="btn btn-primary btn-sm">
            Kelola Barang
        </a>
    </div>

    <div class="row row-cards row-deck">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Barang</h3>
                    <div class="card-options">
                        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
                            + Tambah Barang
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Satuan</th>
                                <th>Harga Jual</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (\App\Models\Item::with('category')->latest()->take(10)->get() as $item)
                                <tr>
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
                                        <a href="{{ route('items.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                        <a href="{{ route('items.edit', $item) }}" class="btn btn-info btn-sm">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada data barang.
                                        <a href="{{ route('items.create') }}">Tambah barang pertama</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (\App\Models\Item::count() > 10)
                    <div class="card-footer text-center">
                        <a href="{{ route('items.index') }}">Lihat semua barang →</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-layouts._app>
