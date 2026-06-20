<?php
require "../koneksi.php";
require "../tgl.php";


$filter = $_GET['filter'] ?? 'bulan';
$search = $_GET['search'] ?? '';

if ($filter == 'hari') {

    $where = "DATE(tanggal) = CURDATE()";

} elseif ($filter == 'tahun') {

    $where = "YEAR(tanggal) = YEAR(CURDATE())";

} else {

    $where = "MONTH(tanggal) = MONTH(CURDATE()) 
              AND YEAR(tanggal) = YEAR(CURDATE())";
}

$query = mysqli_query($koneksi,
"SELECT * FROM tbl_pengunjung
WHERE $where
AND (
    nama_pengunjung LIKE '%$search%'
    OR nama_wbp LIKE '%$search%'
)
ORDER BY tanggal DESC");

$results = [];

while($row = mysqli_fetch_assoc($query)){
    $results[] = $row;
}




// Semua Data Titipan
$queryTotal = mysqli_query($koneksi,
"SELECT * FROM tbl_pengunjung");

$totalTitipan = mysqli_num_rows($queryTotal);


// Titipan Hari Ini
$queryHariIni = mysqli_query($koneksi,
"SELECT * FROM tbl_pengunjung 
WHERE DATE(tanggal) = CURDATE()");

$totalHariIni = mysqli_num_rows($queryHariIni);


// Titipan Bulan Ini
$queryBulanIni = mysqli_query($koneksi,
"SELECT * FROM tbl_pengunjung 
WHERE MONTH(tanggal) = MONTH(CURDATE()) 
AND YEAR(tanggal) = YEAR(CURDATE())");

$totalBulanIni = mysqli_num_rows($queryBulanIni);


// Titipan Tahun Ini
$queryTahunIni = mysqli_query($koneksi,
"SELECT * FROM tbl_pengunjung 
WHERE YEAR(tanggal) = YEAR(CURDATE())");

$totalTahunIni = mysqli_num_rows($queryTahunIni);
?>
<!DOCTYPE html>

<html class="light" lang="id">
<!-- head -->
 <?php require "../pages/head.php" ?>
 <style>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(.95);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
 <body class="bg-surface text-on-surface min-h-screen">

 


    <!-- Header -->
    <?php require "../pages/header-admin.php"; ?>

    <main class="pt-24 pb-xl px-container-margin max-w-7xl mx-auto space-y-xl">

        <!-- Welcome -->
        <section class="flex flex-col md:flex-row md:items-center justify-between gap-md">
            <div>
                <h2 class="font-headline-md text-headline-md text-primary">
                    Ringkasan Statistik
                </h2>

                <p class="font-body-md text-body-md text-on-surface-variant">
                    Selamat datang kembali, Admin RUSSIBA.
                </p>
            </div>
        </section>

        <!-- Statistik -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">

            <!-- Total Titipan -->
            <div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,31,63,0.05)] border border-outline-variant/20">
                <div class="flex items-center justify-between">
                    <span class="p-xs bg-primary/5 rounded-lg text-primary">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </span>
                </div>

                <div class="mt-md">
                    <p class="font-label-upper text-label-upper text-on-surface-variant uppercase">
                        Total Titipan
                    </p>

                    <h3 class="font-display-lg text-display-lg text-primary mt-base">
                        <?= $totalTitipan; ?>
                    </h3>
                </div>
            </div>

            <!-- Hari Ini -->
            <div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,31,63,0.05)] border border-outline-variant/20">
                <div class="flex items-center justify-between">
                    <span class="p-xs bg-secondary/10 rounded-lg text-secondary">
                        <span class="material-symbols-outlined">today</span>
                    </span>
                </div>

                <div class="mt-md">
                    <p class="font-label-upper text-label-upper text-on-surface-variant uppercase">
                        Hari Ini
                    </p>

                    <h3 class="font-display-lg text-display-lg text-primary mt-base">
                        <?= $totalHariIni; ?>
                    </h3>
                </div>
            </div>

            <!-- Bulan Ini -->
            <div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,31,63,0.05)] border border-outline-variant/20">
                <div class="flex items-center justify-between">
                    <span class="p-xs bg-primary/5 rounded-lg text-primary">
                        <span class="material-symbols-outlined">calendar_month</span>
                    </span>
                </div>

                <div class="mt-md">
                    <p class="font-label-upper text-label-upper text-on-surface-variant uppercase">
                        Bulan Ini
                    </p>

                    <h3 class="font-display-lg text-display-lg text-primary mt-base">
                         <?= $totalBulanIni; ?>
                    </h3>
                </div>
            </div>

            <!-- Tahun Ini -->
            <div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(0,31,63,0.05)] border border-outline-variant/20">
                <div class="flex items-center justify-between">
                    <span class="p-xs bg-secondary/10 rounded-lg text-secondary">
                        <span class="material-symbols-outlined">analytics</span>
                    </span>
                </div>

                <div class="mt-md">
                    <p class="font-label-upper text-label-upper text-on-surface-variant uppercase">
                        Tahun Ini
                    </p>

                    <h3 class="font-display-lg text-display-lg text-primary mt-base">
                        <?= $totalTahunIni; ?>
                    </h3>
                </div>
            </div>

        </section>

        <!-- Table -->
        <section class="bg-white rounded-xl shadow-[0px_4px_20px_rgba(0,31,63,0.05)] border border-outline-variant/20 overflow-hidden">

            <!-- Header Table -->
            <div class="p-lg border-b border-outline-variant/10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-md">

                <h3 class="font-headline-sm text-headline-sm text-primary">
                    Daftar Titipan Aktif
                </h3>

                <div class="flex flex-wrap items-center gap-sm w-full lg:w-auto">

                    <!-- Search -->
                    <div class="relative flex-grow lg:w-64">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">
                            search
                        </span>









