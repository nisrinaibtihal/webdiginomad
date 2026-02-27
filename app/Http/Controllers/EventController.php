<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Karyawans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
    return view('events.index', compact('events'));
    }

    public function create()
    {
        $karyawans = Karyawans::all();
    return view('events.form', compact('karyawans'));

    }

    public function store(Request $request)
{
    // 1. Upload thumbnail
    $thumbnailPath = null;
    if ($request->hasFile('thumbnail')) {
        $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    // 2. Upload lampiran (multiple)
    $lampiranPaths = [];
    if ($request->hasFile('lampiran')) {
        foreach ($request->file('lampiran') as $file) {
            $lampiranPaths[] = $file->store('lampiran', 'public');
        }
    }

    // 3. Simpan event
    Event::create([
        'nama_event' => $request->nama_event,
        'deskripsi'  => $request->deskripsi,
        'status'     => $request->status,
        'tanggal'    => $request->tanggal,
        'lokasi'     => $request->lokasi,
        'prioritas'  => $request->prioritas,

        // ARRAY → JSON
        'members'    => json_encode($request->members),

        // FILE → STRING (path)
        'thumbnail'  => $thumbnailPath,

        // ARRAY FILE → JSON
        'lampiran'   => json_encode($lampiranPaths),
    ]);

    return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan');
}

    public function edit(Event $event)
    {
        
        $karyawans = Karyawans::all();
        return view('events.form', compact('event', 'karyawans'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'nama_event' => 'required',
            'tanggal' => 'required|date',
            'lokasi' => 'required',
        ]);

        $event->update($request->all());

        return redirect()->route('events.index')
            ->with('success', 'Event berhasil diupdate');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event berhasil dihapus');
    }
    public function overview()
    {
    $event = Event::with('karyawans')->latest()->first();

        return view('events.overview', compact('event'));
    
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }


    public function downloadLampiran(Request $request)
    {
        $file = $request->query('file');

        if (!$file || !Storage::disk('public')->exists($file)) {
            abort(404);
        }

        return Storage::disk('public')->download($file);
    }
    
}
