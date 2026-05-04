<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-5 mb-0">Tambah Pakaian Baru</h2>
            <a href="{{ route('clothes.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="card shadow-sm border-0" style="max-width: 600px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('clothes.store') }}">
                @csrf

                {{-- Nama Pakaian --}}
                <div class="mb-3">
                    <label for="nama_pakaian" class="form-label fw-medium">Nama Pakaian</label>
                    <input type="text"
                           id="nama_pakaian"
                           name="nama_pakaian"
                           class="form-control @error('nama_pakaian') is-invalid @enderror"
                           value="{{ old('nama_pakaian') }}"
                           required>
                    @error('nama_pakaian')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Ukuran --}}
                <div class="mb-3">
                    <label for="ukuran" class="form-label fw-medium">Ukuran</label>
                    <select name="ukuran"
                            id="ukuran"
                            class="form-select @error('ukuran') is-invalid @enderror"
                            required>
                        <option value="" disabled selected>Pilih Ukuran</option>
                        @foreach (['S', 'M', 'L', 'XL'] as $size)
                            <option value="{{ $size }}" {{ old('ukuran') == $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                    @error('ukuran')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label for="harga" class="form-label fw-medium">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number"
                               id="harga"
                               name="harga"
                               class="form-control @error('harga') is-invalid @enderror"
                               value="{{ old('harga') }}"
                               required>
                        @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Stok --}}
                <div class="mb-4">
                    <label for="stok" class="form-label fw-medium">Stok</label>
                    <input type="number"
                           id="stok"
                           name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok') }}"
                           min="0"
                           required>
                    @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">
                        Simpan Pakaian
                    </button>
                    <a href="{{ route('clothes.index') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