<form method="GET" class="relative flex-grow lg:w-64">

    <input type="hidden" name="filter" value="<?= $filter; ?>">

    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">
        search
    </span>

    <input
        type="text"
        name="search"
        value="<?= $_GET['search'] ?? ''; ?>"
        placeholder="Cari Nama/WBP..."
        class="w-full pl-10 pr-4 py-2 bg-surface rounded-xl border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-body-md transition-all"
    >

</form>


                    </div>

                    <!-- Filter -->
<!-- Filter -->
<form method="GET">
    <div class="relative flex-grow">
        <select 
            name="filter"
            onchange="this.form.submit()"
            class="w-full pl-4 pr-10 py-2 bg-surface rounded-xl border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-body-md appearance-none">

            <option value="hari" <?= (isset($_GET['filter']) && $_GET['filter']=='hari') ? 'selected' : ''; ?>>
                Hari Ini
            </option>

            <option value="bulan" <?= (!isset($_GET['filter']) || $_GET['filter']=='bulan') ? 'selected' : ''; ?>>
                Bulan Ini
            </option>

            <option value="tahun" <?= (isset($_GET['filter']) && $_GET['filter']=='tahun') ? 'selected' : ''; ?>>
                Tahun Ini
            </option>

        </select>
    </div>
</form>



                    
   <!-- Tombol Cetak semua -->
<form action="cetakHasilAll.php" method="post" target="_blank">

 <?php foreach($results as $data) : ?>

        <?php 
            $namapengunjung = ucwords(strtolower($data['nama_pengunjung']));
            $namaWbp        = ucwords(strtolower($data['nama_wbp']));
            $jenisTitipan   = ucfirst(strtolower($data['jenis_titipan']));
        ?>

        <input type="hidden" name="idPengunjung[]" value="<?= $data['id_pengunjung']; ?>">

        <input type="hidden" name="namapengunjung[]" value="<?= $namapengunjung; ?>">

        <input type="hidden" name="nopengunjung[]" value="<?= $data['no_pengunjung']; ?>">

        <input type="hidden" name="jenisTitipan[]" value="<?= $jenisTitipan; ?>">

        <input type="hidden" name="namaWbp[]" value="<?= $namaWbp; ?>">

        <input type="hidden" name="fotoPengunjung[]" value="<?= $data['foto_pengunjung']; ?>">

        <input type="hidden" name="tanggal[]" value="<?= $data['tanggal']; ?>">

    <?php endforeach; ?>

 
                        <!-- Button -->
                    <button type="submit" class="flex items-center gap-xs px-lg py-2 border border-secondary text-secondary rounded-xl hover:bg-secondary/5 transition-all font-bold">
                        <span class="material-symbols-outlined text-[20px]">
                            print
                        </span>

                        <span class="font-label-upper">
                            Cetak Laporan
                        </span>
                    </button>

