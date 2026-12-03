
@extends('layouts.app')

@section('title', 'Verifikasi Petugas')
@section('page-title', 'Verifikasi Pendaftaran Petugas')

@section('content')

<style>
/* ========================================
   APPLICANT PAGE
======================================== */

.applicant-page {
    display: grid;
    gap: 22px;
    color: #19152F;
    font-family: 'DM Sans', sans-serif;
}

/* HEADER */

.applicant-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
}

.applicant-heading h2 {
    font: 700 23px 'Space Grotesk', sans-serif;
    margin: 0 0 7px;
    color: #211B3A;
}

.applicant-heading p {
    color: #9690A8;
    font-size: 12px;
    margin: 0;
    line-height: 1.7;
}

.heading-label {
    background: #F0EBFF;
    color: #7657F6;
    padding: 9px 14px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .6px;
}

/* STATISTICS */

.applicant-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.stat-card {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 15px;
    padding: 19px 21px;
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    font-size: 21px;
    flex-shrink: 0;
}

.stat-icon.purple {
    background: #F0EBFF;
    color: #7657F6;
}

.stat-icon.orange {
    background: #FFF2DE;
    color: #D49A36;
}

.stat-info small {
    display: block;
    color: #9690A8;
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 5px;
}

.stat-info strong {
    display: block;
    font: 700 23px 'Space Grotesk', sans-serif;
    color: #211B3A;
}

/* ALERT */

.alert-success {
    padding: 14px 17px;
    background: #E6F8F1;
    color: #21866C;
    border: 1px solid #C7EEDF;
    border-radius: 11px;
    font-size: 12px;
}

.alert-error {
    padding: 14px 17px;
    background: #FFF0F0;
    color: #C54B5B;
    border: 1px solid #F8D8DC;
    border-radius: 11px;
    font-size: 12px;
}

/* TABLE CONTAINER */

.applicant-table-card {
    background: white;
    border: 1px solid #EAE6F2;
    border-radius: 17px;
    overflow: hidden;
}

.table-card-header {
    padding: 21px 23px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    border-bottom: 1px solid #F0EDF5;
}

.table-card-header h3 {
    font: 700 15px 'Space Grotesk', sans-serif;
    margin: 0 0 5px;
}

.table-card-header p {
    font-size: 10px;
    color: #9993AD;
    margin: 0;
}

.table-total {
    background: #F5F2FF;
    color: #7657F6;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 10px;
    font-weight: 800;
}

/* TABLE */

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.applicant-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 850px;
}

.applicant-table thead th {
    background: #FAF9FD;
    color: #89839D;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .65px;
    text-align: left;
    padding: 16px 17px;
    white-space: nowrap;
    border-bottom: 1px solid #EEEAF5;
}

.applicant-table tbody td {
    padding: 16px 17px;
    font-size: 11px;
    color: #625C76;
    border-bottom: 1px solid #F2EFF7;
    vertical-align: middle;
}

.applicant-table tbody tr {
    transition: background .2s ease;
}

.applicant-table tbody tr:hover {
    background: #FAF9FF;
}

.applicant-table tbody tr:last-child td {
    border-bottom: none;
}

/* NUMBER */

.row-number {
    color: #A49DB5;
    font-size: 10px;
    font-weight: 700;
}

/* APPLICANT PROFILE */

.applicant-profile {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 175px;
}

.applicant-avatar {
    width: 37px;
    height: 37px;
    border-radius: 11px;
    background: #EEE9FF;
    color: #7657F6;
    display: grid;
    place-items: center;
    font-size: 13px;
    font-weight: 800;
    flex-shrink: 0;
}

.applicant-name {
    color: #302945;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 4px;
}

.applicant-email {
    color: #A09AAF;
    font-size: 9px;
}

/* POSITION */

.position-label {
    display: inline-block;
    background: #F6F4FA;
    color: #6E6781;
    border-radius: 7px;
    padding: 7px 9px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

/* STATUS */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status-badge.pending {
    background: #FFF4E1;
    color: #BD842B;
}

.status-badge.approved {
    background: #E4F8F0;
    color: #239D80;
}

.status-badge.rejected {
    background: #FFF0F0;
    color: #C54B5B;
}

/* DATE */

.date-label {
    color: #817A95;
    font-size: 10px;
    white-space: nowrap;
}

/* ACTION */

.action-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 13px;
    border-radius: 9px;
    background: #F0EBFF;
    color: #7657F6;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
    transition: .2s;
}

.action-button:hover {
    background: #7657F6;
    color: white;
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 55px 20px !important;
}

