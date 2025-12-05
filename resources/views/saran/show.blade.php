@extends('layouts.app')

@section('title', 'Detail Saran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-chat-left-text me-2"></i>Detail Saran
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('saran.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Saran</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama</th>
                        <td><strong>{{ $saran->nama }}</strong></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $saran->email }}</td>
                    </tr>
                    <tr>
                        <th>Judul</th>
                        <td>{{ $saran->judul }}</td>
                    </tr>
                    <tr>
                        <th>Isi</th>
                        <td>{{ $saran->isi }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($saran->status == 'Baru')
                                <span class="badge bg-danger">{{ $saran->status }}</span>
                            @elseif($saran->status == 'Dibaca')
                                <span class="badge bg-warning">{{ $saran->status }}</span>
                            @else
                                <span class="badge bg-success">{{ $saran->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @if($saran->balasan)
                    <tr>
                        <th>Balasan</th>
                        <td>
                            <div class="alert alert-info mb-0">
                                {{ $saran->balasan }}
                            </div>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $saran->created_at ? $saran->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>

                @if(auth()->check() && auth()->user()->isAdmin())
                <hr>
                <h6 class="mb-3">Update Status / Balasan</h6>
                <form action="{{ route('saran.update', $saran) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="Baru" {{ old('status', $saran->status) == 'Baru' ? 'selected' : '' }}>Baru</option>
                            <option value="Dibaca" {{ old('status', $saran->status) == 'Dibaca' ? 'selected' : '' }}>Dibaca</option>
                            <option value="Dijawab" {{ old('status', $saran->status) == 'Dijawab' ? 'selected' : '' }}>Dijawab</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="balasan" class="form-label">Balasan</label>
                        <textarea class="form-control @error('balasan') is-invalid @enderror" 
                                  id="balasan" name="balasan" rows="4">{{ old('balasan', $saran->balasan) }}</textarea>
                        @error('balasan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-lilac">
                            <i class="bi bi-save me-2"></i>Update
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

