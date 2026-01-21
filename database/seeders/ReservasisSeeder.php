<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasisSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        $userModel = config('auth.providers.users.model', \App\Models\User::class);

        $tamuIds = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', '=', $userModel)
            ->where('roles.name', 'tamu')
            ->pluck('users.id')
            ->all();

        if (empty($tamuIds)) {
            $tamuIds = DB::table('users')->pluck('id')->all();
        }

        $propertiIds = DB::table('propertis')->pluck('id')->all();

        $countNights = function (Carbon $start, Carbon $end) {
            $nights = 0; 
            $cursor = $start->copy();
            while ($cursor->lt($end)) { 
                $nights++; 
                $cursor->addDay(); 
            }
            return $nights;
        };

        $countWeekendNights = function (Carbon $start, Carbon $end) {
            $weekends = 0; 
            $cursor = $start->copy();
            while ($cursor->lt($end)) {
                if (in_array($cursor->dayOfWeekIso, [6,7])) $weekends++;
                $cursor->addDay();
            }
            return $weekends;
        };

        $rows = [];
        
        // ========== DATA 2025 (Jan - Des) ==========
        // 10 reservasi per bulan = 120 reservasi
        for ($month = 1; $month <= 12; $month++) {
            for ($i = 1; $i <= 10; $i++) {
                $userId     = Arr::random($tamuIds);
                $propertiId = Arr::random($propertiIds);

                // Tanggal check-in random di bulan tersebut (2025)
                $daysInMonth = Carbon::create(2025, $month, 1)->daysInMonth;
                $randomDay   = $faker->numberBetween(1, $daysInMonth - 3); // -3 biar ada ruang checkout
                $checkin     = Carbon::create(2025, $month, $randomDay);
                
                // Durasi menginap: 1-4 malam (realistic)
                $malam    = $faker->numberBetween(1, 4);
                $checkout = $checkin->copy()->addDays($malam);

                $prop = DB::table('propertis')->where('id', $propertiId)->first();

                $totalNights   = $countNights($checkin, $checkout);
                $weekendNights = $countWeekendNights($checkin, $checkout);
                $weekdayNights = $totalNights - $weekendNights;

                $totalDasar = ($weekdayNights * (float)$prop->tarif_weekday) + 
                              ($weekendNights * (float)$prop->tarif_weekend);

                // Status realistis berdasarkan waktu
                $now = Carbon::now(); // 22 Januari 2026
                
                if ($checkout->lt($now)) {
                    // Sudah lewat = selesai atau dibatalkan (10% dibatalkan)
                    $status = $faker->boolean(90) ? 'selesai' : 'dibatalkan';
                } elseif ($checkin->lte($now) && $checkout->gt($now)) {
                    // Sedang menginap = checkin
                    $status = 'checkin';
                } elseif ($checkin->gt($now)) {
                    // Belum check-in tapi sudah lewat = confirmed (80%) atau pending (20%)
                    $status = $faker->boolean(80) ? 'confirmed' : 'pending';
                } else {
                    $status = 'confirmed';
                }

                // Tanggal booking (7-60 hari sebelum check-in)
                $bookingDate = $checkin->copy()->subDays($faker->numberBetween(7, 60));

                $rows[] = [
                    'tgl_checkin'  => $checkin->toDateString(),
                    'tgl_checkout' => $checkout->toDateString(),
                    'jumlah_malam' => $totalNights,
                    'jumlah_tamu'  => $faker->numberBetween(1, 6),
                    'total_bayar'  => $totalDasar,
                    'status'       => $status,
                    'user_id'      => $userId,
                    'properti_id'  => $propertiId,
                    'created_at'   => $bookingDate,
                    'updated_at'   => $bookingDate,
                ];
            }
        }

        // ========== DATA 2026 (Januari) ==========
        // 10 reservasi untuk Januari 2026
        for ($i = 1; $i <= 10; $i++) {
            $userId     = Arr::random($tamuIds);
            $propertiId = Arr::random($propertiIds);

            // Check-in di Januari 2026
            $randomDay = $faker->numberBetween(1, 28);
            $checkin   = Carbon::create(2026, 1, $randomDay);
            
            $malam    = $faker->numberBetween(1, 4);
            $checkout = $checkin->copy()->addDays($malam);

            $prop = DB::table('propertis')->where('id', $propertiId)->first();

            $totalNights   = $countNights($checkin, $checkout);
            $weekendNights = $countWeekendNights($checkin, $checkout);
            $weekdayNights = $totalNights - $weekendNights;

            $totalDasar = ($weekdayNights * (float)$prop->tarif_weekday) + 
                          ($weekendNights * (float)$prop->tarif_weekend);

            $now = Carbon::now(); // 22 Januari 2026
            
            if ($checkout->lt($now)) {
                $status = $faker->boolean(90) ? 'selesai' : 'dibatalkan';
            } elseif ($checkin->lte($now) && $checkout->gt($now)) {
                $status = 'checkin';
            } elseif ($checkin->gt($now)) {
                $status = $faker->boolean(70) ? 'confirmed' : 'pending';
            } else {
                $status = 'confirmed';
            }

            $bookingDate = $checkin->copy()->subDays($faker->numberBetween(7, 60));
            if ($bookingDate->gt($now)) {
                $bookingDate = $now->copy()->subDays($faker->numberBetween(1, 7));
            }

            $rows[] = [
                'tgl_checkin'  => $checkin->toDateString(),
                'tgl_checkout' => $checkout->toDateString(),
                'jumlah_malam' => $totalNights,
                'jumlah_tamu'  => $faker->numberBetween(1, 6),
                'total_bayar'  => $totalDasar,
                'status'       => $status,
                'user_id'      => $userId,
                'properti_id'  => $propertiId,
                'created_at'   => $bookingDate,
                'updated_at'   => $bookingDate,
            ];
        }

        // ========== RESERVASI UNTUK BULAN BERIKUTNYA (Feb-Mar 2026) ==========
        // 5 reservasi yang booking dari sekarang untuk bulan Feb-Mar
        for ($i = 1; $i <= 5; $i++) {
            $userId     = Arr::random($tamuIds);
            $propertiId = Arr::random($propertiIds);

            // Check-in di Feb atau Mar 2026
            $futureMonth = $faker->numberBetween(2, 3);
            $randomDay   = $faker->numberBetween(1, 25);
            $checkin     = Carbon::create(2026, $futureMonth, $randomDay);
            
            $malam    = $faker->numberBetween(2, 5);
            $checkout = $checkin->copy()->addDays($malam);

            $prop = DB::table('propertis')->where('id', $propertiId)->first();

            $totalNights   = $countNights($checkin, $checkout);
            $weekendNights = $countWeekendNights($checkin, $checkout);
            $weekdayNights = $totalNights - $weekendNights;

            $totalDasar = ($weekdayNights * (float)$prop->tarif_weekday) + 
                          ($weekendNights * (float)$prop->tarif_weekend);

            // Booking baru, kebanyakan pending atau confirmed
            $status = $faker->boolean(60) ? 'confirmed' : 'pending';

            // Booking date = sekarang atau beberapa hari yang lalu
            $bookingDate = Carbon::now()->subDays($faker->numberBetween(0, 5));

            $rows[] = [
                'tgl_checkin'  => $checkin->toDateString(),
                'tgl_checkout' => $checkout->toDateString(),
                'jumlah_malam' => $totalNights,
                'jumlah_tamu'  => $faker->numberBetween(1, 6),
                'total_bayar'  => $totalDasar,
                'status'       => $status,
                'user_id'      => $userId,
                'properti_id'  => $propertiId,
                'created_at'   => $bookingDate,
                'updated_at'   => $bookingDate,
            ];
        }

        DB::table('reservasis')->insert($rows);
    }
}