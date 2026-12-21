<section>
    <div class="profile-card-header">
        <h2 style="color: #b91c1c;">Hapus Akun</h2>

        <p>
            Akun yang dihapus tidak dapat dikembalikan.
            Pastikan kamu sudah menyimpan data yang diperlukan.
        </p>
    </div>

    <button
        type="button"
        class="profile-delete"
        x-data
        x-on:click="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        Hapus Akun
    </button>

    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >
        <form
            method="post"
            action="{{ route('profile.destroy') }}"
            class="profile-delete-modal"
        >
            @csrf
            @method('delete')

            <div class="profile-card-header">
                <h2>Konfirmasi Hapus Akun</h2>

                <p>
                    Masukkan password untuk mengonfirmasi
                    penghapusan akun secara permanen.
                </p>
            </div>

            <div class="profile-field">
                <label for="delete_password">Password</label>

                <input
                    id="delete_password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="profile-actions">
                <button
                    type="button"
                    class="profile-cancel"
                    x-on:click="$dispatch('close')"
                >
                    Batal
                </button>

                <button type="submit" class="profile-delete">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>