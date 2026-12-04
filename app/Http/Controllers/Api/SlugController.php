<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SlugController extends Controller
{
    public function check(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'exclude_id' => ['sometimes', 'nullable', 'integer', 'exists:products,id'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.string' => 'Nama produk harus berupa teks.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'exclude_id.integer' => 'ID produk tidak valid.',
            'exclude_id.exists' => 'Produk yang dikecualikan tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $slug = Str::slug($validated['name']);

        if ($slug === '') {
            return response()->json([
                'message' => 'Nama produk harus memuat huruf atau angka.',
                'errors' => [
                    'name' => ['Nama produk harus memuat huruf atau angka.'],
                ],
            ], 422);
        }

        $query = Product::where('slug', $slug);

        if (! empty($validated['exclude_id'])) {
            $query->where('id', '!=', $validated['exclude_id']);
        }

        return response()->json([
            'slug' => $slug,
            'exists' => $query->exists(),
        ]);
    }
}