</form>











                </div>
            </div>

            <!-- Table Content -->
            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-upper text-label-upper border-b border-outline-variant/20">
                            <th class="px-lg py-md">Tanggal</th>
                            <th class="px-lg py-md">Nama Penitip</th>
                            <th class="px-lg py-md">Jenis Titipan</th>
                            <th class="px-lg py-md">Nama WBP</th>
                            <th class="px-lg py-md">Foto</th>
                            <th class="px-lg py-md text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-outline-variant/10 text-body-md">

<!-- Row -->
<?php foreach($results as $data) : ?>
    <?php $tanggalIndonesia = tglIndonesia($data['tanggal']);?>

<tr class="hover:bg-surface-container-lowest transition-colors">

    <td class="px-lg py-md font-medium">
        <?=$tanggalIndonesia;?>
    </td>

    <td class="px-lg py-md text-primary ">
        <u><?= $data['nama_pengunjung'];?></u> <br>
        <?= $data['no_pengunjung'];?>
    </td>

    <td class="px-lg py-md">
        <span class="px-xs py-1 bg-surface-variant rounded text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
            <?= $data['jenis_titipan'];?>
        </span>
    </td>

    <td class="px-lg py-md">
        <?= $data['nama_wbp'];?>
    </td>

    <td class="px-lg py-md">
        <img
            style="width: 90px;"
            src="../upload/<?= $data['foto_pengunjung'];?>"
        >
    </td>

    <td class="px-lg py-md text-right">

        <button
            class="btnSee p-1.5 text-primary-fixed-dim hover:text-primary transition-colors"

            data-tanggal="<?= $data['tanggal'];?>"
            data-nama="<?= $data['nama_pengunjung'];?>"
            data-no="<?= $data['no_pengunjung'];?>"
            data-jenis="<?= $data['jenis_titipan'];?>"
            data-wbp="<?= $data['nama_wbp'];?>"
            data-foto="<?= $data['foto_pengunjung'];?>"
        >
            <span class="material-symbols-outlined">
                visibility
            </span>
        </button>

    </td>

</tr>

<?php endforeach; ?>


                    </tbody>

                </table>
                <!-- Modal -->
<div id="modalDetail"
    class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4 transition-all duration-300">

    <!-- Modal Box -->
    <div class="bg-white/90 backdrop-blur-xl border border-white/20 shadow-2xl rounded-3xl w-full max-w-lg overflow-hidden relative animate-[fadeIn_.3s_ease]">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Detail Titipan
                </h2>

                <p class="text-sm text-gray-500">
                    Informasi lengkap penitipan barang
                </p>
            </div>

            <button
                id="closeModal"
                class="w-10 h-10 flex items-center justify-center rounded-full bg-red-50 hover:bg-red-100 text-red-500 transition-all duration-200 text-lg">
                ✕
            </button>

        </div>

        <!-- Image -->
        <div class="p-6 pb-2">

            <div class="overflow-hidden rounded-2xl shadow-md border border-gray-100">
                <img id="modalFoto"
                    class="w-full h-64 object-cover hover:scale-105 transition-transform duration-300">
            </div>

        </div>

        <!-- Content -->
        <div class="px-6 py-4 space-y-4">

            <!-- Item -->
            <div class="grid grid-cols-2 gap-4">

                <div class="bg-gray-50 rounded-2xl p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">
                        Tanggal
                    </p>

                    <p id="modalTanggal"
                        class="font-semibold text-gray-800">
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">
                        Nama
                    </p>

                    <p id="modalNama"
                        class="font-semibold text-gray-800">
                    </p>
                </div>

            </div>

            <div class="grid grid-cols-2 gap-4">

                <div class="bg-gray-50 rounded-2xl p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">
                        No HP
                    </p>

                    <p id="modalNo"
                        class="font-semibold text-gray-800">
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">
                        Jenis Titipan
                    </p>

                    <p id="modalJenis"
                        class="font-semibold text-gray-800">
                    </p>
                </div>

            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">
                    Nama WBP
                </p>

                <p id="modalWbp"
                    class="font-semibold text-gray-800">
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-3 px-6 py-5 border-t border-gray-100 bg-gray-50/70">



            <button
                class="px-5 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white font-semibold shadow-lg shadow-red-200 transition-all duration-200">
                Hapus
            </button>

        </div>

    </div>

