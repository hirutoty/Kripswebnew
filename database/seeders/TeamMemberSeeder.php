<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TeamMember::create([
            'name' => 'Krip\'s',
            'position' => 'Founder & CEO',
            'description' => 'The visionary behind Krispkuyy, leading the team with passion and innovation.',
            'profile_picture' => 'images/1758044856.png',
            'whatsapp_link' => 'https://wa.me/6281234567890',
            'instagram_link' => 'https://instagram.com/krispkuyy',
            'tiktok_link' => 'https://tiktok.com/@krispkuyy',
        ]);

        TeamMember::create([
            'name' => 'Krip\'s',
            'position' => 'Head of Operations',
            'description' => 'Ensuring everything runs smoothly from production to delivery.',
            'profile_picture' => 'images/1758045321.png',
            'whatsapp_link' => 'https://wa.me/6281234567891',
            'instagram_link' => 'https://instagram.com/krispkuyy',
            'tiktok_link' => 'https://tiktok.com/@krispkuyy',
        ]);

        TeamMember::create([
            'name' => 'Krip\'s',
            'position' => 'Marketing Guru',
            'description' => 'Spreading the love for Krispkuyy to the world.',
            'profile_picture' => 'images/1758045345.png',
            'whatsapp_link' => 'https://wa.me/6281234567892',
            'instagram_link' => 'https://instagram.com/krispkuyy',
            'tiktok_link' => 'https://tiktok.com/@krispkuyy',
        ]);
    }
}