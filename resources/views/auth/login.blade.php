<x-layouts._auth :title="__('Login')">
    <div class="text-center mb-6">
        <span class="h2 font-weight-bold text-primary">Frozeria Stok</span>
        <p class="text-muted mt-1">Sistem Stok Opname Frozen Food</p>
    </div>

    <form class="card" action="{{ route('login') }}" method="POST">
        @csrf
        <div class="card-body p-6">
            <div class="card-title">Masuk ke akun Anda</div>

            {{-- Status Message --}}
            @if (session('status'))
                <div class="alert alert-success mb-3">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="email@domain.com" value="{{ old('email') }}" autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="form-label">
                    Password
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="float-right small">
                            Lupa password?
                        </a>
                    @endif
                </label>
                <input type="password" name="password" id="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="form-group">
                <label class="custom-control custom-checkbox">
                    <input type="checkbox" name="remember" class="custom-control-input" />
                    <span class="custom-control-label">Ingat saya</span>
                </label>
            </div>

            <div class="form-footer">
                <button type="submit" id="btn-login" class="btn btn-primary btn-block">
                    Masuk
                </button>
            </div>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="text-center text-muted">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </div>
    @endif
</x-layouts._auth>
