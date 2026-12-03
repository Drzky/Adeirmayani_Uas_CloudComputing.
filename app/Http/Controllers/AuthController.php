<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // HALAMAN LOGIN
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    // HALAMAN REGISTER
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    // PROSES REGISTER PETUGAS
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16', 'unique:users,nik'],
            'phone' => ['required', 'string', 'max:20'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'address' => ['required', 'string', 'max:1000'],

            'education' => [
                'required',
                Rule::in([
                    'SMP',
                    'SMA/SMK',
                    'D1',
                    'D2',
                    'D3',
                    'D4/S1',
                    'S2',
                    'S3',
                ]),
            ],
            'school_name' => ['required', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:150'],
            'graduation_year' => [
                'required',
                'integer',
                'min:1950',
                'max:' . date('Y'),
            ],

            'position' => [
                'required',
                Rule::in([
                    'Petugas Pengangkutan Sampah',
                    'Petugas Pemilahan Sampah',
                    'Petugas Pengolahan dan Daur Ulang',
                    'Petugas Pencatatan dan Pendataan Sampah',
                    'Petugas Operasional Lapangan',
                ]),
            ],
            'experience' => ['nullable', 'string', 'max:2000'],
            'skills' => ['required', 'string', 'max:1000'],
            'motivation' => ['required', 'string', 'max:2000'],
            'available_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'birth_place.required' => 'Tempat lahir wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'education.required' => 'Pendidikan terakhir wajib dipilih.',
            'school_name.required' => 'Nama sekolah atau perguruan tinggi wajib diisi.',
            'major.required' => 'Jurusan wajib diisi.',
            'graduation_year.required' => 'Tahun lulus wajib diisi.',
            'position.required' => 'Posisi yang dilamar wajib dipilih.',
            'skills.required' => 'Keahlian wajib diisi.',
            'motivation.required' => 'Alasan bergabung wajib diisi.',
            'available_date.required' => 'Tanggal ketersediaan bekerja wajib diisi.',
            'available_date.after_or_equal' => 'Tanggal mulai bekerja tidak boleh sebelum hari ini.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // SIMPAN DATA CALON PETUGAS
        $user = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'] ?? null,
            'phone' => $validated['phone'],
            'birth_place' => $validated['birth_place'],
            'birth_date' => $validated['birth_date'],
            'gender' => $validated['gender'],
            'address' => $validated['address'],

            'education' => $validated['education'],
            'school_name' => $validated['school_name'],
            'major' => $validated['major'],
            'graduation_year' => $validated['graduation_year'],

            'position' => $validated['position'],
            'experience' => $validated['experience'] ?? null,
            'skills' => $validated['skills'],
            'motivation' => $validated['motivation'],
            'available_date' => $validated['available_date'],

            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),

            // ROLE DAN STATUS PENDAFTARAN
            'role' => 'petugas',
            'application_status' => 'pending',
        ]);

        // LOGIN OTOMATIS AGAR BISA MELIHAT PROGRES
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('registration.status')
            ->with('success', 'Pendaftaran berhasil. Silakan pantau progres verifikasi kamu.');
    }

    // HALAMAN PROGRES PENDAFTARAN
    public function registrationStatus()
    {
        $user = Auth::user();

        // HALAMAN INI KHUSUS CALON PETUGAS
        if ($user->role !== 'petugas') {
            return $this->redirectByRole($user);
        }

        return view('auth.registration-status', compact('user'));
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::lower($request->input('email'))
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors([
                    'email' => 'Terlalu banyak percobaan login. Coba lagi dalam satu menit.',
                ])
                ->onlyInput('email');
        }

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        // REDIRECT BERDASARKAN ROLE DAN STATUS
        return $this->redirectByRole(Auth::user());
    }

    // PROSES LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }

    // REDIRECT SESUAI ROLE DAN STATUS
    private function redirectByRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'petugas') {
            if (in_array($user->application_status, [
                'pending',
                'rejected',
            ])) {
                return redirect()->route('registration.status');
            }

            if ($user->application_status === 'approved') {
                return redirect()->route('petugas.dashboard');
            }
        }

        Auth::logout();

        abort(403, 'Role atau status pengguna tidak dikenali.');
    }
}