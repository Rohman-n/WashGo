<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PengaturanController extends Controller
{
    public function index()
    {
        // 1. Fetch current logged-in admin profile
        $admin = auth()->user();

        // 2. Fetch general operational hours (default or session-cached)
        $operationalHours = [
            'weekday' => ['status' => true, 'open' => '08:00', 'close' => '20:00'],
            'saturday' => ['status' => true, 'open' => '09:00', 'close' => '18:00'],
            'sunday' => ['status' => false, 'open' => '', 'close' => '']
        ];

        $serviceRadius = session('service_radius', 15);
        $maxOrders = session('max_orders', 8);

        // 3. Fetch payment settings
        $bankAccount = session('bank_account', '8830129302');
        $merchantId = session('merchant_id', 'washgo-merchant-01');
        $gopayStatus = session('gopay_status', true);
        $bankStatus = session('bank_status', true);
        $qrisStatus = session('qris_status', false);

        // 4. Fetch WA Notification Templates
        $waTemplateNew = session('wa_template_new', 'Halo {{nama}}, pesanan Anda #{{id}} telah kami terima...');
        $waTemplateDone = session('wa_template_done', 'Yeay! Mobil/Motor Anda sudah kinclong kembali. Terima kasih...');

        // 5. Fetch other administrators (role = admin)
        $adminsList = User::where('role', 'admin')->get()->map(function($u) {
            return [
                'name' => $u->name,
                'role' => 'Administrator',
                'status' => $u->is_active ? 'Aktif' : 'Nonaktif',
                'initial' => strtoupper(substr($u->name, 0, 1))
            ];
        });

        return view('admin.pengaturan.index', compact(
            'admin', 'operationalHours', 'serviceRadius', 'maxOrders',
            'bankAccount', 'merchantId', 'gopayStatus', 'bankStatus', 'qrisStatus',
            'waTemplateNew', 'waTemplateDone', 'adminsList'
        ));
    }

    public function update(Request $request)
    {
        $admin = auth()->user();
        $actionType = $request->input('action_type', 'general');

        if ($actionType === 'profile') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $admin->id,
                'phone' => 'nullable|string|max:15',
            ]);

            $admin->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            return redirect()->route('admin.pengaturan.index')->with('success', 'Profil Admin berhasil diperbarui!');
        }

        if ($actionType === 'password') {
            $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:6',
            ]);

            if (!Hash::check($request->current_password, $admin->password)) {
                return redirect()->route('admin.pengaturan.index')->with('error', 'Password saat ini salah!');
            }

            $admin->update([
                'password' => Hash::make($request->new_password)
            ]);

            return redirect()->route('admin.pengaturan.index')->with('success', 'Kata sandi keamanan berhasil diganti!');
        }

        if ($actionType === 'notifications') {
            session([
                'wa_template_new' => $request->wa_template_new,
                'wa_template_done' => $request->wa_template_done
            ]);

            return redirect()->route('admin.pengaturan.index')->with('success', 'Template Notifikasi WhatsApp berhasil disimpan!');
        }

        // Default: general settings
        session([
            'service_radius' => $request->service_radius,
            'max_orders' => $request->max_orders,
            'bank_account' => $request->bank_account,
            'merchant_id' => $request->merchant_id,
            'gopay_status' => $request->has('gopay_status'),
            'bank_status' => $request->has('bank_status'),
            'qris_status' => $request->has('qris_status'),
        ]);

        return redirect()->route('admin.pengaturan.index')->with('success', 'Konfigurasi operasional toko berhasil disimpan!');
    }
}
