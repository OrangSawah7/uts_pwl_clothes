<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-5 mb-0">Daftar Pakaian</h2>
            @can('create clothes')
                <a href="{{ route('clothes.create') }}" class="btn btn-dark btn-sm">
                    + Tambah Pakaian
                </a>
            @endcan
        </div>
    </x-slot>

    {{-- Alert sukses --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Ukuran</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($clothes as $index => $clothe)
                    <tr>
                        <td class="px-4">{{ $index + 1 }}</td>
                        <td class="px-4 fw-medium">{{ $clothe->nama_pakaian }}</td>
                        <td class="px-4">
                            <span class="badge bg-secondary">{{ $clothe->ukuran }}</span>
                        </td>
                        <td class="px-4">
                                <span class="badge {{ $clothe->stok <= 5 ? 'bg-danger' : 'bg-success' }}">
                                    {{ $clothe->stok }}
                                </span>
                        </td>
                        <td class="px-4">Rp {{ number_format($clothe->harga, 0, ',', '.') }}</td>
                        <td class="px-4 text-end">
                            @can('edit clothes')
                                <a href="{{ route('clothes.edit', $clothe->id) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    Edit
                                </a>
                            @endcan

                            @can('delete clothes')
                                <form action="{{ route('clothes.destroy', ['clothes' => $clothe->id]) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data pakaian.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
