@extends('admin.layout')

@section('title', isset($event) ? 'Edit Event' : 'Tambah Event')

@section('content')

<div class="admin-card" style="max-width:640px">
    <div class="admin-card-header">
        <h3>{{ isset($event) ? 'Edit Event' : 'Tambah Event Baru' }}</h3>
        <a href="{{ route('admin.events.index') }}" class="admin-link">← Kembali</a>
    </div>

    {{-- PENTING: tambahkan enctype="multipart/form-data" untuk upload file --}}
    <form action="{{ isset($event) ? route('admin.events.update', $event) : route('admin.events.store') }}"
          method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @if(isset($event)) @method('PUT') @endif

        <div class="form-grid-2">
            <div class="admin-form-group">
                <label>Judul Event <span class="required">*</span></label>
                <input type="text" name="title" class="admin-input @error('title') is-error @enderror"
                       value="{{ old('title', $event->title ?? '') }}" placeholder="Judul event">
                @error('title')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="admin-form-group">
                <label>Kategori <span class="required">*</span></label>
                <select name="category" class="admin-input admin-select">
                    @foreach(['Nobar','Birthday','Kpop Event','Corporate','Komunitas','Lainnya'] as $cat)
                        <option value="{{ $cat }}"
                            {{ old('category', $event->category ?? '') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="admin-form-group">
            <label>Fitur <span class="text-muted text-sm">(pisah dengan koma)</span></label>
            <input type="text" name="features_raw" class="admin-input"
                   value="{{ old('features_raw', isset($event) ? implode(', ', $event->features ?? []) : '') }}"
                   placeholder="Studio Rental, Sound System, Community Event">
            <span class="form-hint">Contoh: Big Screen, Food Package, Fan Gathering</span>
        </div>

        <div class="admin-form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="3" class="admin-input admin-textarea"
                      placeholder="Deskripsi singkat event...">{{ old('description', $event->description ?? '') }}</textarea>
        </div>

        {{-- ===== UPLOAD GAMBAR ===== --}}
        <div class="admin-form-group">
            <label>Gambar Event</label>

            {{-- Preview gambar yang sudah ada (mode edit) --}}
            @if(isset($event) && $event->image)
                <div class="image-preview-wrapper" id="currentImageWrapper">
                    <img src="{{ Storage::url($event->image) }}"
                         alt="{{ $event->title }}"
                         class="image-preview"
                         id="imagePreview">
                    <div class="image-preview-actions">
                        <label class="action-btn action-btn--edit" style="cursor:pointer">
                            🔄 Ganti Gambar
                            <input type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                                   class="input-file-hidden" onchange="previewImage(this)">
                        </label>
                        <label class="action-btn action-btn--delete" style="cursor:pointer">
                            <input type="checkbox" name="remove_image" value="1"
                                   id="removeImage" style="display:none"
                                   onchange="toggleRemoveImage(this)">
                            🗑️ Hapus Gambar
                        </label>
                    </div>
                </div>
            @else
                {{-- Upload gambar baru --}}
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                    <div class="upload-area__icon" id="uploadIcon">📷</div>
                    <div class="upload-area__text" id="uploadText">Klik untuk upload gambar</div>
                    <div class="upload-area__hint">JPG, PNG, WEBP — maks. 2MB</div>
                    <input type="file" name="image" id="imageInput"
                           accept="image/jpg,image/jpeg,image/png,image/webp"
                           class="input-file-hidden"
                           onchange="previewImage(this)">
                </div>
                <img src="" alt="preview" class="image-preview" id="imagePreview" style="display:none">
            @endif

            @error('image')
                <span class="form-error">{{ $message }}</span>
            @enderror
            <span class="form-hint">Ukuran optimal: 600×400px. Format: JPG, PNG, WEBP. Maks 2MB.</span>
        </div>

        <div class="admin-form-group">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $event->is_active ?? true) ? 'checked' : '' }}
                       style="accent-color:#e91e63;width:15px;height:15px">
                <span>Event aktif (tampil di halaman event)</span>
            </label>
        </div>

        <div class="form-submit">
            <button type="submit" class="admin-btn">
                {{ isset($event) ? 'Simpan Perubahan' : 'Tambah Event' }}
            </button>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    // Preview gambar sebelum upload
    function previewImage(input) {
        if (!input.files || !input.files[0]) return;

        const file   = input.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            const preview  = document.getElementById('imagePreview');
            const icon     = document.getElementById('uploadIcon');
            const text     = document.getElementById('uploadText');
            const area     = document.getElementById('uploadArea');

            preview.src = e.target.result;
            preview.style.display = 'block';

            if (icon) icon.style.display = 'none';
            if (text) text.textContent   = file.name;
            if (area) area.style.border  = '2px solid #e91e63';
        };

        reader.readAsDataURL(file);
    }

    // Toggle hapus gambar
    function toggleRemoveImage(checkbox) {
        const wrapper = document.getElementById('currentImageWrapper');
        if (checkbox.checked) {
            wrapper.style.opacity = '0.4';
            wrapper.style.pointerEvents = 'none';
        } else {
            wrapper.style.opacity = '1';
            wrapper.style.pointerEvents = 'auto';
        }
    }
</script>

<style>
    /* Upload area */
    .upload-area {
        border: 2px dashed #f8bbd0;
        border-radius: 12px;
        padding: 32px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        background: #fff8f9;
    }

    .upload-area:hover {
        border-color: #e91e63;
        background: #fce4ec;
    }

    .upload-area__icon { font-size: 2rem; margin-bottom: 8px; }
    .upload-area__text { font-size: 0.875rem; font-weight: 600; color: #555; margin-bottom: 4px; }
    .upload-area__hint { font-size: 0.75rem; color: #bbb; }

    /* Preview gambar */
    .image-preview {
        width: 100%;
        max-height: 220px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #fce4ec;
        margin-top: 8px;
    }

    .image-preview-wrapper { display: flex; flex-direction: column; gap: 10px; }

    .image-preview-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Hidden file input */
    .input-file-hidden {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }
</style>
@endsection