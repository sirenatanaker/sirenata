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

  /* Kode wilayah BPS: provinsi 2 digit, kabupaten/kota 4 digit.
     Sumber: sig.bps.go.id "Kode Relasi", periode 2025_1 (BPS) – 2025 (Kemendagri); berkas
     "Kode Wilayah BPS 2025_1.xlsx" (38 provinsi, 514 kab/kota). Nama dicocokkan dengan daftar di atas;
     8 nama beda tulis dipasangkan manual (mis. BPS "KOTA PADANG SIDEMPUAN" = Kota Padangsidimpuan,
     "KOTA ADM. JAKARTA PUSAT" = Kota Jakarta Pusat). Kode Kemendagri TIDAK dipakai karena berbeda dari BPS.
     Hasil: provinsi { 'Aceh': '11', … }   kabkota: { 'Aceh|Kabupaten Simeulue': '1101', … } */
  window.RTK_KODE_BPS = window.RTK_KODE_BPS || [
    ["Aceh", "11", "Kabupaten Simeulue=1101|Kabupaten Aceh Singkil=1102|Kabupaten Aceh Selatan=1103|Kabupaten Aceh Tenggara=1104|Kabupaten Aceh Timur=1105|Kabupaten Aceh Tengah=1106|Kabupaten Aceh Barat=1107|Kabupaten Aceh Besar=1108|Kabupaten Pidie=1109|Kabupaten Bireuen=1110|Kabupaten Aceh Utara=1111|Kabupaten Aceh Barat Daya=1112|Kabupaten Gayo Lues=1113|Kabupaten Aceh Tamiang=1114|Kabupaten Nagan Raya=1115|Kabupaten Aceh Jaya=1116|Kabupaten Bener Meriah=1117|Kabupaten Pidie Jaya=1118|Kota Banda Aceh=1171|Kota Sabang=1172|Kota Langsa=1173|Kota Lhokseumawe=1174|Kota Subulussalam=1175"],
    ["Sumatera Utara", "12", "Kabupaten Nias=1201|Kabupaten Mandailing Natal=1202|Kabupaten Tapanuli Selatan=1203|Kabupaten Tapanuli Tengah=1204|Kabupaten Tapanuli Utara=1205|Kabupaten Toba=1206|Kabupaten Labuhanbatu=1207|Kabupaten Asahan=1208|Kabupaten Simalungun=1209|Kabupaten Dairi=1210|Kabupaten Karo=1211|Kabupaten Deli Serdang=1212|Kabupaten Langkat=1213|Kabupaten Nias Selatan=1214|Kabupaten Humbang Hasundutan=1215|Kabupaten Pakpak Bharat=1216|Kabupaten Samosir=1217|Kabupaten Serdang Bedagai=1218|Kabupaten Batu Bara=1219|Kabupaten Padang Lawas Utara=1220|Kabupaten Padang Lawas=1221|Kabupaten Labuhanbatu Selatan=1222|Kabupaten Labuhanbatu Utara=1223|Kabupaten Nias Utara=1224|Kabupaten Nias Barat=1225|Kota Sibolga=1271|Kota Tanjungbalai=1272|Kota Pematangsiantar=1273|Kota Tebing Tinggi=1274|Kota Medan=1275|Kota Binjai=1276|Kota Gunungsitoli=1278|Kota Padangsidimpuan=1277"],
    ["Sumatera Barat", "13", "Kabupaten Kepulauan Mentawai=1301|Kabupaten Pesisir Selatan=1302|Kabupaten Solok=1303|Kabupaten Sijunjung=1304|Kabupaten Tanah Datar=1305|Kabupaten Padang Pariaman=1306|Kabupaten Agam=1307|Kabupaten Lima Puluh Kota=1308|Kabupaten Pasaman=1309|Kabupaten Solok Selatan=1310|Kabupaten Dharmasraya=1311|Kabupaten Pasaman Barat=1312|Kota Padang=1371|Kota Solok=1372|Kota Sawahlunto=1373|Kota Padang Panjang=1374|Kota Bukittinggi=1375|Kota Payakumbuh=1376|Kota Pariaman=1377"],
    ["Riau", "14", "Kabupaten Kuantan Singingi=1401|Kabupaten Indragiri Hulu=1402|Kabupaten Indragiri Hilir=1403|Kabupaten Pelalawan=1404|Kabupaten Siak=1405|Kabupaten Kampar=1406|Kabupaten Rokan Hulu=1407|Kabupaten Bengkalis=1408|Kabupaten Rokan Hilir=1409|Kabupaten Kepulauan Meranti=1410|Kota Pekanbaru=1471|Kota Dumai=1473"],
    ["Jambi", "15", "Kabupaten Kerinci=1501|Kabupaten Merangin=1502|Kabupaten Sarolangun=1503|Kabupaten Batang Hari=1504|Kabupaten Muaro Jambi=1505|Kabupaten Tanjung Jabung Timur=1506|Kabupaten Tanjung Jabung Barat=1507|Kabupaten Tebo=1508|Kabupaten Bungo=1509|Kota Jambi=1571|Kota Sungai Penuh=1572"],
    ["Sumatera Selatan", "16", "Kabupaten Ogan Komering Ulu=1601|Kabupaten Ogan Komering Ilir=1602|Kabupaten Muara Enim=1603|Kabupaten Lahat=1604|Kabupaten Musi Rawas=1605|Kabupaten Musi Banyuasin=1606|Kabupaten Banyuasin=1607|Kabupaten Ogan Komering Ulu Selatan=1608|Kabupaten Ogan Komering Ulu Timur=1609|Kabupaten Ogan Ilir=1610|Kabupaten Empat Lawang=1611|Kabupaten Penukal Abab Lematang Ilir=1612|Kabupaten Musi Rawas Utara=1613|Kota Palembang=1671|Kota Prabumulih=1672|Kota Pagar Alam=1673|Kota Lubuklinggau=1674"],
    ["Bengkulu", "17", "Kabupaten Bengkulu Selatan=1701|Kabupaten Rejang Lebong=1702|Kabupaten Bengkulu Utara=1703|Kabupaten Kaur=1704|Kabupaten Seluma=1705|Kabupaten Mukomuko=1706|Kabupaten Lebong=1707|Kabupaten Kepahiang=1708|Kabupaten Bengkulu Tengah=1709|Kota Bengkulu=1771"],
    ["Lampung", "18", "Kabupaten Lampung Barat=1801|Kabupaten Tanggamus=1802|Kabupaten Lampung Selatan=1803|Kabupaten Lampung Timur=1804|Kabupaten Lampung Tengah=1805|Kabupaten Lampung Utara=1806|Kabupaten Way Kanan=1807|Kabupaten Tulang Bawang=1808|Kabupaten Pesawaran=1809|Kabupaten Pringsewu=1810|Kabupaten Mesuji=1811|Kabupaten Tulang Bawang Barat=1812|Kabupaten Pesisir Barat=1813|Kota Bandar Lampung=1871|Kota Metro=1872"],
    ["Kepulauan Bangka Belitung", "19", "Kabupaten Bangka=1901|Kabupaten Belitung=1902|Kabupaten Bangka Barat=1903|Kabupaten Bangka Tengah=1904|Kabupaten Bangka Selatan=1905|Kabupaten Belitung Timur=1906|Kota Pangkalpinang=1971"],
    ["Kepulauan Riau", "21", "Kabupaten Karimun=2101|Kabupaten Bintan=2102|Kabupaten Natuna=2103|Kabupaten Lingga=2104|Kabupaten Kepulauan Anambas=2105|Kota Batam=2171|Kota Tanjungpinang=2172"],
    ["DKI Jakarta", "31", "Kota Jakarta Pusat=3173|Kota Jakarta Selatan=3171|Kota Jakarta Timur=3172|Kabupaten Kepulauan Seribu=3101|Kota Jakarta Barat=3174|Kota Jakarta Utara=3175"],
    ["Jawa Barat", "32", "Kabupaten Bogor=3201|Kabupaten Sukabumi=3202|Kabupaten Cianjur=3203|Kabupaten Bandung=3204|Kabupaten Garut=3205|Kabupaten Tasikmalaya=3206|Kabupaten Ciamis=3207|Kabupaten Kuningan=3208|Kabupaten Cirebon=3209|Kabupaten Majalengka=3210|Kabupaten Sumedang=3211|Kabupaten Indramayu=3212|Kabupaten Subang=3213|Kabupaten Purwakarta=3214|Kabupaten Karawang=3215|Kabupaten Bekasi=3216|Kabupaten Bandung Barat=3217|Kabupaten Pangandaran=3218|Kota Bogor=3271|Kota Sukabumi=3272|Kota Bandung=3273|Kota Cirebon=3274|Kota Bekasi=3275|Kota Depok=3276|Kota Cimahi=3277|Kota Tasikmalaya=3278|Kota Banjar=3279"],
    ["Jawa Tengah", "33", "Kabupaten Cilacap=3301|Kabupaten Banyumas=3302|Kabupaten Purbalingga=3303|Kabupaten Banjarnegara=3304|Kabupaten Kebumen=3305|Kabupaten Purworejo=3306|Kabupaten Wonosobo=3307|Kabupaten Magelang=3308|Kabupaten Boyolali=3309|Kabupaten Klaten=3310|Kabupaten Sukoharjo=3311|Kabupaten Wonogiri=3312|Kabupaten Karanganyar=3313|Kabupaten Sragen=3314|Kabupaten Grobogan=3315|Kabupaten Blora=3316|Kabupaten Rembang=3317|Kabupaten Pati=3318|Kabupaten Kudus=3319|Kabupaten Jepara=3320|Kabupaten Demak=3321|Kabupaten Semarang=3322|Kabupaten Temanggung=3323|Kabupaten Kendal=3324|Kabupaten Batang=3325|Kabupaten Pekalongan=3326|Kabupaten Pemalang=3327|Kabupaten Tegal=3328|Kabupaten Brebes=3329|Kota Magelang=3371|Kota Surakarta=3372|Kota Salatiga=3373|Kota Semarang=3374|Kota Pekalongan=3375|Kota Tegal=3376"],
    ["DI Yogyakarta", "34", "Kabupaten Kulon Progo=3401|Kabupaten Bantul=3402|Kabupaten Gunungkidul=3403|Kabupaten Sleman=3404|Kota Yogyakarta=3471"],
    ["Jawa Timur", "35", "Kabupaten Pacitan=3501|Kabupaten Ponorogo=3502|Kabupaten Trenggalek=3503|Kabupaten Tulungagung=3504|Kabupaten Blitar=3505|Kabupaten Kediri=3506|Kabupaten Malang=3507|Kabupaten Lumajang=3508|Kabupaten Jember=3509|Kabupaten Banyuwangi=3510|Kabupaten Bondowoso=3511|Kabupaten Situbondo=3512|Kabupaten Probolinggo=3513|Kabupaten Pasuruan=3514|Kabupaten Sidoarjo=3515|Kabupaten Mojokerto=3516|Kabupaten Jombang=3517|Kabupaten Nganjuk=3518|Kabupaten Madiun=3519|Kabupaten Magetan=3520|Kabupaten Ngawi=3521|Kabupaten Bojonegoro=3522|Kabupaten Tuban=3523|Kabupaten Lamongan=3524|Kabupaten Gresik=3525|Kabupaten Bangkalan=3526|Kabupaten Sampang=3527|Kabupaten Pamekasan=3528|Kabupaten Sumenep=3529|Kota Kediri=3571|Kota Blitar=3572|Kota Malang=3573|Kota Probolinggo=3574|Kota Pasuruan=3575|Kota Mojokerto=3576|Kota Madiun=3577|Kota Surabaya=3578|Kota Batu=3579"],
    ["Banten", "36", "Kabupaten Pandeglang=3601|Kabupaten Lebak=3602|Kabupaten Tangerang=3603|Kabupaten Serang=3604|Kota Tangerang=3671|Kota Cilegon=3672|Kota Serang=3673|Kota Tangerang Selatan=3674"],
    ["Bali", "51", "Kabupaten Jembrana=5101|Kabupaten Tabanan=5102|Kabupaten Badung=5103|Kabupaten Gianyar=5104|Kabupaten Klungkung=5105|Kabupaten Bangli=5106|Kabupaten Karangasem=5107|Kabupaten Buleleng=5108|Kota Denpasar=5171"],
    ["Nusa Tenggara Barat", "52", "Kabupaten Lombok Barat=5201|Kabupaten Lombok Tengah=5202|Kabupaten Lombok Timur=5203|Kabupaten Sumbawa=5204|Kabupaten Dompu=5205|Kabupaten Bima=5206|Kabupaten Sumbawa Barat=5207|Kabupaten Lombok Utara=5208|Kota Mataram=5271|Kota Bima=5272"],
    ["Nusa Tenggara Timur", "53", "Kabupaten Sumba Barat=5301|Kabupaten Sumba Timur=5302|Kabupaten Kupang=5303|Kabupaten Timor Tengah Selatan=5304|Kabupaten Timor Tengah Utara=5305|Kabupaten Belu=5306|Kabupaten Alor=5307|Kabupaten Lembata=5308|Kabupaten Flores Timur=5309|Kabupaten Sikka=5310|Kabupaten Ende=5311|Kabupaten Ngada=5312|Kabupaten Manggarai=5313|Kabupaten Rote Ndao=5314|Kabupaten Manggarai Barat=5315|Kabupaten Sumba Tengah=5316|Kabupaten Sumba Barat Daya=5317|Kabupaten Nagekeo=5318|Kabupaten Manggarai Timur=5319|Kabupaten Sabu Raijua=5320|Kabupaten Malaka=5321|Kota Kupang=5371"],
    ["Kalimantan Barat", "61", "Kabupaten Sambas=6101|Kabupaten Bengkayang=6102|Kabupaten Landak=6103|Kabupaten Mempawah=6104|Kabupaten Sanggau=6105|Kabupaten Ketapang=6106|Kabupaten Sintang=6107|Kabupaten Kapuas Hulu=6108|Kabupaten Sekadau=6109|Kabupaten Melawi=6110|Kabupaten Kayong Utara=6111|Kabupaten Kubu Raya=6112|Kota Pontianak=6171|Kota Singkawang=6172"],
    ["Kalimantan Tengah", "62", "Kabupaten Kotawaringin Barat=6201|Kabupaten Kotawaringin Timur=6202|Kabupaten Kapuas=6203|Kabupaten Barito Selatan=6204|Kabupaten Barito Utara=6205|Kabupaten Sukamara=6206|Kabupaten Lamandau=6207|Kabupaten Seruyan=6208|Kabupaten Katingan=6209|Kabupaten Pulang Pisau=6210|Kabupaten Gunung Mas=6211|Kabupaten Barito Timur=6212|Kabupaten Murung Raya=6213|Kota Palangka Raya=6271"],
    ["Kalimantan Selatan", "63", "Kabupaten Tanah Laut=6301|Kabupaten Kotabaru=6302|Kabupaten Banjar=6303|Kabupaten Barito Kuala=6304|Kabupaten Tapin=6305|Kabupaten Hulu Sungai Selatan=6306|Kabupaten Hulu Sungai Tengah=6307|Kabupaten Hulu Sungai Utara=6308|Kabupaten Tabalong=6309|Kabupaten Tanah Bumbu=6310|Kabupaten Balangan=6311|Kota Banjarmasin=6371|Kota Banjarbaru=6372"],
    ["Kalimantan Timur", "64", "Kabupaten Paser=6401|Kabupaten Kutai Barat=6402|Kabupaten Kutai Kartanegara=6403|Kabupaten Kutai Timur=6404|Kabupaten Berau=6405|Kabupaten Penajam Paser Utara=6409|Kabupaten Mahakam Ulu=6411|Kota Balikpapan=6471|Kota Samarinda=6472|Kota Bontang=6474"],
    ["Kalimantan Utara", "65", "Kabupaten Malinau=6501|Kabupaten Bulungan=6502|Kabupaten Tana Tidung=6503|Kabupaten Nunukan=6504|Kota Tarakan=6571"],
    ["Sulawesi Utara", "71", "Kabupaten Bolaang Mongondow=7101|Kabupaten Minahasa=7102|Kabupaten Kepulauan Sangihe=7103|Kabupaten Kepulauan Talaud=7104|Kabupaten Minahasa Selatan=7105|Kabupaten Minahasa Utara=7106|Kabupaten Bolaang Mongondow Utara=7107|Kabupaten Minahasa Tenggara=7109|Kabupaten Bolaang Mongondow Selatan=7110|Kabupaten Bolaang Mongondow Timur=7111|Kota Manado=7171|Kota Bitung=7172|Kota Tomohon=7173|Kota Kotamobagu=7174|Kabupaten Kepulauan Siau Tagulandang Biaro=7108"],
    ["Sulawesi Tengah", "72", "Kabupaten Banggai Kepulauan=7201|Kabupaten Banggai=7202|Kabupaten Morowali=7203|Kabupaten Poso=7204|Kabupaten Donggala=7205|Kabupaten Toli-Toli=7206|Kabupaten Buol=7207|Kabupaten Parigi Moutong=7208|Kabupaten Tojo Una-Una=7209|Kabupaten Sigi=7210|Kabupaten Banggai Laut=7211|Kabupaten Morowali Utara=7212|Kota Palu=7271"],
    ["Sulawesi Selatan", "73", "Kabupaten Kepulauan Selayar=7301|Kabupaten Bulukumba=7302|Kabupaten Bantaeng=7303|Kabupaten Jeneponto=7304|Kabupaten Takalar=7305|Kabupaten Gowa=7306|Kabupaten Sinjai=7307|Kabupaten Maros=7308|Kabupaten Pangkajene dan Kepulauan=7309|Kabupaten Barru=7310|Kabupaten Bone=7311|Kabupaten Soppeng=7312|Kabupaten Wajo=7313|Kabupaten Sidenreng Rappang=7314|Kabupaten Pinrang=7315|Kabupaten Enrekang=7316|Kabupaten Luwu=7317|Kabupaten Tana Toraja=7318|Kabupaten Luwu Utara=7322|Kabupaten Luwu Timur=7325|Kabupaten Toraja Utara=7326|Kota Makassar=7371|Kota Parepare=7372|Kota Palopo=7373"],
    ["Sulawesi Tenggara", "74", "Kabupaten Buton=7401|Kabupaten Muna=7402|Kabupaten Konawe=7403|Kabupaten Kolaka=7404|Kabupaten Konawe Selatan=7405|Kabupaten Bombana=7406|Kabupaten Wakatobi=7407|Kabupaten Kolaka Utara=7408|Kabupaten Buton Utara=7409|Kabupaten Konawe Utara=7410|Kabupaten Kolaka Timur=7411|Kabupaten Konawe Kepulauan=7412|Kabupaten Muna Barat=7413|Kabupaten Buton Tengah=7414|Kabupaten Buton Selatan=7415|Kota Kendari=7471|Kota Baubau=7472"],
    ["Gorontalo", "75", "Kabupaten Boalemo=7501|Kabupaten Gorontalo=7502|Kabupaten Pohuwato=7503|Kabupaten Bone Bolango=7504|Kabupaten Gorontalo Utara=7505|Kota Gorontalo=7571"],
    ["Sulawesi Barat", "76", "Kabupaten Majene=7601|Kabupaten Polewali Mandar=7602|Kabupaten Mamasa=7603|Kabupaten Mamuju=7604|Kabupaten Pasangkayu=7605|Kabupaten Mamuju Tengah=7606"],
    ["Maluku", "81", "Kabupaten Kepulauan Tanimbar=8101|Kabupaten Maluku Tenggara=8102|Kabupaten Maluku Tengah=8103|Kabupaten Buru=8104|Kabupaten Kepulauan Aru=8105|Kabupaten Seram Bagian Barat=8106|Kabupaten Seram Bagian Timur=8107|Kabupaten Maluku Barat Daya=8108|Kabupaten Buru Selatan=8109|Kota Ambon=8171|Kota Tual=8172"],
    ["Maluku Utara", "82", "Kabupaten Halmahera Barat=8201|Kabupaten Halmahera Tengah=8202|Kabupaten Kepulauan Sula=8203|Kabupaten Halmahera Selatan=8204|Kabupaten Halmahera Utara=8205|Kabupaten Halmahera Timur=8206|Kabupaten Pulau Morotai=8207|Kabupaten Pulau Taliabu=8208|Kota Ternate=8271|Kota Tidore Kepulauan=8272"],
    ["Papua", "94", "Kabupaten Jayapura=9403|Kabupaten Kepulauan Yapen=9408|Kabupaten Biak Numfor=9409|Kabupaten Sarmi=9419|Kabupaten Keerom=9420|Kabupaten Waropen=9426|Kabupaten Supiori=9427|Kabupaten Mamberamo Raya=9428|Kota Jayapura=9471"],
    ["Papua Barat", "91", "Kabupaten Fakfak=9101|Kabupaten Manokwari=9105|Kabupaten Teluk Wondama=9103|Kabupaten Teluk Bintuni=9104|Kabupaten Kaimana=9102|Kabupaten Manokwari Selatan=9111|Kabupaten Pegunungan Arfak=9112"],
    ["Papua Selatan", "95", "Kabupaten Merauke=9501|Kabupaten Boven Digoel=9502|Kabupaten Mappi=9503|Kabupaten Asmat=9504"],
    ["Papua Tengah", "96", "Kabupaten Nabire=9604|Kabupaten Puncak Jaya=9608|Kabupaten Paniai=9605|Kabupaten Mimika=9601|Kabupaten Puncak=9607|Kabupaten Dogiyai=9602|Kabupaten Intan Jaya=9606|Kabupaten Deiyai=9603"],
    ["Papua Pegunungan", "97", "Kabupaten Jayawijaya=9702|Kabupaten Pegunungan Bintang=9708|Kabupaten Yahukimo=9707|Kabupaten Tolikara=9704|Kabupaten Mamberamo Tengah=9705|Kabupaten Yalimo=9706|Kabupaten Lanny Jaya=9703|Kabupaten Nduga=9701"],
    ["Papua Barat Daya", "92", "Kabupaten Sorong=9202|Kabupaten Sorong Selatan=9203|Kabupaten Raja Ampat=9201|Kabupaten Tambrauw=9205|Kabupaten Maybrat=9204|Kota Sorong=9271"]
  ].reduce((o, [p, kp, daftar]) => {
    o.provinsi[p] = kp;
    daftar.split('|').forEach(s => { const i = s.lastIndexOf('='); o.kabkota[p + '|' + s.slice(0, i)] = s.slice(i + 1); });
    return o;
  }, { provinsi: {}, kabkota: {} });

  /**
   * Pembeda provinsi dan kabupaten/kota memakai KODE wilayah BPS (arahan pengguna 15 Des, v192):
   * 2 digit = provinsi (mis. 17 Bengkulu), 4 digit = kabupaten/kota (mis. 1771 Kota Bengkulu). Kode lain → null.
   */
  window.jenisDariKode = kode => {
    const k = String(kode == null ? '' : kode).trim();
    return /^\d{2}$/.test(k) ? 'provinsi' : /^\d{4}$/.test(k) ? 'kabkota' : null;
  };

  /**
   * Daftar datar untuk dropdown satu kotak (Langkah 1 & 2): tiap provinsi diikuti kabupaten/kotanya.
   * kode = kode BPS wilayah itu sendiri (2 digit provinsi / 4 digit kab-kota); jenis diturunkan dari kode itu
   * (jenisDariKode). kodeProvinsi & kodeKabKota tetap disimpan terpisah (kodeKabKota = null untuk provinsi).
   */
  window.RTK_DAFTAR_WILAYAH = window.RTK_WILAYAH.reduce((out, p) => {
    const kode = window.RTK_KODE_BPS;
    const kodeProv = kode.provinsi[p.provinsi] || null;
    out.push({ nama: 'Provinsi ' + p.provinsi, kode: kodeProv, jenis: window.jenisDariKode(kodeProv) || 'provinsi',
      provinsi: p.provinsi, kodeProvinsi: kodeProv, kodeKabKota: null });
    p.wilayah.forEach(w => {
      const kodeKab = kode.kabkota[p.provinsi + '|' + w] || null;
      out.push({ nama: w, kode: kodeKab, jenis: window.jenisDariKode(kodeKab) || 'kabkota',
        provinsi: p.provinsi, kodeProvinsi: kodeProv, kodeKabKota: kodeKab });
    });
    return out;
  }, []);

  /** Samakan penulisan nama wilayah: huruf kecil, spasi tunggal, "Kab." → "kabupaten", "Prov." → "provinsi". */
  const baku = s => String(s == null ? '' : s).trim().toLowerCase().replace(/\s+/g, ' ')
    .replace(/^kab(?:\.\s*|\s+)/, 'kabupaten ').replace(/^prov(?:\.\s*|\s+)/, 'provinsi ');

  /**
   * Cari wilayah dari namanya (sheet Setting "Nama Wilayah" atau pilihan dropdown).
   * "Aceh" dan "Provinsi Aceh" sama-sama berarti provinsi; kab/kota harus berawalan Kabupaten/Kab./Kota.
   * @returns {{nama, kode, jenis, provinsi, kodeProvinsi, kodeKabKota}|null}
   */
  window.cariWilayah = nama => {
    const b = baku(nama);
    if (!b) return null;
    return window.RTK_DAFTAR_WILAYAH.find(w => baku(w.nama) === b)
      || window.RTK_DAFTAR_WILAYAH.find(w => w.jenis === 'provinsi' && baku(w.provinsi) === b) || null;
  };
})();
