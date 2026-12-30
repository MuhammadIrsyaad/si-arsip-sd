<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratMasukRequest;
use App\Http\Requests\UpdateSuratMasukRequest;
use App\Models\SuratMasuk;
use App\Services\ArsipFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Mengelola arsip surat masuk sekolah beserta dokumen lampirannya.
 */
class SuratMasukController extends Controller
{
    public function __construct(private readonly ArsipFileService $fileService)
    {
    }

    public function index(Request $request): View
    {
        $query = SuratMasuk::query();

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%{$keyword}%")
                    ->orWhere('perihal', 'like', "%{$keyword}%")
                    ->orWhere('pengirim', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->input('jenis_surat'));
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_diterima', '>=', $request->input('tanggal_dari'));
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_diterima', '<=', $request->input('tanggal_sampai'));
        }

        $suratMasuk = $query
            ->latest('tanggal_diterima')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('surat_masuk.index', [
            'suratMasuk' => $suratMasuk,
            'jenisSuratList' => config('arsip.jenis_surat'),
        ]);
    }

    public function create(): View
    {
        return view('surat_masuk.create', [
            'jenisSuratList' => config('arsip.jenis_surat'),
            'sifatSuratList' => config('arsip.sifat_surat'),
            'statusList' => config('arsip.status_surat_masuk'),
        ]);
    }

    public function store(StoreSuratMasukRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $storedFile = $this->fileService->store($request->file('file_surat'), 'surat_masuk');

        $data['user_id'] = $request->user()?->id;
        $data['file_surat'] = $storedFile['path'];
        $data['original_filename'] = $storedFile['original_name'];

        SuratMasuk::create($data);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil ditambahkan.');
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        return view('surat_masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk): View
    {
        return view('surat_masuk.edit', [
            'suratMasuk' => $suratMasuk,
            'jenisSuratList' => config('arsip.jenis_surat'),
            'sifatSuratList' => config('arsip.sifat_surat'),
            'statusList' => config('arsip.status_surat_masuk'),
        ]);
    }

    public function update(UpdateSuratMasukRequest $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('file_surat')) {
            $storedFile = $this->fileService->replace(
                $request->file('file_surat'),
                'surat_masuk',
                $suratMasuk->file_surat
            );
            $data['file_surat'] = $storedFile['path'];
            $data['original_filename'] = $storedFile['original_name'];
        } else {
            unset($data['file_surat']);
        }

        $suratMasuk->update($data);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk): RedirectResponse
    {
        $filePath = $suratMasuk->file_surat;
        $suratMasuk->delete();
        $this->fileService->delete($filePath);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil dihapus.');
    }

    public function preview(SuratMasuk $suratMasuk): StreamedResponse|RedirectResponse
    {
        return $this->fileService->preview($suratMasuk);
    }

    public function download(SuratMasuk $suratMasuk): StreamedResponse
    {
        return $this->fileService->download($suratMasuk);
    }
}
