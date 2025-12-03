<?php

namespace Database\Seeders;

use App\Models\MessageRecommendation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MessageRecommendationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recommendations = [
        'Good morning! Your fresh bread batch is ready for review.',
        'Reminder: Please check today’s sales forecast for Alvarez Bakery.',
        'Your inventory levels for flour are running low.',
        'New customer order received—please verify details.',
        'Sales trend indicates a peak this weekend. Prepare additional stock.'
        ];


        foreach ($recommendations as $text) {
        MessageRecommendation::create(['text' => $text]);
        }
    }
}
