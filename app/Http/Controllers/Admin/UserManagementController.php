<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bkph;
use App\Models\Rph;
use App\Models\User;
use App\Models\Mandor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        // Catatan: sebelumnya halaman ini menampilkan 1 tabel gabungan untuk
        // semua role (paginate biasa, param page). Sekarang tampilan sudah
        // berubah jadi tab per role (Admin / KPH / Asper / KRPH / Mandor),
        // jadi di sini kita siapkan 4 query terpisah, masing-masing dengan
        // search box & paginasi sendiri-sendiri supaya tidak bentrok satu
        // sama lain saat pindah halaman / pindah tab.

        $qAdmin = trim((string) $request->input('q_admin'));
        $qKph   = trim((string) $request->input('q_kph'));
        $qAsper = trim((string) $request->input('q_asper'));
        $qKrph  = trim((string) $request->input('q_krph'));

        $adminUsers = User::where('role', 'ADMIN')
            ->when($qAdmin !== '', function ($q) use ($qAdmin) {
                $q->where(function ($q2) use ($qAdmin) {
                    $q2->where('nama', 'like', "%{$qAdmin}%")
                       ->orWhere('username', 'like', "%{$qAdmin}%");
                });
            })
            ->orderBy('nama')
            ->paginate(15, ['*'], 'page_admin')
            ->appends($request->except('page_admin'));

        $kphUsers = User::where('role', 'KPH')
            ->when($qKph !== '', function ($q) use ($qKph) {
                $q->where(function ($q2) use ($qKph) {
                    $q2->where('nama', 'like', "%{$qKph}%")
                       ->orWhere('username', 'like', "%{$qKph}%");
                });
            })
            ->orderBy('nama')
            ->paginate(15, ['*'], 'page_kph')
            ->appends($request->except('page_kph'));

        $asperUsers = User::with('bkph')
            ->where('role', 'ASPER')
            ->when($qAsper !== '', function ($q) use ($qAsper) {
                $q->where(function ($q2) use ($qAsper) {
                    $q2->where('nama', 'like', "%{$qAsper}%")
                       ->orWhere('username', 'like', "%{$qAsper}%");
                });
            })
            ->orderBy('nama')
            ->paginate(15, ['*'], 'page_asper')
            ->appends($request->except('page_asper'));

        $krphUsers = User::with('rph.bkph')
            ->where('role', 'KRPH')
            ->when($qKrph !== '', function ($q) use ($qKrph) {
                $q->where(function ($q2) use ($qKrph) {
                    $q2->where('nama', 'like', "%{$qKrph}%")
                       ->orWhere('username', 'like', "%{$qKrph}%");
                });
            })
            ->orderBy('nama')
            ->paginate(15, ['*'], 'page_krph')
            ->appends($request->except('page_krph'));

        return view('admin.users.index', [
            'adminUsers'    => $adminUsers,
            'kphUsers'      => $kphUsers,
            'asperUsers'    => $asperUsers,
            'krphUsers'     => $krphUsers,
            'rphList'       => Rph::orderBy('nama_rph')->get(),
            'bkphList'      => Bkph::orderBy('nama_bkph')->get(),
            'totalAkun'     => User::count(),
            'akunAktif'     => User::where('status_aktif', true)->count(),
            'totalKrph'     => User::where('role', 'KRPH')->count(),
            'totalAsper'    => User::where('role', 'ASPER')->count(),
            'totalKphAdmin' => User::whereIn('role', ['KPH', 'ADMIN'])->count(),
            'mandorList'    => Mandor::with('rph')
                ->when($request->filled('rph_filter'), function ($q) use ($request) {
                    $q->where('id_rph', $request->input('rph_filter'));
                })
                ->orderBy('nama_mandor')
                ->get(),
        ]);
    }

    public function create()
    {
        $rphList  = Rph::orderBy('nama_rph')->get();
        $bkphList = Bkph::orderBy('nama_bkph')->get();
        return view('admin.users.create', compact('rphList', 'bkphList'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $data['password'] = Hash::make($data['password']);
        $data['status_aktif'] = $request->boolean('status_aktif');

        User::create($data);

        return redirect()->route('admin.users.index')->with('status', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $rphList  = Rph::orderBy('nama_rph')->get();
        $bkphList = Bkph::orderBy('nama_bkph')->get();
        return view('admin.users.edit', compact('user', 'rphList', 'bkphList'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validateData($request, $user->id_user);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['status_aktif'] = $request->boolean('status_aktif');

        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id_user === auth()->id()) {
            return back()->withErrors(['username' => 'Tidak bisa menghapus akun sendiri.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $passwordRule = $ignoreId ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'];

        $data = $request->validate([
            'nama'         => ['required', 'string', 'max:100'],
            'username'     => [
                'required', 'string', 'max:50',
                Rule::unique('user', 'username')->ignore($ignoreId, 'id_user'),
            ],
            'password'     => $passwordRule,
            'role'         => ['required', 'in:KPH,KRPH,ADMIN,ASPER'],
            'id_rph'       => ['nullable', 'required_if:role,KRPH', 'exists:rph,id_rph'],
            'id_bkph'      => ['nullable', 'required_if:role,ASPER', 'exists:bkph,id_bkph'],
        ]);

        // KRPH -> terikat RPH; ASPER -> terikat BKPH; KPH & ADMIN -> tidak terikat wilayah
        if ($data['role'] !== 'KRPH') {
            $data['id_rph'] = null;
        }
        if ($data['role'] !== 'ASPER') {
            $data['id_bkph'] = null;
        }

        return $data;
    }
}