<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $businessId = auth()->user()->business_id;

        $categories = Category::where('business_id', $businessId)
            ->orderBy('name')
            ->get();

        $products = Product::where('business_id', $businessId)
            ->orderBy('name')
            ->get();

        $cart = $this->getBusinessCart($businessId);

        return view('transactions.index', [
            'categories' => $categories,
            'products' => $products,
            'cart' => $cart,
        ]);
    }

    public function history()
    {
        $businessId = auth()->user()->business_id;

        $transactions = Transaction::where('business_id', $businessId)
            ->with('user')
            ->withCount('items')
            ->latest()
            ->paginate(20);

        return view('transactions.history', [
            'transactions' => $transactions,
        ]);
    }

    public function show(int $transactionId)
    {
        $businessId = auth()->user()->business_id;

        $transaction = Transaction::where('business_id', $businessId)
            ->with([
                'user',
                'items',
            ])
            ->findOrFail($transactionId);

        return view('transactions.show', [
            'transaction' => $transaction,
        ]);
    }

    public function addToCart(Request $request)
    {
        $businessId = auth()->user()->business_id;

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $product = Product::where('business_id', $businessId)
            ->findOrFail($validated['product_id']);

        if ((int) $product->stock <= 0) {
            return $this->cartErrorResponse(
                $request,
                'Produk "' . $product->name . '" sedang habis.'
            );
        }

        $cart = $this->getBusinessCart($businessId);

        $productId = $product->id;
        $quantity = $validated['quantity'];

        $currentQuantity = isset($cart[$productId])
            ? (int) $cart[$productId]['quantity']
            : 0;

        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $product->stock) {
            return $this->cartErrorResponse(
                $request,
                'Stok produk "' . $product->name . '" tidak mencukupi. '
                . 'Stok tersedia: ' . $product->stock . '.'
            );
        }

        $cart[$productId] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'quantity' => $newQuantity,
            'unit' => $product->unit,
            'image' => $product->image,
        ];

        $this->putBusinessCart($businessId, $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk ditambahkan ke keranjang.',
                'cart' => $this->formatCart($cart),
                'summary' => $this->cartSummary($cart),
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, int $productId)
    {
        $businessId = auth()->user()->business_id;

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $product = Product::where('business_id', $businessId)
            ->findOrFail($productId);

        $cart = $this->getBusinessCart($businessId);

        if (!isset($cart[$productId])) {
            return $this->cartErrorResponse(
                $request,
                'Produk tidak ditemukan di keranjang.'
            );
        }

        if ((int) $product->stock <= 0) {
            return $this->cartErrorResponse(
                $request,
                'Produk "' . $product->name . '" sudah habis.'
            );
        }

        $quantity = $validated['quantity'];

        if ($quantity > $product->stock) {
            return $this->cartErrorResponse(
                $request,
                'Stok produk "' . $product->name . '" tidak mencukupi. '
                . 'Stok tersedia: ' . $product->stock . '.'
            );
        }

        $cart[$productId]['quantity'] = $quantity;

        // Sinkronkan data produk terbaru ke session cart.
        $cart[$productId]['name'] = $product->name;
        $cart[$productId]['price'] = (float) $product->price;
        $cart[$productId]['unit'] = $product->unit;
        $cart[$productId]['image'] = $product->image;

        $this->putBusinessCart($businessId, $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jumlah produk diperbarui.',
                'cart' => $this->formatCart($cart),
                'summary' => $this->cartSummary($cart),
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Jumlah produk diperbarui.');
    }

    public function removeFromCart(Request $request, int $productId)
    {
        $businessId = auth()->user()->business_id;

        $cart = $this->getBusinessCart($businessId);

        unset($cart[$productId]);

        $this->putBusinessCart($businessId, $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk dihapus dari keranjang.',
                'cart' => $this->formatCart($cart),
                'summary' => $this->cartSummary($cart),
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clearCart(Request $request)
    {
        $businessId = auth()->user()->business_id;

        $this->putBusinessCart($businessId, []);

        $cart = [];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Keranjang dikosongkan.',
                'cart' => [],
                'summary' => $this->cartSummary($cart),
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Keranjang dikosongkan.');
    }

    public function store(Request $request)
    {
        $businessId = auth()->user()->business_id;

        $validated = $request->validate([
            'discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'payment_method' => [
                'required',
                'in:cash,qris,transfer',
            ],
            'paid_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $cart = $this->getBusinessCart($businessId);

        if (empty($cart)) {
            return $this->transactionErrorResponse(
                $request,
                'Keranjang masih kosong.'
            );
        }

        $paymentMethod = $validated['payment_method'];
        $discount = (float) ($validated['discount'] ?? 0);
        $paidAmount = (float) ($validated['paid_amount'] ?? 0);

        $paymentStatus = 'pending';
        $changeAmount = 0;
        $paidAt = null;
        $paymentExpiresAt = null;

        if ($paymentMethod === 'qris') {
            /*
             * Prototype QRIS.
             *
             * Nanti payment_reference akan diganti dengan
             * reference/payment ID dari payment gateway.
             */
            $paidAmount = 0;
            $changeAmount = 0;
            $paymentStatus = 'pending';
            $paymentExpiresAt = now()->addMinutes(15);
        }

        try {
            $transaction = DB::transaction(function () use (
                $businessId,
                $cart,
                $discount,
                $paymentMethod,
                $paidAmount,
                $paymentStatus,
                $changeAmount,
                $paidAt,
                $paymentExpiresAt
            ) {
                $products = [];
                $subtotal = 0;

                /*
                 * Ambil ulang semua produk dari database.
                 *
                 * Harga dari session/cart TIDAK dipercaya untuk
                 * menentukan nilai transaksi.
                 */
                foreach ($cart as $item) {
                    $product = Product::where('business_id', $businessId)
                        ->lockForUpdate()
                        ->findOrFail($item['product_id']);

                    $quantity = (int) $item['quantity'];

                    if ($product->stock <= 0) {
                        abort(
                            422,
                            'Produk "' . $product->name . '" sudah habis.'
                        );
                    }

                    if ($product->stock < $quantity) {
                        abort(
                            422,
                            'Stok produk "' . $product->name . '" tidak mencukupi. '
                            . 'Stok tersedia: ' . $product->stock . '.'
                        );
                    }

                    /*
                     * Harga resmi transaksi berasal dari database.
                     */
                    $price = (float) $product->price;

                    $subtotal += $price * $quantity;

                    $products[$product->id] = [
                        'model' => $product,
                        'quantity' => $quantity,
                        'price' => $price,
                    ];
                }

                if ($discount > $subtotal) {
                    abort(
                        422,
                        'Diskon tidak boleh lebih besar dari subtotal.'
                    );
                }

                $total = $subtotal - $discount;

                /*
                 * Validasi pembayaran dilakukan setelah total
                 * dihitung ulang dari harga database.
                 */
                if ($paymentMethod === 'cash') {
                    if ($paidAmount < $total) {
                        abort(
                            422,
                            'Jumlah pembayaran kurang dari total transaksi.'
                        );
                    }

                    $paymentStatus = 'paid';
                    $changeAmount = $paidAmount - $total;
                    $paidAt = now();
                } elseif ($paymentMethod === 'qris') {
                    $paidAmount = 0;
                    $changeAmount = 0;
                    $paymentStatus = 'pending';
                    $paymentExpiresAt = now()->addMinutes(15);
                } else {
                    /*
                     * Transfer masih prototype.
                     *
                     * Untuk sementara dianggap langsung paid.
                     */
                    $paidAmount = $total;
                    $changeAmount = 0;
                    $paymentStatus = 'paid';
                    $paidAt = now();
                }

                $invoiceNumber = $this->generateInvoiceNumber($businessId);

                $paymentReference = null;

                if ($paymentMethod === 'qris') {
                    $paymentReference = 'QRIS-' . $invoiceNumber;
                }

                $transaction = Transaction::create([
                    'business_id' => $businessId,
                    'user_id' => auth()->id(),
                    'invoice_number' => $invoiceNumber,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'payment_reference' => $paymentReference,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'paid_at' => $paidAt,
                    'payment_expires_at' => $paymentExpiresAt,
                    'notes' => null,
                ]);

                foreach ($products as $productData) {
                    $product = $productData['model'];
                    $quantity = $productData['quantity'];
                    $price = $productData['price'];

                    $itemSubtotal = $price * $quantity;

                    $transaction->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $price,
                        'quantity' => $quantity,
                        'subtotal' => $itemSubtotal,
                    ]);

                    /*
                     * Stok hanya dikurangi ketika pembayaran
                     * sudah berstatus paid.
                     */
                    if ($paymentStatus === 'paid') {
                        $product->decrement('stock', $quantity);
                    }
                }

                return $transaction;
            });
        } catch (\Throwable $exception) {
            if (
                $request->expectsJson() &&
                $exception->getCode() === 0 &&
                str_contains($exception->getMessage(), 'Stok produk')
            ) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], 422);
            }

            if (
                $request->expectsJson() &&
                $exception->getCode() === 0 &&
                str_contains(
                    $exception->getMessage(),
                    'Jumlah pembayaran kurang'
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], 422);
            }

            if (
                $request->expectsJson() &&
                $exception->getCode() === 0 &&
                str_contains(
                    $exception->getMessage(),
                    'Diskon tidak boleh'
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], 422);
            }

            throw $exception;
        }

        $this->putBusinessCart($businessId, []);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $paymentMethod === 'qris'
                    ? 'Transaksi QRIS berhasil dibuat. Menunggu pembayaran.'
                    : 'Transaksi berhasil disimpan.',
                'transaction' => [
                    'id' => $transaction->id,
                    'invoice_number' => $transaction->invoice_number,
                    'subtotal' => (float) $transaction->subtotal,
                    'discount' => (float) $transaction->discount,
                    'total' => (float) $transaction->total,
                    'paid_amount' => (float) $transaction->paid_amount,
                    'change_amount' => (float) $transaction->change_amount,
                    'payment_method' => $transaction->payment_method,
                    'payment_status' => $transaction->payment_status,
                    'payment_reference' => $transaction->payment_reference,
                    'paid_at' => $transaction->paid_at?->toISOString(),
                    'payment_expires_at' => $transaction->payment_expires_at?->toISOString(),
                ],
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaksi ' . $transaction->invoice_number . ' berhasil disimpan.'
            );
    }

    /**
     * Mengambil cart yang hanya terkait dengan business
     * user yang sedang login.
     */
    private function getBusinessCart(int $businessId): array
    {
        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        $cartBusinessId = session()->get('cart_business_id');

        /*
         * Jika cart berasal dari business lain, kosongkan.
         */
        if (
            $cartBusinessId !== null &&
            (int) $cartBusinessId !== $businessId
        ) {
            $cart = [];
        }

        session()->put('cart_business_id', $businessId);

        if (empty($cart)) {
            session()->put('cart', []);
        }

        return $cart;
    }

    /**
     * Menyimpan cart sekaligus mengikatnya ke business
     * user yang sedang login.
     */
    private function putBusinessCart(
        int $businessId,
        array $cart
    ): void {
        session()->put('cart_business_id', $businessId);
        session()->put('cart', $cart);
    }

    private function formatCart(array $cart): array
    {
        return collect($cart)
            ->map(function ($item) {
                return [
                    'product_id' => (int) $item['product_id'],
                    'name' => $item['name'],
                    'price' => (float) $item['price'],
                    'quantity' => (int) $item['quantity'],
                    'unit' => $item['unit'],
                    'image' => $item['image'] ?? null,
                    'subtotal' => (float) $item['price']
                        * (int) $item['quantity'],
                ];
            })
            ->values()
            ->all();
    }

    private function cartSummary(array $cart): array
    {
        $subtotal = 0;
        $totalItems = 0;

        foreach ($cart as $item) {
            $quantity = (int) $item['quantity'];
            $price = (float) $item['price'];

            $subtotal += $price * $quantity;
            $totalItems += $quantity;
        }

        return [
            'subtotal' => $subtotal,
            'total_items' => $totalItems,
        ];
    }

    private function cartErrorResponse(
        Request $request,
        string $message
    ) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return redirect()
            ->route('transactions.index')
            ->withErrors([
                'cart' => $message,
            ]);
    }

    private function transactionErrorResponse(
        Request $request,
        string $message
    ) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return redirect()
            ->route('transactions.index')
            ->withErrors([
                'cart' => $message,
            ]);
    }

    private function generateInvoiceNumber(int $businessId): string
    {
        do {
            $invoiceNumber =
                'INV-' .
                now()->format('YmdHis') .
                '-' .
                strtoupper(substr(uniqid(), -5));

            $exists = Transaction::where('business_id', $businessId)
                ->where('invoice_number', $invoiceNumber)
                ->exists();
        } while ($exists);

        return $invoiceNumber;
    }
}