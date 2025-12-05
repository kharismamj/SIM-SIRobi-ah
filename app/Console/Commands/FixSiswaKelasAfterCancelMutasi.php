<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class FixSiswaKelasAfterCancelMutasi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'siswa:fix-kelas-after-cancel-mutasi';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Memperbaiki kelas_id siswa yang sudah dibatalkan mutasinya';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memperbaiki data siswa yang sudah dibatalkan mutasinya...');
        
        // Cari siswa yang status Aktif tapi kelas_id null dan ada kelas_terakhir_id
        $siswas = Siswa::where('status', 'Aktif')
            ->whereNull('kelas_id')
            ->whereNotNull('kelas_terakhir_id')
            ->get();
        
        if ($siswas->isEmpty()) {
            $this->info('Tidak ada data yang perlu diperbaiki.');
            return 0;
        }
        
        $count = 0;
        foreach ($siswas as $siswa) {
            $siswa->update([
                'kelas_id' => $siswa->kelas_terakhir_id,
                'kelas_terakhir_id' => null,
                'kelas_terakhir_nama' => null,
            ]);
            $count++;
            $this->info("Memperbaiki: {$siswa->nama} - dikembalikan ke kelas ID {$siswa->kelas_id}");
        }
        
        $this->info("Berhasil memperbaiki {$count} data siswa.");
        return 0;
    }
}
