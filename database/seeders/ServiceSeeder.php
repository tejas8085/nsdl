<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            ['name'=>'UPI Collection','slug'=>'payments','description'=>'Access to UPI Collection API'],
            ['name'=>'Upi Intent','slug'=>'reports','description'=>'Upi Intent'],
            ['name'=>'Dynamic QR','slug'=>'kyc','description'=>'Dynamic QR'],
            ['name'=>'Static QR','slug'=>'dashboard','description'=>'Static QR'],
        ];

        foreach ($services as $s) {
            Service::updateOrCreate(['slug'=>$s['slug']], $s);
        }
    }
}
