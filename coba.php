<?php

$namaFoto = "";

if(isset($_GET['foto'])){

    $namaFoto = $_GET['foto'];

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<script src="https://cdn.tailwindcss.com"></script>

<style>

video,
img,
canvas{

    width:100%;
    height:100%;
    object-fit:cover;

}

</style>

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">
    <script>

// ======================================
// SEMUA INPUT
// ======================================
const formInputs = document.querySelectorAll(
    "input, textarea, select"
);


// ======================================
// LOAD DATA SAAT HALAMAN DIBUKA
// ======================================
window.addEventListener("load", () => {

    formInputs.forEach(input => {

        const savedValue =
            localStorage.getItem(input.name);

        if(savedValue !== null){

            input.value = savedValue;

        }

    });

});


// ======================================
// SIMPAN OTOMATIS SAAT DIKETIK
// ======================================
formInputs.forEach(input => {

    input.addEventListener("input", () => {

        localStorage.setItem(
            input.name,
            input.value
        );

    });

});


// ======================================
// HAPUS SAAT TOMBOL SIMPAN DIKLIK
// ======================================
const form = document.querySelector("form");

form.addEventListener("submit", () => {

    formInputs.forEach(input => {

        localStorage.removeItem(input.name);

    });

});

</script>

<div class="w-full max-w-2xl">

    <div class="bg-white p-6 rounded-3xl shadow-2xl">

        <h1 class="text-3xl font-bold text-center mb-6">
         
        </h1>

        <!-- CAMERA -->
        <div class="aspect-video bg-black rounded-2xl overflow-hidden">

            <video
                id="video"
                autoplay
                playsinline
                muted
            ></video>

        </div>

        <!-- BUTTON -->
        <div class="flex justify-center mt-6">

            <button
                id="captureBtn"
                 type="button"
                class="px-8 py-4 rounded-full bg-black hover:bg-gray-900 text-white font-bold shadow-xl"
            >
                📸 Ambil Foto
            </button>

        </div>

        <!-- PREVIEW -->
        <div class="mt-8">

            <?php if($namaFoto != ""){ ?>

                <img
                    src="upload/<?php echo $namaFoto; ?>"
                    class="rounded-2xl shadow-xl border cursor-pointer"
                    onclick="window.open(this.src)"
                >

            <?php } else { ?>

                <img
                    id="preview"
                    class="hidden rounded-2xl shadow-xl border"
                >

            <?php } ?>

        </div>

    </div>

</div>

<canvas id="canvas" class="hidden"></canvas>

<script>

const video = document.getElementById("video");
const canvas = document.getElementById("canvas");
const captureBtn = document.getElementById("captureBtn");
const preview = document.getElementById("preview");


// ======================================
// START CAMERA
// ======================================
async function startCamera(){

    try{

        const stream =
            await navigator.mediaDevices.getUserMedia({

                video:true,
                audio:false

            });

        video.srcObject = stream;

    }catch(error){

        console.log(error);

        alert("Kamera gagal diakses");

    }

}

startCamera();


// ======================================
// CAPTURE FOTO
// ======================================
captureBtn.addEventListener("click", () => {

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const ctx = canvas.getContext("2d");

    ctx.drawImage(
        video,
        0,
        0,
        canvas.width,
        canvas.height
    );

    // base64
    const image =
        canvas.toDataURL("image/png");

    // preview sementara
    if(preview){

        preview.src = image;

        preview.classList.remove("hidden");

    }

    // upload
    fetch("save_photo.php", {

        method:"POST",

        headers:{
            "Content-Type":"application/json"
        },

        body:JSON.stringify({

            image:image

        })

    })

    .then(response => response.text())

    .then(result => {

        console.log(result);

        // convert ke json
        const data = JSON.parse(result);

        if(data.status == "success"){

            // pindah URL
            window.location.href =
                "?foto=" +
                encodeURIComponent(data.nama_file);

        }else{

            alert(data.message);

        }

    })

    .catch(error => {

        console.log(error);

        alert("Upload gagal");

    });

});

</script>

</body>
</html>