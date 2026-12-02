<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $activeShift = Shift::where('user_id', $user->id)
            ->where('status', 'buka')
            ->latest('waktu_buka')
            ->first();

        $shiftsQuery = Shift::with('user')->orderByDesc('waktu_buka');
        if ($user->role === 'kasir') {
            $shiftsQuery->where('user_id', $user->id);
        }
        $shifts = $shiftsQuery->paginate(10);

        return view('shifts.index', compact('activeShift', 'shifts'));
    }

    public function open(Request $request)
    {
        $user = auth()->user();

        $alreadyOpen = Shift::where('user_id', $user->id)
            ->where('status', 'buka')
            ->exists();

        if ($alreadyOpen) {
            return redirect()->route('shifts.index')
                ->with('error', 'Anda masih memiliki shift yang sedang berjalan.');
        }

        $validated = $request->validate([
            'modal_awal' => 'required|integer|min:0',
            'catatan'    => 'nullable|string|max:255',
        ], [
            'modal_awal.required' => 'Modal awal kas wajib diisi.',
            'modal_awal.min'      => 'Modal awal minimal Rp 0.',
        ]);

        $shift = Shift::create([
            'user_id'                  => $user->id,
            'waktu_buka'               => now(),
            'modal_awal'               => $validated['modal_awal'],
            'total_penjualan_tunai'    => 0,
            'total_penjualan_nontunai' => 0,
            'kas_seharusnya'           => $validated['modal_awal'],
            'status'                   => 'buka',
            'catatan'                  => $validated['catatan'] ?? null,
        ]);

        ActivityLog::record(
            'BUKA_SHIFT',
            'Shift',
            "Membuka shift kasir dengan modal awal Rp " . number_format($shift->modal_awal, 0, ',', '.'),
            null,
            ['shift_id' => $shift->id, 'modal_awal' => $shift->modal_awal]
        );

        return redirect()->route('shifts.index')
            ->with('success', 'Shift kasir berhasil dibuka.');
    }

    public function close(Request $request, string $id)
    {
        $user = auth()->user();
        $shift = Shift::findOrFail($id);

        if ($shift->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak berhak menutup shift kasir lain.');
        }

        if ($shift->status === 'tutup') {
            return redirect()->route('shifts.index')
                ->with('error', 'Shift ini sudah ditutup sebelumnya.');
        }

        $validated = $request->validate([
            'kas_aktual' => 'required|integer|min:0',
            'catatan'    => 'nullable|string|max:300',
        ], [
            'kas_aktual.required' => 'Nominal uang tunai aktual wajib diisi.',
        ]);

        $kasSeharusnya = $shift->modal_awal + $shift->total_penjualan_tunai;
        $selisih = $validated['kas_aktual'] - $kasSeharusnya;

        $shift->update([
            'waktu_tutup'    => now(),
            'kas_seharusnya' => $kasSeharusnya,
            'kas_aktual'     => $validated['kas_aktual'],
            'selisih'        => $selisih,
            'status'         => 'tutup',
            'catatan'        => $validated['catatan'] ?? $shift->catatan,
        ]);

        ActivityLog::record(
            'TUTUP_SHIFT',
            'Shift',
            "Menutup shift #{$shift->id} (Kas seharusnya: Rp " . number_format($kasSeharusnya, 0, ',', '.') . ", Aktual: Rp " . number_format($validated['kas_aktual'], 0, ',', '.') . ")",
            ['status' => 'buka'],
            ['status' => 'tutup', 'selisih' => $selisih]
        );

        return redirect()->route('shifts.index')
            ->with('success', 'Shift berhasil ditutup dan laporan rekonsiliasi tersimpan.');
    }
}
