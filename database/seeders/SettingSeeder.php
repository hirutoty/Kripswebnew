<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Home Page
            ['key' => 'home_hero_title', 'display_name' => 'Home Hero Title', 'value' => 'Pisang Krispi Lumer', 'type' => 'text'],
            ['key' => 'home_hero_subtitle', 'display_name' => 'Home Hero Subtitle', 'value' => 'Elemen 3D pisang dilumeri cokelat akan ada di sini.', 'type' => 'textarea'],
            ['key' => 'home_desc_title', 'display_name' => 'Home Description Title', 'value' => 'Apa itu Krispkuyy?', 'type' => 'text'],
            ['key' => 'home_desc_text', 'display_name' => 'Home Description Text', 'value' => 'Penjelasan menarik tentang produk akan ada di sini. Dibuat dengan bahan-bahan berkualitas tinggi untuk menjamin rasa yang tak terlupakan.', 'type' => 'textarea'],
            ['key' => 'home_flow_title', 'display_name' => 'Home Order Flow Title', 'value' => 'Cara Pesan', 'type' => 'text'],
            ['key' => 'home_flow_subtitle', 'display_name' => 'Home Order Flow Subtitle', 'value' => 'Hanya butuh 3 langkah mudah.', 'type' => 'textarea'],
            ['key' => 'home_flow_1_title', 'display_name' => 'Flow Step 1 Title', 'value' => '1. Pilih Produk', 'type' => 'text'],
            ['key' => 'home_flow_1_text', 'display_name' => 'Flow Step 1 Text', 'value' => 'Pilih varian rasa Krispkuyy yang kamu suka dan masukkan ke keranjang.', 'type' => 'textarea'],
            ['key' => 'home_flow_2_title', 'display_name' => 'Flow Step 2 Title', 'value' => '2. Checkout', 'type' => 'text'],
            ['key' => 'home_flow_2_text', 'display_name' => 'Flow Step 2 Text', 'value' => 'Isi data pengiriman dan pilih metode pembayaran yang kamu inginkan.', 'type' => 'textarea'],
            ['key' => 'home_flow_3_title', 'display_name' => 'Flow Step 3 Title', 'value' => '3. Tunggu Pesanan', 'type' => 'text'],
            ['key' => 'home_flow_3_text', 'display_name' => 'Flow Step 3 Text', 'value' => 'Pesananmu akan segera kami proses dan kirimkan langsung ke depan rumahmu.', 'type' => 'textarea'],

            // About Page
            ['key' => 'about_sec1_title', 'display_name' => 'About Section 1 Title', 'value' => 'Tentang Krispkuyy', 'type' => 'text'],
            ['key' => 'about_sec1_text', 'display_name' => 'About Section 1 Text', 'value' => 'Ini adalah penjelasan singkat tentang Krispkuyy. Kami adalah brand yang berfokus pada inovasi cemilan pisang dengan berbagai rasa modern yang disukai semua kalangan. Kualitas dan rasa adalah prioritas utama kami.', 'type' => 'textarea'],
            ['key' => 'about_sec1_image', 'display_name' => 'About Section 1 Image', 'value' => 'https://via.placeholder.com/500x350.png?text=Foto+Krispkuyy', 'type' => 'image'],
            ['key' => 'about_sec2_title', 'display_name' => 'About Section 2 Title', 'value' => 'Latar Belakang Usaha', 'type' => 'text'],
            ['key' => 'about_sec2_text', 'display_name' => 'About Section 2 Text', 'value' => 'Usaha ini dimulai dari kecintaan kami terhadap cemilan lokal dan keinginan untuk mengangkatnya ke level yang lebih tinggi. Kami melihat potensi besar pada pisang, buah yang sangat populer di Indonesia, untuk diolah menjadi produk yang lebih modern dan menarik.', 'type' => 'textarea'],
            ['key' => 'about_sec2_image', 'display_name' => 'About Section 2 Image', 'value' => 'https://via.placeholder.com/500x350.png?text=Latar+Belakang', 'type' => 'image'],
            ['key' => 'about_sec3_title', 'display_name' => 'About Section 3 Title', 'value' => 'Tujuan Usaha', 'type' => 'text'],
            ['key' => 'about_sec3_text', 'display_name' => 'About Section 3 Text', 'value' => 'Tujuan kami adalah menjadi brand cemilan pisang terdepan di Indonesia, dikenal karena kualitas, inovasi rasa, dan kemasan yang menarik. Kami ingin membawa kebahagiaan di setiap gigitan Krispkuyy.', 'type' => 'textarea'],
            ['key' => 'about_sec3_image', 'display_name' => 'About Section 3 Image', 'value' => 'https://via.placeholder.com/500x350.png?text=Tujuan+Usaha', 'type' => 'image'],

            // Team Page
            ['key' => 'team_title', 'display_name' => 'Team Page Title', 'value' => 'Tim Kami', 'type' => 'text'],
            ['key' => 'team_subtitle', 'display_name' => 'Team Page Subtitle', 'value' => 'Orang-orang di balik layar Krispkuyy.', 'type' => 'textarea'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}