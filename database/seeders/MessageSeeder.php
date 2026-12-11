<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Message;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'name' => 'John Winchester',
                'email' => 'john.winchester@gmail.com',
                'subject' => 'Great Food Experience',
                'message' => "Hi there! I just wanted to say that I had an amazing dining experience at your restaurant last night. The food was absolutely delicious and the service was outstanding. The staff was very friendly and attentive. I will definitely be coming back and recommending your restaurant to my friends and family. Keep up the excellent work!",
                'status' => false, // Unread
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Sarah Wilson',
                'email' => 'sarah.wilson@yahoo.com',
                'subject' => 'Reservation Question',
                'message' => "Hello! I'm planning to celebrate my anniversary at your restaurant next week. I was wondering if you could accommodate a party of 8 people on Friday evening around 7 PM? Also, do you have any special anniversary packages or recommendations? Thank you for your help!",
                'status' => true, // Read
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(3),
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike.johnson@hotmail.com',
                'subject' => 'Allergy Information',
                'message' => "Hi, I have a severe nut allergy and I'm planning to visit your restaurant this weekend. Could you please let me know which dishes contain nuts or are prepared in facilities that handle nuts? I want to make sure I can enjoy my meal safely. Thank you for your attention to this matter.",
                'status' => false, // Unread
                'created_at' => now()->subHours(3),
                'updated_at' => now()->subHours(3),
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@gmail.com',
                'subject' => 'Compliment to the Chef',
                'message' => "I just had to write to express my appreciation for the incredible meal I had yesterday. The pasta dish was perfectly cooked and the sauce was absolutely divine. Please pass along my compliments to the chef. The attention to detail and quality of ingredients really shows. I'll be back soon!",
                'status' => true, // Read
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subHours(12),
            ],
            [
                'name' => 'David Brown',
                'email' => 'david.brown@outlook.com',
                'subject' => 'Private Event Inquiry',
                'message' => "Hello! I'm interested in hosting a private event at your restaurant for my company's annual dinner. We're looking at a date in December for about 25-30 people. Could you please provide information about your private dining options, menu packages, and pricing? Also, do you have any photos of your private dining area? Thank you!",
                'status' => false, // Unread
                'created_at' => now()->subHours(1),
                'updated_at' => now()->subHours(1),
            ],
            [
                'name' => 'Lisa Anderson',
                'email' => 'lisa.anderson@gmail.com',
                'subject' => 'Thank You for Excellent Service',
                'message' => "I wanted to take a moment to thank your entire team for the wonderful service we received last Saturday. From the moment we walked in, everyone was so welcoming and professional. The food was amazing, and the atmosphere was perfect for our family celebration. We'll definitely be returning customers!",
                'status' => true, // Read
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Robert Taylor',
                'email' => 'robert.taylor@yahoo.com',
                'subject' => 'Menu Suggestion',
                'message' => "Hi! I'm a regular customer and I absolutely love your restaurant. I was wondering if you would consider adding more vegetarian options to your menu? I have several vegetarian friends who would love to try your food, but the current options are limited. Maybe some creative pasta dishes or hearty salads? Just a suggestion!",
                'status' => false, // Unread
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
            [
                'name' => 'Jennifer Martinez',
                'email' => 'jennifer.martinez@hotmail.com',
                'subject' => 'Birthday Celebration',
                'message' => "Hello! I'm planning a surprise birthday party for my husband next month and I think your restaurant would be the perfect venue. Could you please let me know about your party packages and if you offer any special birthday arrangements? We're looking at a Saturday evening for about 15 people. Thank you!",
                'status' => true, // Read
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(3),
            ],
        ];

        foreach ($messages as $message) {
            Message::create($message);
        }
    }
}