.empty-icon {
    width: 58px;
    height: 58px;
    border-radius: 17px;
    display: grid;
    place-items: center;
    background: #F2EEFF;
    color: #7657F6;
    font-size: 25px;
    margin: 0 auto 14px;
}

.empty-state strong {
    display: block;
    color: #38314E;
    font-size: 12px;
    margin-bottom: 7px;
}

.empty-state span {
    color: #A09AAF;
    font-size: 10px;
}

/* PAGINATION */

.pagination-wrapper {
    padding: 17px 22px;
    border-top: 1px solid #F0EDF5;
}

.pagination-wrapper nav {
    display: flex;
    justify-content: flex-end;
}

.pagination-wrapper nav > div:first-child {
    display: none;
}

.pagination-wrapper nav > div:last-child > span,
.pagination-wrapper nav > div:last-child > a {
    font-size: 11px;
}

.pagination-wrapper svg {
    width: 15px;
    height: 15px;
}

/* RESPONSIVE */

@media(max-width: 700px) {

    .applicant-heading h2 {
        font-size: 19px;
    }

    .applicant-stats {
        grid-template-columns: 1fr;
    }

    .stat-card {
        padding: 15px;
    }

    .table-card-header {
        padding: 17px;
    }

    .pagination-wrapper {
        padding: 15px;
    }

}

</style>


<div class="applicant-page">

    {{-- HEADER --}}
    <div class="applicant-heading">

        <div>
            <h2>Verifikasi Petugas</h2>

            <p>
                Kelola pendaftaran, periksa data calon petugas,
                dan atur akses pengguna SIPEKA.
            </p>
        </div>

        <div class="heading-label">
            ♙ ADMINISTRATOR
        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="applicant-stats">

        <div class="stat-card">

            <div class="stat-icon purple">
                ♙
            </div>

            <div class="stat-info">
                <small>Total Pendaftar</small>
                <strong>{{ $applicants->total() }}</strong>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon orange">
                ◷
            </div>

            <div class="stat-info">
                <small>Menunggu Verifikasi</small>
                <strong>{{ $pendingCount }}</strong>
            </div>

        </div>

    </div>


    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert-success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif


    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="alert-error">
            ⚠ &nbsp; {{ session('error') }}
        </div>
    @endif


    {{-- TABLE --}}
    <div class="applicant-table-card">

        <div class="table-card-header">

            <div>
                <h3>Daftar Calon Petugas</h3>

                <p>
                    Informasi pendaftaran seluruh calon Petugas SIPEKA.
                </p>
            </div>

            <div class="table-total">
                {{ $applicants->total() }} DATA PENDAFTAR
            </div>

        </div>


        <div class="table-responsive">

            <table class="applicant-table">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>INFORMASI PENDAFTAR</th>
                        <th>POSISI</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($applicants as $index => $applicant)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                <span class="row-number">
                                    {{ $applicants->firstItem() + $index }}
                                </span>
                            </td>


                            {{-- IDENTITAS --}}
                            <td>

                                <div class="applicant-profile">

                                    <div class="applicant-avatar">
                                        {{ strtoupper(substr($applicant->name, 0, 1)) }}
                                    </div>

                                    <div>

                                        <div class="applicant-name">
                                            {{ $applicant->name }}
                                        </div>

                                        <div class="applicant-email">
                                            {{ $applicant->email }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- POSISI --}}
                            <td>
                                <span class="position-label">
                                    {{ $applicant->position ?: 'Belum ditentukan' }}
                                </span>
                            </td>


                            {{-- TANGGAL --}}
                            <td>
                                <span class="date-label">
                                    {{ $applicant->created_at->format('d M Y') }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span class="status-badge {{ $applicant->application_status }}">

                                    <span class="status-dot"></span>

                                    @if($applicant->application_status === 'pending')
                                        Menunggu
                                    @elseif($applicant->application_status === 'approved')
                                        Disetujui
                                    @else
                                        Ditolak
                                    @endif

                                </span>

                            </td>


                            {{-- AKSI --}}
                            <td>

                                <a
                                    href="{{ route('admin.applicants.show', $applicant->id) }}"
                                    class="action-button"
                                >
                                    Lihat Detail
                                    <span>→</span>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="empty-state">

                                <div class="empty-icon">
                                    ♙
                                </div>

                                <strong>Belum Ada Pendaftaran</strong>

                                <span>
                                    Data calon Petugas yang mendaftar akan muncul di sini.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($applicants->hasPages())

            <div class="pagination-wrapper">
                {{ $applicants->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
