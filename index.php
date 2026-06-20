<?php
require "koneksi.php";
$namaFoto = "";
if (isset($_SESSION['login']) && $_SESSION['login'] == true) {
    header('Location: index.php');
    exit;
}

if(isset($_GET['foto'])){

    $namaFoto = $_GET['foto'];
    if(isset($_POST['btn_simpan'])){
        $id_pengunjung = md5(uniqid(rand(), true));
        $nama_pengunjung       = $_POST['nama_penitip'];
        $no_pengunjung         = $_POST['no_penitip'];
        $jenis_titipan      = $_POST['jenis_titipan'];
        $nama_wbp           = $_POST['nama_wbp'];
        $foto_pengunjung    = $namaFoto;
        $tanggal = date("Y-m-d"); // contoh: 2026-05-13
        
    // Membuat nomor random lalu di-hashing
    // DEBUG ALERT
    // Insert ke database
$query = mysqli_query($koneksi, "INSERT INTO tbl_pengunjung (
    id_pengunjung,
    nama_pengunjung,
    no_pengunjung,
    jenis_titipan,
    nama_wbp,
    foto_pengunjung,
    tanggal
) VALUES (
    '$id_pengunjung',
    '$nama_pengunjung',
    '$no_pengunjung',
    '$jenis_titipan',
    '$nama_wbp',
    '$foto_pengunjung',
    '$tanggal'
)");

if ($query) {

     $berhasil=true;

} else {

     $error=true;
}
   
}

}




?>
<!DOCTYPE html>

<html class="light" lang="id">
    <!-- head -->
     <?php require "pages/head.php" ?>
<body class="bg-surface-container-low text-on-surface min-h-screen flex flex-col">
    








     <?php require "pages/header.php" ?>
    
 
    <main class="flex-grow pt-24 pb-xl px-container-margin max-w-5xl mx-auto w-full">

        <!-- Hero -->
        <section class="text-center mb-xl">
            



    
<script>
    window.onload = function() {
    cekLokasi(); // GPS muncul
    bukaKamera(); // Bisa ditolak browser
}



function cekLokasi() {

    // Lokasi yang diizinkan
    const kantorLat = -0.026330;
    const kantorLng = 109.342503;

    navigator.geolocation.getCurrentPosition(
        function(position) {

            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;

            const jarak = hitungJarak(
                kantorLat,
                kantorLng,
                userLat,
                userLng
            );

            if (jarak <= 100) { // radius 100 meter

                alert("Lokasi valid, kamera dibuka");

                bukaKamera();

            }
            else {

    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "Anda berada di luar area Rutan Kelas IIB Putussibau"
    });

const btn = document.getElementById("btn_simpan");
btn.disabled = true;
btn.classList.add("opacity-50", "cursor-not-allowed");

}

        },
        function(error) {
            alert("Izin lokasi diperlukan.");
            
const btn = document.getElementById("btn_simpan");
btn.disabled = true;
btn.classList.add("opacity-50", "cursor-not-allowed");
        }
    );
}

function hitungJarak(lat1, lon1, lat2, lon2) {

    const R = 6371000;

    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;

    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) *
        Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);

    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

    return R * c;
}

function bukaKamera() {
    // kode kamera Anda
}
</script>










<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<?php if(isset($error)) : ?>
  <script>
    Swal.fire({
      icon: "error",
      title: "Oops...",
      text: "Data Gagal Tersimpan! !"
    }).then(function() {
      window.location.href = "index.php"; // Ganti dengan halaman tujuanmu
    });
  </script>
<?php endif; ?>


  <?php if(isset($berhasil)) : ?>
  <script>
Swal.fire({
title: "Yeeyy!",
text: "Data Berhasi Tersimpan!!",
icon: "success"
}).then(function() {
      window.location.href = "index.php"; // Ganti dengan halaman tujuanmu
    });
