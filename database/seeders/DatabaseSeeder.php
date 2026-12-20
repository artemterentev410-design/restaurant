<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $anna = Client::firstOrCreate(['name' => 'Анна Соколова', 'phone' => '+7 900 000-00-01']);
            $ivan = Client::firstOrCreate(['name' => 'Иван Орлов', 'phone' => null]);
            $soup = Dish::firstOrCreate(['name' => 'Тыквенный суп'], ['price' => '320.00']);
            $salad = Dish::firstOrCreate(['name' => 'Греческий салат'], ['price' => '410.50']);
            $tea = Dish::firstOrCreate(['name' => 'Облепиховый чай'], ['price' => '180.00']);

            Order::firstOrCreate(['client_id' => $anna->id])->dishes()->syncWithoutDetaching([$soup->id, $tea->id]);
            Order::firstOrCreate(['client_id' => $ivan->id])->dishes()->syncWithoutDetaching([$salad->id]);
        });
    }
}