</div>





<script>

const buttons = document.querySelectorAll('.btnSee');
const modal = document.getElementById('modalDetail');
const closeModal = document.getElementById('closeModal');

buttons.forEach(button => {

    button.addEventListener('click', () => {

        document.getElementById('modalTanggal').innerText =
            button.dataset.tanggal;

        document.getElementById('modalNama').innerText =
            button.dataset.nama;

        document.getElementById('modalNo').innerText =
            button.dataset.no;

        document.getElementById('modalJenis').innerText =
            button.dataset.jenis;

        document.getElementById('modalWbp').innerText =
            button.dataset.wbp;

        document.getElementById('modalFoto').src =
            "../upload/" + button.dataset.foto;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

    });

});

closeModal.addEventListener('click', () => {

    modal.classList.remove('flex');
    modal.classList.add('hidden');

});

</script>




            </div>

            <!-- Pagination -->
            <div class="px-lg py-md border-t border-outline-variant/10 flex items-center justify-between">

             

                <div class="flex items-center gap-xs">

                    <button class="p-2 rounded-lg hover:bg-surface-container transition-colors disabled:opacity-30" disabled>
                        <span class="material-symbols-outlined">
                            chevron_left
                        </span>
                    </button>

                    <button class="w-10 h-10 rounded-lg bg-primary-container text-white font-bold flex items-center justify-center">
                        1
                    </button>

                   
                    <button class="p-2 rounded-lg hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined">
                            chevron_right
                        </span>
                    </button>

                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="w-full flex flex-col items-center gap-md text-center px-xl mb-16 md:mb-0 bg-surface-container-low py-lg border-t border-outline-variant">

        <div class="flex items-center gap-xs">
            <span class="material-symbols-outlined text-primary">
                security
            </span>

            <span class="font-headline-sm text-headline-sm text-primary font-bold">
                RUSSIBA E-Titipan
            </span>
        </div>

        <p class="font-body-md text-body-md text-on-surface-variant">
            © 2024 RUSSIBA E-Titipan. Secure Digital Ecosystem.
        </p>

        <div class="flex gap-lg">
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">
                Security Policy
            </a>

            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">
                Terms of Service
            </a>

            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">
                Help Center
            </a>
        </div>

    </footer>

    <!-- Bottom Navbar -->
    <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center h-16 px-4 bg-white/80 backdrop-blur-md border-t border-white/20 shadow-[0px_-4px_20px_rgba(0,31,63,0.05)] rounded-t-xl">

        <a href="#" class="flex flex-col items-center justify-center text-secondary font-bold">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">
                dashboard
            </span>

            <span class="font-label-upper text-label-upper">
                Dashboard
            </span>
        </a>

        <a href="#" class="flex flex-col items-center justify-center text-on-surface-variant">
            <span class="material-symbols-outlined">
                package_2
            </span>

            <span class="font-label-upper text-label-upper">
                Titipan
            </span>
        </a>

        <a href="#" class="flex flex-col items-center justify-center text-on-surface-variant">
            <span class="material-symbols-outlined">
                history
            </span>

            <span class="font-label-upper text-label-upper">
                History
            </span>
        </a>

        <a href="#" class="flex flex-col items-center justify-center text-on-surface-variant">
            <span class="material-symbols-outlined">
                person
            </span>

            <span class="font-label-upper text-label-upper">
                Profile
            </span>
        </a>

    </nav>

</body>
</html>