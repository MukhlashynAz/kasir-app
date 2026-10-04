<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CashierController extends Controller
{
    public function index()
    {
        $businessId = auth()->user()->business_id;

        $cashiers = User::where('business_id', $businessId)
            ->where('role', 'cashier')
            ->latest()
            ->get();

        return view('cashiers.index', [
            'cashiers' => $cashiers,
        ]);
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        return view('cashiers.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        $businessId = auth()->user()->business_id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ]);

        User::create([
            'business_id' => $businessId,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'cashier',
        ]);

        return redirect()
            ->route('cashiers.index')
            ->with(
                'success',
                'Kasir berhasil dibuat.'
            );
    }

    public function edit(int $cashierId)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        $businessId = auth()->user()->business_id;

        $cashier = User::where('business_id', $businessId)
            ->where('role', 'cashier')
            ->findOrFail($cashierId);

        return view('cashiers.edit', [
            'cashier' => $cashier,
        ]);
    }

    public function update(Request $request, int $cashierId)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        $businessId = auth()->user()->business_id;

        $cashier = User::where('business_id', $businessId)
            ->where('role', 'cashier')
            ->findOrFail($cashierId);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $cashier->id,
            ],
            'password' => [
                'nullable',
                'confirmed',
                Password::defaults(),
            ],
        ]);

        $cashier->name = $validated['name'];
        $cashier->email = $validated['email'];

        if (!empty($validated['password'])) {
            $cashier->password = Hash::make($validated['password']);
        }

        $cashier->save();

        return redirect()
            ->route('cashiers.index')
            ->with(
                'success',
                'Data kasir berhasil diperbarui.'
            );
    }

    public function destroy(int $cashierId)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        $businessId = auth()->user()->business_id;

        $cashier = User::where('business_id', $businessId)
            ->where('role', 'cashier')
            ->findOrFail($cashierId);

        $cashier->delete();

        return redirect()
            ->route('cashiers.index')
            ->with(
                'success',
                'Kasir berhasil dihapus.'
            );
    }
}