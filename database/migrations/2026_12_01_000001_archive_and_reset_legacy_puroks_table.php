<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archive existing ad-hoc purok rows into legacy_puroks and clear puroks
     * so LibraryPuroksSeeder can seed the authoritative list cleanly.
     */
    public function up(): void
    {
        if (! Schema::hasTable('legacy_puroks')) {
            Schema::create('legacy_puroks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('original_purok_id')->nullable()->index();
                $table->string('barangay')->index();
                $table->unsignedBigInteger('barangay_id')->nullable();
                $table->string('name');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
                $table->timestamp('archived_at')->nullable();
            });
        }

        DB::transaction(function (): void {
            if (! Schema::hasTable('puroks')) {
                return;
            }

            $existing = DB::table('puroks')->orderBy('id')->get();
            $archivedAt = now();

            foreach ($existing->chunk(200) as $chunk) {
                $rows = [];
                foreach ($chunk as $row) {
                    $rows[] = [
                        'original_purok_id' => $row->id,
                        'barangay' => $row->barangay,
                        'barangay_id' => $row->barangay_id,
                        'name' => $row->name,
                        'user_id' => $row->user_id,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                        'archived_at' => $archivedAt,
                    ];
                }

                if ($rows !== []) {
                    DB::table('legacy_puroks')->insert($rows);
                }
            }

            DB::table('puroks')->delete();
        });
    }

    /**
     * Restore archived puroks and drop legacy_puroks.
     */
    public function down(): void
    {
        DB::transaction(function (): void {
            if (! Schema::hasTable('legacy_puroks') || ! Schema::hasTable('puroks')) {
                return;
            }

            DB::table('puroks')->delete();

            $legacyRows = DB::table('legacy_puroks')->orderBy('id')->get();
            foreach ($legacyRows->chunk(200) as $chunk) {
                $rows = [];
                foreach ($chunk as $row) {
                    $rows[] = [
                        'barangay' => $row->barangay,
                        'barangay_id' => $row->barangay_id,
                        'name' => $row->name,
                        'user_id' => $row->user_id,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ];
                }

                if ($rows !== []) {
                    DB::table('puroks')->insert($rows);
                }
            }
        });

        Schema::dropIfExists('legacy_puroks');
    }
};
