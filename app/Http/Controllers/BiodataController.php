<?php

namespace App\Http\Controllers;

use App\Http\Requests\BiodataRequest;
use App\Models\Biodata;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $biodatas = Biodata::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama_lengkap', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%");
            }))
            ->latest()
            ->get();

        return view('biodata.index', compact('biodatas', 'q'));
    }

    public function create(): View
    {
        return view('biodata.create', ['biodata' => new Biodata()]);
    }

    public function store(BiodataRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        Biodata::create($data);

        return redirect()->route('biodata.index')->with('success', 'Biodata berhasil ditambahkan.');
    }

    public function show(Biodata $biodata): View
    {
        return view('biodata.show', compact('biodata'));
    }

    public function edit(Biodata $biodata): View
    {
        return view('biodata.edit', compact('biodata'));
    }

    public function update(BiodataRequest $request, Biodata $biodata): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            if ($biodata->foto) {
                Storage::disk('public')->delete($biodata->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($data);

        return redirect()->route('biodata.index')->with('success', 'Biodata berhasil diperbarui.');
    }

    public function destroy(Biodata $biodata): RedirectResponse
    {
        if ($biodata->foto) {
            Storage::disk('public')->delete($biodata->foto);
        }
        $biodata->delete();

        return redirect()->route('biodata.index')->with('success', 'Biodata berhasil dihapus.');
    }
}
