<x-app-layout>

    @include('profile.profile-css')

    <div class="profile-page">

        <div class="profile-page-header">
            <h1>Profil Saya</h1>
            <p>Kelola informasi akun dan keamanan profil kamu.</p>
        </div>

        <div class="profile-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="profile-card profile-danger">
            @include('profile.partials.delete-user-form')
        </div>

    </div>

</x-app-layout>