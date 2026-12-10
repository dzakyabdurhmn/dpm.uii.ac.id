<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar Tugas, Wewenang, dan Tanggung Jawab disimpan satu poin per baris
     * agar bisa dibaca sebagai list di halaman detail profil dewan.
     */
    public function up(): void
    {
        Schema::table('profil_dewans', function (Blueprint $table) {
            $table->text('tugas_wewenang')->nullable()->after('bio');
        });

        // Isi lama berupa satu paragraf: pecah per kalimat supaya halaman detail
        // tidak lagi memakai daftar tugas bawaan yang statis.
        $perluDipecah = DB::table('profil_dewans')
            ->whereNotNull('tugas_tanggung_jawab')
            ->where('tugas_tanggung_jawab', 'not like', "%\n%")
            ->where('tugas_tanggung_jawab', 'not like', '%- %')
            ->get(['id', 'tugas_tanggung_jawab']);

        foreach ($perluDipecah as $profil) {
            $poin = preg_split('/(?<=\.)\s+(?=[A-Z])/u', trim((string) $profil->tugas_tanggung_jawab)) ?: [];
            $poin = array_values(array_filter(array_map('trim', $poin)));

            DB::table('profil_dewans')->where('id', $profil->id)->update([
                'tugas_wewenang' => implode(PHP_EOL, $poin),
            ]);
        }

        $tanpaSumber = DB::table('profil_dewans')
            ->where(fn ($query) => $query->whereNull('tugas_wewenang')->whereNull('tugas_tanggung_jawab'))
            ->orWhere('tugas_wewenang', '')
            ->pluck('id');

        if ($tanpaSumber->isNotEmpty()) {
            DB::table('profil_dewans')->whereIn('id', $tanpaSumber)->update([
                'tugas_wewenang' => implode(PHP_EOL, [
                    'Memimpin dan mengoordinasikan kerja komisi sesuai pembagian tugas.',
                    'Melaporkan hasil kerja komisi pada Sidang Pleno DPM UII.',
                    'Berkoordinasi dengan pimpinan dan alat kelengkapan dewan terkait.',
                ]),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('profil_dewans', function (Blueprint $table) {
            $table->dropColumn('tugas_wewenang');
        });
    }
};
