<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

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
            $nights = 0; $cursor = $start->copy();
            while ($cursor->lt($end)) { $nights++; $cursor->addDay(); }
            return $nights;
        };

        $countWeekendNights = function (Carbon $start, Carbon $end) {
            $weekends = 0; $cursor = $start->copy();
            while ($cursor->lt($end)) {
                if (in_array($cursor->dayOfWeekIso, [6,7])) $weekends++;
                $cursor->addDay();
            }
            return $weekends;
        };

        $rows = [];
        foreach (range(1, 10) as $_) {
            $userId     = Arr::random($tamuIds);
            $propertiId = Arr::random($propertiIds);

            $checkin  = Carbon::today()->addDays($faker->numberBetween(0, 60));
            $malam    = $faker->numberBetween(1, 4);
            $checkout = $checkin->copy()->addDays($malam);

            $prop = DB::table('propertis')->where('id', $propertiId)->first();

            $totalNights   = $countNights($checkin, $checkout);
            $weekendNights = $countWeekendNights($checkin, $checkout);
            $weekdayNights = $totalNights - $weekendNights;

            $totalDasar = ($weekdayNights * (float)$prop->tarif_weekday) + ($weekendNights * (float)$prop->tarif_weekend);

            $status = Arr::random(['pending','confirmed','checkin','selesai','dibatalkan']);

            $rows[] = [
                'tgl_checkin'  => $checkin->toDateString(),
                'tgl_checkout' => $checkout->toDateString(),
                'jumlah_malam' => $totalNights,
                'jumlah_tamu'  => $faker->numberBetween(1, 6),
                'total_bayar'  => $totalDasar,
                'status'       => $status,
                'user_id'      => $userId,
                'properti_id'  => $propertiId,
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }

        DB::table('reservasis')->insert($rows);
    }
}
