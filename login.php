<?php
session_start();

if(isset($_POST['login_btn'])){

    $user = $_POST['username'];
    $pw   = $_POST['password'];

    if($user == "edo" && $pw == "123"){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $user;

        $berhasil = true;

    }else{

        $error = true;

    }

}
?>

<!DOCTYPE html>

<html class="light" lang="id">
    <!-- head -->
     <?php require "pages/head.php" ?>
<body class="bg-surface-container-low text-on-surface min-h-screen flex flex-col">




<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<?php if(isset($error)) : ?>
  <script>
    Swal.fire({
      icon: "error",
      title: "Oops...",
      text: "Login Gagal!"
    }).then(function() {
      window.location.href = "login.php"; // Ganti dengan halaman tujuanmu
    });
  </script>
<?php endif; ?>


  <?php if(isset($berhasil)) : ?>
  <script>
Swal.fire({
title: "Yeeyy!",
text: "Login Berhasil!",
icon: "success"
}).then(function() {
      window.location.href = "components/dashboard.php"; // Ganti dengan halaman tujuanmu
    });
</script>
  <?php endif; ?>


    <!-- Header -->
    <?php require "pages/header.php" ?>

    <!-- Main -->
    <main class="flex-grow flex items-center justify-center px-container-margin py-24">

        <!-- Login Card -->
        <section class="w-full max-w-md bg-white rounded-2xl border border-outline-variant/30 shadow-[0px_4px_20px_rgba(0,31,63,0.05)] overflow-hidden">

            <div class="p-xl">

                <!-- Title -->
                <div class="text-center mb-xl">

                    <div class="w-20 h-20 mx-auto mb-md rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-5xl">
                            admin_panel_settings
                        </span>
                    </div>

                    <h1 class="font-display-md text-display-md text-primary font-bold">
                        Login Admin
                    </h1>
                    <p>Sistem Pendataan Titipan Pengunjung WBP - Rutan Putussibau</p>

                    <small class="mt-xs text-on-surface-variant">
                        Silakan masuk untuk melanjutkan 
                        
  </small>

                </div>

                <!-- Form -->
              
                <form action="" method="post" class="space-y-lg">

                    <!-- Username -->
                    <div class="space-y-sm">

                        <label class="text-sm font-semibold text-on-surface-variant flex items-center gap-xs">
                            <span class="material-symbols-outlined text-[18px]">
                                person
                            </span>
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            autofocus
                            placeholder="Masukkan username"
                            class="w-full h-12 px-md rounded-xl border border-outline-variant bg-surface-container-low focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                        >

                    </div>

                    <!-- Password -->
                    <div class="space-y-sm">

                        <label class="text-sm font-semibold text-on-surface-variant flex items-center gap-xs">
                            <span class="material-symbols-outlined text-[18px]">
                                lock
                            </span>
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            class="w-full h-12 px-md rounded-xl border border-outline-variant bg-surface-container-low focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                        >

                    </div>

                    <!-- Button -->
                    <div class="flex flex-col gap-md pt-md">

                        <!-- Login -->
                         <a href="components/dashboard.php">
                        <button
                            type="submit"
                            name="login_btn"
                            class="w-full h-12 rounded-xl bg-primary text-white font-semibold flex items-center justify-center gap-sm hover:opacity-90 active:scale-[0.98] transition-all shadow-lg"
                        >

                            <span class="material-symbols-outlined">
                                login
                            </span>   

                            Login

                        </button>
                        </a>

                        <!-- Kembali -->
                        <a
                            href="index.php"
                            class="w-full h-12 rounded-xl border-2 border-primary text-primary font-semibold flex items-center justify-center gap-sm hover:bg-surface-container-low active:scale-[0.98] transition-all"
                        >

                            <span class="material-symbols-outlined">
                                arrow_back
                            </span>

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </section>

    </main>

</body>
</html>