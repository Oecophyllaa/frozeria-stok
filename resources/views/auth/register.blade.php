<x-layouts._auth :title="__('Daftar')">
    <div class="text-center mb-6">
        <span class="h2 font-weight-bold text-primary">Frozeria Stok</span>
        <p class="text-muted mt-1">Buat akun baru</p>
    </div>

    <form class="card" action="{{ route('register') }}" method="POST">
        @csrf
        <div class="card-body p-6">
            <div class="card-title">Daftar Akun</div>

            {{-- Nama Lengkap --}}
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                    placeholder="Nama lengkap" value="{{ old('name') }}" autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="email@domain.com" value="{{ old('email') }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="form-control {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}" placeholder="••••••••">
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">
                <button type="submit" id="btn-register" class="btn btn-primary btn-block">
                    Buat Akun
                </button>
            </div>
        </div>
    </form>

    <div class="text-center text-muted">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </div>
</x-layouts._auth>
