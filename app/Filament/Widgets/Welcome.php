<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Illuminate\Contracts\Support\Htmlable;

class Welcome extends Widget
{
    protected static string $view = 'filament.widgets.welcome-widget';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $quotes = [
            "Bertakwalah kepada Allah di manapun engkau berada. - HR. Tirmidzi no. 1987",
            "Barang siapa yang menunjukkan kepada kebaikan, maka ia akan mendapatkan pahala seperti orang yang mengerjakannya. - HR. Muslim no. 1893",
            "Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lainnya. - HR. Ahmad 5/167",
            "Janganlah kamu bersedih, sesungguhnya Allah bersama kita. - QS. At-Taubah: 40",
            "Dan bersabarlah, karena sesungguhnya Allah tidak menyia-nyiakan pahala orang yang berbuat kebaikan. - QS. Hud: 115",
            "Ilmu tanpa amal adalah kegilaan, dan amal tanpa ilmu adalah kesia-siaan. - Imam Al-Ghazali",
            "Bekerjalah untuk duniamu seakan-akan kamu akan hidup selamanya, dan beramallah untuk akhiratmu seakan-akan kamu akan mati besok. - Ali bin Abi Thalib",
            "Siapa yang memperbaiki hubungannya dengan Allah, maka Allah akan memperbaiki hubungannya dengan manusia. - Ibnul Qayyim",
            "Perbanyaklah mengingat kematian, karena ia akan membersihkan dosa dan membuat zuhud terhadap dunia. - HR. At-Tirmidzi no. 2307",
            "Tinggalkanlah apa yang meragukanmu kepada apa yang tidak meragukanmu. - HR. Tirmidzi no. 2518",
            "Allah tidak membebani seseorang melainkan sesuai dengan kesanggupannya. - QS. Al-Baqarah: 286",
            "Kemenangan itu bersama kesabaran, jalan keluar bersama kesempitan, dan kemudahan bersama kesulitan. - HR. Ahmad",
            "Hati yang bersih adalah hati yang kosong dari dendam, hasad, dan kebencian. - Ulama Salaf",
            "Orang yang paling cerdas adalah yang paling banyak mengingat kematian dan paling siap menghadapinya. - HR. Ibnu Majah no. 4259",
            "Bila kamu tidak sanggup menahan lelahnya belajar, maka kamu harus sanggup menahan perihnya kebodohan. - Imam Syafi’i",
            "Amalan yang paling dicintai Allah adalah yang terus menerus walaupun sedikit. - HR. Bukhari no. 6465",
            "Jangan iri hati kepada orang lain, karena iri hati menghapus kebaikan sebagaimana api memakan kayu bakar. - HR. Abu Dawud",
            "Tiada amal yang lebih berat di timbangan kecuali akhlak yang mulia. - HR. Abu Dawud",
            "Shalat adalah tiang agama, barang siapa menegakkannya berarti ia telah menegakkan agama. - HR. Thabrani",
            "Setiap kebaikan adalah sedekah. - HR. Bukhari dan Muslim",
            "Cinta dunia adalah pangkal segala kesalahan. - HR. Baihaqi",
            "Tidak sempurna iman seseorang hingga ia mencintai saudaranya sebagaimana ia mencintai dirinya sendiri. - HR. Bukhari dan Muslim",
            "Jangan meremehkan amal kebaikan sekecil apapun. - HR. Muslim no. 2626",
            "Sesungguhnya bersama kesulitan ada kemudahan. - QS. Al-Insyirah: 6",
            "Sesungguhnya Allah mencintai orang-orang yang bertaubat. - QS. Al-Baqarah: 222",
            "Kebersihan adalah sebagian dari iman. - HR. Muslim no. 223",
            "Kejujuran membawa kepada kebaikan, dan kebaikan membawa ke surga. - HR. Bukhari dan Muslim",
            "Senyummu kepada saudaramu adalah sedekah. - HR. Tirmidzi no. 1956",
            "Takutlah kamu kepada doa orang yang terzalimi, karena tidak ada penghalang antara doa itu dengan Allah. - HR. Bukhari",
            "Lakukan yang terbaik, dan serahkan hasilnya kepada Allah. - QS. Al-Imran: 159",
            "Jadikan sabar dan salat sebagai penolongmu. - QS. Al-Baqarah: 45",
            "Orang yang paling berat ujiannya adalah para Nabi, kemudian yang shalih dan seterusnya. - HR. Tirmidzi no. 2398",
            "Doa adalah senjata orang beriman. - HR. Al-Hakim",
            "Zuhudlah terhadap dunia, maka Allah akan mencintaimu. - HR. Ibnu Majah no. 4102",
            "Seseorang akan dikumpulkan bersama siapa yang ia cintai. - HR. Bukhari dan Muslim",
            "Barang siapa yang menjaga lisannya, maka Allah akan menutupi aibnya. - HR. Thabrani",
            "Allah menilai kalian dari hati dan amal kalian, bukan dari rupa dan harta kalian. - HR. Muslim no. 2564",
            "Barang siapa menempuh jalan mencari ilmu, Allah mudahkan jalannya ke surga. - HR. Muslim no. 2699",
            "Hiduplah di dunia seakan-akan kamu adalah orang asing atau musafir. - HR. Bukhari no. 6416",
            "Ketenangan tidak datang dari harta, tetapi dari hati yang dekat dengan Allah. - Ulama Salaf",
            "Diam adalah hikmah, namun sedikit orang yang melakukannya. - Luqmanul Hakim",
            "Allah Maha Lembut kepada hamba-Nya. - QS. Asy-Syura: 19",
            "Perbanyaklah istighfar karena ia membuka pintu rezeki dan keberkahan. - HR. Ahmad",
        ];
        
        return [
            'user' => Filament::auth()->user(),
            'quote' => $quotes[array_rand($quotes)],
        ];
    }
}