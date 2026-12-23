<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('katalog', 'stok')) {
            Schema::table('katalog', function (Blueprint $table) {
                $table->unsignedInteger('stok')->default(1)->after('harga');
            });
        }

        if (Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_admin');
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'ukuran')) {
                $table->string('ukuran', 10)->nullable()->after('katalog_id');
            }
            if (!Schema::hasColumn('bookings', 'harga_per_hari')) {
                $table->unsignedInteger('harga_per_hari')->nullable()->after('ukuran');
            }
            if (!Schema::hasColumn('bookings', 'total_biaya')) {
                $table->unsignedBigInteger('total_biaya')->nullable()->after('harga_per_hari');
            }
            if (!Schema::hasColumn('bookings', 'deposit')) {
                $table->unsignedInteger('deposit')->default(0)->after('total_biaya');
            }
            if (!Schema::hasColumn('bookings', 'denda')) {
                $table->unsignedInteger('denda')->default(0)->after('deposit');
            }
            if (!Schema::hasColumn('bookings', 'tanggal_kembali_aktual')) {
                $table->date('tanggal_kembali_aktual')->nullable()->after('denda');
            }

            $table->index(
                ['katalog_id', 'status', 'tanggal_mulai', 'tanggal_selesai'],
                'bookings_availability_index'
            );
            $table->index(['user_id', 'status'], 'bookings_user_status_index');
        });

        // Snapshot price and total for existing bookings.
        DB::table('bookings')->orderBy('id')->chunkById(100, function ($bookings) {
            foreach ($bookings as $booking) {
                if ($booking->harga_per_hari !== null && $booking->total_biaya !== null) {
                    continue;
                }

                $harga = (int) (DB::table('katalog')->where('id', $booking->katalog_id)->value('harga') ?? 0);
                $durasi = (int) Carbon::parse($booking->tanggal_mulai)
                    ->diffInDays(Carbon::parse($booking->tanggal_selesai)) + 1;

                DB::table('bookings')->where('id', $booking->id)->update([
                    'harga_per_hari' => $harga,
                    'total_biaya' => $durasi * $harga,
                ]);
            }
        });

        // Keep booking history when a user or katalog is hard-deleted.
        if (DB::getDriverName() === 'mysql') {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropForeign(['katalog_id']);
            });

            Schema::table('bookings', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
                $table->foreign('katalog_id')->references('id')->on('katalog')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropForeign(['katalog_id']);
            });

            Schema::table('bookings', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('katalog_id')->references('id')->on('katalog')->cascadeOnDelete();
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('bookings_availability_index');
            $table->dropIndex('bookings_user_status_index');
            $table->dropColumn([
                'ukuran',
                'harga_per_hari',
                'total_biaya',
                'deposit',
                'denda',
                'tanggal_kembali_aktual',
            ]);
        });
    }
};
