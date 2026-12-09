<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    /**
     * Menampilkan halaman Kelola Pengguna Sistem & Staf WarungKu.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $role = $request->string('role')->toString() ?: 'all';
        if (! in_array($role, ['all', 'kasir', 'admin'], true)) {
            $role = 'all';
        }

        $branches = $this->getBranches();
        $branch = $request->string('branch')->toString() ?: 'all';
        if (! in_array($branch, array_merge(['all'], $branches), true)) {
            $branch = 'all';
        }

        $query = User::query()->orderBy('id');

        if ($role === 'admin') {
            $query->where('role', 'admin');
        } elseif ($role === 'kasir') {
            $query->where('role', '!=', 'admin');
        }

        if ($branch !== 'all') {
            $query->where('branch', $branch);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $like = '%'.$search.'%';
                $subQuery->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('whatsapp', 'like', $like)
                    ->orWhere('staff_code', 'like', $like);
            });
        }

        $paginator = $query->paginate(10)->withQueryString();
        $users = $paginator->getCollection()
            ->map(fn (User $user): array => $this->transformUser($user))
            ->values()
            ->all();

        $metrics = $this->computeMetrics();
        $authUser = $request->user();

        return view('admin.users', [
            'currentUser' => [
                'id' => $authUser?->id,
                'name' => $authUser?->name ?? 'Budi Santoso',
                'role' => $authUser?->isAdmin() ? 'Admin Toko' : 'Kasir POS',
                'branch' => $authUser?->branch ?: $branches[0],
                'initials' => $authUser?->initials() ?? 'BS',
                'photo_url' => $authUser?->photoUrl(),
                'avatar_bg' => '#dc2626',
            ],
            'branches' => $branches,
            'users' => $users,
            'paginator' => $paginator,
            'totalRegistered' => $metrics['total_registered'],
            'filters' => [
                'search' => $search,
                'role' => $role,
                'branch' => $branch,
            ],
            'metrics' => [
                'active_staff' => $metrics['active_staff'],
                'cashier_accounts' => $metrics['cashier_accounts'],
                'branch_admins' => $metrics['branch_admins'],
                'active_terminals' => 3,
            ],
            'notifications' => [
                [
                    'title' => 'Login Terminal Kasir #02',
                    'detail' => 'Siti Rahmawati masuk ke POS Pasar Baru',
                    'time' => '5 menit lalu',
                    'type' => 'info',
                ],
                [
                    'title' => 'Verifikasi 2FA Diaktifkan',
                    'detail' => 'Hendra Wijaya memperbarui PIN otorisasi cabang',
                    'time' => '1 jam lalu',
                    'type' => 'security',
                ],
                [
                    'title' => 'Sinkronisasi Shift Selesai',
                    'detail' => 'Semua transaksi Cabang Pasar Kliwon tersinkron',
                    'time' => '3 jam lalu',
                    'type' => 'success',
                ],
            ],
        ]);
    }

    /**
     * Menyimpan akun staf baru ke database beserta foto profil jika ada.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $branches = $this->getBranches();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'staff_code' => ['required', 'string', 'max:30', 'unique:users,staff_code'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'role' => ['required', Rule::in(['kasir', 'admin', 'user'])],
            'branch' => ['required', 'string', Rule::in($branches)],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif', 'aktif', 'nonaktif'])],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->validationMessages());

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('staff-photos', 'public');
        }

        $themes = ['red', 'amber', 'blue', 'rose', 'emerald', 'indigo'];
        $avatarTheme = $themes[User::count() % count($themes)];

        $normalizedStatus = strtolower(trim($validated['status'])) === 'aktif' ? 'aktif' : 'nonaktif';

        $user = User::create([
            'staff_code' => $validated['staff_code'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] === 'admin' ? 'admin' : 'user',
            'branch' => $validated['branch'],
            'status' => $normalizedStatus,
            'photo' => $photoPath,
            'joined_at' => now()->locale('id')->translatedFormat('M Y'),
            'avatar_theme' => $avatarTheme,
        ]);
        $user->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Staf baru {$user->name} berhasil ditambahkan.",
                'user' => $this->transformUser($user),
                'metrics' => $this->computeMetrics(),
            ], 201);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Staf baru {$user->name} berhasil ditambahkan.");
    }

    /**
     * Memperbarui data staf dan foto profil di database.
     */
    public function update(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $branches = $this->getBranches();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'staff_code' => ['required', 'string', 'max:30', Rule::unique('users', 'staff_code')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'whatsapp' => ['required', 'string', 'max:30'],
            'role' => ['required', Rule::in(['kasir', 'admin', 'user'])],
            'branch' => ['required', 'string', Rule::in($branches)],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif', 'aktif', 'nonaktif'])],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ], $this->validationMessages());

        $photoPath = $user->photo;

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $photoPath = $request->file('photo')->store('staff-photos', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $photoPath = null;
        }

        $normalizedStatus = strtolower(trim($validated['status'])) === 'aktif' ? 'aktif' : 'nonaktif';

        $updateData = [
            'staff_code' => $validated['staff_code'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'role' => $validated['role'] === 'admin' ? 'admin' : 'user',
            'branch' => $validated['branch'],
            'status' => $normalizedStatus,
            'photo' => $photoPath,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);
        $user->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Profil {$user->name} berhasil diperbarui.",
                'user' => $this->transformUser($user),
                'metrics' => $this->computeMetrics(),
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Profil {$user->name} berhasil diperbarui.");
    }

    /**
     * Menyetel ulang kata sandi staf di database.
     */
    public function resetPassword(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ], $this->validationMessages());

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Kata sandi sementara untuk {$user->name} telah disetel ulang.",
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Kata sandi sementara untuk {$user->name} telah disetel ulang.");
    }

    /**
     * Menghapus akun staf dari database beserta file foto terkait.
     */
    public function destroy(Request $request, User $user): JsonResponse|RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            $errorMsg = 'Akun yang sedang digunakan untuk login tidak dapat dihapus.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $errorMsg], 422);
            }

            return back()->with('error', $errorMsg);
        }

        $deletedName = $user->name;

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Akses pengguna {$deletedName} telah dihapus.",
                'metrics' => $this->computeMetrics(),
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akses pengguna {$deletedName} telah dihapus.");
    }

    /**
     * Mengunduh ringkasan log akses staf dalam format CSV dari database.
     */
    public function downloadAccessLog(): StreamedResponse
    {
        $filename = 'log-akses-staf-warungku-'.now()->format('Y-m-d').'.csv';
        $staff = User::query()->orderBy('id')->get();

        return response()->streamDownload(static function () use ($staff): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'ID Staf',
                'Nama Lengkap',
                'Email Login',
                'Nomor WhatsApp',
                'Role Hak Akses',
                'Cabang Penugasan',
                'Status Akun',
                'Aktivitas Terakhir',
            ]);

            foreach ($staff as $index => $user) {
                fputcsv($handle, [
                    $user->displayStaffCode(),
                    $user->name,
                    $user->email,
                    $user->whatsapp ?: '-',
                    $user->roleLabel(),
                    $user->branch ?: 'Cabang Utama - Pasar Baru',
                    $user->statusLabel(),
                    ($user->updated_at ?? now()->subMinutes(($index + 1) * 14))->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Daftar cabang toko WarungKu.
     *
     * @return list<string>
     */
    private function getBranches(): array
    {
        return [
            'Cabang Utama - Pasar Baru',
            'Cabang Pasar Kliwon',
        ];
    }

    /**
     * Memformat model User menjadi payload tampilan & JSON yang seragam.
     *
     * @return array<string, mixed>
     */
    private function transformUser(User $user): array
    {
        return [
            'id' => $user->id,
            'staff_code' => $user->displayStaffCode(),
            'name' => $user->name,
            'joined_at' => $user->joinedLabel(),
            'email' => $user->email,
            'whatsapp' => $user->whatsapp ?: '-',
            'role_key' => $user->roleKey(),
            'role_label' => $user->roleLabel(),
            'branch' => $user->branch ?: $this->getBranches()[0],
            'status' => $user->statusLabel(),
            'initials' => $user->initials(),
            'avatar_theme' => $user->avatar_theme ?: 'red',
            'photo_url' => $user->photoUrl(),
        ];
    }

    /**
     * Menghitung ringkasan metrik staf langsung dari database.
     *
     * @return array<string, int>
     */
    private function computeMetrics(): array
    {
        $activeStaff = User::query()
            ->where(function ($query): void {
                $query->whereRaw('LOWER(status) = ?', ['aktif'])
                    ->orWhereNull('status')
                    ->orWhere('status', '');
            })
            ->count();

        return [
            'total_registered' => User::count(),
            'active_staff' => $activeStaff,
            'cashier_accounts' => User::where('role', '!=', 'admin')->count(),
            'branch_admins' => User::where('role', 'admin')->count(),
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'staff_code.required' => 'ID Staf wajib diisi.',
            'staff_code.unique' => 'ID Staf sudah digunakan oleh pengguna lain.',
            'email.required' => 'Email login wajib diisi.',
            'email.email' => 'Format email login tidak valid.',
            'email.unique' => 'Email login sudah terdaftar di sistem.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'role.required' => 'Role hak akses wajib dipilih.',
            'role.in' => 'Role hak akses tidak valid.',
            'branch.required' => 'Cabang penugasan wajib dipilih.',
            'branch.in' => 'Cabang penugasan tidak valid.',
            'status.required' => 'Status akun wajib dipilih.',
            'status.in' => 'Status akun harus Aktif atau Nonaktif.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
