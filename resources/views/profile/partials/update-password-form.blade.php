<section>
    <div class="profile-card-header">
        <h2>Ubah Password</h2>
        <p>Perbarui kata sandi akun kamu agar tetap aman.</p>
    </div>

    <form method="post"
          action="{{ route('password.update') }}"
          class="profile-form">
        @csrf
        @method('put')

        <div class="profile-field">
            <label for="update_password_current_password">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                placeholder="Masukkan password saat ini"
                autocomplete="current-password"
                required
            >

            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>

        <div class="profile-field">
            <label for="update_password_password">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                placeholder="Masukkan password baru"
                autocomplete="new-password"
                required
            >

            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div class="profile-field">
            <label for="update_password_password_confirmation">
                Konfirmasi Password
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                placeholder="Ulangi password baru"
                autocomplete="new-password"
                required
            >

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>

        <div class="profile-actions">
            <button type="submit" class="profile-save">
                Simpan Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="profile-success">
                    Password berhasil diperbarui!
                </span>
            @endif
        </div>
    </form>
</section>