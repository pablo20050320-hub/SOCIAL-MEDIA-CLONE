<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include 'db.php';
$u_id     = $_SESSION['user_id'];
$username = $_SESSION['username'];

$u_stmt = $conn->prepare("SELECT profile_photo FROM users WHERE id = ?");
$u_stmt->bind_param("i", $u_id);
$u_stmt->execute();
$me     = $u_stmt->get_result()->fetch_assoc();
$my_pfp = (!empty($me['profile_photo']) && file_exists($me['profile_photo'])) ? $me['profile_photo'] : 'uploads/profiles/default.png';

$notif_stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0");
$notif_stmt->bind_param("i", $u_id);
$notif_stmt->execute();
$notif_count = $notif_stmt->get_result()->fetch_assoc()['cnt'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DCSA Social – Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blue:#1877f2; --blue-d:#166fe5; --bg:#f0f2f5; --border:#dddfe2; --text:#1c1e21; --text2:#606770; }
        *{box-sizing:border-box;}
        body{background:var(--bg);font-family:'Segoe UI',Helvetica,Arial,sans-serif;color:var(--text);margin:0;}
        /* NAV */
        .topnav{background:#fff;border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100;height:56px;display:flex;align-items:center;padding:0 16px;box-shadow:0 1px 2px rgba(0,0,0,.08);}
        .topnav-brand{display:flex;align-items:center;gap:8px;text-decoration:none;}
        .topnav-brand img{width:40px;height:40px;}
        .topnav-brand span{font-size:26px;font-weight:900;color:var(--blue);}
        .nav-search{flex:1;max-width:240px;margin:0 16px;}
        .nav-search input{width:100%;background:var(--bg);border:none;border-radius:20px;padding:8px 16px;font-size:15px;outline:none;}
        .nav-search input:focus{box-shadow:0 0 0 1px var(--blue);}
        .nav-right{display:flex;align-items:center;gap:8px;margin-left:auto;}
        .nav-icon{width:40px;height:40px;border-radius:50%;background:var(--bg);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .15s;position:relative;border:none;}
        .nav-icon:hover{background:#e4e6eb;}
        .nav-icon i{font-size:18px;color:var(--text);}
        .nav-badge{position:absolute;top:2px;right:2px;background:#e41e3f;color:#fff;border-radius:50%;width:18px;height:18px;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid #fff;}
        .nav-profile{display:flex;align-items:center;gap:8px;padding:4px 8px;border-radius:20px;cursor:pointer;transition:background .15s;text-decoration:none;color:var(--text);}
        .nav-profile:hover{background:var(--bg);}
        .nav-profile img{width:32px;height:32px;border-radius:50%;object-fit:cover;}
        .nav-profile span{font-size:15px;font-weight:600;}
        .btn-logout{background:var(--blue);color:#fff;border:none;padding:8px 16px;border-radius:6px;font-size:15px;font-weight:600;cursor:pointer;transition:background .15s;}
        .btn-logout:hover{background:var(--blue-d);}
        /* LAYOUT */
        .layout{max-width:1128px;margin:0 auto;display:grid;grid-template-columns:280px 1fr 280px;gap:16px;padding:16px;}
        @media(max-width:1100px){.layout{grid-template-columns:1fr;}.sidebar-l,.sidebar-r{display:none;}}
        /* SIDEBAR */
        .sidebar{position:sticky;top:72px;height:fit-content;}
        .sidebar-link{display:flex;align-items:center;gap:12px;padding:8px 12px;border-radius:8px;cursor:pointer;font-size:15px;font-weight:600;color:var(--text);text-decoration:none;transition:background .15s;}
        .sidebar-link:hover{background:#e4e6eb;}
        .sidebar-link.active{background:#e7f0ff;color:var(--blue);}
        .sidebar-link img{width:36px;height:36px;border-radius:50%;object-fit:cover;}
        .sidebar-link i{width:36px;height:36px;background:#e4e6eb;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;}
        /* COMPOSER */
        .composer{background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);padding:12px 16px;margin-bottom:16px;}
        .composer-top{display:flex;gap:8px;align-items:center;margin-bottom:12px;}
        .composer-top img{width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0;}
        .composer-input{flex:1;background:var(--bg);border:none;border-radius:20px;padding:10px 16px;font-size:16px;cursor:pointer;outline:none;resize:none;min-height:40px;max-height:200px;font-family:inherit;}
        .composer-input::placeholder{color:var(--text2);}
        .composer-actions{display:flex;gap:2px;border-top:1px solid var(--border);padding-top:8px;}
        .comp-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:8px;border-radius:8px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:600;color:var(--text2);transition:background .15s;}
        .comp-btn:hover{background:var(--bg);}
        .comp-btn.post-btn{background:var(--blue);color:#fff;border-radius:6px;padding:8px 20px;flex:0;font-size:15px;}
        .comp-btn.post-btn:hover{background:var(--blue-d);}
        /* POST CARD */
        .post-card{background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);margin-bottom:16px;overflow:hidden;}
        .post-header{display:flex;align-items:center;justify-content:space-between;padding:12px 16px 0;}
        .post-author{display:flex;align-items:center;gap:8px;}
        .post-author img{width:40px;height:40px;border-radius:50%;object-fit:cover;}
        .post-author-name{font-size:15px;font-weight:700;color:var(--text);}
        .post-meta{font-size:13px;color:var(--text2);display:flex;align-items:center;gap:4px;}
        .post-content{padding:8px 16px 12px;font-size:15px;line-height:1.5;color:var(--text);}
        .post-media img,.post-media video{width:100%;max-height:500px;object-fit:cover;}
        .post-counts{display:flex;justify-content:space-between;padding:6px 16px;font-size:14px;color:var(--text2);}
        .post-actions-bar{display:flex;border-top:1px solid var(--border);border-bottom:1px solid var(--border);margin:0;}
        .pact-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:8px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:700;color:var(--text2);transition:background .15s;position:relative;}
        .pact-btn:hover{background:var(--bg);}
        .pact-btn.reacted{color:var(--blue);}
        .post-comments{padding:12px 16px;}
        .comment-input-wrap{display:flex;gap:8px;align-items:center;margin-top:8px;}
        .comment-input-wrap img{width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0;}
        .comment-box{flex:1;background:var(--bg);border:none;border-radius:20px;padding:8px 16px;font-size:15px;outline:none;font-family:inherit;}
        /* REACTION PICKER */
        .reaction-picker{display:none;position:absolute;bottom:110%;left:50%;transform:translateX(-50%);background:#fff;border-radius:30px;padding:8px 12px;box-shadow:0 8px 24px rgba(0,0,0,.2);z-index:10;white-space:nowrap;}
        .reaction-picker.active{display:flex;gap:4px;animation:popIn .15s ease;}
        @keyframes popIn{from{opacity:0;transform:translateX(-50%) scale(.8);}to{opacity:1;transform:translateX(-50%) scale(1);}}
        .rxn{font-size:28px;cursor:pointer;transition:transform .1s;}
        .rxn:hover{transform:scale(1.4) translateY(-4px);}
        /* MENU DROPDOWN */
        .menu-dropdown{display:none;position:absolute;right:0;top:40px;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.15);z-index:20;min-width:220px;overflow:hidden;}
        .menu-dropdown.active{display:block;}
        .menu-item{display:flex;align-items:center;gap:12px;padding:12px 16px;cursor:pointer;font-size:15px;font-weight:600;transition:background .15s;}
        .menu-item:hover{background:var(--bg);}
        .menu-item i{width:36px;height:36px;background:#e4e6eb;border-radius:50%;display:flex;align-items:center;justify-content:center;}
        /* NOTIF DROPDOWN */
        .notif-dropdown{display:none;position:absolute;right:0;top:56px;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.15);z-index:20;width:360px;max-height:460px;overflow-y:auto;}
        .notif-dropdown.active{display:block;}
        /* NOTES */
        .notes-bar{display:flex;gap:12px;overflow-x:auto;padding-bottom:8px;margin-bottom:0;scrollbar-width:none;}
        .notes-bar::-webkit-scrollbar{display:none;}
        .note-item{display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;cursor:pointer;}
        .note-ring{width:64px;height:64px;border-radius:50%;border:3px solid var(--blue);padding:2px;position:relative;}
        .note-ring img{width:100%;height:100%;border-radius:50%;object-fit:cover;}
        .note-ring.add-note{border-style:dashed;border-color:#ccc;}
        .note-add-icon{position:absolute;bottom:0;right:0;width:20px;height:20px;background:var(--blue);border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #fff;}
        .note-name{font-size:11px;font-weight:600;color:var(--text2);text-align:center;max-width:68px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
        /* MEDIA PREVIEW */
        .media-preview-wrap{position:relative;margin:8px 0;}
        .media-preview-wrap img,.media-preview-wrap video{width:100%;max-height:300px;object-fit:cover;border-radius:8px;}
        .media-remove{position:absolute;top:8px;right:8px;background:rgba(0,0,0,.6);color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;cursor:pointer;border:none;font-size:14px;}
    </style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topnav">
    <a href="home.php" class="topnav-brand">
        <img src="Images/Logo.png" onerror="this.style.display='none'">
        <span>DCSA</span>
    </a>
    <div class="nav-search">
        <input type="text" placeholder="🔍 Search">
    </div>
    <div class="nav-right">
        <!-- Notifications -->
        <div style="position:relative;">
            <button class="nav-icon" onclick="toggleNotifs()" id="notifBtn">
                <i class="fa-solid fa-bell"></i>
                <?php if ($notif_count > 0): ?>
                <span class="nav-badge"><?= $notif_count ?></span>
                <?php endif; ?>
            </button>
            <div class="notif-dropdown" id="notifDropdown">
                <div style="padding:16px;font-size:20px;font-weight:800;">Notifications</div>
                <div id="notifList"></div>
            </div>
        </div>
        <!-- Profile -->
        <a href="profile.php" class="nav-profile">
            <img src="<?= htmlspecialchars($my_pfp) ?>" onerror="this.src='uploads/profiles/default.png'">
            <span class="hidden sm:block"><?= htmlspecialchars(explode(' ', $username)[0]) ?></span>
        </a>
        <!-- Logout -->
        <button class="btn-logout" onclick="confirmLogout()">
            <i class="fa-solid fa-right-from-bracket"></i> <span class="hidden sm:inline">Logout</span>
        </button>
    </div>
</nav>

<div class="layout">
    <!-- LEFT SIDEBAR -->
    <div class="sidebar sidebar-l">
        <a href="profile.php" class="sidebar-link">
            <img src="<?= htmlspecialchars($my_pfp) ?>" onerror="this.src='uploads/profiles/default.png'">
            <span><?= htmlspecialchars($username) ?></span>
        </a>
        <div class="sidebar-link">
            <i class="fa-solid fa-user-group" style="color:#1877f2;background:#e7f0ff;"></i>
            <span>Scholars</span>
        </div>
        <div class="sidebar-link">
            <i class="fa-solid fa-bookmark" style="color:#8b5cf6;background:#ede9fe;"></i>
            <span>Saved Posts</span>
        </div>
        <div class="sidebar-link">
            <i class="fa-solid fa-graduation-cap" style="color:#059669;background:#d1fae5;"></i>
            <span>DCSA Events</span>
        </div>
        <hr style="border:none;border-top:1px solid var(--border);margin:8px 0;">
        <p style="padding:4px 12px;font-size:13px;font-weight:700;color:var(--text2);">Your shortcuts</p>
    </div>

    <!-- FEED -->
    <main>
        <!-- NOTES BAR -->
        <div class="composer" style="padding:12px 16px;">
            <div class="notes-bar" id="notesBg">
                <div class="note-item" onclick="manageNote()">
                    <div class="note-ring add-note" style="position:relative;">
                        <img src="<?= htmlspecialchars($my_pfp) ?>" style="opacity:.7;" onerror="this.src='uploads/profiles/default.png'">
                        <div class="note-add-icon"><i class="fa-solid fa-plus" style="font-size:10px;color:#fff;"></i></div>
                    </div>
                    <span class="note-name">Your Note</span>
                </div>
                <div id="notesList" style="display:flex;gap:12px;"></div>
            </div>
        </div>

        <!-- POST COMPOSER -->
        <div class="composer">
            <div class="composer-top">
                <img src="<?= htmlspecialchars($my_pfp) ?>" onerror="this.src='uploads/profiles/default.png'">
                <textarea class="composer-input" id="postContent" placeholder="What's on your mind, <?= htmlspecialchars(explode(' ', $username)[0]) ?>?" rows="1"
                    oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
            </div>
            <div id="feelingTag" style="display:none;font-size:13px;color:var(--text2);font-weight:600;padding:0 4px 8px;">Feeling...</div>
            <div id="mediaPreview" style="display:none;" class="media-preview-wrap"></div>
            <div class="composer-actions">
                <button class="comp-btn" onclick="document.getElementById('mediaInput').click()">
                    <i class="fa-solid fa-photo-film" style="color:#45bd62;"></i> <span>Photo/Video</span>
                </button>
                <button class="comp-btn" onclick="pickFeeling()">
                    <i class="fa-solid fa-face-smile" style="color:#f7b928;"></i> <span>Feeling</span>
                </button>
                <select id="privacy" style="background:var(--bg);border:none;border-radius:6px;padding:6px 8px;font-size:13px;font-weight:600;cursor:pointer;outline:none;">
                    <option value="public">🌎 Public</option>
                    <option value="only_me">🔒 Only Me</option>
                </select>
                <button class="comp-btn post-btn" id="btnPost">Post</button>
            </div>
            <input type="file" id="mediaInput" style="display:none;" accept="image/*,video/*" onchange="previewMedia(this)">
            <input type="hidden" id="selectedFeeling" value="">
        </div>

        <!-- TIMELINE -->
        <div id="timeline">
            <div style="text-align:center;padding:32px;color:var(--text2);">
                <i class="fa-solid fa-spinner fa-spin" style="font-size:28px;"></i>
                <p style="margin-top:8px;">Loading posts...</p>
            </div>
        </div>
    </main>

    <!-- RIGHT SIDEBAR -->
    <div class="sidebar sidebar-r">
        <div style="background:#fff;border-radius:8px;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,.1);">
            <h3 style="font-size:17px;font-weight:700;color:var(--text2);margin-bottom:12px;">Birthdays</h3>
            <p style="font-size:14px;color:var(--text2);">🎂 No birthdays today</p>
        </div>
        <div style="background:#fff;border-radius:8px;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,.1);margin-top:16px;">
            <h3 style="font-size:17px;font-weight:700;color:var(--text2);margin-bottom:12px;">Quick Links</h3>
            <div style="font-size:13px;color:var(--text2);line-height:2;">
                <a href="profile.php" style="display:block;color:var(--blue);">My Profile</a>
                <a href="admin_login.php" style="display:block;color:var(--blue);">Admin Portal</a>
            </div>
        </div>
    </div>
</div>

<script>
let currentMedia = null;

function previewMedia(input) {
    const file  = input.files[0];
    const wrap  = document.getElementById('mediaPreview');
    if (!file) return;
    currentMedia = file;
    const url    = URL.createObjectURL(file);
    const isVid  = file.type.startsWith('video/');
    wrap.innerHTML = `
        ${isVid ? `<video src="${url}" controls></video>` : `<img src="${url}">`}
        <button class="media-remove" onclick="removeMedia()"><i class="fa-solid fa-xmark"></i></button>`;
    wrap.style.display = 'block';
}

function removeMedia() {
    document.getElementById('mediaInput').value = '';
    document.getElementById('mediaPreview').style.display = 'none';
    document.getElementById('mediaPreview').innerHTML = '';
    currentMedia = null;
}

function pickFeeling() {
    const opts = { '😊 Happy':'😊 Happy','😍 In Love':'😍 In Love','🎉 Excited':'🎉 Excited','😎 Cool':'😎 Cool','🙏 Grateful':'🙏 Grateful','💪 Motivated':'💪 Motivated','😴 Tired':'😴 Tired','😢 Sad':'😢 Sad','😤 Frustrated':'😤 Frustrated','🤒 Sick':'🤒 Sick' };
    Swal.fire({ title:'How are you feeling?', input:'select', inputOptions: opts, confirmButtonColor:'#1877f2', showCancelButton:true })
        .then(r => {
            if (r.value) {
                document.getElementById('selectedFeeling').value = r.value;
                const tag = document.getElementById('feelingTag');
                tag.textContent = 'Feeling ' + r.value;
                tag.style.display = 'block';
            }
        });
}

document.getElementById('btnPost').onclick = function() {
    const content = document.getElementById('postContent').value.trim();
    const media   = document.getElementById('mediaInput').files[0];
    if (!content && !media) { Swal.fire({ icon:'warning', title:'Empty Post', text:'Write something or add a photo!', confirmButtonColor:'#1877f2' }); return; }

    this.textContent = 'Posting...';
    this.disabled = true;

    const fd = new FormData();
    fd.append('content', content);
    if (media) fd.append('media', media);
    fd.append('privacy', document.getElementById('privacy').value);
    fd.append('feeling', document.getElementById('selectedFeeling').value);

    fetch('post_actions.php?action=create', { method:'POST', body:fd })
        .then(r => r.text()).then(d => {
            this.textContent = 'Post';
            this.disabled = false;
            if (d.trim() === 'success') {
                document.getElementById('postContent').value = '';
                document.getElementById('postContent').style.height = 'auto';
                document.getElementById('feelingTag').style.display = 'none';
                document.getElementById('selectedFeeling').value = '';
                removeMedia();
                loadPosts();
            } else { Swal.fire('Error', d, 'error'); }
        });
};

function manageNote() {
    fetch('post_actions.php?action=get_my_note').then(r => r.json()).then(data => {
        Swal.fire({
            title: data.hasNote ? 'Update Your Note' : 'Share a Thought',
            input: 'text', inputValue: data.note || '',
            inputPlaceholder: 'What\'s on your mind? (max 60 chars)',
            confirmButtonColor: '#1877f2', showCancelButton: true,
            confirmButtonText: data.hasNote ? 'Update' : 'Post',
            inputValidator: v => { if (!v) return 'Write something!'; if (v.length > 60) return 'Max 60 characters!'; }
        }).then(r => {
            if (r.value) {
                const fd = new FormData(); fd.append('note', r.value);
                fetch('post_actions.php?action=save_note', { method:'POST', body:fd }).then(() => loadNotes());
            }
        });
    });
}

function loadNotes() {
    fetch('post_actions.php?action=fetch_notes').then(r => r.text()).then(html => { document.getElementById('notesList').innerHTML = html; });
}

function loadPosts() {
    fetch('post_actions.php?action=fetch').then(r => r.text()).then(html => {
        document.getElementById('timeline').innerHTML = html || '<div style="text-align:center;padding:32px;color:var(--text2);">No posts yet. Be the first to share!</div>';
    });
}

/* ---------- POST ACTIONS ---------- */
function toggleMenu(id) {
    document.querySelectorAll('.menu-dropdown').forEach(m => { if (m.id !== 'menu-' + id) m.classList.remove('active'); });
    document.getElementById('menu-' + id).classList.toggle('active');
}

function editPost(id, content) {
    Swal.fire({ title:'Edit Post', input:'textarea', inputValue:content, confirmButtonColor:'#1877f2', showCancelButton:true })
        .then(r => { if (r.isConfirmed) { const fd=new FormData(); fd.append('id',id); fd.append('content',r.value); fetch('post_actions.php?action=edit_post',{method:'POST',body:fd}).then(()=>loadPosts()); } });
}

function changePrivacy(id, cur) {
    Swal.fire({ title:'Set Privacy', input:'select', inputOptions:{'public':'🌎 Public','only_me':'🔒 Only Me'}, inputValue:cur, confirmButtonColor:'#1877f2', showCancelButton:true })
        .then(r => { if (r.value) fetch(`post_actions.php?action=change_privacy&id=${id}&val=${r.value}`).then(()=>loadPosts()); });
}

function postAction(action, id) {
    if (action === 'trash') {
        Swal.fire({ title:'Delete Post?', icon:'warning', showCancelButton:true, confirmButtonColor:'#ef4444', confirmButtonText:'Delete' })
            .then(r => { if (r.isConfirmed) fetch(`post_actions.php?action=trash&id=${id}`).then(()=>loadPosts()); });
    } else {
        fetch(`post_actions.php?action=${action}&id=${id}`).then(()=>loadPosts());
    }
}

function reportPost(id) {
    Swal.fire({ title:'Report this post?', icon:'warning', showCancelButton:true, confirmButtonColor:'#ef4444' })
        .then(r => { if (r.isConfirmed) fetch(`post_actions.php?action=report&id=${id}`).then(()=>Swal.fire({icon:'success',title:'Reported',timer:1200,showConfirmButton:false})); });
}

function toggleReactionPicker(id) {
    const p = document.getElementById('rxn-' + id);
    document.querySelectorAll('.reaction-picker').forEach(x => { if (x.id !== 'rxn-' + id) x.classList.remove('active'); });
    p.classList.toggle('active');
}

function reactToPost(id, r) {
    fetch(`post_actions.php?action=react&id=${id}&reaction=${r}`).then(()=>{ loadPosts(); document.getElementById('rxn-'+id)?.classList.remove('active'); });
}

function toggleComments(id) {
    const sec = document.getElementById('comments-' + id);
    sec.style.display = sec.style.display === 'none' ? 'block' : 'none';
    if (sec.style.display === 'block') loadComments(id);
}

function loadComments(id) {
    fetch(`post_actions.php?action=get_comments&id=${id}`).then(r=>r.text()).then(html=>{ document.getElementById('clist-'+id).innerHTML=html; });
}

function postComment(id) {
    const inp = document.getElementById('cinput-' + id);
    const txt = inp.value.trim();
    if (!txt) return;
    const fd = new FormData(); fd.append('post_id', id); fd.append('comment', txt);
    fetch('post_actions.php?action=add_comment', {method:'POST',body:fd}).then(()=>{ inp.value=''; loadComments(id); loadPosts(); });
}

function sharePost(id) {
    Swal.fire({ title:'Share this post?', input:'textarea', inputPlaceholder:'Say something... (optional)', confirmButtonColor:'#1877f2', showCancelButton:true, confirmButtonText:'Share Now' })
        .then(r => { if (r.isConfirmed) { const fd=new FormData(); fd.append('post_id',id); fd.append('caption',r.value||''); fetch('post_actions.php?action=share',{method:'POST',body:fd}).then(()=>{loadPosts();Swal.fire({icon:'success',title:'Shared!',timer:1200,showConfirmButton:false});}); } });
}

/* ---------- NOTIFICATIONS ---------- */
function toggleNotifs() {
    const d = document.getElementById('notifDropdown');
    d.classList.toggle('active');
    if (d.classList.contains('active')) loadNotifs();
}

function loadNotifs() {
    fetch('post_actions.php?action=get_notifications').then(r=>r.text()).then(html=>{ document.getElementById('notifList').innerHTML = html; });
}

/* ---------- LOGOUT ---------- */
function confirmLogout() {
    Swal.fire({ title:'Log Out?', text:'Are you sure?', icon:'question', showCancelButton:true, confirmButtonColor:'#ef4444', confirmButtonText:'Log Out' })
        .then(r => { if (r.isConfirmed) window.location.href = 'logout.php'; });
}

/* ---------- CLOSE ON OUTSIDE CLICK ---------- */
document.addEventListener('click', e => {
    if (!e.target.closest('#notifBtn') && !e.target.closest('#notifDropdown')) document.getElementById('notifDropdown').classList.remove('active');
    if (!e.target.closest('.menu-dropdown') && !e.target.closest('[onclick*="toggleMenu"]')) document.querySelectorAll('.menu-dropdown').forEach(m=>m.classList.remove('active'));
    if (!e.target.closest('.reaction-picker') && !e.target.closest('[onclick*="toggleReactionPicker"]')) document.querySelectorAll('.reaction-picker').forEach(p=>p.classList.remove('active'));
});

/* ---------- INIT ---------- */
loadPosts();
loadNotes();
setInterval(()=>{ loadPosts(); loadNotes(); }, 30000);
</script>
</body>
</html>