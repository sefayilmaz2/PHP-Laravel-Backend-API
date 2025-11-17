<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnDetail;
use App\Models\Purchase;
use App\Models\Client;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PurchaseReturnController extends Controller
{
    // Get form data
    public function formData()
    {
        $suppliers = Client::suppliers()->active()->get(['id', 'name', 'code']);
        $warehouses = Warehouse::where('is_active', true)->get(['id', 'name']);
        $purchases = Purchase::with('supplier')->where('status', 'received')->get(['id', 'ref', 'supplier_id', 'date']);

        return response()->json([
            'success' => true,
            'data' => [
                'suppliers' => $suppliers,
                'warehouses' => $warehouses,
                'purchases' => $purchases,
                'next_ref' => PurchaseReturn::generateRef(),
            ]
        ], 200);
    }

    // Get all purchase returns
    public function index(Request $request)
    {
        $query = PurchaseReturn::with(['purchase', 'supplier', 'warehouse']);

        if ($request->has('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->where('ref', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->get('per_page', 15);
        $returns = $query->orderBy('date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $returns
        ], 200);
    }

    // Get single purchase return
    public function show($id)
    {
        $return = PurchaseReturn::with([
            'purchase',
            'supplier',
            'warehouse',
            'details.product',
            'details.purchaseDetail',
            'creator'
        ])->find($id);

        if (!$return) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase return not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $return
        ], 200);
    }

    // Create new purchase return
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'supplier_id' => 'required|exists:clients,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array|min:1',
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

            $data = $request->only([
                'date', 'purchase_id', 'supplier_id', 'warehouse_id',
                'tax_rate', 'tax_net', 'discount', 'shipping',
                'grand_total', 'paid_amount', 'payment_status', 'status', 'notes'
            ]);

            $data['ref'] = PurchaseReturn::generateRef();
            $data['created_by'] = auth()->id();

            $purchaseReturn = PurchaseReturn::create($data);

            foreach ($request->details as $detail) {
                PurchaseReturnDetail::create([
                    'purchase_return_id' => $purchaseReturn->id,
                    'purchase_detail_id' => $detail['purchase_detail_id'] ?? null,
                    'product_id' => $detail['product_id'],
                    'product_variant_id' => $detail['product_variant_id'] ?? null,
                    'quantity' => $detail['quantity'],
                    'return_unit_id' => $detail['return_unit_id'],
                    'unit_cost' => $detail['unit_cost'],
                    'cost' => $detail['cost'],
                    'tax_percent' => $detail['tax_percent'] ?? 0,
                    'tax_method' => $detail['tax_method'] ?? '1',
                    'tax_net' => $detail['tax_net'] ?? 0,
                    'discount' => $detail['discount'] ?? 0,
                    'discount_method' => $detail['discount_method'] ?? '2',
                    'discount_net' => $detail['discount_net'] ?? 0,
                    'subtotal' => $detail['subtotal'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase return created successfully',
                'data' => $purchaseReturn->load('details')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create purchase return',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update purchase return
    public function update(Request $request, $id)
    {
        $purchaseReturn = PurchaseReturn::find($id);

        if (!$purchaseReturn) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase return not found'
            ], 404);
        }

        try {
            DB::beginTransaction();

            $purchaseReturn->update($request->only([
                'date', 'purchase_id', 'supplier_id', 'warehouse_id',
                'tax_rate', 'tax_net', 'discount', 'shipping',
                'grand_total', 'paid_amount', 'payment_status', 'status', 'notes'
            ]));

            if ($request->has('details')) {
                $purchaseReturn->details()->delete();

                foreach ($request->details as $detail) {
                    PurchaseReturnDetail::create([
                        'purchase_return_id' => $purchaseReturn->id,
                        'purchase_detail_id' => $detail['purchase_detail_id'] ?? null,
                        'product_id' => $detail['product_id'],
                        'product_variant_id' => $detail['product_variant_id'] ?? null,
                        'quantity' => $detail['quantity'],
                        'return_unit_id' => $detail['return_unit_id'],
                        'unit_cost' => $detail['unit_cost'],
                        'cost' => $detail['cost'],
                        'tax_percent' => $detail['tax_percent'] ?? 0,
                        'tax_method' => $detail['tax_method'] ?? '1',
                        'tax_net' => $detail['tax_net'] ?? 0,
                        'discount' => $detail['discount'] ?? 0,
                        'discount_method' => $detail['discount_method'] ?? '2',
                        'discount_net' => $detail['discount_net'] ?? 0,
                        'subtotal' => $detail['subtotal'],
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase return updated successfully',
                'data' => $purchaseReturn->load('details')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update purchase return',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete purchase return
    public function destroy($id)
    {
        $purchaseReturn = PurchaseReturn::find($id);

        if (!$purchaseReturn) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase return not found'
            ], 404);
        }

        $purchaseReturn->delete();

        return response()->json([
            'success' => true,
            'message' => 'Purchase return deleted successfully'
        ], 200);
    }
}

