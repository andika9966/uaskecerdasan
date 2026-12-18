<?php
namespace Database\Seeders;

use App\Models\{Feedback,Material,Question};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['title'=>'Kata Sandi Aman','slug'=>'kata-sandi-aman','category'=>'Bab 1','level'=>'dasar','duration_minutes'=>8,'summary'=>'Cara membuat kombinasi sandi yang kuat dan tidak mudah ditebak orang lain.','icon'=>'lock','color'=>'blue','content'=>'<h2>Penjelasan</h2><p>Kata sandi melindungi akun dan informasi pribadi. Buat kombinasi panjang, unik, serta tidak mudah ditebak berdasarkan informasi umum seperti nama atau tanggal lahir.</p><h2>Contoh Kasus</h2><p>Jika satu kata sandi dipakai di banyak akun, kebocoran di satu layanan dapat membahayakan akun lainnya.</p><h2>Tips Aman</h2><p>Gunakan kata sandi berbeda untuk setiap akun. Jangan bagikan kata sandi atau kode OTP, dan aktifkan verifikasi dua langkah.</p>'],
            ['title'=>'Mengenali Phishing','slug'=>'mengenali-phishing','category'=>'Bab 2','level'=>'sedang','duration_minutes'=>10,'summary'=>'Waspada tautan palsu dan pesan penipuan yang mengatasnamakan sekolah atau dinas.','icon'=>'phishing','color'=>'orange','content'=>'<h2>Penjelasan</h2><p>Phishing adalah upaya penipuan digital di mana pelaku menyamar sebagai pihak tepercaya—seperti guru, sekolah, atau instansi resmi—untuk mencuri kata sandi, kode OTP, atau data pribadi korban melalui tautan palsu.</p><h2>Contoh Kasus</h2><p><strong>Waspada!</strong> Skenario pesan WhatsApp palsu yang beredar di kalangan pelajar SMP di Gorontalo:</p><blockquote>+62 852-9914-XXXX (Mengaku Dinas Pendidikan Gorontalo)<br>“Selamat siang Adik-adik SMP Kota Gorontalo. Akun e-learning sekolah akan diblokir hari ini. Segera verifikasi ulang dengan klik tautan berikut dan masukkan username serta kata sandi akun belajarmu dalam 15 menit: bit.ly/verifikasi-gorontalo-edu”</blockquote><h2>Tanda-tanda Phishing</h2><ul><li>Pengirim memakai nomor pribadi tak dikenal namun mengaku pihak sekolah atau dinas.</li><li>Mendesak korban agar bertindak cepat (contoh: “akun diblokir dalam 15 menit”).</li><li>Meminta kata sandi atau kode rahasia melalui tautan singkat yang mencurigakan.</li></ul><h2>Tips Aman</h2><p>Sekolah dan guru Informatika tidak pernah meminta kata sandi lewat WhatsApp. Selalu konfirmasi langsung ke wali kelas atau guru sebelum mengeklik tautan.</p>'],
            ['title'=>'Privasi & Perilaku Aman','slug'=>'privasi-perilaku-aman','category'=>'Bab 3','level'=>'dasar','duration_minutes'=>9,'summary'=>'Melindungi data pribadi, lokasi, dan etika berkomunikasi di media sosial.','icon'=>'verified_user','color'=>'green','content'=>'<h2>Penjelasan</h2><p>Data pribadi seperti alamat, lokasi, nomor telepon, kata sandi, dan identitas sekolah perlu dijaga. Jejak yang dibagikan di media sosial dapat tersimpan dan tersebar luas.</p><h2>Contoh Kasus</h2><p>Foto kartu pelajar yang diunggah lengkap dengan nama dan nomor identitas bisa digunakan orang lain untuk menyamar.</p><h2>Tips Aman</h2><p>Tinjau pengaturan privasi, batasi informasi yang dibagikan, minta izin sebelum mengunggah foto teman, dan bersikap sopan saat berkomunikasi.</p>'],
            ['title'=>'Tantangan Keamanan Digital','slug'=>'tantangan-keamanan-digital','category'=>'Pengayaan','level'=>'lanjutan','duration_minutes'=>15,'summary'=>'Terapkan prinsip keamanan digital pada skenario yang lebih kompleks.','icon'=>'shield','color'=>'blue','content'=>'<h2>Verifikasi berlapis</h2><p>Periksa identitas pengirim lewat kanal resmi yang berbeda. Domain yang mirip dan pesan mendesak bisa menjadi tanda penipuan.</p><h2>Respons insiden</h2><p>Jika terlanjur mengeklik tautan, jangan isi data, tutup halaman, ganti kata sandi lewat aplikasi resmi, dan beri tahu guru atau orang tua.</p><h2>Berpikir kritis</h2><p>Kenali konteks, tujuan permintaan, dan dampaknya sebelum membagikan data atau meneruskan pesan.</p>'],
        ];
        foreach ($materials as $material) Material::updateOrCreate(['slug'=>$material['slug']], $material);

        $sets = [
            'Kata Sandi Aman' => [
                ['Apa ciri kata sandi yang kuat?',['Nama dan tanggal lahir','Kombinasi panjang dan sulit ditebak','Kata “password”','Nama sekolah'],'B'],
                ['Mengapa sebaiknya kata sandi tiap akun berbeda?',['Supaya lebih mudah dibagikan','Agar jika satu akun bocor, akun lain tetap terlindungi','Agar internet lebih cepat','Supaya tidak perlu mengunci ponsel'],'B'],
                ['Informasi mana yang sebaiknya tidak dipakai sebagai kata sandi?',['Gabungan kata acak','Frasa panjang unik','Tanggal lahir dan nama lengkap','Kombinasi karakter yang tidak umum'],'C'],
                ['Teman meminta kata sandimu untuk membantu masuk akun. Apa yang kamu lakukan?',['Memberikan kata sandi lewat chat','Menolak dan tidak membagikan kata sandi','Mengirim kata sandi sementara','Mengunggahnya ke grup kelas'],'B'],
                ['Apa manfaat verifikasi dua langkah?',['Menambah lapisan keamanan saat masuk akun','Membuat semua akun memakai sandi sama','Menghapus riwayat internet','Mempercepat pengisian baterai'],'A'],
            ],
            'Mengenali Phishing' => [
                ['Pesan mengabarkan akun sekolah akan diblokir dan meminta kata sandi melalui tautan. Apa langkah aman?',['Segera masukkan kata sandi','Teruskan tautan ke teman','Periksa lewat guru atau kanal resmi sekolah','Balas dengan kode OTP'],'C'],
                ['Putri menerima pesan WhatsApp dari nomor tak dikenal yang mengaku sebagai Panitia Lomba Informatika SMP Kota Gorontalo. Pesan itu meminta Putri mengeklik tautan singkat dan memasukkan kata sandi akun e-learning sekolah. Apa tindakan paling aman?',['Segera mengisi kata sandi agar tidak tertinggal pendaftaran lomba.','Abaikan tautan tersebut dan konfirmasi langsung ke guru Informatika di sekolah.','Meneruskan pesan tersebut ke grup kelas VII-A agar teman lain ikut mengisi.','Membuka tautan terlebih dahulu lalu memasukkan kata sandi cadangan.'],'B'],
                ['Apa tanda umum pesan phishing?',['Pesan dari guru yang sudah diverifikasi','Permintaan mendesak untuk membuka tautan dan memasukkan data','Pengumuman di situs resmi sekolah','Pesan tanpa tautan atau permintaan data'],'B'],
                ['Bagaimana memeriksa tautan yang mencurigakan?',['Klik lalu lihat apa yang terjadi','Masukkan kata sandi untuk menguji','Periksa alamat domain tanpa membuka dan konfirmasi ke sumber resmi','Kirim tautan ke grup kelas'],'C'],
                ['Mengapa kode OTP tidak boleh diberikan kepada pengirim pesan?',['OTP dapat dipakai untuk mengambil alih akses akun','OTP adalah nama pengguna','OTP membuat ponsel lambat','OTP hanya berlaku untuk guru'],'A'],
            ],
            'Privasi Digital' => [
                ['Informasi apa yang sebaiknya dibatasi saat membagikan unggahan publik?',['Alamat rumah dan lokasi saat ini','Foto pemandangan umum','Ulasan buku','Gambar tanpa identitas pribadi'],'A'],
                ['Sebuah aplikasi meminta akses lokasi terus-menerus, padahal tidak diperlukan. Apa yang sebaiknya dilakukan?',['Izinkan semua akses','Tinjau dan batasi izin melalui pengaturan perangkat','Bagikan lokasi ke teman','Matikan kunci layar'],'B'],
                ['Sebelum mengunggah foto teman, apa kebiasaan yang baik?',['Unggah tanpa memberi tahu','Minta izin terlebih dahulu','Tambahkan alamat rumah','Kirim ke semua grup'],'B'],
                ['Apa yang sebaiknya dilakukan ketika melihat perundungan di grup kelas?',['Ikut menyebarkan pesan','Membalas dengan hinaan','Simpan bukti dengan aman dan laporkan ke guru tepercaya','Unggah ulang ke media sosial'],'C'],
                ['Mengapa perlu memeriksa pengaturan privasi media sosial?',['Agar tahu siapa yang dapat melihat informasi dan unggahanmu','Supaya kata sandi bisa dilihat teman','Untuk menghapus semua aplikasi','Agar pesan otomatis diteruskan'],'A'],
            ],
        ];
        $number=1;
        foreach ($sets as $topic=>$items) foreach ($items as [$question,$options,$answer]) {
            $choices=[]; foreach (['A','B','C','D'] as $index=>$letter) $choices[$letter]=$options[$index];
            Question::updateOrCreate(['question'=>$question], ['options'=>$choices,'answer_key'=>$answer,'explanation'=>'Pilih tindakan yang menjaga informasi pribadi dan konfirmasi melalui sumber resmi.','topic'=>$topic]);
            $number++;
        }

        if (Feedback::count() === 0) for ($i=1; $i<=10; $i++) Feedback::create([
            'respondent_name'=>'Responden Demo '.$i,'role'=>$i<=8?'Siswa':'Guru',
            'ease_rating'=>[4,5,4,4,5,3,4,5,4,5][$i-1], 'visual_rating'=>[5,4,4,5,4,4,5,4,4,5][$i-1],
            'usefulness_rating'=>[4,5,5,4,4,4,5,5,4,5][$i-1], 'comprehension_rating'=>[4,5,4,4,5,3,4,5,4,5][$i-1],
            'reuse_rating'=>[5,4,5,4,5,4,4,5,4,5][$i-1], 'comments'=>'Data contoh untuk demonstrasi uji usability.'
        ]);
    }
}
