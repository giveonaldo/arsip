<?php

namespace App\Http\Controllers;

use App\Models\AkreStandar;
use App\Models\AkreSubStandar;
use App\Models\ArsipDepartment;
use App\Models\Fakultas;
use App\Models\Kategori;
use App\Models\NamaStaff;
use App\Models\SubKategori;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MasterController extends Controller
{
    /**
     * Master Arsip
     */
    public function index(Request $request)
    {
        return view('master-table');
    }

    /**
     * Program Studi
     */
    public function editProgramStudi($id)
    {
        $programStudi = ArsipDepartment::findOrFail($id);
        $fakultas = Fakultas::get();
        return view('programStudi.edit', compact('programStudi', 'fakultas'));
    }

    public function updateProgramStudi(Request $request, $id)
    {
        $programStudi = ArsipDepartment::findOrFail($id);

        $validate = $request->validate([
            'dep_code' => ['required', 'string', Rule::unique('arsip_departments', 'dep_code')->ignore($id), 'max:5'],
            'dep_name' => ['required', 'string', Rule::unique('arsip_departments', 'dep_name')->ignore($id), 'max:50'],
            'fakultas_id' => ['required', 'exists:fakultas,id']
        ], [
            'dep_code.required' => 'Kode Program Studi wajib diisi!',
            'dep_code.unique' => 'Kode Program Studi sudah digunakan!',
            'dep_name.required' => 'Nama Program Studi Wajib diisi!',
            'dep_name.unique' => 'Nama Program Studi sudah digunakan!',
            'fakultas_id.required' => 'Wajib memilih fakultas!',
            'fakultas_id.exists' => 'Fakultas tidak ditemukan!',
            'dep_code.max' => 'Kode departemen maksimal 5 karakter!',
            'dep_name.max' => 'Nama departemen terlalu panjang!'
        ]);

        $programStudi->update($validate);

        return redirect()->back()->with('success', 'Program Studi berhasil diperbarui!');
    }

    public function storeProgramStudi(Request $request)
    {
        $validate = $request->validate([
            'dep_code' => ['required', 'string', 'unique:arsip_departments,dep_code,id', 'max:5'],
            'dep_name' => ['required', 'string', 'unique:arsip_departments,dep_name,id', 'max:50'],
            'fakultas_id' => ['required', 'exists:fakultas,id']
        ], [
            'dep_code.required' => 'Kode departemen wajib diisi!',
            'dep_code.unique' => 'Kode departemen sudah digunakan!',
            'dep_name.required' => 'Nama departemen wajib diisi!',
            'dep_name.unique' => 'Nama departemen sudah digunakan!',
            'fakultas_id.required' => 'Fakultas wajib dipilih!',
            'fakultas_id.exists' => 'Fakultas tidak valid!',
            'dep_code.max' => 'Kode departemen maksimal 5 karakter!',
            'dep_name.max' => 'Nama departemen terlalu panjang!'
        ]);

        ArsipDepartment::create($validate);
        return redirect()->back()->with('success', 'Program Studi berhasil ditambah');
    }

    /**
     * Staff
     */
    public function createStaff()
    {
        return view('staff.create');
    }

    public function editStaff($id)
    {
        $staff = NamaStaff::findOrFail($id);
        return view('staff.edit', compact('staff'));
    }

    public function updateStaff(Request $request, $id)
    {
        $staff = NamaStaff::findOrFail($id);

        $validate = $request->validate([
            'name' => ['required', 'string', Rule::unique('nama_staffs', 'name')->ignore($id)]
        ], [
            'name.required' => 'Nama staff wajib diisi!',
            'name.unique' => 'Nama staff sudah ada!'
        ]);
        $staff->update($validate);
        return redirect()->back()->with('success', 'Staff berhasil diperbarui!');
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', Rule::unique('nama_staffs', 'name'), 'max:50']
        ], [
            'name.required' => 'Nama staff wajib diisi!',
            'name.unique' => 'Nama staff sudah ada!',
            'name.max' => 'Nama staff terlalu panjang!'
        ]);

        NamaStaff::create($request->only('name'));
        $name = $request['name'];
        return redirect()->back()->with('success', 'Staff ' . $name . ' berhasil ditambahkan');
    }

    /**
     * Admin
     */
    public function editAdmin(Request $request, $id)
    {
        $adminUser = User::findOrFail($id);

        return view('admin.update-user', compact('adminUser'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $adminUser = User::findOrFail($id);

        $validate = $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($id), 'max:50'],
            'password' => ['nullable', 'string', 'min:8']
        ], [
            'name.required' => 'Nama wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah digunakan!',
            'password.min' => 'Password minimal 8 karakter!',
            'email.max' => 'Email terlalu panjang!'
        ]);

        if ($request->filled('password')) {
            $validate['password'] = bcrypt($request->password);
        } else {
            unset($validate['password']);
        }

        $adminUser->update($validate);

        return redirect()->back()->with('success', 'Admin berhasil diperbarui!');
    }

    /**
     * Jenis Dokumen
     */
    public function createJenisDoc()
    {
        $kategori = Kategori::with('subKategoris')->whereNotIn('slug', ['borang-akreditasi', 'pendukung-akreditasi'])
            ->get();
        return view('arsip.create-jenis-doc', compact('kategori'));
    }

    public function storeJenisDoc(Request $request)
    {
        $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'name' => ['required', 'string', 'max:50', Rule::unique('sub_kategoris', 'name')],
        ], [
            'kategori_id.required' => 'Kategori wajib diisi.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'name.required' => 'Nama jenis dokumen wajib diisi.',
            'name.unique' => 'Nama jenis dokumen Sudah digunakan.',
            'name.max' => 'Nama jenis dokumen terlalu panjang.',
        ]);

        SubKategori::create([
            'kategori_id' => $request->kategori_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->back()->with('success', 'Jenis dokumen berhasil ditambahkan.');
    }

    public function editJenisDoc($id)
    {
        $jenisDoc = SubKategori::findOrFail($id);
        $kategori = Kategori::with('subKategoris')->get();

        return view('arsip.edit-jenis-doc', compact('jenisDoc', 'kategori'));
    }

    public function updateJenisDoc(Request $request, $id)
    {
        $jenisDoc = SubKategori::findOrFail($id);

        $validate = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'name' => ['required', 'string', Rule::unique('sub_kategoris', 'name')->ignore($id), 'max:50'],
            'slug' => ['required', 'string', Rule::unique('sub_kategoris', 'slug')->ignore($id), 'max:55']
        ], [
            'kategori_id.required' => 'Kategori wajib diisi.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'name.required' => 'Nama jenis dokumen wajib diisi.',
            'name.unique' => 'Nama jenis dokumen sudah digunakan.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan.',
            'name.max' => 'Nama jenis dokumen terlalu panjang.',
        ]);

        $jenisDoc->update($validate);

        return redirect()->back()->with('success', 'Jenis dokumen berhasil diperbarui.');
    }

    /**
     * Akreditasi
     */
    public function storeAkreditasi(Request $request)
    {
        $validate = $request->validate([
            'standar' => ['required', 'integer', Rule::unique('akre_standars', 'standar')],
            'deskripsi' => ['required', 'string', 'max:255']
        ], [
            'standar.required' => 'Standar wajib diisi!',
            'standar.integer' => 'Standar harus berupa angka!',
            'standar.unique' => 'Standar sudah ada!',
            'deskripsi.required' => 'Deskripsi wajib diisi!',
            'deskripsi.max' => 'Deskripsi standar terlalu panjang!'
        ]);

        AkreStandar::create($validate);
        return redirect()->back()->with('success', 'Akre Standar berhasil dibuat.');
    }

    public function createAkreditasi()
    {
        return view('master-arsip.create-akreditasi');
    }

    public function editAkreditasi($id)
    {
        $akreStandar = AkreStandar::findOrFail($id);
        return view('master-arsip.edit-akreditasi', compact('akreStandar'));
    }

    public function updateAkreditasi(Request $request, $id)
    {
        $akreStandar = AkreStandar::findOrFail($id);

        $validate = $request->validate([
            'standar' => ['required', 'integer', Rule::unique('akre_standars', 'standar')->ignore($id)],
            'deskripsi' => ['required', 'string', 'max:255']
        ], [
            'standar.required' => 'Standar wajib diisi!',
            'standar.integer' => 'Standar harus berupa angka!',
            'standar.unique' => 'Standar sudah ada!',
            'deskripsi.required' => 'Deskripsi wajib diisi!',
            'deskripsi.max' => 'Deskripsi standar terlalu panjang!'
        ]);

        $akreStandar->update($validate);
        return redirect()->back()->with('success', 'Akreditasi berhasil diperbarui.');
    }

    /**
     * Sub Akreditasi
     */
    public function createSubAkreditasi()
    {
        $akreStandar = AkreStandar::with('arsips', 'subStandar')->orderBy('standar', 'asc')->get();
        return view('master-arsip.create-sub-akreditasi', compact('akreStandar'));
    }

    public function storeSubAkreditasi(Request $request)
    {
        $validate = $request->validate([
            'akre_standar_id' => ['required', 'exists:akre_standars,id'],
            'sub_standar' => ['required', 'string', Rule::unique('akre_sub_standars', 'sub_standar')],
        ], [
            'akre_standar_id.required' => 'Standar wajib diisi.',
            'akre_standar_id.exists' => 'Kategori tidak ditemukan.',
            'sub_standar.required' => 'Nama Sub akreditasi wajib diisi.',
            'sub_standar.unique' => 'Sub akreditasi sudah digunakan.',
        ]);

        $data = [
            'akre_standar_id' => (int) $validate['akre_standar_id'],
            'sub_standar' => $validate['sub_standar'],
        ];

        AkreSubStandar::create($data);

        return redirect()->back()->with('success', 'Sub Akreditasi berhasil ditambahkan.');
    }

    public function editSubAkreditasi($id)
    {
        $akreSubStandar = AkreSubStandar::findOrFail($id);
        $akreStandar = AkreStandar::with('arsips', 'subStandar')->get();
        return view('master-arsip.edit-sub-akreditasi', compact('akreSubStandar', 'akreStandar'));
    }

    public function updateSubAkreditasi(Request $request, $id)
    {
        $akreSubStandar = AkreSubStandar::findOrFail($id);

        $validate = $request->validate([
            'akre_standar_id' => ['required', 'exists:akre_standars,id'],
            'sub_standar' => ['required', 'string', Rule::unique('akre_sub_standars', 'sub_standar')->ignore($id)],
        ], [
            'akre_standar_id.required' => 'Standar wajib diisi.',
            'akre_standar_id.exists' => 'Kategori tidak ditemukan.',
            'sub_standar.required' => 'Nama Sub akreditasi wajib diisi.',
            'sub_standar.unique' => 'Sub akreditasi sudah digunakan.',
        ]);

        $akreSubStandar->update($validate);
        return redirect()->back()->with('success', 'Sub Akreditasi berhasil di ubah!!');
    }
}
