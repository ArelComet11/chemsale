<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rebranding ChemSale → MOLECORA untuk TEKS KONTEN yang tampil di website.
 *
 * Aman & reversible:
 * - Hanya mengubah kolom teks tampilan: stores.nama_toko, articles.judul/ringkasan/konten.
 * - TIDAK mengubah slug (URL lama tetap berlaku), struktur tabel, kunci, relasi,
 *   data transaksi, data pelanggan, maupun akun pengguna.
 * - Nilai lama disimpan di tabel brand_rebrand_backups; `php artisan migrate:rollback`
 *   mengembalikan persis nilai lama lalu menghapus tabel backup.
 */
return new class extends Migration
{
    /** @var array<string, list<string>> tabel => kolom teks */
    protected array $targets = [
        'stores' => ['nama_toko'],
        'articles' => ['judul', 'ringkasan', 'konten'],
    ];

    /** @var array<string, string> */
    protected array $replacements = [
        'CHEMSALE' => 'MOLECORA',
        'ChemSale' => 'Molecora',
        'Chemsale' => 'Molecora',
        'Chem Sale' => 'Molecora',
    ];

    public function up(): void
    {
        Schema::create('brand_rebrand_backups', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 64);
            $table->unsignedBigInteger('row_id');
            $table->string('column_name', 64);
            $table->longText('old_value')->nullable();
            $table->timestamps();
        });

        foreach ($this->targets as $tableName => $columns) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            DB::table($tableName)
                ->where(function ($q) use ($columns) {
                    foreach ($columns as $column) {
                        $q->orWhere($column, 'like', '%chem%sale%');
                    }
                })
                ->orderBy('id')
                ->chunkById(200, function ($rows) use ($tableName, $columns) {
                    foreach ($rows as $row) {
                        $changes = [];
                        foreach ($columns as $column) {
                            $old = $row->{$column};
                            if ($old === null) {
                                continue;
                            }
                            $new = strtr($old, $this->replacements);
                            if ($new !== $old) {
                                $changes[$column] = $new;
                                DB::table('brand_rebrand_backups')->insert([
                                    'table_name' => $tableName,
                                    'row_id' => $row->id,
                                    'column_name' => $column,
                                    'old_value' => $old,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                        }
                        if ($changes) {
                            DB::table($tableName)->where('id', $row->id)->update($changes);
                        }
                    }
                });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('brand_rebrand_backups')) {
            return;
        }

        DB::table('brand_rebrand_backups')->orderBy('id')->chunkById(200, function ($backups) {
            foreach ($backups as $backup) {
                if (Schema::hasTable($backup->table_name)) {
                    DB::table($backup->table_name)
                        ->where('id', $backup->row_id)
                        ->update([$backup->column_name => $backup->old_value]);
                }
            }
        });

        Schema::drop('brand_rebrand_backups');
    }
};
