<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Get all products with relations
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'unit', 'unitSale', 'unitPurchase', 'variants']);

        // Filters
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        if ($request->has('is_featured')) {
            $query->where('is_featured', $request->is_featured);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        } else {
            $query->where('is_active', true);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products
        ], 200);
    }

    /**
     * Get single product with all data
     */
    public function show($id)
    {
        $product = Product::with([
            'category', 
            'brand', 
            'unit', 
            'unitSale', 
            'unitPurchase', 
            'variants'
        ])->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        // Get categories, brands, units for dropdown
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $units = Unit::where('is_active', true)->whereNull('base_unit')->get();
        
        // Get sub units if product has a base unit
        $unitsSubb = [];
        if ($product->unit_id) {
            $unitsSubb = Unit::where('base_unit', $product->unit_id)
                ->orWhere('id', $product->unit_id)
                ->where('is_active', true)
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product,
                'categories' => $categories,
                'brands' => $brands,
                'units' => $units,
                'units_sub' => $unitsSubb,
                'materials' => [] // For future use
            ]
        ], 200);
    }

    /**
     * Create product
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:is_single,is_variant',
            'code' => 'required|string|max:100|unique:products,code',
            'type_barcode' => 'in:CODE128,CODE39,EAN13,EAN8,UPC',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'unit_sale_id' => 'required|exists:units,id',
            'unit_purchase_id' => 'required|exists:units,id',
            'cost' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'wholesale_price' => 'numeric|min:0',
            'min_price' => 'numeric|min:0',
            'tax_method' => 'in:1,2',
            'tax_net' => 'numeric|min:0',
            'discount_method' => 'in:1,2',
            'discount' => 'nullable|numeric|min:0',
            'stock_alert' => 'integer|min:0',
            'warranty_period' => 'integer|min:0',
            'guarantee_period' => 'integer|min:0',
            'points' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::create($request->all());
        $product->load(['category', 'brand', 'unit', 'unitSale', 'unitPurchase']);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    /**
     * Update product
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'in:is_single,is_variant',
            'code' => 'string|max:100|unique:products,code,' . $id,
            'type_barcode' => 'in:CODE128,CODE39,EAN13,EAN8,UPC',
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'exists:units,id',
            'unit_sale_id' => 'exists:units,id',
            'unit_purchase_id' => 'exists:units,id',
            'cost' => 'numeric|min:0',
            'price' => 'numeric|min:0',
            'wholesale_price' => 'numeric|min:0',
            'min_price' => 'numeric|min:0',
            'tax_method' => 'in:1,2',
            'tax_net' => 'numeric|min:0',
            'discount_method' => 'in:1,2',
            'discount' => 'nullable|numeric|min:0',
            'stock_alert' => 'integer|min:0',
            'warranty_period' => 'integer|min:0',
            'guarantee_period' => 'integer|min:0',
            'points' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update($request->all());
        $product->load(['category', 'brand', 'unit', 'unitSale', 'unitPurchase']);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ], 200);
    }

    /**
     * Delete product
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ], 200);
    }

    /**
     * Get product form data (categories, brands, units)
     */
    public function formData()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $units = Unit::where('is_active', true)->whereNull('base_unit')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'categories' => $categories,
                'brands' => $brands,
                'units' => $units,
                'materials' => [] // For future use
            ]
        ], 200);
    }
}

