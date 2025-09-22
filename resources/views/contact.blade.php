{{-- {{ dd($title) }} --}}
<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <h3 class="text-xl">Ini adalah halaman contact</h3>
    {{-- <section>
        <h1>Sosial Media</h1>
        @foreach ($contact as $sosmed)
        <p>{{ $sosmed['merk'] }} : {{ $sosmed['name'] }}</p>
        @endforeach
    </section> --}}
</x-layout>