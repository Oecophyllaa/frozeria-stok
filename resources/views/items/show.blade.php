<x-layouts._app>
    @push('styles')
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    @endpush

    <div x-data="{
        isOpen: false,
        deleteUrl: '',
        itemName: '',
        open(id, name, url) {
            this.itemName = name;
            this.deleteUrl = url;
            this.isOpen = true;
        },
        close() { this.isOpen = false; }
    }">
        {{-- Delete Modal --}}
        @include('items._delete_modal')

        <div class="page-header">
            <h1 class="page-title">Detail Barang</h1>
            <div class="page-options">
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    ← Kembali
                </a>
                <a href="{{ route('items.edit', $item) }}" class="btn btn-info">
                    Edit
                </a>
                <button type="button" class="btn btn-danger"
                    @click="open({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ route('items.destroy', $item) }}')">
                    Hapus
                </button>
            </div>
        </div>

        <div class="row">
            {{-- Product Image --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="img-fluid rounded"
                                style="max-height: 280px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height: 280px;">
                                <div class="text-center text-muted">
                                    <i class="fa fa-image fa-4x mb-2"></i>
                                    <p class="mb-0">Tidak ada foto</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Product Info --}}
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Barang</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-4">Nama Barang</dt>
                            <dd class="col-sm-8">{{ $item->name }}</dd>

                            <dt class="col-sm-4">Kategori</dt>
                            <dd class="col-sm-8">{{ $item->category->name }}</dd>

                            <dt class="col-sm-4">Stok</dt>
                            <dd class="col-sm-8">
                                @if ($item->stock === 0)
                                    <span class="badge badge-danger">Habis (0)</span>
                                @elseif ($item->stock < 20)
                                    <span class="badge badge-warning">Menipis ({{ $item->stock }} {{ $item->unit }})</span>
                                @else
                                    <span class="badge badge-success">{{ $item->stock }} {{ $item->unit }}</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Satuan</dt>
                            <dd class="col-sm-8">{{ $item->unit }}</dd>

                            <dt class="col-sm-4">Harga Jual</dt>
                            <dd class="col-sm-8">
                                <strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong>
                            </dd>

                            <dt class="col-sm-4">Deskripsi</dt>
                            <dd class="col-sm-8">
                                {{ $item->description ?? '-' }}
                            </dd>

                            <dt class="col-sm-4">Ditambahkan</dt>
                            <dd class="col-sm-8">{{ $item->created_at->format('d M Y, H:i') }}</dd>

                            <dt class="col-sm-4">Terakhir diperbarui</dt>
                            <dd class="col-sm-8">{{ $item->updated_at->format('d M Y, H:i') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts._app>
