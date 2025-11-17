<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Client;
use App\Models\Warehouse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    // Get form data for creating/editing purchase
    public function formData()
    {
        $suppliers = Client::suppliers()->active()->get(['id', 'name', 'code']);
        $warehouses = Warehouse::where('is_active', true)->get(['id', 'name']);
        $products = Product::with(['category', 'brand', 'unit'])->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'suppliers' => $suppliers,
                'warehouses' => $warehouses,
                'products' => $products,
                'next_ref' => Purchase::generateRef(),
            ]
        ], 200);
    }

    // Get all purchases
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'warehouse', 'creator']);

        // Filter by supplier
        if ($request->has('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by warehouse
        if ($request->has('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        // Search by ref
        if ($request->has('search')) {
            $query->where('ref', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->get('per_page', 15);
        $purchases = $query->orderBy('date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $purchases
        ], 200);
    }

    // Get single purchase
    public function show($id)
    {
        $purchase = Purchase::with([
            'supplier',
            'warehouse',
            'details.product',
            'details.productVariant',
            'details.purchaseUnit',
            'creator'
        ])->find($id);

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $purchase
        ], 200);
    }

    // Create new purchase
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'supplier_id' => 'required|exists:clients,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'status' => 'required|in:pending,ordered,received,cancelled',
            'payment_status' => 'in:unpaid,partial,paid',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.quantity' => 'required|numeric|min:0.01',
            'details.*.unit_cost' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create purchase
            $purchaseData = $request->only([
                'date', 'supplier_id', 'warehouse_id', 'tax_rate', 'tax_net',
                'discount', 'shipping', 'grand_total', 'paid_amount',
                'payment_status', 'status', 'notes'
            ]);

            $purchaseData['ref'] = Purchase::generateRef();
            $purchaseData['created_by'] = auth()->id();

            $purchase = Purchase::create($purchaseData);

            // Create purchase details
            foreach ($request->details as $detail) {
                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $detail['product_id'],
                    'product_variant_id' => $detail['product_variant_id'] ?? null,
                    'quantity' => $detail['quantity'],
                    'purchase_unit_id' => $detail['purchase_unit_id'],
                    'unit_cost' => $detail['unit_cost'],
                    'cost' => $detail['cost'],
                    'tax_percent' => $detail['tax_percent'] ?? 0,
                    'tax_method' => $detail['tax_method'] ?? '1',
                    'tax_net' => $detail['tax_net'] ?? 0,
                    'discount' => $detail['discount'] ?? 0,
                    'discount_method' => $detail['discount_method'] ?? '2',
                    'discount_net' => $detail['discount_net'] ?? 0,
                    'subtotal' => $detail['subtotal'],
                    'imei_number' => isset($detail['imei_number']) ? json_encode($detail['imei_number']) : null,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase created successfully',
                'data' => $purchase->load('details')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create purchase',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update purchase
    public function update(Request $request, $id)
    {
        $purchase = Purchase::find($id);

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'date' => 'date',
            'supplier_id' => 'exists:clients,id',
            'warehouse_id' => 'exists:warehouses,id',
            'status' => 'in:pending,ordered,received,cancelled',
            'payment_status' => 'in:unpaid,partial,paid',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Update purchase
            $purchase->update($request->only([
                'date', 'supplier_id', 'warehouse_id', 'tax_rate', 'tax_net',
                'discount', 'shipping', 'grand_total', 'paid_amount',
                'payment_status', 'status', 'notes'
            ]));

            // Update details if provided
            if ($request->has('details')) {
                // Delete old details
                $purchase->details()->delete();

                // Create new details
                foreach ($request->details as $detail) {
                    PurchaseDetail::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $detail['product_id'],
                        'product_variant_id' => $detail['product_variant_id'] ?? null,
                        'quantity' => $detail['quantity'],
                        'purchase_unit_id' => $detail['purchase_unit_id'],
                        'unit_cost' => $detail['unit_cost'],
                        'cost' => $detail['cost'],
                        'tax_percent' => $detail['tax_percent'] ?? 0,
                        'tax_method' => $detail['tax_method'] ?? '1',
                        'tax_net' => $detail['tax_net'] ?? 0,
                        'discount' => $detail['discount'] ?? 0,
                        'discount_method' => $detail['discount_method'] ?? '2',
                        'discount_net' => $detail['discount_net'] ?? 0,
                        'subtotal' => $detail['subtotal'],
                        'imei_number' => isset($detail['imei_number']) ? json_encode($detail['imei_number']) : null,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase updated successfully',
                'data' => $purchase->load('details')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update purchase',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete purchase
    public function destroy($id)
    {
        $purchase = Purchase::find($id);

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found'
            ], 404);
        }

        $purchase->delete();

        return response()->json([
            'success' => true,
            'message' => 'Purchase deleted successfully'
        ], 200);
    }
}

