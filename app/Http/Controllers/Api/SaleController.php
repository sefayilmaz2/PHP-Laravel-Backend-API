<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Client;
use App\Models\Warehouse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SaleController extends Controller
{
    // Get form data for creating/editing sale
    public function formData()
    {
        $clients = Client::customers()->active()->get(['id', 'name', 'code']);
        $warehouses = Warehouse::where('is_active', true)->get(['id', 'name']);
        $products = Product::with(['category', 'brand', 'unit'])->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'clients' => $clients,
                'warehouses' => $warehouses,
                'products' => $products,
                'next_ref' => Sale::generateRef(),
            ]
        ], 200);
    }

    // Get all sales
    public function index(Request $request)
    {
        $query = Sale::with(['client', 'warehouse', 'creator']);

        // Filter by client
        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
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
        $sales = $query->orderBy('date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $sales
        ], 200);
    }

    // Get single sale
    public function show($id)
    {
        $sale = Sale::with([
            'client',
            'warehouse',
            'details.product',
            'details.productVariant',
            'details.saleUnit',
            'creator'
        ])->find($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Sale not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $sale
        ], 200);
    }

    // Create new sale
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'status' => 'required|in:pending,completed,shipped,cancelled',
            'payment_status' => 'in:unpaid,partial,paid',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.quantity' => 'required|numeric|min:0.01',
            'details.*.unit_price' => 'required|numeric|min:0',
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

            // Create sale
            $saleData = $request->only([
                'date', 'client_id', 'warehouse_id', 'tax_rate', 'tax_net',
                'discount', 'shipping', 'grand_total', 'paid_amount',
                'payment_status', 'status', 'notes'
            ]);

            $saleData['ref'] = Sale::generateRef();
            $saleData['created_by'] = auth()->id();

            $sale = Sale::create($saleData);

            // Create sale details
            foreach ($request->details as $detail) {
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $detail['product_id'],
                    'product_variant_id' => $detail['product_variant_id'] ?? null,
                    'quantity' => $detail['quantity'],
                    'sale_unit_id' => $detail['sale_unit_id'],
                    'unit_price' => $detail['unit_price'],
                    'price' => $detail['price'],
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
                'message' => 'Sale created successfully',
                'data' => $sale->load('details')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update sale
    public function update(Request $request, $id)
    {
        $sale = Sale::find($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Sale not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'date' => 'date',
            'client_id' => 'exists:clients,id',
            'warehouse_id' => 'exists:warehouses,id',
            'status' => 'in:pending,completed,shipped,cancelled',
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

            // Update sale
            $sale->update($request->only([
                'date', 'client_id', 'warehouse_id', 'tax_rate', 'tax_net',
                'discount', 'shipping', 'grand_total', 'paid_amount',
                'payment_status', 'status', 'notes'
            ]));

            // Update details if provided
            if ($request->has('details')) {
                // Delete old details
                $sale->details()->delete();

                // Create new details
                foreach ($request->details as $detail) {
                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $detail['product_id'],
                        'product_variant_id' => $detail['product_variant_id'] ?? null,
                        'quantity' => $detail['quantity'],
                        'sale_unit_id' => $detail['sale_unit_id'],
                        'unit_price' => $detail['unit_price'],
                        'price' => $detail['price'],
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
                'message' => 'Sale updated successfully',
                'data' => $sale->load('details')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update sale',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete sale
    public function destroy($id)
    {
        $sale = Sale::find($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Sale not found'
            ], 404);
        }

        $sale->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sale deleted successfully'
        ], 200);
    }
}

