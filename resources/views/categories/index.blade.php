<x-layouts._app>
    @push('styles')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @endpush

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
        {{-- Reuse the same delete modal structure --}}
        <div x-show="isOpen"
             x-cloak
             class="modal fade show"
             style="display: block; background: rgba(0,0,0,0.5);"
             role="dialog"
             aria-modal="true">
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="modal-title">Konfirmasi Hapus</div>
                        <div>
                            Apakah Anda yakin ingin menghapus kategori
                            <strong x-text="itemName"></strong>?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="close()" class="btn btn-secondary btn-sm mr-auto">
                            Batal
                        </button>
                        <form :action="deleteUrl" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-header">
            <h1 class="page-title">Manajemen Kategori</h1>
            <div class="page-options">
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    + Tambah Kategori
                </a>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table card-table table-vcenter">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="120">Jumlah Barang</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                </td>
                                <td class="text-muted">
                                    {{ $category->description ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary">
                                        {{ $category->items_count }} barang
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-info btn-sm">Edit</a>
                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            @click="open({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ route('categories.destroy', $category) }}')">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada kategori.
                                    <a href="{{ route('categories.create') }}">Tambah kategori pertama</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @endpush
</x-layouts._app>
