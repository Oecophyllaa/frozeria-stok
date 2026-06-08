<x-layouts._app>
    <div class="page-header">
        <h1 class="page-title">Tambah Kategori</h1>
        <div class="page-options">
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Kategori</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        {{-- Nama Kategori --}}
                        <div class="form-group">
                            <label class="form-label" for="name">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                   placeholder="Contoh: Ayam"
                                   value="{{ old('name') }}"
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-group">
                            <label class="form-label" for="description">Deskripsi</label>
                            <textarea name="description"
                                      id="description"
                                      class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                                      rows="3"
                                      placeholder="Deskripsi singkat kategori (opsional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-footer">
                            <button type="submit" id="btn-store-category" class="btn btn-primary">
                                Simpan Kategori
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary ml-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts._app>
