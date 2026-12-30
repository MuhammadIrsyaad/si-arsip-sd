<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratKeluarRequest;
use App\Http\Requests\UpdateSuratKeluarRequest;
use App\Models\SuratKeluar;
use App\Services\ArsipFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Mengelola arsip surat keluar sekolah beserta dokumen unggahannya.
 */
class SuratKeluarController extends Controller
{
    public function __construct(private readonly ArsipFileService $fileService)
    {
    }

    public function index(Request $request): View
    {
        $query = SuratKeluar::query();

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%{$keyword}%")
                    ->orWhere('perihal', 'like', "%{$keyword}%")
                    ->orWhere('tujuan', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->input('jenis_surat'));
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_surat', '>=', $request->input('tanggal_dari'));
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_surat', '<=', $request->input('tanggal_sampai'));
        }

        $suratKeluar = $query
            ->latest('tanggal_surat')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('surat_keluar.index', [
            'suratKeluar' => $suratKeluar,
            'jenisSuratList' => config('arsip.jenis_surat'),
        ]);
    }

    public function create(): View
    {
        return view('surat_keluar.create', [
            'jenisSuratList' => config('arsip.jenis_surat'),
            'sifatSuratList' => config('arsip.sifat_surat'),
        ]);
    }

    public function store(StoreSuratKeluarRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $storedFile = $this->fileService->store($request->file('file_surat'), 'surat_keluar');

        $data['user_id'] = $request->user()?->id;
        $data['file_surat'] = $storedFile['path'];
        $data['original_filename'] = $storedFile['original_name'];

        SuratKeluar::create($data);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil ditambahkan.');
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        return view('surat_keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar): View
    {
        return view('surat_keluar.edit', [
            'suratKeluar' => $suratKeluar,
            'jenisSuratList' => config('arsip.jenis_surat'),
            'sifatSuratList' => config('arsip.sifat_surat'),
        ]);
    }

    public function update(UpdateSuratKeluarRequest $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('file_surat')) {
            $storedFile = $this->fileService->replace(
                $request->file('file_surat'),
                'surat_keluar',
                $suratKeluar->file_surat
            );
            $data['file_surat'] = $storedFile['path'];
            $data['original_filename'] = $storedFile['original_name'];
        } else {
            unset($data['file_surat']);
        }

        $suratKeluar->update($data);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil diperbarui.');
    }

    public function destroy(SuratKeluar $suratKeluar): RedirectResponse
    {
        $filePath = $suratKeluar->file_surat;
        $suratKeluar->delete();
        $this->fileService->delete($filePath);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil dihapus.');
    }

    public function preview(SuratKeluar $suratKeluar): StreamedResponse|RedirectResponse
    {
        return $this->fileService->preview($suratKeluar);
    }

    public function download(SuratKeluar $suratKeluar): StreamedResponse
    {
        return $this->fileService->download($suratKeluar);
    }
}
