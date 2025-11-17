<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaleReturn;
use App\Models\SaleReturnDetail;
use App\Models\Sale;
use App\Models\Client;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SaleReturnController extends Controller
{
    // Get form data
    public function formData()
    {
        $clients = Client::customers()->active()->get(['id', 'name', 'code']);
        $warehouses = Warehouse::where('is_active', true)->get(['id', 'name']);
        $sales = Sale::with('client')->where('status', 'completed')->get(['id', 'ref', 'client_id', 'date']);

        return response()->json([
            'success' => true,
            'data' => [
                'clients' => $clients,
                'warehouses' => $warehouses,
                'sales' => $sales,
                'next_ref' => SaleReturn::generateRef(),
            ]
        ], 200);
    }

    // Get all sale returns
    public function index(Request $request)
    {
        $query = SaleReturn::with(['sale', 'client', 'warehouse']);

        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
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

    // Get single sale return
    public function show($id)
    {
        $return = SaleReturn::with([
            'sale',
            'client',
            'warehouse',
            'details.product',
            'details.saleDetail',
            'creator'
        ])->find($id);

        if (!$return) {
            return response()->json([
                'success' => false,
                'message' => 'Sale return not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $return
        ], 200);
    }

    // Create new sale return
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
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
                'date', 'sale_id', 'client_id', 'warehouse_id',
                'tax_rate', 'tax_net', 'discount', 'shipping',
                'grand_total', 'paid_amount', 'payment_status', 'status', 'notes'
            ]);

            $data['ref'] = SaleReturn::generateRef();
            $data['created_by'] = auth()->id();

            $saleReturn = SaleReturn::create($data);

            foreach ($request->details as $detail) {
                SaleReturnDetail::create([
                    'sale_return_id' => $saleReturn->id,
                    'sale_detail_id' => $detail['sale_detail_id'] ?? null,
                    'product_id' => $detail['product_id'],
                    'product_variant_id' => $detail['product_variant_id'] ?? null,
                    'quantity' => $detail['quantity'],
                    'return_unit_id' => $detail['return_unit_id'],
                    'unit_price' => $detail['unit_price'],
                    'price' => $detail['price'],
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
                'message' => 'Sale return created successfully',
                'data' => $saleReturn->load('details')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale return',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update sale return
    public function update(Request $request, $id)
    {
        $saleReturn = SaleReturn::find($id);

        if (!$saleReturn) {
            return response()->json([
                'success' => false,
                'message' => 'Sale return not found'
            ], 404);
        }

        try {
            DB::beginTransaction();

            $saleReturn->update($request->only([
                'date', 'sale_id', 'client_id', 'warehouse_id',
                'tax_rate', 'tax_net', 'discount', 'shipping',
                'grand_total', 'paid_amount', 'payment_status', 'status', 'notes'
            ]));

            if ($request->has('details')) {
                $saleReturn->details()->delete();

                foreach ($request->details as $detail) {
                    SaleReturnDetail::create([
                        'sale_return_id' => $saleReturn->id,
                        'sale_detail_id' => $detail['sale_detail_id'] ?? null,
                        'product_id' => $detail['product_id'],
                        'product_variant_id' => $detail['product_variant_id'] ?? null,
                        'quantity' => $detail['quantity'],
                        'return_unit_id' => $detail['return_unit_id'],
                        'unit_price' => $detail['unit_price'],
                        'price' => $detail['price'],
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
                'message' => 'Sale return updated successfully',
                'data' => $saleReturn->load('details')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update sale return',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete sale return
    public function destroy($id)
    {
        $saleReturn = SaleReturn::find($id);

        if (!$saleReturn) {
            return response()->json([
                'success' => false,
                'message' => 'Sale return not found'
            ], 404);
        }

        $saleReturn->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sale return deleted successfully'
        ], 200);
    }
}

