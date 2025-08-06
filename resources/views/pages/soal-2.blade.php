@extends('layout.app')

@section('title', 'Soal 2')

@php
function cari($input, $term = 'KOKOLA GROUP, Gresik, Indonesia') {
    $hasil = [];
    $panjangInput = strlen($input);
    $panjangTerm = strlen($term);

    for ($i = 0; $i <= $panjangTerm - $panjangInput; $i++) {
        $sub = substr($term, $i, $panjangInput);
        if ($sub === $input) {
            $hasil[] = $i;
        }
    }

    return $hasil;
}

$userInput = request('keyword');
$hasilPencarian = $userInput ? cari($userInput) : [];
@endphp

@section('content')
    <div class="flex flex-col py-6 my-8 rounded-2xl h-fit shadow-lg px-8 gap-4 text-white max-w-lg mx-auto bg-blue-300">
        <h2 class="text-2xl font-bold mb-4 text-center">Cari String</h2>
        <p class="mb-6 font-semibold text-center">"KOKOLA GROUP, Gresik, Indonesia"</p>

        <form method="GET" class="flex flex-col sm:flex-row gap-4 mb-6">
            <input type="text" name="keyword" placeholder="Masukkan kata yang ingin dicari"
                value="{{ request()->has('keyword') ? $userInput : '' }}"
                class="w-full text-black border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:border-blue-400"
                required>

            <div class="flex flex-row gap-2">
                <button type="submit"
                    class="font-semibold bg-blue-500 text-white px-6 py-2 rounded-lg transition duration-150 hover:bg-blue-700">
                    Cari
                </button>

                <a href="{{ url()->current() }}"
                    class="font-semibold bg-red-500 text-white px-6 py-2 rounded-lg transition duration-150 hover:bg-red-600">
                    Reset
                </a>
            </div>
        </form>

        @if ($userInput)
            <div class="border-t pt-4">
                <h3 class="text-lg font-semibold text-white mb-2">Hasil:</h3>

                @if (count($hasilPencarian) > 0)
                    <p class="text-green-600">Ditemukan di index: <strong>{{ implode(', ', $hasilPencarian) }}</strong></p>
                @else
                    <p class="text-red-600 italic">Tidak ditemukan.</p>
                @endif
            </div>
        @endif
    </div>
@endsection
