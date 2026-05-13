<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    
    public function run(): void
    {
        Ticket ::insert([
            [
                'name' => 'BRT',
                'type' => 'Bus Rapid Transit',
                'price' => 3500,
                'image' => 'brt.png',
            ],
            
            [
                'name' => 'RoyalTrans',
                'type' => 'RoyalTrans',
                'price' => 20000,
                'image' => 'royaltrans.png',
            ],

            [
                'name' => 'Open Top Tour',
                'type' => 'Open Top Tour',
                'price' => 75000,
                'image' => 'opentop.png',  
            ],
        ],);
    }
}
