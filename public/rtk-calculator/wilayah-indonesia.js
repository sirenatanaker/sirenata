/* ═══════════════════════════════════════════════════════════════════
   Daftar provinsi & kabupaten/kota Indonesia (38 provinsi, 514 kab/kota:
   416 kabupaten + 98 kota), urut kode wilayah Kemendagri. Dipakai tombol
   "Unduh template Excel" untuk mengisi baris Kabupaten/Kota di template.
   Hanya daftar nama — tidak dipakai menghitung.
   ═══════════════════════════════════════════════════════════════════ */
(function () {
  const k = s => s.split('|').map(n => 'Kabupaten ' + n);
  const kt = s => s.split('|').map(n => 'Kota ' + n);
  window.RTK_WILAYAH = [
    { provinsi: 'Aceh', wilayah: k('Simeulue|Aceh Singkil|Aceh Selatan|Aceh Tenggara|Aceh Timur|Aceh Tengah|Aceh Barat|Aceh Besar|Pidie|Bireuen|Aceh Utara|Aceh Barat Daya|Gayo Lues|Aceh Tamiang|Nagan Raya|Aceh Jaya|Bener Meriah|Pidie Jaya')
        .concat(kt('Banda Aceh|Sabang|Langsa|Lhokseumawe|Subulussalam')) },
    { provinsi: 'Sumatera Utara', wilayah: k('Nias|Mandailing Natal|Tapanuli Selatan|Tapanuli Tengah|Tapanuli Utara|Toba|Labuhanbatu|Asahan|Simalungun|Dairi|Karo|Deli Serdang|Langkat|Nias Selatan|Humbang Hasundutan|Pakpak Bharat|Samosir|Serdang Bedagai|Batu Bara|Padang Lawas Utara|Padang Lawas|Labuhanbatu Selatan|Labuhanbatu Utara|Nias Utara|Nias Barat')
        .concat(kt('Sibolga|Tanjungbalai|Pematangsiantar|Tebing Tinggi|Medan|Binjai|Padangsidimpuan|Gunungsitoli')) },
    { provinsi: 'Sumatera Barat', wilayah: k('Kepulauan Mentawai|Pesisir Selatan|Solok|Sijunjung|Tanah Datar|Padang Pariaman|Agam|Lima Puluh Kota|Pasaman|Solok Selatan|Dharmasraya|Pasaman Barat')
        .concat(kt('Padang|Solok|Sawahlunto|Padang Panjang|Bukittinggi|Payakumbuh|Pariaman')) },
    { provinsi: 'Riau', wilayah: k('Kuantan Singingi|Indragiri Hulu|Indragiri Hilir|Pelalawan|Siak|Kampar|Rokan Hulu|Bengkalis|Rokan Hilir|Kepulauan Meranti')
        .concat(kt('Pekanbaru|Dumai')) },
    { provinsi: 'Jambi', wilayah: k('Kerinci|Merangin|Sarolangun|Batang Hari|Muaro Jambi|Tanjung Jabung Timur|Tanjung Jabung Barat|Tebo|Bungo')
        .concat(kt('Jambi|Sungai Penuh')) },
    { provinsi: 'Sumatera Selatan', wilayah: k('Ogan Komering Ulu|Ogan Komering Ilir|Muara Enim|Lahat|Musi Rawas|Musi Banyuasin|Banyuasin|Ogan Komering Ulu Selatan|Ogan Komering Ulu Timur|Ogan Ilir|Empat Lawang|Penukal Abab Lematang Ilir|Musi Rawas Utara')
        .concat(kt('Palembang|Prabumulih|Pagar Alam|Lubuklinggau')) },
    { provinsi: 'Bengkulu', wilayah: k('Bengkulu Selatan|Rejang Lebong|Bengkulu Utara|Kaur|Seluma|Mukomuko|Lebong|Kepahiang|Bengkulu Tengah')
        .concat(kt('Bengkulu')) },
    { provinsi: 'Lampung', wilayah: k('Lampung Barat|Tanggamus|Lampung Selatan|Lampung Timur|Lampung Tengah|Lampung Utara|Way Kanan|Tulang Bawang|Pesawaran|Pringsewu|Mesuji|Tulang Bawang Barat|Pesisir Barat')
        .concat(kt('Bandar Lampung|Metro')) },
    { provinsi: 'Kepulauan Bangka Belitung', wilayah: k('Bangka|Belitung|Bangka Barat|Bangka Tengah|Bangka Selatan|Belitung Timur')
        .concat(kt('Pangkalpinang')) },
    { provinsi: 'Kepulauan Riau', wilayah: k('Karimun|Bintan|Natuna|Lingga|Kepulauan Anambas')
        .concat(kt('Batam|Tanjungpinang')) },
    { provinsi: 'DKI Jakarta', wilayah: k('Kepulauan Seribu')
        .concat(kt('Jakarta Selatan|Jakarta Timur|Jakarta Pusat|Jakarta Barat|Jakarta Utara')) },
    { provinsi: 'Jawa Barat', wilayah: k('Bogor|Sukabumi|Cianjur|Bandung|Garut|Tasikmalaya|Ciamis|Kuningan|Cirebon|Majalengka|Sumedang|Indramayu|Subang|Purwakarta|Karawang|Bekasi|Bandung Barat|Pangandaran')
        .concat(kt('Bogor|Sukabumi|Bandung|Cirebon|Bekasi|Depok|Cimahi|Tasikmalaya|Banjar')) },
    { provinsi: 'Jawa Tengah', wilayah: k('Cilacap|Banyumas|Purbalingga|Banjarnegara|Kebumen|Purworejo|Wonosobo|Magelang|Boyolali|Klaten|Sukoharjo|Wonogiri|Karanganyar|Sragen|Grobogan|Blora|Rembang|Pati|Kudus|Jepara|Demak|Semarang|Temanggung|Kendal|Batang|Pekalongan|Pemalang|Tegal|Brebes')
        .concat(kt('Magelang|Surakarta|Salatiga|Semarang|Pekalongan|Tegal')) },
    { provinsi: 'DI Yogyakarta', wilayah: k('Kulon Progo|Bantul|Gunungkidul|Sleman')
        .concat(kt('Yogyakarta')) },
    { provinsi: 'Jawa Timur', wilayah: k('Pacitan|Ponorogo|Trenggalek|Tulungagung|Blitar|Kediri|Malang|Lumajang|Jember|Banyuwangi|Bondowoso|Situbondo|Probolinggo|Pasuruan|Sidoarjo|Mojokerto|Jombang|Nganjuk|Madiun|Magetan|Ngawi|Bojonegoro|Tuban|Lamongan|Gresik|Bangkalan|Sampang|Pamekasan|Sumenep')
        .concat(kt('Kediri|Blitar|Malang|Probolinggo|Pasuruan|Mojokerto|Madiun|Surabaya|Batu')) },
    { provinsi: 'Banten', wilayah: k('Pandeglang|Lebak|Tangerang|Serang')
        .concat(kt('Tangerang|Cilegon|Serang|Tangerang Selatan')) },
    { provinsi: 'Bali', wilayah: k('Jembrana|Tabanan|Badung|Gianyar|Klungkung|Bangli|Karangasem|Buleleng')
        .concat(kt('Denpasar')) },
    { provinsi: 'Nusa Tenggara Barat', wilayah: k('Lombok Barat|Lombok Tengah|Lombok Timur|Sumbawa|Dompu|Bima|Sumbawa Barat|Lombok Utara')
        .concat(kt('Mataram|Bima')) },
    { provinsi: 'Nusa Tenggara Timur', wilayah: k('Sumba Barat|Sumba Timur|Kupang|Timor Tengah Selatan|Timor Tengah Utara|Belu|Alor|Lembata|Flores Timur|Sikka|Ende|Ngada|Manggarai|Rote Ndao|Manggarai Barat|Sumba Tengah|Sumba Barat Daya|Nagekeo|Manggarai Timur|Sabu Raijua|Malaka')
        .concat(kt('Kupang')) },
    { provinsi: 'Kalimantan Barat', wilayah: k('Sambas|Bengkayang|Landak|Mempawah|Sanggau|Ketapang|Sintang|Kapuas Hulu|Sekadau|Melawi|Kayong Utara|Kubu Raya')
        .concat(kt('Pontianak|Singkawang')) },
    { provinsi: 'Kalimantan Tengah', wilayah: k('Kotawaringin Barat|Kotawaringin Timur|Kapuas|Barito Selatan|Barito Utara|Sukamara|Lamandau|Seruyan|Katingan|Pulang Pisau|Gunung Mas|Barito Timur|Murung Raya')
        .concat(kt('Palangka Raya')) },
    { provinsi: 'Kalimantan Selatan', wilayah: k('Tanah Laut|Kotabaru|Banjar|Barito Kuala|Tapin|Hulu Sungai Selatan|Hulu Sungai Tengah|Hulu Sungai Utara|Tabalong|Tanah Bumbu|Balangan')
        .concat(kt('Banjarmasin|Banjarbaru')) },
    { provinsi: 'Kalimantan Timur', wilayah: k('Paser|Kutai Barat|Kutai Kartanegara|Kutai Timur|Berau|Penajam Paser Utara|Mahakam Ulu')
        .concat(kt('Balikpapan|Samarinda|Bontang')) },
    { provinsi: 'Kalimantan Utara', wilayah: k('Malinau|Bulungan|Tana Tidung|Nunukan')
        .concat(kt('Tarakan')) },
    { provinsi: 'Sulawesi Utara', wilayah: k('Bolaang Mongondow|Minahasa|Kepulauan Sangihe|Kepulauan Talaud|Minahasa Selatan|Minahasa Utara|Bolaang Mongondow Utara|Kepulauan Siau Tagulandang Biaro|Minahasa Tenggara|Bolaang Mongondow Selatan|Bolaang Mongondow Timur')
        .concat(kt('Manado|Bitung|Tomohon|Kotamobagu')) },
    { provinsi: 'Sulawesi Tengah', wilayah: k('Banggai Kepulauan|Banggai|Morowali|Poso|Donggala|Toli-Toli|Buol|Parigi Moutong|Tojo Una-Una|Sigi|Banggai Laut|Morowali Utara')
        .concat(kt('Palu')) },
    { provinsi: 'Sulawesi Selatan', wilayah: k('Kepulauan Selayar|Bulukumba|Bantaeng|Jeneponto|Takalar|Gowa|Sinjai|Maros|Pangkajene dan Kepulauan|Barru|Bone|Soppeng|Wajo|Sidenreng Rappang|Pinrang|Enrekang|Luwu|Tana Toraja|Luwu Utara|Luwu Timur|Toraja Utara')
        .concat(kt('Makassar|Parepare|Palopo')) },
    { provinsi: 'Sulawesi Tenggara', wilayah: k('Buton|Muna|Konawe|Kolaka|Konawe Selatan|Bombana|Wakatobi|Kolaka Utara|Buton Utara|Konawe Utara|Kolaka Timur|Konawe Kepulauan|Muna Barat|Buton Tengah|Buton Selatan')
        .concat(kt('Kendari|Baubau')) },
    { provinsi: 'Gorontalo', wilayah: k('Boalemo|Gorontalo|Pohuwato|Bone Bolango|Gorontalo Utara')
        .concat(kt('Gorontalo')) },
    { provinsi: 'Sulawesi Barat', wilayah: k('Majene|Polewali Mandar|Mamasa|Mamuju|Pasangkayu|Mamuju Tengah') },
    { provinsi: 'Maluku', wilayah: k('Kepulauan Tanimbar|Maluku Tenggara|Maluku Tengah|Buru|Kepulauan Aru|Seram Bagian Barat|Seram Bagian Timur|Maluku Barat Daya|Buru Selatan')
        .concat(kt('Ambon|Tual')) },
    { provinsi: 'Maluku Utara', wilayah: k('Halmahera Barat|Halmahera Tengah|Kepulauan Sula|Halmahera Selatan|Halmahera Utara|Halmahera Timur|Pulau Morotai|Pulau Taliabu')
        .concat(kt('Ternate|Tidore Kepulauan')) },
    { provinsi: 'Papua', wilayah: k('Jayapura|Kepulauan Yapen|Biak Numfor|Sarmi|Keerom|Waropen|Supiori|Mamberamo Raya')
        .concat(kt('Jayapura')) },
    { provinsi: 'Papua Barat', wilayah: k('Fakfak|Manokwari|Teluk Wondama|Teluk Bintuni|Kaimana|Manokwari Selatan|Pegunungan Arfak') },
    { provinsi: 'Papua Selatan', wilayah: k('Merauke|Boven Digoel|Mappi|Asmat') },
    { provinsi: 'Papua Tengah', wilayah: k('Nabire|Puncak Jaya|Paniai|Mimika|Puncak|Dogiyai|Intan Jaya|Deiyai') },
    { provinsi: 'Papua Pegunungan', wilayah: k('Jayawijaya|Pegunungan Bintang|Yahukimo|Tolikara|Mamberamo Tengah|Yalimo|Lanny Jaya|Nduga') },
    { provinsi: 'Papua Barat Daya', wilayah: k('Sorong|Sorong Selatan|Raja Ampat|Tambrauw|Maybrat')
        .concat(kt('Sorong')) }
  ];
})();
