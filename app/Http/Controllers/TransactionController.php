<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // Tampilan form transaksi pada index
    public function index()
    {
        $products = Product::where([['stok', '>', 0]])->get();
        return view('transactions.index', compact('products'));
    }

    // Simpan transaksi
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:1',
        ]);

        // Ambil produk dengan id yang dipilih
        $product = Product::findOrFail($request->product_id);

        // Cek apakah stok mencukupi
        if ($product->stok < $request->qty) {
            return back()->withErrors(['qty_error' => 'stok tidak mencukupi']);
        }

        // Eksekusi simpan transaksi menggunakan DB::transaction
        DB::transaction(function () use ($request, $product) {
            $subtotal = $product->harga * $request->qty;
            $no_nota = 'TRX-' . strtoupper(uniqid());

            $transaction = Transaction::create([
                'no_nota' => $no_nota,
                'total_harga' => $subtotal,
            ]);

            // Create detail transaksi
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'qty' => $request->qty,
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            // Potong stok produk
            $product->decrement('stok', $request->qty);
        });

        return redirect()->route('transactions.index')->with('success', 'transaksi berhasil disimpan');
    }

    // Tampilkan riwayat transaksi
    public function history()
    {
        $history = Transaction::with('details.product')->latest()->get();
        return view('transactions.history', compact('history'));
    }
}