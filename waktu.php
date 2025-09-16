<?php

     // Menentukan zona waktu untuk WIB
     date_default_timezone_set('Asia/Jakarta');

     // Mendapatkan waktu saat ini
     $waktuWIB = date('Y-m-d H:i:s');
 
                             // Mengubah format tanggal menjadi "7 Januari 2024"
     $bulanIndonesia = array(
         '01' => 'Januari',
         '02' => 'Februari',
         '03' => 'Maret',
         '04' => 'April',
         '05' => 'Mei',
         '06' => 'Juni',
         '07' => 'Juli',
         '08' => 'Agustus',
         '09' => 'September',
         '10' => 'Oktober',
         '11' => 'November',
         '12' => 'Desember'
     );
 
     // Mendapatkan komponen tanggal
     $tanggal = (int) date('d'); // Menghilangkan angka nol di depan tanggal
     $bulan = $bulanIndonesia[date('m')]; // Mengonversi bulan ke nama Indonesia
     $tahun = date('Y');
 
     // Format tanggal akhir
     $formatTanggal = $tanggal . ' ' . $bulan . ' ' . $tahun;
 
     // Mendapatkan jam saat ini
     $jamSekarang = date('H');
 
     // Menentukan keterangan waktu berdasarkan jam
     if ($jamSekarang >= 5 && $jamSekarang < 12) {
         $keteranganWaktu = "Good Morning,";
     } elseif ($jamSekarang >= 12 && $jamSekarang < 18) {
         $keteranganWaktu = "Good Afternoon,";
     } elseif ($jamSekarang >= 18 && $jamSekarang < 21) {
         $keteranganWaktu = "Good Evening,";
     } else {
         $keteranganWaktu = "Good Night,";
     }

?>