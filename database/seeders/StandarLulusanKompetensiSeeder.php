<?php

namespace Database\Seeders;

use App\Models\StandarLulusan\StandarLulusanKompetensi as StandarLulusanStandarLulusanKompetensi;
use Illuminate\Database\Seeder;

class StandarLulusanKompetensiSeeder extends Seeder
{
    public function run()
    {
        $data = [

            // ------------------ 1. Aqidah ------------------
            ['id' => '1.1', 'standar_lulusan_kategori_id' => 1, 'kompetensi' => 'Menghafal, memahami dan mengimani rukun Islam dan rukun Iman'],
            ['id' => '1.2', 'standar_lulusan_kategori_id' => 1, 'kompetensi' => 'Menghafal dan memahami Asmaul Husna'],
            ['id' => '1.3', 'standar_lulusan_kategori_id' => 1, 'kompetensi' => 'Mengenal dan merasakan pengawasan Allah SWT'],
            ['id' => '1.4', 'standar_lulusan_kategori_id' => 1, 'kompetensi' => 'Membiasakan mengucapkan kalimat tayibah dalam kehidupan'],
            ['id' => '1.5', 'standar_lulusan_kategori_id' => 1, 'kompetensi' => 'Membiasakan ikhlas dalam beramal'],

            // ------------------ 2. Ibadah ------------------
            ['id' => '2.1', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Mampu berwudu dengan benar'],
            ['id' => '2.2', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Mampu azan dan ikamah'],
            ['id' => '2.3', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Terbiasa salat 5 waktu dengan tertib'],
            ['id' => '2.4', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Bersemangat dalam salat berjemaah'],
            ['id' => '2.5', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Membiasakan diri salat sunah rawatib'],
            ['id' => '2.6', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Mengenal dan berlatih salat duha qiyamullail'],
            ['id' => '2.7', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Membiasakan diri berzikir kepada Allah Swt.'],
            ['id' => '2.8', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Mampu membaca Al-Quran dengan tartil'],
            ['id' => '2.9', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Melatih dan membiasakan diri puasa di bulan Ramadan'],
            ['id' => '2.10', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Mengenalkan puasa sunah'],
            ['id' => '2.13', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Membiasakan berinfak'],
            ['id' => '2.15', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Berlatih membaca zikir setelah salat'],
            ['id' => '2.16', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Terbiasa menyebarkan dan menjawab salam'],
            ['id' => '2.18', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Membiasakan diri membantu orang yang terkena musibah'],
            ['id' => '2.19', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Belajar mengajak kebaikan dan mencegah keburukan'],
            ['id' => '2.21', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Membiasakan diri menutup aurat'],
            ['id' => '2.22', 'standar_lulusan_kategori_id' => 2, 'kompetensi' => 'Berlatih berdoa dalam setiap aktivitas'],

            // ------------------ 3. Akhlak (Berkepribadian) ------------------
            ['id' => '3.1', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Mengenal konsep diri dengan benar'],
            ['id' => '3.2', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Mengenal dan berlatih bersikap percaya diri yang berlandaskan nilai-nilai kebenaran'],
            ['id' => '3.3', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih menunjukkan rasa malu untuk berbuat kesalahan atau dosa'],
            ['id' => '3.4', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih bersikap tawadu dan menghormati orang lain'],
            ['id' => '3.5', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih sikap pemberani dalam menyampaikan nilai-nilai kebenaran'],
            ['id' => '3.6', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih sikap qonaah dalam kehidupan sehari-hari'],
            ['id' => '3.7', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih menepati janji kepada orang lain'],
            ['id' => '3.8', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih berfikir positif kepada orang lain'],
            ['id' => '3.9', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih memperhatikan adab berbicara kepada orang lain'],
            ['id' => '3.10', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih menghindari perilaku gibah'],
            ['id' => '3.11', 'standar_lulusan_kategori_id' => 3, 'kompetensi' => 'Berlatih menyambung tali persaudaraan (silaturahim)'],

            // ------------------ 4. Sikap Disiplin ------------------
            ['id' => '4.1', 'standar_lulusan_kategori_id' => 4, 'kompetensi' => 'Membiasakan hadir di sekolah tepat waktu'],
            ['id' => '4.2', 'standar_lulusan_kategori_id' => 4, 'kompetensi' => 'Membiasakan diri menghargai aturan yang ada'],
            ['id' => '4.3', 'standar_lulusan_kategori_id' => 4, 'kompetensi' => 'Membiasakan belajar dengan baik dan memanfaatkan waktu dengan maksimal'],
            ['id' => '4.4', 'standar_lulusan_kategori_id' => 4, 'kompetensi' => 'Membiasakan hidup rapi dan menjaga barang miliknya'],
            ['id' => '4.5', 'standar_lulusan_kategori_id' => 4, 'kompetensi' => 'Menjaga adab pergaulan lawan jenis dalam Islam'],
            ['id' => '4.6', 'standar_lulusan_kategori_id' => 4, 'kompetensi' => 'Belajar mengendalikan emosi'],

            // ------------------ 5. Al-Qur’an ------------------
            ['id' => '5.1', 'standar_lulusan_kategori_id' => 5, 'kompetensi' => 'Mampu membaca Al-Quran dengan memperhatikan kaidah ilmu tajwid'],
            ['id' => '5.2', 'standar_lulusan_kategori_id' => 5, 'kompetensi' => 'Menghafal Al-Quran juz 30'],

            // ------------------ 6. Wawasan ------------------
            ['id' => '6.1', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Menghafal penggalan Hadis Arbain'],
            ['id' => '6.2', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Menghafal kata-kata hikmah'],
            ['id' => '6.6', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Mengenal pahlawan muslim Indonesia'],
            ['id' => '6.7', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Mengenal sirah nabi yang bergelar ululazmi'],
            ['id' => '6.8', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Mengenal dan berlatih mengamalkan fikih taharah'],
            ['id' => '6.9', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Membaca dan menulis teks bahasa Arab dan Inggris sederhana'],
            ['id' => '6.10', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Membuat laporan percobaan sederhana'],
            ['id' => '6.11', 'standar_lulusan_kategori_id' => 6, 'kompetensi' => 'Memahami dan membiasakan adab-adab makan'],

            // ------------------ 7. Life Skill ------------------
            ['id' => '7.1', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Memahami dan mengonsumsi makanan dan minuman yang halal serta baik dan menjauhi yang haram'],
            ['id' => '7.2', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Membiasakan makan pada waktunya'],
            ['id' => '7.3', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Mampu menyajikan makanan secara mandiri'],
            ['id' => '7.4', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Membersihkan peralatan makan dan tempatnya'],
            ['id' => '7.5', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Memahami ciri-ciri badan sehat'],
            ['id' => '7.6', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Mengenal bahaya rokok, minuman keras dan narkoba serta menjauhinya'],
            ['id' => '7.7', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Menjaga kebersihan lingkungan'],
            ['id' => '7.9', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Berlatih merawat diri dan menjaga penampilan'],
            ['id' => '7.10', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Membiasakan tidur lebih awal dan bangun sebelum fajar'],
            ['id' => '7.11', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Membiasakan olahraga secara teratur'],
            ['id' => '7.13', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Mampu melayani diri sendiri'],
            ['id' => '7.14', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Berlatih menyelesaikan tugas tanpa bantuan orang lain'],
            ['id' => '7.15', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Mampu mengelola uang saku harian dengan baik'],
            ['id' => '7.17', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Membangun jiwa enterpreuneurship'],
            ['id' => '7.18', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Berlatih menabung'],
            ['id' => '7.19', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Berlatih menghasilkan uang dari usaha sendiri'],
            ['id' => '7.20', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Mengenalkan produk dalam negeri'],
            ['id' => '7.21', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Belajar mengungkapkan ide/gagasan dan wawasan'],
            ['id' => '7.22', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Belajar mempresentasikan hasil pembelajaran'],
            ['id' => '7.24', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Disiplin dan memegang teguh norma dan aturan kelompok'],
            ['id' => '7.28', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Memiliki peran dalam kegiatan peduli sosial di sekolah dan rumah'],
            ['id' => '7.30', 'standar_lulusan_kategori_id' => 7, 'kompetensi' => 'Belajar berjualan dalam event sekolah'],

        ];


        foreach ($data as $item) {
            StandarLulusanStandarLulusanKompetensi::create($item);
        }
    }
}
