<?php

use App\Support\ContentDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan field SEO (judul & deskripsi Google) ke section Hero
     * agar admin dapat mengubah headline pencarian landing page.
     */
    public function up(): void
    {
        // Bersihkan section SEO sementara dari versi percobaan sebelumnya.
        DB::table('contents')->where('section', 'seo')->delete();

        $now = now();
        $sort = (int) DB::table('contents')->max('sort_order') + 1;

        foreach (['seo_title', 'seo_description'] as $key) {
            $exists = DB::table('contents')
                ->where('section', 'hero')
                ->where('key', $key)
                ->exists();

            if ($exists) {
                continue;
            }

            $default = ContentDefaults::find('hero', $key);

            if ($default === null) {
                continue;
            }

            DB::table('contents')->insert([
                'section' => 'hero',
                'key' => $key,
                'label' => $default['label'],
                'type' => $default['type'],
                'value' => $default['value'],
                'sort_order' => $sort++,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('contents')
            ->where('section', 'hero')
            ->whereIn('key', ['seo_title', 'seo_description'])
            ->delete();
    }
};
