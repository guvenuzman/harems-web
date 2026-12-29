<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (require database_path('content/legal-pages.php') as $slug => $page) {
            $payload = [
                'title' => json_encode($page['title'], JSON_UNESCAPED_UNICODE),
                'body' => json_encode($page['body'], JSON_UNESCAPED_UNICODE),
                'is_active' => true,
                'sort' => $page['sort'],
                'updated_at' => now(),
            ];

            $existing = DB::table('pages')->where('slug', $slug)->first();
            if ($existing) {
                DB::table('pages')->where('slug', $slug)->update($payload);
            } else {
                DB::table('pages')->insert($payload + [
                    'slug' => $slug,
                    'created_at' => now(),
                ]);
            }
        }

        $forms = DB::table('settings')->where('key', 'forms')->first();
        if ($forms) {
            $value = json_decode($forms->value, true) ?: [];
            $old = 'Kişisel verilerimin başvuruma dönüş yapılması amacıyla işlenmesine ilişkin aydınlatma metnini okudum, onaylıyorum.';
            if (($value['kvkk_text']['tr'] ?? null) === $old) {
                $value['kvkk_text']['tr'] = 'Aydınlatma metnini okudum.';
                DB::table('settings')->where('key', 'forms')->update([
                    'value' => json_encode($value, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Önceki taslak metinler geri yazılmaz.
    }
};
