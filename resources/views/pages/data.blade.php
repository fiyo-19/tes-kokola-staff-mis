@extends('layout.app')

@section('title', 'Tampilan Data')

@section('head')

@section('content')
<div class="flex flex-col py-10 m-10 w-full max-w-6xl text-white items-center justify-center gap-6 rounded-xl bg-green-500 mx-auto shadow-lg">
    <h2 class="font-semibold text-2xl text-center">Data Plant & Products</h2>

    <div class="overflow-x-auto w-full px-4">
        <table class="w-full table-auto border border-black text-sm text-black bg-white rounded-md overflow-hidden">
            <thead class="bg-green-300 text-black text-left">
                <tr>
                    <th class="px-4 py-2 border border-black whitespace-nowrap">Plant</th>
                    <th class="px-4 py-2 border border-black whitespace-nowrap">Products</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $plant)
                    <tr class="hover:bg-green-100">
                        <td class="px-4 py-2 border border-black align-top">{{ $plant->kode }} - {{ $plant->name }}</td>
                        <td class="px-4 py-2 border border-black">
                            @php
                                $productList = $plant->products->map(function($pp) {
                                    return $pp->product->name ?? '';
                                })->filter()->implode(', ');
                            @endphp
                            {{ $productList }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection