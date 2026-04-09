<?php

namespace App\Http\Controllers\Verifier;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Logbook;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    /**
     * Tampilkan daftar logbook yang perlu diverifikasi
     * (hanya staff yang ditugaskan ke verifier ini).
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'submitted');

        $logbooks = Logbook::forVerifier(auth()->id())
            ->where('status', $status)
            ->with(['user', 'details', 'verifier'])
            ->latest('tanggal')
            ->paginate(20);

        $countSubmitted = Logbook::forVerifier(auth()->id())->submitted()->count();
        $countVerified  = Logbook::forVerifier(auth()->id())->verified()->count();

        return view('verifier.logbooks.index', compact(
            'logbooks', 'status', 'countSubmitted', 'countVerified'
        ));
    }

    public function show(Logbook $logbook)
    {
        $this->authorize('view', $logbook);

        $logbook->load('user', 'details', 'verifier');

        return view('verifier.logbooks.show', compact('logbook'));
    }

    /**
     * Proses verifikasi logbook.
     * Validasi ganda: policy + query langsung untuk race-condition safety.
     */
    public function verify(Logbook $logbook)
    {
        $this->authorize('verify', $logbook);

        // Atomic update — hanya update jika masih 'submitted'
        $updated = Logbook::where('id', $logbook->id)
            ->where('status', 'submitted')
            ->update([
                'status'      => 'verified',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
            ]);

        if (! $updated) {
            return back()->with('error', 'Logbook sudah diverifikasi atau tidak valid.');
        }

        ActivityLog::record(
            'VERIFY_LOGBOOK',
            "Verifikasi logbook #{$logbook->id} milik {$logbook->user->name} tanggal {$logbook->tanggal->format('d/m/Y')}"
        );

        return redirect()->route('verifier.logbooks.index')
            ->with('success', "Logbook {$logbook->user->name} berhasil diverifikasi.");
    }
}
