<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('product');

        if ($request->search) {
            $query->where('product_name', 'LIKE', '%' . $request->search . '%');
        }

        $products = $query->get();

        return view('products.dashboard', compact('products'));
    }

 public function create()
{
    $warehouses = DB::table('warehouse')->get();
    $stores = DB::table('store')->get();

    return view('products.create', compact('warehouses', 'stores'));
}

   public function store(Request $request)
{
    $request->validate([
        'product_name' => 'required',
        'price' => 'required|numeric|min:0',
    ]);

    $fileName = null;

    if ($request->hasFile('upload_file')) {
        $file = $request->file('upload_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/products'), $fileName);
    }

    // 1) حفظ المنتج وأخذ رقمه
    $productId = DB::table('product')->insertGetId([
        'product_name' => $request->product_name,
        'upload_file' => $fileName,
        'price' => $request->price,
        'description' => $request->description,
    ]);

    // 2) حفظ الربط مع المستودعات
    if ($request->has('warehouses')) {
        foreach ($request->warehouses as $warehouseId) {
            DB::table('warehouse_product')->insert([
                'warehouse_id' => $warehouseId,
                'product_id' => $productId,
            ]);
        }
    }

    // 3) حفظ الربط مع المتاجر
    if ($request->has('stores')) {
        foreach ($request->stores as $storeId) {
            DB::table('product_store')->insert([
                'product_id' => $productId,
                'store_id' => $storeId,
            ]);
        }
    }

    return redirect()->route('products.dashboard');
}

    public function edit($id)
    {
        $product = DB::table('product')->where('product_id', $id)->first();
        return view('products.edit', compact('product'));
    }

 public function update(Request $request, $id)
{
    //  Validation
    $request->validate([
        'product_name' => 'required',
        'price' => 'required|numeric|min:0',
    ]);

    //  البيانات الأساسية
    $data = [
        'product_name' => $request->product_name,
        'price' => $request->price,
        'description' => $request->description,
    ];

    //  إذا المستخدم رفع صورة جديدة
    if ($request->hasFile('upload_file')) {
        $file = $request->file('upload_file');
        $fileName = time() . '_' . $file->getClientOriginalName();

        $file->move(public_path('uploads/products'), $fileName);

        // نضيف الصورة الجديدة
        $data['upload_file'] = $fileName;
    }

    // تحديث المنتج
    DB::table('product')
        ->where('product_id', $id)
        ->update($data);

    //  رجوع للداشبورد
   return redirect()->route('products.dashboard')
    ->with('success', 'Product updated successfully');
}

    public function delete($id)
    {
        $inStore = DB::table('product_store')->where('product_id', $id)->exists();
        $inWarehouse = DB::table('warehouse_product')->where('product_id', $id)->exists();

        if ($inStore || $inWarehouse) {
            return " Cannot delete: product is linked to store or warehouse";
        }

        DB::table('product')->where('product_id', $id)->delete();
return redirect()->route('products.dashboard')
    ->with('error', 'Cannot delete: product is linked to store or warehouse');
    }

   public function show($id)
{
    $product = DB::table('product')->where('product_id', $id)->first();

    $warehouses = DB::table('warehouse_product')
        ->join('warehouse', 'warehouse_product.warehouse_id', '=', 'warehouse.warehouse_id')
        ->where('warehouse_product.product_id', $id)
        ->select('warehouse.warehouse_name')
        ->get();

    $stores = DB::table('product_store')
        ->join('store', 'product_store.store_id', '=', 'store.store_id')
        ->where('product_store.product_id', $id)
        ->select('store.store_name')
        ->get();

    return view('products.show', compact('product', 'warehouses', 'stores'));
}
public function liveSearch(Request $request)
{
    $search = $request->search;

    $products = DB::table('product')
        ->where('product_name', 'LIKE', "%$search%")
        ->get();

    return response()->json($products);
}
}
