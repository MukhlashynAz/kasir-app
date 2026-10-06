<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TenantInvitationMail;
use App\Models\Business;
use App\Models\User;
use App\Services\PasswordSetupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Business::with('users')
            ->latest()
            ->get();

        return view('admin.tenants.index', compact('tenants'));
    }

    public function categories(Business $business)
    {
        $categories = $business->categories()
            ->latest()
            ->get();

        return view('admin.tenants.categories', [
            'business' => $business,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        return view('admin.tenants.create');
    }

    public function store(
        Request $request,
        PasswordSetupService $passwordSetupService
    ) {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
        ]);

        [$business, $owner, $token] = DB::transaction(function () use (
            $validated,
            $passwordSetupService
        ) {
            $business = Business::create([
                'name' => $validated['business_name'],
                'business_type' => $validated['business_type'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'status' => 'pending',
            ]);

            $owner = User::create([
                'business_id' => $business->id,
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
                'password' => null,
                'role' => 'owner',
            ]);

            $token = $passwordSetupService->createToken($owner);

            return [$business, $owner, $token];
        });

        Mail::to($owner->email)
            ->send(new TenantInvitationMail($owner, $token));

        return redirect()
            ->route('admin.tenants.index')
            ->with(
                'success',
                'Tenant berhasil dibuat dan invitation telah dikirim ke email owner.'
            );
    }

    public function updateStatus(Request $request, Business $business)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,active,suspended',
            ],
        ]);

        $business->update([
            'status' => $validated['status'],
        ]);

        $statusLabel = match ($validated['status']) {
            'pending' => 'Pending',
            'active' => 'Aktif',
            'suspended' => 'Suspended',
        };

        return redirect()
            ->route('admin.tenants.index')
            ->with(
                'success',
                'Status tenant berhasil diubah menjadi ' . $statusLabel . '.'
            );
    }

    public function destroy(Business $business)
    {
        DB::transaction(function () use ($business) {
            User::where('business_id', $business->id)->delete();
            $business->delete();
        });

        return redirect()
            ->route('admin.tenants.index')
            ->with(
                'success',
                'Tenant berhasil dihapus.'
            );
    }
}