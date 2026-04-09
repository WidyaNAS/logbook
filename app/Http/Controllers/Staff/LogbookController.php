<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogbookRequest;
use App\Models\ActivityLog;
use App\Models\Logbook;
use App\Models\LogbookDetail;
use Illuminate\Support\Facades\DB;

class LogbookController extends Controller
{
    public function index()
    {
        $logbooks = Logbook::byStaff(auth()->id())
            ->with('details')
            ->latest('tanggal')
            ->paginate(15);

        return view('staff.logbooks.index', compact('logbooks'));
    }

    public function create()
    {
        $today = now()->toDateString();

        // Cek apakah hari ini sudah ada logbook
        $existing = Logbook::byStaff(auth()->id())
            ->where('tanggal', $today)
            ->first();

        return view('staff.logbooks.create', compact('today', 'existing'));
    }

    public function store(StoreLogbookRequest $request)
    {
        DB::transaction(function () use ($request) {
            // Buat logbook header
            $logbook = Logbook::create([
                'user_id'      => auth()->id(),
                'tanggal'      => $request->tanggal,
                'status'       => 'submitted',
                'submitted_at' => now(),
                'catatan'      => $request->catatan,
            ]);

            // Buat semua detail kegiatan
            foreach ($request->details as $detail) {
                LogbookDetail::create([
                    'logbook_id'  => $logbook->id,
                    'jam_mulai'   => $detail['jam_mulai'],
                    'jam_selesai' => $detail['jam_selesai'],
                    'kegiatan'    => $detail['kegiatan'],
                    'output'      => $detail['output'] ?? null,
                ]);
            }

            ActivityLog::record(
                'CREATE_LOGBOOK',
                "Submit logbook tanggal {$request->tanggal} ({$logbook->details()->count()} kegiatan)"
            );
        });

        return redirect()->route('staff.logbooks.index')
            ->with('success', 'Logbook berhasil disubmit dan terkunci.');
    }

    public function show(Logbook $logbook)
    {
        $this->authorize('view', $logbook);

        $logbook->load('details', 'verifier');

        return view('staff.logbooks.show', compact('logbook'));
    }

    // Tidak ada edit/update — logbook langsung terkunci setelah submit.
}
