@extends('layouts.app')

@section('title', 'Edit Program - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-bookmark-star me-2"></i>Edit Program
    </h2>
    <a href="{{ route('program.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Program</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('program.update', $program) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="nama" class="form-label">Nama Program <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                           id="nama" name="nama" value="{{ old('nama', $program->nama) }}" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                              id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $program->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Jelaskan program secara detail</small>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="icon" class="form-label">Icon Bootstrap</label>
                    <div class="input-group">
                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                               id="icon" name="icon" value="{{ old('icon', $program->icon) }}" 
                               placeholder="bi bi-book" readonly>
                        <button type="button" class="btn btn-lilac" data-bs-toggle="modal" data-bs-target="#iconPickerModal">
                            <i class="bi bi-grid-3x3-gap me-2"></i>Pilih Icon
                        </button>
                    </div>
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Klik tombol "Pilih Icon" untuk memilih icon</small>
                    <div class="mt-2">
                        <div id="icon-preview" style="width: 50px; height: 50px; background: var(--lilac-400); border-radius: 50%; display: {{ $program->icon ? 'flex' : 'none' }}; align-items: center; justify-content: center;">
                            <i id="icon-preview-icon" class="{{ $program->icon ?? '' }} text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="urutan" class="form-label">Urutan</label>
                    <input type="number" class="form-control @error('urutan') is-invalid @enderror" 
                           id="urutan" name="urutan" value="{{ old('urutan', $program->urutan) }}" min="0">
                    @error('urutan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Untuk mengatur urutan tampilan</small>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status" required>
                        <option value="aktif" {{ old('status', $program->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $program->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('program.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="iconPickerModalLabel">Pilih Icon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="iconSearch" placeholder="Cari icon...">
                </div>
                <div class="icon-grid" id="iconGrid" style="max-height: 400px; overflow-y: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px; padding: 10px;">
                    <!-- Icons will be populated by JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-danger" id="clearIconBtn">Hapus Icon</button>
            </div>
        </div>
    </div>
</div>

<script>
    // List of popular Bootstrap Icons for education/program
    const icons = [
        'bi-book', 'bi-book-fill', 'bi-journal-text', 'bi-journal-bookmark-fill',
        'bi-mortarboard-fill', 'bi-mortarboard', 'bi-backpack', 'bi-backpack-fill',
        'bi-pencil-square', 'bi-pencil-fill', 'bi-pen', 'bi-pen-fill',
        'bi-bookmark-star', 'bi-bookmark-star-fill', 'bi-star', 'bi-star-fill',
        'bi-trophy', 'bi-trophy-fill', 'bi-award', 'bi-award-fill',
        'bi-lightbulb', 'bi-lightbulb-fill', 'bi-lamp', 'bi-lamp-fill',
        'bi-people', 'bi-people-fill', 'bi-person', 'bi-person-fill',
        'bi-calendar-check', 'bi-calendar-check-fill', 'bi-calendar', 'bi-calendar-fill',
        'bi-clock', 'bi-clock-fill', 'bi-stopwatch', 'bi-stopwatch-fill',
        'bi-graph-up', 'bi-graph-up-arrow', 'bi-bar-chart', 'bi-bar-chart-fill',
        'bi-camera', 'bi-camera-fill', 'bi-image', 'bi-image-fill',
        'bi-music-note', 'bi-music-note-beamed', 'bi-mic', 'bi-mic-fill',
        'bi-palette', 'bi-palette-fill', 'bi-brush', 'bi-brush-fill',
        'bi-calculator', 'bi-calculator-fill', 'bi-cpu', 'bi-cpu-fill',
        'bi-globe', 'bi-globe2', 'bi-translate', 'bi-translate',
        'bi-heart', 'bi-heart-fill', 'bi-hand-thumbs-up', 'bi-hand-thumbs-up-fill',
        'bi-shield-check', 'bi-shield-check', 'bi-lock', 'bi-lock-fill',
        'bi-house', 'bi-house-fill', 'bi-building', 'bi-building',
        'bi-tree', 'bi-tree-fill', 'bi-flower1', 'bi-flower2',
        'bi-sun', 'bi-sun-fill', 'bi-moon', 'bi-moon-fill',
        'bi-fire', 'bi-fire', 'bi-water', 'bi-droplet',
        'bi-rocket', 'bi-rocket-takeoff', 'bi-airplane', 'bi-airplane-fill',
        'bi-car-front', 'bi-car-front-fill', 'bi-bicycle', 'bi-bicycle',
        'bi-phone', 'bi-phone-fill', 'bi-tablet', 'bi-tablet-fill',
        'bi-laptop', 'bi-laptop-fill', 'bi-pc-display', 'bi-pc-display-horizontal',
        'bi-printer', 'bi-printer-fill', 'bi-scissors', 'bi-scissors',
        'bi-hammer', 'bi-hammer', 'bi-wrench', 'bi-wrench-adjustable',
        'bi-gear', 'bi-gear-fill', 'bi-gear-wide', 'bi-gear-wide-connected',
        'bi-puzzle', 'bi-puzzle-fill', 'bi-grid', 'bi-grid-3x3-gap',
        'bi-list', 'bi-list-ul', 'bi-list-check', 'bi-list-task',
        'bi-check-circle', 'bi-check-circle-fill', 'bi-x-circle', 'bi-x-circle-fill',
        'bi-plus-circle', 'bi-plus-circle-fill', 'bi-dash-circle', 'bi-dash-circle-fill',
        'bi-question-circle', 'bi-question-circle-fill', 'bi-exclamation-circle', 'bi-exclamation-circle-fill',
        'bi-info-circle', 'bi-info-circle-fill', 'bi-exclamation-triangle', 'bi-exclamation-triangle-fill'
    ];

    function renderIcons(filteredIcons = icons) {
        const iconGrid = document.getElementById('iconGrid');
        iconGrid.innerHTML = '';
        
        filteredIcons.forEach(iconName => {
            const iconDiv = document.createElement('div');
            iconDiv.className = 'icon-item text-center p-3 border rounded cursor-pointer';
            iconDiv.style.cursor = 'pointer';
            iconDiv.style.transition = 'all 0.2s';
            iconDiv.onmouseover = function() {
                this.style.backgroundColor = '#f0f0f0';
                this.style.transform = 'scale(1.05)';
            };
            iconDiv.onmouseout = function() {
                this.style.backgroundColor = '';
                this.style.transform = 'scale(1)';
            };
            iconDiv.onclick = function() {
                selectIcon('bi ' + iconName);
            };
            
            const icon = document.createElement('i');
            icon.className = 'bi ' + iconName;
            icon.style.fontSize = '2rem';
            icon.style.color = 'var(--lilac-400)';
            
            const label = document.createElement('div');
            label.className = 'small mt-2 text-muted';
            label.textContent = iconName.replace('bi-', '');
            label.style.fontSize = '0.7rem';
            
            iconDiv.appendChild(icon);
            iconDiv.appendChild(label);
            iconGrid.appendChild(iconDiv);
        });
    }

    function selectIcon(iconClass) {
        document.getElementById('icon').value = iconClass;
        updatePreview(iconClass);
        const modal = bootstrap.Modal.getInstance(document.getElementById('iconPickerModal'));
        modal.hide();
    }

    function updatePreview(iconClass) {
        const preview = document.getElementById('icon-preview');
        const previewIcon = document.getElementById('icon-preview-icon');
        
        if (iconClass && iconClass.trim()) {
            previewIcon.className = iconClass + ' text-white';
            preview.style.display = 'flex';
        } else {
            preview.style.display = 'none';
        }
    }

    function clearIcon() {
        document.getElementById('icon').value = '';
        updatePreview('');
        const modal = bootstrap.Modal.getInstance(document.getElementById('iconPickerModal'));
        modal.hide();
    }

    // Initialize icons when modal is shown
    document.getElementById('iconPickerModal').addEventListener('show.bs.modal', function() {
        renderIcons();
        document.getElementById('iconSearch').value = '';
    });

    // Search functionality
    document.getElementById('iconSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const filteredIcons = icons.filter(icon => 
            icon.toLowerCase().includes(searchTerm)
        );
        renderIcons(filteredIcons);
    });

    // Clear icon button
    document.getElementById('clearIconBtn').addEventListener('click', clearIcon);

    // Update preview when icon input changes (manual input)
    document.getElementById('icon').addEventListener('input', function() {
        updatePreview(this.value);
    });

    // Initialize preview if there's an existing value
    const initialIcon = document.getElementById('icon').value;
    if (initialIcon) {
        updatePreview(initialIcon);
    }
</script>

<style>
    .icon-item:hover {
        background-color: #f0f0f0 !important;
    }
    .icon-item i {
        transition: transform 0.2s;
    }
    .icon-item:hover i {
        transform: scale(1.2);
    }
</style>
@endsection

