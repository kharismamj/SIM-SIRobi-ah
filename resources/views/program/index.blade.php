@extends('layouts.app')

@section('title', 'Manajemen Program - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-bookmark-star me-2"></i>Manajemen Program
    </h2>
    <a href="{{ route('program.create') }}" class="btn btn-lilac">
        <i class="bi bi-plus-circle me-2"></i>Tambah Program
    </a>
</div>


<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Daftar Program</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Icon</th>
                        <th>Nama Program</th>
                        <th>Deskripsi</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programs as $index => $program)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($program->icon)
                                    <div class="w-16 h-16 bg-lilac-dark rounded-full flex items-center justify-center" style="width: 40px; height: 40px; background: var(--lilac-400); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="{{ $program->icon }} text-white" style="font-size: 1.5rem;"></i>
                                    </div>
                                @else
                                    <div style="width: 40px; height: 40px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-bookmark text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $program->nama }}</strong>
                            </td>
                            <td>
                                <small class="text-muted">{{ Str::limit($program->deskripsi, 80) }}</small>
                            </td>
                            <td>{{ $program->urutan }}</td>
                            <td>
                                @if($program->status == 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('program.show', $program) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('program.edit', $program) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('program.destroy', $program) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Belum ada program</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

