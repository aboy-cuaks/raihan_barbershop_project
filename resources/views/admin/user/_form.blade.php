@if ($errors->any())
    <div class="alert alert-error">
        <strong>Data belum valid.</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card form-card">
    @if (isset($user))
        <form action="{{ route('admin.user.update', $user->id) }}"
            method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
    @else
        <form action="{{ route('admin.user.store') }}"
            method="POST"
            enctype="multipart/form-data">
            @csrf
    @endif

        <div class="form-grid">
            <div class="field">
                <label for="name">Nama User *</label>

                <input
                    class="form-control"
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name ?? '') }}"
                    maxlength="255"
                    required
                >

                @error('name')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email *</label>

                <input
                    class="form-control"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email ?? '') }}"
                    maxlength="255"
                    required
                >

                @error('email')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="role">Role *</label>

                <select
                    class="form-control"
                    id="role"
                    name="role"
                    required
                >
                    <option value="">Pilih role</option>

                    @foreach (['Admin', 'Pelanggan'] as $role)
                        <option value="{{ $role }}" @selected(old('role', $user->role ?? '') === $role)>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>

                @error('role')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="password">
                    {{ isset($user) ? 'Password Baru' : 'Password' }}
                    @unless (isset($user))
                        *
                    @endunless
                </label>

                <input
                    class="form-control"
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    @unless (isset($user))
                        required
                    @endunless
                >

                @error('password')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @if (isset($user))
                    <small>Kosongkan jika tidak ingin mengganti password.</small>
                @endif
            </div>

            <div class="field">
                <label for="password_confirmation">
                    Konfirmasi Password
                    @unless (isset($user))
                        *
                    @endunless
                </label>

                <input
                    class="form-control"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    @unless (isset($user))
                        required
                    @endunless
                >
            </div>

            {{-- UPLOAD SINGLE FILE: FOTO PROFIL --}}
            <div class="field">
                <label for="photo">Foto Profil</label>

                <div id="photoPreviewWrap"
                    style="margin-bottom: 10px; {{ isset($user) && $user->photo_url ? '' : 'display: none;' }}">
                    <img
                        id="photoPreview"
                        src="{{ isset($user) && $user->photo_url ? $user->photo_url : '' }}"
                        alt="Preview foto"
                        style="width: 96px; height: 96px; border-radius: 50%; object-fit: cover; display: block;"
                    >
                </div>

                <input
                    class="form-control"
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/png,image/jpeg,image/webp"
                >

                <small style="display: block; margin-top: 6px;">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>

                @error('photo')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                @if (isset($user) && $user->photo)
                    <div style="margin-top: 8px;">
                        <label style="font-weight: normal;">
                            <input type="checkbox" name="remove_photo" value="1">
                            Hapus foto saat ini
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.user.index') }}"
            class="btn btn-outline">Batal</a>

            <button type="submit" class="btn btn-primary">
                {{ isset($user) ? 'Simpan Perubahan' : 'Simpan User' }}
            </button>
        </div>
    </form>
</div>

<script>
    // Preview foto langsung sebelum disimpan
    document.getElementById('photo').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');
        const wrap = document.getElementById('photoPreviewWrap');

        if (!file) {
            return;
        }

        preview.src = URL.createObjectURL(file);
        wrap.style.display = 'block';
    });
</script>
