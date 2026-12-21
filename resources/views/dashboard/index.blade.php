<x-app-layout>
    @include('dashboard.styles.dashboard-css')

    <div id="app" data-admin="{{ auth()->user()->role === 'admin' ? 'true' : 'false' }}">

        @include('dashboard.partials.sidebar')

        @include('dashboard.partials.content')

    </div>

    @include('dashboard.scripts.dashboard-js')
</x-app-layout>