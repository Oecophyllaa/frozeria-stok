<x-layouts._app>
    <div class="page-header">
        <h1 class="page-title">Bantuan & Panduan Penggunaan</h1>
    </div>

    <div class="row">
        {{-- Sidebar TOC --}}
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Isi</h5>
                    <ul class="list-unstyled">
                        <li class="mb-1"><a href="#cara-login">📋 Cara Login</a></li>
                        <li class="mb-1"><a href="#kelola-barang">📦 Kelola Barang</a></li>
                        <li class="mb-1"><a href="#kelola-kategori">🗂️ Kelola Kategori</a></li>
                        <li class="mb-1"><a href="#indikator-stok">🎨 Indikator Stok</a></li>
                        <li class="mb-1"><a href="#faq">❓ FAQ</a></li>
                        <li class="mb-1"><a href="#tentang-developer">👤 Tentang Developer</a></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-md-9">

            {{-- Cara Login --}}
            <div class="card mb-4" id="cara-login">
                <div class="card-header">
                    <h3 class="card-title">📋 Cara Login</h3>
                </div>
                <div class="card-body">
                    <ol class="mb-0">
                        <li>Buka halaman <strong>Login</strong> di <code>/login</code>.</li>
                        <li>Masukkan <strong>Alamat Email</strong> dan <strong>Password</strong> akun Anda.</li>
                        <li>Centang <em>"Ingat saya"</em> jika ingin sesi bertahan lebih lama.</li>
                        <li>Klik tombol <strong>"Masuk"</strong>.</li>
                        <li>Jika berhasil, Anda akan diarahkan ke <strong>Dashboard</strong>.</li>
                    </ol>
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="fa fa-info-circle"></i>
                        Akun default: <code>admin@demo.com</code> / <code>password</code>
                    </div>
                </div>
            </div>

            {{-- Kelola Barang --}}
            <div class="card mb-4" id="kelola-barang">
                <div class="card-header">
                    <h3 class="card-title">📦 Cara Mengelola Barang</h3>
                </div>
                <div class="card-body">
                    <h5>Melihat Daftar Barang</h5>
                    <p>Klik menu <strong>"Dashboard"</strong> atau buka <a href="{{ route('items.index') }}">Daftar Barang</a>.
                    Gunakan kotak pencarian untuk mencari barang berdasarkan nama, dan dropdown untuk filter berdasarkan kategori.</p>

                    <h5>Menambah Barang</h5>
                    <ol>
                        <li>Klik tombol <strong>"+ Tambah Barang"</strong>.</li>
                        <li>Isi nama barang, pilih kategori, masukkan stok dan satuan.</li>
                        <li>Masukkan harga jual dalam Rupiah (tanpa titik/koma).</li>
                        <li>Upload foto barang (opsional, format JPG/PNG, maks. 2MB).</li>
                        <li>Klik <strong>"Simpan Barang"</strong>.</li>
                    </ol>

                    <h5>Mengedit Barang</h5>
                    <p>Klik tombol <strong>"Edit"</strong> pada baris barang yang ingin diubah. Upload foto baru untuk mengganti foto lama, atau biarkan kosong untuk mempertahankan foto saat ini.</p>

                    <h5>Menghapus Barang</h5>
                    <p>Klik tombol <strong>"Hapus"</strong> → akan muncul dialog konfirmasi → klik <strong>"Ya, Hapus"</strong>. Foto barang juga akan ikut dihapus dari server.</p>
                </div>
            </div>

            {{-- Kelola Kategori --}}
            <div class="card mb-4" id="kelola-kategori">
                <div class="card-header">
                    <h3 class="card-title">🗂️ Cara Mengelola Kategori</h3>
                </div>
                <div class="card-body">
                    <p>Buka menu <strong>"Kategori"</strong> di navigasi atas.</p>
                    <ul>
                        <li><strong>Tambah:</strong> Klik "Tambah Kategori", isi nama (wajib unik) dan deskripsi, lalu simpan.</li>
                        <li><strong>Edit:</strong> Klik "Edit" pada baris kategori.</li>
                        <li><strong>Hapus:</strong> Klik "Hapus". Kategori <em>tidak dapat dihapus</em> jika masih memiliki barang.</li>
                    </ul>
                    <div class="alert alert-warning mb-0">
                        <i class="fa fa-exclamation-triangle"></i>
                        Hapus atau pindahkan semua barang dari kategori terlebih dahulu sebelum menghapus kategori.
                    </div>
                </div>
            </div>

            {{-- Indikator Stok --}}
            <div class="card mb-4" id="indikator-stok">
                <div class="card-header">
                    <h3 class="card-title">🎨 Indikator Stok</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Badge</th>
                                <th>Kondisi</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge badge-success">120</span></td>
                                <td>Stok &ge; 20</td>
                                <td>Stok aman / normal</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-warning">5</span></td>
                                <td>Stok 1–19</td>
                                <td>Stok menipis — segera restock</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-danger">Habis</span></td>
                                <td>Stok = 0</td>
                                <td>Stok habis</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- FAQ --}}
            <div class="card mb-4" id="faq">
                <div class="card-header">
                    <h3 class="card-title">❓ FAQ (Pertanyaan Umum)</h3>
                </div>
                <div class="card-body">
                    <dl>
                        <dt>Bagaimana cara mengubah password?</dt>
                        <dd class="mb-3">Buka <strong>Settings → Password</strong> dari menu dropdown profil di kanan atas.</dd>

                        <dt>Apakah saya bisa upload lebih dari satu foto per barang?</dt>
                        <dd class="mb-3">Saat ini sistem hanya mendukung satu foto per barang.</dd>

                        <dt>Format harga apa yang harus dimasukkan?</dt>
                        <dd class="mb-3">Masukkan harga dalam angka bulat Rupiah tanpa titik atau koma. Contoh: <code>35000</code> untuk Rp 35.000.</dd>

                        <dt>Apa yang terjadi jika saya menghapus kategori yang masih memiliki barang?</dt>
                        <dd class="mb-0">Sistem akan menolak penghapusan dan menampilkan pesan error. Pindahkan atau hapus dulu semua barang dari kategori tersebut.</dd>
                    </dl>
                </div>
            </div>

            {{-- Tentang Developer --}}
            <div class="card mb-4" id="tentang-developer">
                <div class="card-header">
                    <h3 class="card-title">👤 Tentang Developer</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td width="160"><strong>Nama</strong></td>
                                <td>Nadhifahsm</td>
                            </tr>
                            <tr>
                                <td><strong>NIM</strong></td>
                                <td>— (isi NIM Anda) —</td>
                            </tr>
                            <tr>
                                <td><strong>Kelas</strong></td>
                                <td>— (isi kelas Anda) —</td>
                            </tr>
                            <tr>
                                <td><strong>Alamat</strong></td>
                                <td>— (isi alamat Anda) —</td>
                            </tr>
                            <tr>
                                <td><strong>Nomor Telepon</strong></td>
                                <td>— (isi nomor telepon Anda) —</td>
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>— (isi email Anda) —</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-layouts._app>
