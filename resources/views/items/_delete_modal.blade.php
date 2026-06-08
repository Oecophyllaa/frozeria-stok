{{--
    Delete Confirmation Modal — Alpine.js
    Usage:
        <div x-data="deleteModal()">
            @include('items._delete_modal')
            <button @click="open({{ $item->id }}, '{{ $item->name }}', '{{ route('items.destroy', $item) }}')" ...>Hapus</button>
        </div>
--}}
<div x-show="isOpen" x-cloak class="modal fade show" style="display: block; background: rgba(0,0,0,0.5);" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Konfirmasi Hapus</div>
                <div>
                    Apakah Anda yakin ingin menghapus
                    <strong x-text="itemName"></strong>?
                    Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" @click="close()" class="btn btn-secondary btn-sm mr-auto">
                    Batal
                </button>
                <form :action="deleteUrl" method="POST" x-ref="deleteForm">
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

@pushOnce('scripts')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endPushOnce
