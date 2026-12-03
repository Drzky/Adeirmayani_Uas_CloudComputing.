<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminApplicantController extends Controller
{
    /**
     * Menampilkan seluruh pendaftaran Petugas.
     */
    public function index()
    {
        $applicants = User::where('role', 'petugas')
            ->whereIn('application_status', [
                'pending',
                'approved',
                'rejected',
            ])
            ->latest()
            ->paginate(10);

        $pendingCount = User::where('role', 'petugas')
            ->where('application_status', 'pending')
            ->count();

        return view('admin.applicants.index', compact(
            'applicants',
            'pendingCount'
        ));
    }

    /**
     * Menampilkan detail calon Petugas.
     */
    public function show(User $applicant)
    {
        abort_unless($applicant->role === 'petugas', 404);

        return view('admin.applicants.show', compact('applicant'));
    }

    /**
     * Menyetujui pendaftaran Petugas.
     */
    public function approve(User $applicant)
    {
        abort_unless($applicant->role === 'petugas', 404);

        if ($applicant->application_status !== 'pending') {
            return back()->with(
                'error',
                'Pendaftaran ini sudah diproses.'
            );
        }

        $applicant->update([
            'application_status' => 'approved',
        ]);

        return redirect()
            ->route('admin.applicants.index')
            ->with(
                'success',
                'Pendaftaran ' . $applicant->name . ' berhasil disetujui.'
            );
    }

    /**
     * Menolak pendaftaran Petugas.
     */
    public function reject(User $applicant)
    {
        abort_unless($applicant->role === 'petugas', 404);

        if ($applicant->application_status !== 'pending') {
            return back()->with(
                'error',
                'Pendaftaran ini sudah diproses.'
            );
        }

        $applicant->update([
            'application_status' => 'rejected',
        ]);

        return redirect()
            ->route('admin.applicants.index')
            ->with(
                'success',
                'Pendaftaran ' . $applicant->name . ' berhasil ditolak.'
            );
    }

    /**
     * Menghapus akun Petugas menggunakan Soft Delete.
     */
    public function destroy(User $applicant)
    {
        // Pastikan akun yang dihapus adalah Petugas.
        abort_unless($applicant->role === 'petugas', 404);

        $applicantName = $applicant->name;

        // Hapus akun tanpa menghilangkan riwayat secara permanen.
        $applicant->delete();

        return redirect()
            ->route('admin.applicants.index')
            ->with(
                'success',
                'Akun Petugas ' . $applicantName . ' berhasil dihapus.'
            );
    }
}