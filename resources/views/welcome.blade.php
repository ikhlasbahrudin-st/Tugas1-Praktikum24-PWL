<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Praktikum24</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-300 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-xl p-4">

        <!-- ATAS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 h-[400px]">

            <!-- MERAH -->
            <div class="md:col-span-2 bg-red-500 rounded-xl 
                        hover:scale-105 transition duration-300"></div>

            <!-- KANAN -->
            <div class="flex flex-col gap-4">
                <div class="bg-green-500 h-1/2 rounded-xl 
                            hover:scale-105 transition duration-300"></div>
                <div class="bg-blue-500 h-1/2 rounded-xl 
                            hover:scale-105 transition duration-300"></div>
            </div>

        </div>

        <!-- BAWAH -->
        <div class="bg-orange-500 h-[120px] mt-4 rounded-xl 
                    hover:scale-105 transition duration-300"></div>

    </div>

</body>
</html>