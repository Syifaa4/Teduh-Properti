<?php
namespace Database\Seeders;
use App\Models\{Property,RentReport,User};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists()) return;
        $u = User::create(['name' => 'Admin Demo', 'email' => 'admin@teduh.test', 'password' => bcrypt('password')]);
        foreach ([['Griya Bintaro','Tangerang Selatan',20,18,72000000,4000000,'final'], ['Kos Margonda','Depok',36,31,49600000,6300000,'draft'], ['Apartemen BSD','Tangerang Selatan',16,14,62900000,2000000,'final']] as [$n,$c,$total,$occ,$in,$out,$s]) {
            $p = Property::create(['name' => $n, 'city' => $c, 'total_units' => $total]);
            RentReport::create(['property_id' => $p->id, 'user_id' => $u->id, 'period_month' => '2026-12-01', 'occupied_units' => $occ, 'rent_collected' => $in, 'rent_outstanding' => $out, 'status' => $s]);
        }
    }
}
