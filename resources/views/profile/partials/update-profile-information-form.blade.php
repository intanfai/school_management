<section class="profile-card">

    <div class="profile-card-header">
        <h2>Informasi Profil</h2>
        <p>Perbarui informasi akun kamu di sini.</p>
    </div>

    <form id="send-verification"
          method="post"
          action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post"
          action="{{ route('profile.update') }}"
          class="profile-form">

        @csrf
        @method('patch')

        <div class="profile-field">
            <label for="name">Nama Lengkap</label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autocomplete="name"
            >

            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="profile-field">
            <label for="email">Alamat Email</label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >

            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="profile-verification">
                    Email kamu belum terverifikasi.

                    <button form="send-verification" type="submit">
                        Kirim ulang verifikasi
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="profile-success">
                        Link verifikasi berhasil dikirim.
                    </p>
                @endif
            @endif
        </div>

        <div class="profile-actions">
            <button type="submit" class="profile-save">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <span class="profile-success">
                    Berhasil disimpan!
                </span>
            @endif
        </div>

    </form>

</section>