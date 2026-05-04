<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-5 mb-0">
                Edit Pakaian: {{ $clothes->nama_pakaian }}
            </h2>
            <a href="{{ route('clothes.index') }}" class="btn btn-outline-secondary btn-sm">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="card shadow-sm border-0" style="max-width: 600px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('clothes.update', ['clothes' => $clothes->id]) }}">
                @csrf
                @method('PUT')

                @unless(auth()->user()->hasRole('staff'))
                    {{-- Nama Pakaian --}}
                    <div class="mb-3">
                        <label for="nama_pakaian" class="form-label fw-medium">Nama Pakaian</label>
                        <input type="text"
                               id="nama_pakaian"
                               name="nama_pakaian"
                               class="form-control @error('nama_pakaian') is-invalid @enderror"
                               value="{{ old('nama_pakaian', $clothes->nama_pakaian) }}"
                               required>
                        @error('nama_pakaian')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Ukuran --}}
                    <div class="mb-3">
                        <label for="ukuran" class="form-label fw-medium">Ukuran</label>
                        <select name="ukuran" id="ukuran"
                                class="form-select @error('ukuran') is-invalid @enderror">
                            @foreach (['S', 'M', 'L', 'XL'] as $size)
                                <option value="{{ $size }}" {{ $clothes->ukuran == $size ? 'selected' : '' }}>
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
                                   value="{{ old('harga', $clothes->harga) }}"
                                   required>
                            @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                @else
                    {{-- Tampilan read-only untuk Staff --}}
                    <div class="alert alert-secondary mb-3">
                        <p class="mb-1"><strong>Nama:</strong> {{ $clothes->nama_pakaian }}</p>
                        <p class="mb-1"><strong>Ukuran:</strong> {{ $clothes->ukuran }}</p>
                        <p class="mb-0"><strong>Harga:</strong> Rp {{ number_format($clothes->harga, 0, ',', '.') }}</p>
                    </div>
                @endunless

                {{-- Stok --}}
                <div class="mb-4">
                    <label for="stok" class="form-label fw-medium">Stok</label>
                    <input type="number"
                           id="stok"
                           name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', $clothes->stok) }}"
                           required>
                    @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('clothes.index') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
