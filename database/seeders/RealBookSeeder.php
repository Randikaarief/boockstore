<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealBookSeeder extends Seeder
{
    /**
     * Run the database seeds with real popular books and actual Gramedia/market prices.
     */
    public function run(): void
    {
        // Pastikan genre standar bahasa Indonesia & populer tersedia
        $genreList = [
            'Fiksi & Sastra',
            'Pengembangan Diri',
            'Bisnis & Finansial',
            'Sains & Teknologi',
            'Biografi & Memoar',
            'Misteri & Thriller',
            'Romance',
            'Fantasi & Sci-Fi',
        ];

        $genreModels = [];
        foreach ($genreList as $name) {
            $genreModels[$name] = Genre::firstOrCreate(['name' => $name]);
        }

        // Daftar Buku Best Seller Asli & Harga Resmi (Pasaran Gramedia / Periplus / Tokopedia Resmi)
        $books = [
            [
                'title' => 'Atomic Habits: Perubahan Kecil yang Memberikan Hasil Luar Biasa',
                'author' => 'James Clear',
                'description' => 'Buku fenomenal tentang bagaimana perubahan-perubahan kecil yang konsisten dapat melipatgandakan produktivitas dan mengubah hidup Anda. Panduan praktis membangun kebiasaan baik dan meruntuhkan kebiasaan buruk.',
                'price' => 108000,
                'stock' => 35,
                'cover_image' => null,
                'genres' => ['Pengembangan Diri', 'Bisnis & Finansial'],
            ],
            [
                'title' => 'Filosofi Teras: Filsafat Yunani-Kuno untuk Mental Tangguh Masa Kini',
                'author' => 'Henry Manampiring',
                'description' => 'Pemenang Book of the Year di Indonesia. Membahas filsafat Stoisisme kuno dengan bahasa yang santai, kontekstual, dan sangat relevan untuk mengatasi overthinking dan kecemasan generasi modern.',
                'price' => 98000,
                'stock' => 42,
                'cover_image' => null,
                'genres' => ['Pengembangan Diri', 'Fiksi & Sastra'],
            ],
            [
                'title' => 'The Psychology of Money: Pelajaran Abadi Mengenai Kekayaan & Kebahagiaan',
                'author' => 'Morgan Housel',
                'description' => 'Kesuksesan finansial bukan melulu soal kepintaran matematika atau rumus akuntansi, melainkan bagaimana psikologi dan perilaku Anda terhadap uang bekerja dalam kehidupan sehari-hari.',
                'price' => 85000,
                'stock' => 28,
                'cover_image' => null,
                'genres' => ['Bisnis & Finansial', 'Pengembangan Diri'],
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'description' => 'Kisah epik persahabatan 10 anak kampung di Belitong yang memperjuangkan hak belajar mereka di tengah segala keterbatasan. Salah satu mahakarya sastra Indonesia paling inspiratif.',
                'price' => 89000,
                'stock' => 18,
                'cover_image' => null,
                'genres' => ['Fiksi & Sastra'],
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'description' => 'Buku pertama dari Tetralogi Buru. Mengisahkan Minke, pemuda pribumi yang tercerahkan di tengah pergulatan kolonialisme Belanda dan cintanya pada Annelies Mellema.',
                'price' => 135000,
                'stock' => 20,
                'cover_image' => null,
                'genres' => ['Fiksi & Sastra', 'Biografi & Memoar'],
            ],
            [
                'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author' => 'Yuval Noah Harari',
                'description' => 'Bagaimana spesies kera yang tak signifikan bisa menjadi penguasa planet Bumi? Eksplorasi mendalam tentang sejarah biologis, revolusi kognitif, agrikultur, dan masa depan manusia.',
                'price' => 155000,
                'stock' => 15,
                'cover_image' => null,
                'genres' => ['Sains & Teknologi', 'Fiksi & Sastra'],
            ],
            [
                'title' => 'Cantik Itu Luka',
                'author' => 'Eka Kurniawan',
                'description' => 'Novel realisme magis kelas dunia yang menceritakan Dewi Ayu dan keempat putrinya di kota fiktif Halimunda, menelusuri sejarah kelam masa kolonial hingga pasca kemerdekaan.',
                'price' => 125000,
                'stock' => 12,
                'cover_image' => null,
                'genres' => ['Fiksi & Sastra'],
            ],
            [
                'title' => 'Rich Dad Poor Dad: Apa yang Diajarkan Orang Kaya pada Anak-Anak Mereka',
                'author' => 'Robert T. Kiyosaki',
                'description' => 'Buku literasi keuangan terlaris sepanjang masa. Mengajarkan perbedaan pola pikir aset dan liabilitas serta bagaimana membuat uang bekerja untuk Anda.',
                'price' => 78000,
                'stock' => 30,
                'cover_image' => null,
                'genres' => ['Bisnis & Finansial'],
            ],
            [
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'description' => 'Novel memikat dan menyentuh tentang para aktivis mahasiswa 1998 yang diculik dan dihilangkan, serta perjuangan keluarga yang ditinggalkan tanpa kepastian kabar.',
                'price' => 110000,
                'stock' => 25,
                'cover_image' => null,
                'genres' => ['Fiksi & Sastra', 'Misteri & Thriller'],
            ],
            [
                'title' => 'Hujan',
                'author' => 'Tere Liye',
                'description' => 'Novel fiksi ilmiah romantis tentang persahabatan, cinta, melupakan kenangan masa lalu, dan pengorbanan di tengah bencana alam dunia masa depan tahun 2042.',
                'price' => 88000,
                'stock' => 22,
                'cover_image' => null,
                'genres' => ['Fiksi & Sastra', 'Romance', 'Fantasi & Sci-Fi'],
            ],
            [
                'title' => 'Dune (Bahasa Indonesia)',
                'author' => 'Frank Herbert',
                'description' => 'Masterpiece sains fiksi pemenang Penghargaan Hugo & Nebula. Kisah Paul Atreides di planet padang pasir Arrakis yang berbahaya demi mengendalikan rempah rempah Melange.',
                'price' => 175000,
                'stock' => 10,
                'cover_image' => null,
                'genres' => ['Fantasi & Sci-Fi'],
            ],
            [
                'title' => 'Gadis Kretek',
                'author' => 'Ratih Kumala',
                'description' => 'Kisah keluarga pemilik pabrik kretek di Jawa Tengah dan pencarian sosok misterius bernama Jeng Yah di masa lalu. Kaya akan budaya dan sejarah tembakau nusantara.',
                'price' => 85000,
                'stock' => 16,
                'cover_image' => null,
                'genres' => ['Fiksi & Sastra', 'Romance'],
            ],
            [
                'title' => 'Bicara Itu Ada Seninya: Rahasia Komunikasi yang Efektif',
                'author' => 'Oh Su Hyang',
                'description' => 'Pakar komunikasi asal Korea Selatan membagikan teknik bernegosiasi, membujuk, dan berbicara di depan umum secara santun, memikat, dan meyakinkan lawan bicara.',
                'price' => 77000,
                'stock' => 40,
                'cover_image' => null,
                'genres' => ['Pengembangan Diri'],
            ],
            [
                'title' => 'Sherlock Holmes: Koleksi Kasus Pilihan',
                'author' => 'Sir Arthur Conan Doyle',
                'description' => 'Petualangan detektif legendaris 221B Baker Street dan Dr. John Watson dalam memecahkan teka-teki kriminal rumit menggunakan kemampuan deduksi yang tajam.',
                'price' => 95000,
                'stock' => 14,
                'cover_image' => null,
                'genres' => ['Misteri & Thriller'],
            ],
            [
                'title' => 'Steve Jobs: Biografi Resmi',
                'author' => 'Walter Isaacson',
                'description' => 'Biografi komprehensif pendiri Apple berdasarkan lebih dari empat puluh wawancara eksklusif dengan Steve Jobs, keluarga, teman, pesaing, dan koleganya.',
                'price' => 195000,
                'stock' => 8,
                'cover_image' => null,
                'genres' => ['Biografi & Memoar', 'Bisnis & Finansial', 'Sains & Teknologi'],
            ],
        ];

        // Kosongkan buku lama (dan relasi genre_book) agar data bersih
        DB::table('book_genre')->truncate();
        DB::table('order_items')->truncate(); // order dummy dikosongkan agar FK konsisten
        Book::truncate();

        foreach ($books as $data) {
            $genreNames = $data['genres'];
            unset($data['genres']);

            $book = Book::create($data);

            // Pasangkan genre
            $genreIds = [];
            foreach ($genreNames as $gName) {
                if (isset($genreModels[$gName])) {
                    $genreIds[] = $genreModels[$gName]->id;
                }
            }
            $book->genres()->sync($genreIds);
        }
    }
}
