<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit(); }

// Queries
$total_users = $conn->query("SELECT COUNT(id) FROM users WHERE role!='admin'")->fetch_row()[0];
$pending = $conn->query("SELECT * FROM users WHERE is_approved=0 AND role!='admin' ORDER BY created_at DESC");
$reports = $conn->query("SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id=u.id WHERE p.is_reported=1");
$all_users = $conn->query("SELECT * FROM users WHERE role!='admin'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Admin Dashboard | DCSA</title>
    <script src="https://cdn.tailwindcss.com"></script><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>.navy{background:#1e1b4b} .maroon{background:#7f1d1d}</style>
</head>
<body class="bg-gray-50 flex min-h-screen">
    <aside class="w-64 navy text-white p-6 shadow-2xl">
        <div class="text-center mb-10 border-b border-white/10 pb-6">
            <img src="images/Logo.png" class="w-20 mx-auto mb-2 bg-white rounded-full p-1">
            <h1 class="font-black uppercase text-sm">DCSA Admin</h1>
        </div>
        <nav class="space-y-4 text-sm font-bold opacity-80">
            <a href="#" class="block p-3 bg-white/10 rounded-xl">📊 Dashboard</a>
            <a href="logout.php" class="block p-3 hover:bg-red-700 rounded-xl transition">Logout</a>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-3xl shadow-sm border-l-8 border-indigo-900">
                <p class="text-xs font-black text-gray-400">TOTAL SCHOLARS</p>
                <h2 class="text-3xl font-black"><?= $total_users ?></h2>
            </div>
        </div>

        <!-- PENDING APPROVALS -->
        <section class="bg-white rounded-3xl shadow-md p-6 mb-10">
            <h3 class="font-black text-indigo-950 uppercase mb-6 flex items-center gap-2"><span>👤</span> Pending Approvals</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="navy text-white text-[10px] uppercase font-black">
                        <tr><th class="p-4">ID / Student No</th><th class="p-4">Name</th><th class="p-4 text-center">Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while($p = $pending->fetch_assoc()): ?>
                        <tr class="border-b">
                            <td class="p-4 font-bold"><?= $p['student_no'] ?></td>
                            <td class="p-4"><?= htmlspecialchars($p['username']) ?></td>
                            <td class="p-4 text-center space-x-2">
                                <button onclick="admAct('approve_user', <?= $p['id'] ?>)" class="bg-green-600 text-white px-4 py-1 rounded-lg font-black text-[10px]">APPROVE</button>
                                <button onclick="admAct('reject_user', <?= $p['id'] ?>)" class="bg-red-600 text-white px-4 py-1 rounded-lg font-black text-[10px]">REJECT</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- REPORTED CONTENT -->
        <section class="bg-white rounded-3xl shadow-md p-6">
            <h3 class="font-black text-red-700 uppercase mb-6 flex items-center gap-2"><span>🚩</span> Reported Posts</h3>
            <?php while($r = $reports->fetch_assoc()): ?>
            <div class="p-4 border rounded-2xl flex justify-between items-center mb-4 hover:bg-red-50 transition">
                <div><p class="font-bold text-sm">@<?= $r['username'] ?></p><p class="text-gray-500 text-xs italic">"<?= $r['content'] ?>"</p></div>
                <div class="space-x-2">
                    <button onclick="admAct('remove_post', <?= $r['id'] ?>)" class="bg-red-700 text-white px-4 py-1 rounded-lg font-black text-[10px]">DELETE</button>
                    <button onclick="admAct('ignore_report', <?= $r['id'] ?>)" class="bg-gray-200 text-gray-500 px-4 py-1 rounded-lg font-black text-[10px]">IGNORE</button>
                </div>
            </div>
            <?php endwhile; ?>
        </section>
    </main>

    <script>
        const socket = new WebSocket('ws://localhost:9000');
        function admAct(a, id) {
            Swal.fire({ title:'Proceed?', icon:'warning', showCancelButton:true }).then(r => {
                if(r.isConfirmed) fetch(`admin_actions.php?action=${a}&id=${id}`).then(res=>res.text()).then(data => {
                    if(data.trim()==='success'){ socket.send('update'); location.reload(); }
                });
            });
        }
    </script>
</body>
</html>