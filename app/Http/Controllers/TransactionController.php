<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\Customer;
use DeepCopy\f001\A;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionExport;



class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['customer', 'user'])->latest()->paginate(10);
        
        return view('pembelian.index', compact('transactions'));
    }

    public function create()
    {
        // Pindahkan pengecekan hak akses ke sini
        abort_if(Auth::user()->role !== 'kasir', 403, 'Hanya Kasir yang dapat mengakses halaman ini.');

        $products = Product::where('stock', '>', 0)->get(); 
        return view('pembelian.create', compact('products'));
    }


    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'user', 'details.produk'])->findOrFail($id);
        
        return response()->json($transaction);
    }

    // Fungsi untuk menyimpan transaksi kasir
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $customerId = null;
            $pointsUsed = 0;
            $pointsEarned = 0;
            $grandTotal = $request->total_belanja;

            if ($request->is_member) {
                
                $customer = Customer::where('phone', $request->phone)->first();
                
                if ($customer) {
                    $customerId = $customer->id;
                    
                    if ($request->use_poin) {
                        $pointsUsed = $request->poin_digunakan; 
                        $grandTotal = $request->total_belanja - $pointsUsed;
                        
                        if ($grandTotal < 0) {
                            $grandTotal = 0;
                        }

                        $customer->points -= $pointsUsed; 
                        if ($customer->points < 0) {
                            $customer->points = 0;
                        }
                    } 
                    else {
                        $pointsEarned = $request->poin_didapat;
                        $customer->points += $pointsEarned;
                    }
                    
                    $customer->save();
                    
                } else if ($request->is_new_member) {
                    $customer = Customer::create([
                        'phone' => $request->phone,
                        'name' => $request->nama_pelanggan,
                        'points' => $request->poin_didapat 
                    ]);
                    
                    $customerId = $customer->id;
                    $pointsEarned = $request->poin_didapat;
                }
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id() ?? 1,
                'customer_id' => $customerId,
                'total_amount' => $request->total_belanja,
                'cash_provided' => $request->uang_tunai,
                'change_amount' => $request->uang_tunai - $grandTotal, 
                'points_used' => $pointsUsed,
                'points_earned' => $pointsEarned,
                'grand_total' => $grandTotal,
            ]);

            foreach ($request->keranjang as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price_at_time' => $item['price'],
                    'subtotal' => $item['qty'] * $item['price']
                ]);

                $product = Product::find($item['id']);
                if($product) {
                    $product->stock -= $item['qty'];
                    $product->save();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'invoice_id' => 'INV-' . str_pad($transaction->id, 4, '0', STR_PAD_LEFT)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function export()
    {
        $fileName = 'Laporan_Pembelian_GSupply_' . date('Y-m-d') . '.xlsx';
        
        return Excel::download(new TransactionExport, $fileName);
    }
}