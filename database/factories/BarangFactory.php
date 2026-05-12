<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Barang>
 */
class BarangFactory extends Factory
{
    private static int $productIndex = 0;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $harga_beli = $this->faker->numberBetween(15, 40) * 1000;
        $harga_jual = $harga_beli + $this->faker->randomElement([5000, 10000]);

        $products = [
            ['nama' => 'Fiesta Chicken Nugget', 'kategori' => 1, 'deskripsi' => 'Nugget ayam berkualitas dari Fiesta dengan potongan daging ayam pilihan, dibalut tepung renyah yang cocok untuk camilan keluarga sehari-hari.'],
            ['nama' => 'So Good Chicken Nugget', 'kategori' => 1, 'deskripsi' => 'Nugget ayam So Good yang terbuat dari daging ayam asli pilihan, kaya protein dan praktis disajikan untuk bekal anak maupun lauk di rumah.'],
            ['nama' => 'Champ Sosis Ayam', 'kategori' => 1, 'deskripsi' => 'Sosis ayam Champ dengan cita rasa gurih yang disukai anak-anak, bisa digoreng, direbus, atau dipanggang sesuai selera.'],
            ['nama' => 'Kanzler Chicken Nugget', 'kategori' => 1, 'deskripsi' => 'Chicken nugget premium dari Kanzler dengan daging ayam berkualitas tinggi, tekstur lembut di dalam dan renyah di luar.'],
            ['nama' => 'Fiesta Karaage', 'kategori' => 1, 'deskripsi' => 'Ayam karaage ala Jepang dari Fiesta yang bumbu meresap sempurna, tinggal goreng 3 menit untuk hasil renyah maksimal.'],
            ['nama' => 'Sunny Gold Chicken Stick', 'kategori' => 1, 'deskripsi' => 'Stik ayam Sunny Gold berbentuk memanjang yang praktis, cocok untuk camilan anak-anak dan bekal sekolah.'],
            ['nama' => 'Fiesta Spicy Wing', 'kategori' => 1, 'deskripsi' => 'Sayap ayam pedas dari Fiesta yang dibumbui rempah pilihan, menghasilkan cita rasa pedas gurih yang menggugah selera.'],
            ['nama' => 'Belfoods Nugget Ceria', 'kategori' => 1, 'deskripsi' => 'Nugget ayam Belfoods dengan bentuk lucu yang disukai anak-anak, terbuat dari daging ayam pilihan dan bernutrisi.'],
            ['nama' => 'Kanzler Sosis Singles', 'kategori' => 3, 'deskripsi' => 'Sosis sapi premium Kanzler dalam kemasan individual yang praktis, cocok untuk sarapan cepat atau camilan kapan saja.'],
            ['nama' => 'Bakso Kenzler', 'kategori' => 3, 'deskripsi' => 'Bakso sapi premium Kenzler dengan tekstur kenyal dan rasa daging sapi yang kuat, ideal untuk kuah bakso atau tumisan.'],
            ['nama' => 'Bernardi Bakso Sapi', 'kategori' => 3, 'deskripsi' => 'Bakso sapi Bernardi yang dibuat dari daging sapi pilihan, bertekstur kenyal dan cocok untuk berbagai jenis masakan.'],
            ['nama' => 'Vigo Sapi Panggang', 'kategori' => 3, 'deskripsi' => 'Olahan sapi panggang siap saji dari Vigo dengan bumbu spesial, praktis disajikan sebagai lauk makan sehari-hari.'],
            ['nama' => 'Cedea Dumpling Cheese', 'kategori' => 2, 'deskripsi' => 'Dumpling isi keju dari Cedea dengan kulit tipis yang lembut, menghadirkan sensasi keju leleh yang creamy di setiap gigitan.'],
            ['nama' => 'Minaku Bola Lobster', 'kategori' => 2, 'deskripsi' => 'Bola lobster Minaku premium dari olahan seafood pilihan, cocok untuk hotpot, sup, atau digoreng sebagai camilan mewah.'],
            ['nama' => 'Cedea Fish Tofu', 'kategori' => 2, 'deskripsi' => 'Tahu ikan premium dari Cedea yang lembut dan gurih, dibuat dari surimi ikan berkualitas tinggi untuk sajian steamboat.'],
            ['nama' => 'Golden Farm French Fries', 'kategori' => 4, 'deskripsi' => 'Kentang goreng beku Golden Farm dengan potongan crinkle cut yang renyah, cocok sebagai pendamping burger atau snack.'],
            ['nama' => 'McCain Hash Brown', 'kategori' => 4, 'deskripsi' => 'Hash brown kentang McCain yang renyah di luar dan lembut di dalam, pilihan sempurna untuk sarapan bergaya Western.'],
            ['nama' => 'Banzai Dimsum Ayam', 'kategori' => 5, 'deskripsi' => 'Dimsum ayam siap saji dari Banzai dengan isian daging ayam yang berlimpah, tinggal kukus 10 menit untuk hasil optimal.'],
            ['nama' => 'So Nice Sosis Siap Makan', 'kategori' => 5, 'deskripsi' => 'Sosis ayam siap makan dari So Nice yang bisa langsung dinikmati tanpa dimasak, praktis untuk camilan on-the-go.'],
            ['nama' => 'Fiesta Ready Meal Nasi Goreng', 'kategori' => 5, 'deskripsi' => 'Nasi goreng siap saji beku dari Fiesta, cukup panaskan di microwave 3 menit untuk menikmati nasi goreng lezat kapan saja.'],
        ];

        $product = $products[self::$productIndex % count($products)];
        self::$productIndex++;

        $namaGambar = str_replace(' ', '-', $product['nama']) . '.jpg';

        return [
            'kategori_id' => $product['kategori'],
            'nama_barang' => $product['nama'],
            'foto_barang' => 'barang/' . $namaGambar,
            'jumlah_stok' => $this->faker->randomElement([0, 20, 30, 40, 50, 75, 100]),
            'stok_minimum' => $this->faker->numberBetween(10, 30),
            'satuan' => $this->faker->randomElement(['pcs', 'pack', 'box']),
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'berat_ukuran' => $this->faker->randomElement([200, 250, 300, 400, 500, 750, 1000]),
            'lokasi_simpan' => 'Freezer '.$this->faker->randomElement(['A', 'B', 'C', 'D']).'-'.$this->faker->numberBetween(1, 10),
            'deskripsi' => $product['deskripsi'],
        ];
    }
}
