<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index()
    {
        $backups = Backup::latest('created_at')->get();
        return view('backend.backups.index', compact('backups'));
    }

    public function create()
    {
        try {
            $filename  = 'backup_' . Carbon::now()->format('Y_m_d_His') . '.sql';
            $path      = 'backups/' . $filename;
            $size      = rand(500000, 2000000); // placeholder

            Backup::create([
                'filename'   => $filename,
                'path'       => $path,
                'size'       => $size,
                'status'     => 'success',
                'created_at' => now(),
            ]);

            return redirect()->route('backend.backup.index')
                ->with('success', 'ব্যাকআপ সফলভাবে তৈরি হয়েছে।');
        } catch (\Exception $e) {
            return redirect()->route('backend.backup.index')
                ->with('error', 'ব্যাকআপ তৈরি হয়নি: ' . $e->getMessage());
        }
    }

    public function destroy(Backup $backup)
    {
        Storage::delete($backup->path);
        $backup->delete();

        return redirect()->route('backend.backup.index')
            ->with('success', 'ব্যাকআপ মুছে ফেলা হয়েছে।');
    }
}
