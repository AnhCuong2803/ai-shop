<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneratorController extends Controller
{
    // Hiển thị form nhập
    public function index()
    {
        return view('form');
    }

    // Xử lý khi user submit form
    public function generate(Request $request)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'name' => 'required',
            'product' => 'required',
            'description' => 'required'
        ]);

        // Tạm thời chỉ trả về dữ liệu để test
        return response()->json([
            'shop_name' => $request->name,
            'product_type' => $request->product,
            'description' => $request->description
        ]);
    }
}