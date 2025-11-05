<?php

namespace App\Http\Controllers;

use App\Models\AkreStandar;
use App\Models\AkreSubStandar;
use App\Models\Arsip;
use App\Models\ArsipDepartment;
use App\Models\Kategori;
use App\Models\NamaStaff;
use App\Models\PeriodeWisuda;
use App\Models\Semester;
use App\Models\SifatArsip;
use App\Models\TahunAjaran;
use App\Models\TahunTerbit;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class ArsipController extends Controller
{
    public function indexUnggah()
    {
        $items = Kategori::with('arsips')->get();
        return view('arsip.unggah-arsip', compact('items'));
    }

    public function createUnggah($slug)
    {
        $kategori       = Kategori::with('arsips', 'subKategoris')->where('slug', $slug)->firstOrFail();
        $sifatArsip     = SifatArsip::all();
        $tahunAjaran    = TahunAjaran::latest()->get();
        $semester       = Semester::all();
        $department     = ArsipDepartment::all();
        $periodeWisuda  = PeriodeWisuda::all();
        $tahunTerbit    = TahunTerbit::all();
        $namaStaff      = NamaStaff::all();
        $akreStandar    = AkreStandar::orderBy('standar', 'asc')->get();
        $akreSubStandar = AkreSubStandar::with('standar')->get();

        $lastId         = Arsip::max('id') ?? 0;
        $autoNoDokumen  = 'DOC-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        return view('arsip.form-unggah', compact(
            'slug',
            'kategori',
            'sifatArsip',
            'tahunAjaran',
            'semester',
            'department',
            'periodeWisuda',
            'tahunTerbit',
            'namaStaff',
            'akreStandar',
            'akreSubStandar',
            'autoNoDokumen'
        ));
    }

    // Store Arsip
    public function storeArsip(Request $request)
    {
        if ($request->hasFile('file')) {
            $fileName = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);
            $request->merge(['nama' => $fileName ?: 'arsip ft']);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'no_brankas' => 'nullable|string|max:5',
            'no_rak' => 'nullable|string|max:5',
            'no_map' => 'nullable|string|max:5',
            'no_dokumen' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'department_id' => 'nullable|exists:arsip_departments,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'sub_kategori_id' => 'nullable|exists:sub_kategoris,id',
            'sifat_arsip_id' => 'nullable|exists:sifat_arsips,id',
            'periode_wisuda_id' => 'nullable|exists:periode_wisudas,id',
            'tahun_terbit_id' => 'nullable|exists:tahun_terbits,id',
            'nama_staff_id' => 'nullable|exists:nama_staffs,id',
            'dapat_diunduh' => 'nullable|boolean',
            'akre_standar_id' => 'nullable|exists:akre_standars,id',
            'akre_sub_standar_id' => 'nullable|exists:akre_sub_standars,id'
        ], [
            'file.required' => 'File arsip wajib diunggah.',
            'file.mimes' => 'Format file tidak valid. Gunakan PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG.',
            'file.max' => 'File tidak dapat diupload maksimal 5mb',
            'file.uploaded' => 'File tidak dapat diupload maksimal 5mb',
        ]);

        try {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $newFileName = Str::uuid() . '.' . $extension;

            $path = $file->storeAs('arsip-files', $newFileName, 'public');
            $validated['file'] = $path;

            if ($request->akre_sub_standar_id) {
                $subAkreId = AkreSubStandar::with('standar')->findOrFail($request->akre_sub_standar_id);
                $validated['akre_standar_id'] = $subAkreId->standar->id;
            }

            $lastId = Arsip::max('id') ?? 0;
            $validated['no_dokumen'] = 'DOC-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

            Arsip::create($validated);

            return redirect()->back()->with('success', 'Arsip berhasil diunggah!');
            
        } catch (QueryException | \PDOException $e) {
            return redirect()->back()->withErrors(['file' => 'Sistem kami terjadi kendala pada database, silahkan hubngi pihak server']);
        } catch (\Error $e) {
            // Tangani kehabisan memori: "Allowed memory size exhausted"
            if (stripos($e->getMessage(), 'Allowed memory size') !== false) {
                return redirect()->back()->withErrors(['file' => 'mohon maaf atas ketidaknyamanannya mohon tunggu beberapa saat lagi.']);
            }
            return redirect()->back()->withErrors(['file' => 'Terjadi kesalahan saat upload file.' . $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => 'Terjadi kesalahan saat upload file.' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);

        if ($arsip->file && Storage::disk('public')->exists($arsip->file)) {
            Storage::disk('public')->delete($arsip->file);
        }

        $arsip->delete();
        return redirect()->route('daftar-arsip')->with('success', 'Arsip berhasil dihapus!');
    }

    // Download Arsip
    public function download($id)
    {
        $arsip = Arsip::findOrFail($id);

        if (!$arsip->file || !Storage::disk('public')->exists($arsip->file)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        // Nama file saat diunduh mengikuti nama arsip + ekstensi aslinya
        $ext = pathinfo($arsip->file, PATHINFO_EXTENSION);
        $downloadName = $arsip->nama . ($ext ? '.' . $ext : '');

        return Storage::disk('public')->download($arsip->file, $downloadName);
    }

    // View Arsip
    public function viewPdf($id)
    {
        $arsip = Arsip::findOrFail($id);

        if (!$arsip->file || !Storage::disk('public')->exists($arsip->file)) {
            abort(404, 'File tidak ditemukan');
        }

        $path = Storage::disk('public')->path($arsip->file);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // Tentukan Content-Type
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ];

        if (!array_key_exists($ext, $mimeTypes)) {
            abort(415, 'Tipe file tidak didukung');
        }

        return response()->file($path, [
            'Content-Type' => $mimeTypes[$ext],
        ]);
    }

    public function showArsip($id)
    {
        $arsip = Arsip::with([
            'kategori',
            'subKategori',
            'tahunAjaran',
            'semester',
            'department',
            'sifatArsip',
            'periodeWisuda',
            'tahunTerbit',
            'namaStaff',
            'akreStandar',
            'subStandar'
        ])->findOrFail($id);

        return view('arsip.show-arsip', compact('arsip'));
    }

    public function editArsip($id)
    {
        $arsip = Arsip::with([
            'kategori',
            'subKategori',
            'tahunAjaran',
            'semester',
            'department',
            'sifatArsip',
            'periodeWisuda',
            'tahunTerbit',
            'namaStaff',
            'akreStandar',
            'subStandar'
        ])->findOrFail($id);

        $departments = ArsipDepartment::get();
        $sifatArsip = SifatArsip::get();
        $tahunAjaran = TahunAjaran::get();
        $semester = Semester::get();
        $periodeWisuda = PeriodeWisuda::get();
        $tahunTerbit = TahunTerbit::get();
        $namaStaff = NamaStaff::get();
        $akreStandar = AkreStandar::with('subStandar')->get();
        $akreSubStandar = AkreSubStandar::with('standar', 'arsips')->join('akre_standars', 'akre_sub_standars.akre_standar_id', '=', 'akre_standars.id')
            ->orderBy('akre_standars.standar', 'asc')
            ->select('akre_sub_standars.*')->get();

        return view('arsip.edit-arsip', compact('arsip', 'departments', 'sifatArsip', 'tahunAjaran', 'semester', 'periodeWisuda', 'tahunTerbit', 'namaStaff', 'akreStandar', 'akreSubStandar'));
    }

    public function updateArsip(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'no_brankas' => 'nullable|string|max:5',
            'no_rak' => 'nullable|string|max:5',
            'no_map' => 'nullable|string|max:5',
            'no_dokumen' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'department_id' => 'nullable|exists:arsip_departments,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'sub_kategori_id' => 'nullable|exists:sub_kategoris,id',
            'sifat_arsip_id' => 'nullable|exists:sifat_arsips,id',
            'periode_wisuda_id' => 'nullable|exists:periode_wisudas,id',
            'tahun_terbit_id' => 'nullable|exists:tahun_terbits,id',
            'nama_staff_id' => 'nullable|exists:nama_staffs,id',
            'dapat_diunduh' => 'nullable|boolean',
            'akre_standar_id' => 'nullable|exists:akre_standars,id',
            'akre_sub_standar_id' => 'nullable|exists:akre_sub_standars,id'
        ]);

        if ($request->akre_sub_standar_id) {
            $subAkreId = AkreSubStandar::with('standar')->findOrFail($request->akre_sub_standar_id);
            $validated['akre_standar_id'] = $subAkreId->standar->id;
        }

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($arsip->file && Storage::disk('public')->exists($arsip->file)) {
                Storage::disk('public')->delete($arsip->file);
            }

            // Simpan file baru
            $uploadedFile = $request->file('file');
            $filename = time() . '_' . $uploadedFile->getClientOriginalName();
            $path = $uploadedFile->storeAs('arsip-files', $filename, 'public');

            $validated['file'] = $path;
        }

        $arsip->update($validated);

        return redirect()->route('daftar-arsip.show', $arsip->id)->with('success', 'Arsip berhasil diperbarui!');
    }

    // Temporary Update Function
    public function uploadTemp(Request $request)
    {
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('arsip-temp', 'public');
            return response()->json(['filepath' => $path]);
        }
        return response()->json(['error' => 'Upload failed.'], 400);
    }
}
