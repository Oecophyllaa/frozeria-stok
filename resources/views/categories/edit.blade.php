<x-layouts._app>
    <div class="page-header">
        <h1 class="page-title">Edit Kategori</h1>
        <div class="page-options">
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit: {{ $category->name }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama Kategori --}}
                        <div class="form-group">
                            <label class="form-label" for="name">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                   value="{{ old('name', $category->name) }}"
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
                                      rows="3">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-footer">
                            <button type="submit" id="btn-update-category" class="btn btn-primary">
                                Perbarui Kategori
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
