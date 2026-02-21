<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') { 
    header("Location: index.php"); 
    exit(); 
}
include 'db.php';
$u_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DCSA Faculty Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .dcsa-maroon { background-color: #7f1d1d; }
        .dcsa-navy { background-color: #1e1b4b; }
    </style>
</head>
<body class="text-gray-900">

    <!-- FACULTY NAVIGATION -->
    <nav class="dcsa-maroon text-white sticky top-0 z-50 shadow-2xl">
        <div class="max-w-6xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="Images/Logo.png" class="w-10 h-10 bg-white rounded-full p-1">
                <span class="text-xl font-black tracking-tighter uppercase">FACULTY PORTAL</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] font-black opacity-70 uppercase">Faculty Member</p>
                    <p class="text-sm font-black"><?= htmlspecialchars($username) ?></p>
                </div>
                <a href="logout.php" class="bg-indigo-950 px-4 py-2 rounded-xl text-xs font-black shadow-lg">LOGOUT</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-6 p-4">
        
        <!-- SIDEBAR -->
        <aside class="hidden md:block md:col-span-3">
            <div class="bg-white rounded-3xl shadow-sm border p-6 text-center">
                <div class="w-20 h-20 dcsa-maroon rounded-full mx-auto mb-4 flex items-center justify-center text-white text-3xl font-bold border-4 border-gray-100">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
                <h3 class="font-black text-indigo-950 uppercase"><?= htmlspecialchars($username) ?></h3>
                <p class="text-[10px] font-black text-red-700 bg-red-50 rounded-full py-1 px-4 inline-block mt-2">OFFICIAL FACULTY</p>
            </div>
        </aside>

        <!-- MAIN FEED -->
        <main class="col-span-1 md:col-span-6 space-y-6">
            <!-- CREATE POST -->
            <div class="bg-white rounded-3xl shadow-md p-6 border-t-8 border-red-700">
                <textarea id="postContent" placeholder="Announcement for Scholars?" class="w-full border-none focus:ring-0 text-lg resize-none mb-4 h-24"></textarea>
                <div class="flex justify-between items-center border-t pt-4">
                    <input type="file" id="mediaInput" class="hidden" accept="image/*">
                    <button onclick="document.getElementById('mediaInput').click()" class="text-sm font-bold text-red-800">🖼️ Attach Media</button>
                    <button id="btnPost" class="dcsa-maroon text-white px-8 py-2.5 rounded-full font-black shadow-lg active:scale-95 transition">ANNOUNCE</button>
                </div>
            </div>

            <div id="timeline" class="space-y-4 pb-20"></div>
        </main>
    </div>

    <script>
        const socket = new WebSocket('ws://localhost:8001');
        socket.onmessage = () => loadPosts();

        function loadPosts() {
            fetch('post_actions.php?action=fetch')
            .then(res => res.text())
            .then(html => document.getElementById('timeline').innerHTML = html);
        }

        document.getElementById('btnPost').onclick = () => {
            const content = document.getElementById('postContent').value;
            const media = document.getElementById('mediaInput').files[0];
            const fd = new FormData();
            fd.append('content', content);
            fd.append('media', media);

            fetch('post_actions.php?action=create', {method:'POST', body:fd})
            .then(res => res.text()).then(data => {
                if(data.trim() === 'success') {
                    socket.send('update');
                    document.getElementById('postContent').value = '';
                    loadPosts();
                    Swal.fire({ icon: 'success', title: 'Announcement Posted!', showConfirmButton: false, timer: 1500 });
                }
            });
        };

        loadPosts();
    </script>
</body>
</html>