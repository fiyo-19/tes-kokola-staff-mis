@extends('layout.app')

@section('title', 'Form Tambah Data')

@section('head')

@section('content')
    <div class="flex flex-col py-10 px-14 w-fit m-auto text-white items-center justify-center gap-4 border-4 border-zinc-300 rounded-xl shadow bg-blue-500">
        <h2 class="font-bold text-2xl">Input Data Plant Product</h2>
    
        <form id="inputForm" class="flex flex-col">
            <label>Plant :</label>
            <select class="text-black rounded-sm" name="id_plant" required>
                @foreach($plants as $plant)
                    <option value="{{ $plant->id }}">{{ $plant->kode }} - {{ $plant->name }}</option>
                @endforeach
            </select><br>
        
            <label>Product :</label>
            <select class="text-black rounded-sm" name="id_product" id="id_product">
                <option value="">-- Tambah Produk Baru --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select><br>

            <label>Produk Baru:</label>
            <input type="text" name="new_product" id="new_product"
                class="text-black border p-1 mb-2 rounded w-full"
                placeholder="Tambah produk baru">
        
            <label>File URL :</label>
            <input class="text-black rounded-sm px-1" type="text" name="file_url"><br><br>
        
            <button type="submit" class="font-semibold text-xl mx-auto py-2 w-full rounded-lg bg-green-500 transition duration-150 hover:bg-green-600">Simpan</button>
        </form>
        
        <div id="response"></div>
    </div>
    @endsection