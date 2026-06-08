<x-layouts._app>
    <div class="page-header">
        <h1 class="page-title">Tambah Barang</h1>
        <div class="page-options">
            <a href="{{ route('items.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Barang</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Nama Barang --}}
                        <div class="form-group">
                            <label class="form-label" for="name">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                   placeholder="Contoh: Ayam Nugget Crispy"
                                   value="{{ old('name') }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="form-group">
                            <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id"
                                    id="category_id"
                                    class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Stok & Satuan --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="stock">Stok <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="stock"
                                           id="stock"
                                           class="form-control {{ $errors->has('stock') ? 'is-invalid' : '' }}"
                                           min="0"
                                           placeholder="0"
                                           value="{{ old('stock', 0) }}">
                                    @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="unit">Satuan <span class="text-danger">*</span></label>
                                    <select name="unit"
                                            id="unit"
                                            class="form-control {{ $errors->has('unit') ? 'is-invalid' : '' }}">
                                        <option value="">-- Pilih Satuan --</option>
                                        @foreach (['pcs', 'kg', 'pack', 'box'] as $u)
                                            <option value="{{ $u }}" {{ old('unit') === $u ? 'selected' : '' }}>
                                                {{ $u }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Harga --}}
                        <div class="form-group">
                            <label class="form-label" for="price">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number"
                                   name="price"
                                   id="price"
                                   class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                                   min="0"
                                   placeholder="Contoh: 35000"
                                   value="{{ old('price') }}">
                            @error('price')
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
                                      placeholder="Deskripsi barang (opsional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Foto Barang --}}
                        <div class="form-group">
                            <label class="form-label" for="image">Foto Barang</label>
                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                   accept="image/jpeg,image/png,image/jpg">
                            <small class="text-muted">Format: JPG, PNG. Maks: 2MB.</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-footer">
                            <button type="submit" id="btn-store-item" class="btn btn-primary">
                                Simpan Barang
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-secondary ml-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts._app>
