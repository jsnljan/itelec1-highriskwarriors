<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'Phone Repair' => [
                ['Screen Replacement', 'Replace cracked or unresponsive phone screens.', 1500, 6000],
                ['Battery Replacement', 'Replace a weak or swollen phone battery.', 600, 1800],
                ['Charging Port Repair', 'Fix loose or non-working charging ports.', 500, 1200],
                ['Water Damage Cleaning', 'Cleaning and testing after liquid damage.', 800, 2500],
            ],
            'Laptop Repair' => [
                ['Laptop Screen Replacement', 'Replace broken laptop displays.', 2500, 7000],
                ['Keyboard Replacement', 'Replace damaged or missing keys.', 800, 2500],
                ['RAM or SSD Upgrade', 'Install more memory or a faster drive.', 500, 3000],
            ],
            'Desktop Repair' => [
                ['Power Supply Replacement', 'Replace a failed power supply unit.', 1000, 3000],
                ['Hardware Diagnostics', 'Find the cause of boot or hardware problems.', 300, 500],
            ],
            'Software and Data' => [
                ['Operating System Reinstall', 'Clean install of Windows with drivers.', 500, 1000],
                ['Virus and Malware Removal', 'Scan and remove malicious software.', 400, 800],
                ['Data Backup and Recovery', 'Back up or recover files from a device.', 500, 2500],
            ],
        ];

        foreach ($services as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();

            foreach ($items as [$name, $description, $min, $max]) {
                Service::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $description,
                    'min_price' => $min,
                    'max_price' => $max,
                    'is_active' => true,
                ]);
            }
        }
    }
}