</script>
  <?php endif; ?>





            <h1 class="font-display-lg text-display-lg text-primary mb-xs">
                Form Titipan RUSSIBA 
            </h1>

            <p class="font-body-lg text-body-lg text-on-surface-variant">
                Sistem Pendataan Titipan Pengunjung WBP - Rutan Putussibau
            </p>
        </section>

        <!-- Form Card -->
        <section class="bg-white rounded-xl border border-outline-variant/30 shadow-[0px_4px_20px_rgba(0,31,63,0.05)] overflow-hidden">

            <div class="p-lg md:p-xl">
               
                <form id="formAbsen" action="" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-lg">

                    <!-- ================= LEFT FORM ================= -->
                    <div class="space-y-lg">

                        <!-- Nama Penitip -->
                        <div class="space-y-base">
                            <label class="font-label-upper text-label-upper uppercase text-on-surface-variant flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[18px]">
                                    person
                                </span>
                                Nama Penitip
                            </label>

                            <input
                            
                                type="text"
                                name="nama_penitip"
                                placeholder="Masukkan nama lengkap"
                                class="w-full h-12 px-md rounded-xl border border-outline-variant bg-surface-container-low focus:border-secondary focus:ring-1 focus:ring-secondary transition-all"
                            >
                        </div>

                        <!-- Nomor HP -->
                        <div class="space-y-base">
                            <label class="font-label-upper text-label-upper uppercase text-on-surface-variant flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[18px]">
                                    call
                                </span>
                                Nomor HP
                            </label>

                            <input
                                type="tel"
                                name="no_penitip"
                                placeholder="0812xxxx"
                                class="w-full h-12 px-md rounded-xl border border-outline-variant bg-surface-container-low focus:border-secondary focus:ring-1 focus:ring-secondary transition-all"
                            >
                        </div>

                        <!-- Jenis Titipan -->
                        <div class="space-y-base">

                            <label class="font-label-upper text-label-upper uppercase text-on-surface-variant flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[18px]">
                                    inventory_2
                                </span>
                                Jenis Titipan
                            </label>

                            <div class="relative">

                                <select   name="jenis_titipan" class="w-full h-12 px-md pr-xl rounded-xl border border-outline-variant bg-surface-container-low appearance-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-all">

                                    <option value="">Pilih jenis barang</option>
                                    <option value="makanan">Makanan / Minuman</option>
                                    <option value="pakaian">Pakaian</option>
                                    <option value="obat">Obat-obatan</option>
                                    <option value="obat">Peralatan Mandi</option>
                                    <option value="lainnya">Lainnya</option>

                                </select>

                              
                            </div>
                        </div>

                        <!-- Nama WBP -->
                        <div class="space-y-base">

                            <label class="font-label-upper text-label-upper uppercase text-on-surface-variant flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[18px]">
                                    badge
                                </span>
                                Nama WBP
                            </label>

                            <input
                                type="text"
                                name="nama_wbp"
                                placeholder="Nama Warga Binaan Pemasyarakatan"
                                class="w-full h-12 px-md rounded-xl border border-outline-variant bg-surface-container-low focus:border-secondary focus:ring-1 focus:ring-secondary transition-all"
                            >

                        </div>

                    </div>

                    <!-- ================= RIGHT FORM ================= -->
                    <div class="space-y-lg">

                        <!-- Kamera -->
                        <div class="space-y-base">

                            <label class="font-label-upper text-label-upper uppercase text-on-surface-variant flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[18px]">
                                    photo_camera
                                </span>
                                Foto Dokumentasi
                            </label>
                            <!-- kameraaa -->
                                  <?php require "coba.php" ?>

                            <!-- akhir kamera -->

                        </div>

                        <!-- Status -->
                        <div class="flex flex-col justify-center gap-xs">

                            <span class="font-label-upper text-label-upper uppercase text-on-surface-variant">
                                Status Kamera
                            </span>

                            <div class="flex items-center gap-xs text-green-600">

                                <span class="w-2 h-2 rounded-full bg-green-600 animate-pulse"></span>

                                <span class="font-body-md text-body-md">
                                    Ready
                                </span>

                            </div>


                            
                            <span class="font-label-upper text-label-upper uppercase text-on-surface-variant">
                                Status Lokasi
                            </span>

                               <div class="flex items-center gap-xs text-red-600">

                                <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>

                                <span class="font-body-md text-body-md">
                                    Not Ready
                                </span>

                            </div>

                        </div>

                    </div>

                    <!-- ================= ACTION BUTTON ================= -->
               
                    <div class="md:col-span-2 pt-lg flex flex-col md:flex-row gap-md">

                        <!-- Submit -->
                        <button
                            type="submit"
                            name="btn_simpan"
                            id="btn_simpan"
                            class="flex-grow md:min-w-[200px] h-14 rounded-xl bg-primary text-white shadow-lg flex items-center justify-center gap-sm active:scale-[0.98] transition-all"
                        >

                            <span class="material-symbols-outlined">
                                save
                            </span>

                            Simpan Data

                        </button>

                        <!-- Reset -->
                        <button
                            type="reset"
                            class="flex-grow md:min-w-[160px] h-14 rounded-xl border-2 border-primary bg-white text-primary flex items-center justify-center gap-sm hover:bg-surface-container-low active:scale-[0.98] transition-all"
                        >

                            <span class="material-symbols-outlined">
                                restart_alt
                            </span>

                            Reset

                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="w-full px-xl py-lg border-t border-outline-variant bg-surface-container-low dark:bg-surface-container-highest flex flex-col items-center gap-md text-center">

        <div class="font-headline-sm text-headline-sm text-primary">
            RUSSIBA
        </div>

        <p class="max-w-lg font-body-md text-body-md text-on-surface-variant">
            © 2024 RUSSIBA E-Titipan. Secure Digital Ecosystem.
            Rumah Tahanan Negara Kelas IIB Putussibau.
        </p>

        <div class="flex gap-lg">

            <a href="#" class="text-body-md text-on-surface-variant hover:text-primary transition-colors">
                Security Policy
            </a>

            <a href="#" class="text-body-md text-on-surface-variant hover:text-primary transition-colors">
                Terms of Service
            </a>

            <a href="#" class="text-body-md text-on-surface-variant hover:text-primary transition-colors">
                Help Center
            </a>

        </div>

    </footer>

</body>
</html>