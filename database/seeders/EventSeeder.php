<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::create([
            'nama_event' => 'Seminar Teknologi',
            'tanggal' => now(),
            'lokasi' => 'Aula Utama',
            'deskripsi' => 'Event seminar IT',
            'status' => 'Private',
            'prioritas' => 'Low',
            'thumbnail' => 'seminar.jpg',
        ]);

        
        $event->karyawans()->sync([ 1]);
    }
}