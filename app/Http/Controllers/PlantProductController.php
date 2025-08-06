<?php

namespace App\Http\Controllers;
use App\Models\MPlant;
use App\Models\MProduct;
use App\Models\MPlantProduct;

use Illuminate\Http\Request;

class PlantProductController extends Controller
{
    public function form()
    {
        $plants = \App\Models\MPlant::all();
        $products = \App\Models\MProduct::all();

        return view('pages.form', compact('plants', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_plant' => 'required|exists:m_plant,id',
        ]);

        if ($request->filled('id_product') && $request->filled('new_product')) {
            return response()->json(['message' => 'Isi salah satu: pilih produk atau tambah produk baru'], 422);
        }

        if (!$request->filled('id_product') && !$request->filled('new_product')) {
            return response()->json(['message' => 'Pilih produk atau isi produk baru'], 422);
        }

        if ($request->filled('new_product')) {
            $product = MProduct::create([
                'name' => $request->new_product,
                'description' => null,
            ]);
            $idProduct = $product->id;
        } else {
            $idProduct = $request->id_product;
        }

        // Simpan data ke relasi plant-product
        MPlantProduct::create([
            'id_plant' => $request->id_plant,
            'id_product' => $idProduct,
            'file_url' => $request->file_url,
        ]);

        return response()->json(['message' => 'Data berhasil ditambahkan']);
    }

    public function view()
    {
        $data = \App\Models\MPlant::with(['products.product'])->get();
        return view('pages.data', compact('data'));
    }
}
