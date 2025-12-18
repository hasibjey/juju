<?php

namespace Database\Seeders;

use App\Models\Social;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocialSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $icons = [
            '<i class="fab fa-facebook-f" aria-hidden="true"></i>',
            '<i class="fab fa-instagram" aria-hidden="true"></i>',
            '<i class="fab fa-youtube" aria-hidden="true"></i>',
            '<i class="fab fa-whatsapp" aria-hidden="true"></i>',
            '<i class="fab fa-linkedin-in" aria-hidden="true"></i>',
            '<i class="fab fa-telegram-plane" aria-hidden="true"></i>',
            '<i class="fab fa-twitter" aria-hidden="true"></i>',
            '<i class="fab fa-pinterest-p" aria-hidden="true"></i>',
        ];
        $social = ['Facebook', 'Instagram', 'YouTube', 'WhatsApp', 'LinkedIn', 'Telegram', 'Twitter', 'Pinterest'];

        foreach ($social as $key => $soc) {
            Social::insert([
                'icon' => $icons[$key],
                'title' => $soc,
                'created_at' => Carbon::now()
            ]);
        }
    }
}
