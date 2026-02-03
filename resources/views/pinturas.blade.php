@push('css')
    @vite(['resources/sass/app.scss', 'resources/sass/index.scss',  'resources/sass/pinturas.scss', 'resources/js/app.js'])
@endpush
<x-layouts.guest title="Distribuidor autorizado de pinturas Promex">
    <header class="header">
        <div class="container-fluid p-0">
           <video src="{{asset('video/video_banner.mp4')}}" class="w-100" autoplay muted></video>
        </div>
    </header>
    
                {{-- grid --}}
                <x-grid />
                {{-- endgrid --}}
    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/glider-js@1/glider.min.js"></script>
        <script src="{{ asset('js/carrusel.js') }}"></script>
        <script src="{{ asset('js/carruselpublica.js') }}"></script>
    @endpush
</x-layouts.guest>
