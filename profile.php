<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include 'db.php';
$u_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $u_id); $stmt->execute();
$u = $stmt->get_result()->fetch_assoc();

$n_stmt = $conn->prepare("SELECT content FROM notes WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
$n_stmt->bind_param("i", $u_id); $n_stmt->execute();
$note = $n_stmt->get_result()->fetch_assoc();

$pc_stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM posts WHERE user_id=? AND is_trashed=0");
$pc_stmt->bind_param("i", $u_id); $pc_stmt->execute();
$post_count = $pc_stmt->get_result()->fetch_assoc()['cnt'];

$profile_pic = (!empty($u['profile_photo']) && file_exists($u['profile_photo'])) ? $u['profile_photo'] : 'uploads/profiles/default.png';
$cover_pic   = (!empty($u['cover_photo'])   && file_exists($u['cover_photo']))   ? $u['cover_photo']   : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($u['username']) ?> – DCSA Social</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{--blue:#1877f2;--blue-d:#166fe5;--bg:#f0f2f5;--border:#dddfe2;--text:#1c1e21;--text2:#606770;}
        *{box-sizing:border-box;}
        body{background:var(--bg);font-family:'Segoe UI',Helvetica,Arial,sans-serif;color:var(--text);margin:0;}
        .topnav{background:#fff;border-bottom:1px solid var(--border);height:56px;display:flex;align-items:center;padding:0 16px;position:sticky;top:0;z-index:100;box-shadow:0 1px 2px rgba(0,0,0,.08);}
        .cover-wrap{height:350px;background:linear-gradient(135deg,#1877f2 0%,#0d47a1 100%);position:relative;overflow:hidden;}
        .cover-wrap img{width:100%;height:100%;object-fit:cover;}
        .cover-edit-btn{position:absolute;bottom:16px;right:16px;background:rgba(255,255,255,.9);padding:8px 16px;border-radius:6px;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;border:none;transition:background .15s;}
        .cover-edit-btn:hover{background:#fff;}
        .profile-section{background:#fff;border-radius:0 0 8px 8px;box-shadow:0 1px 2px rgba(0,0,0,.1);padding:0 24px 0;}
        .profile-pfp-wrap{position:relative;display:inline-block;margin-top:-80px;cursor:pointer;}
        .profile-pfp-wrap img{width:168px;height:168px;border-radius:50%;object-fit:cover;border:4px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.15);display:block;}
        .pfp-edit{position:absolute;bottom:6px;right:6px;width:36px;height:36px;background:#e4e6eb;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .15s;}
        .pfp-edit:hover{background:#ccc;}
        .tab-bar{display:flex;border-top:1px solid var(--border);margin-top:12px;}
        .tab-btn{padding:16px 16px 12px;font-size:15px;font-weight:700;color:var(--text2);cursor:pointer;border-bottom:3px solid transparent;transition:all .15s;background:none;border-left:none;border-right:none;border-top:none;}
        .tab-btn:hover{background:var(--bg);color:var(--text);}
        .tab-btn.active{color:var(--blue);border-bottom-color:var(--blue);}
        .btn-primary{background:var(--blue);color:#fff;padding:8px 16px;border-radius:6px;font-size:15px;font-weight:700;border:none;cursor:pointer;transition:background .15s;display:flex;align-items:center;gap:6px;}
        .btn-primary:hover{background:var(--blue-d);}
        .btn-secondary{background:#e4e6eb;color:var(--text);padding:8px 16px;border-radius:6px;font-size:15px;font-weight:700;border:none;cursor:pointer;transition:background .15s;display:flex;align-items:center;gap:6px;}
        .btn-secondary:hover{background:#d8dadf;}
        .post-card{background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);margin-bottom:16px;overflow:hidden;}
        .menu-dropdown{display:none;position:absolute;right:0;top:40px;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.15);z-index:20;min-width:220px;overflow:hidden;}
        .menu-dropdown.active{display:block;}
        .menu-item{display:flex;align-items:center;gap:12px;padding:12px 16px;cursor:pointer;font-size:15px;font-weight:600;transition:background .15s;}
        .menu-item:hover{background:var(--bg);}
        .reaction-picker{display:none;position:absolute;bottom:110%;left:50%;transform:translateX(-50%);background:#fff;border-radius:30px;padding:8px 12px;box-shadow:0 8px 24px rgba(0,0,0,.2);z-index:10;white-space:nowrap;}
        .reaction-picker.active{display:flex;gap:4px;}
        .rxn{font-size:28px;cursor:pointer;transition:transform .1s;}
        .rxn:hover{transform:scale(1.4) translateY(-4px);}
        .pact-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:8px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:700;color:var(--text2);transition:background .15s;position:relative;}
        .pact-btn:hover{background:var(--bg);}
        .pact-btn.reacted{color:var(--blue);}
        .info-row{display:flex;align-items:center;gap:10px;padding:6px 0;font-size:15px;color:var(--text2);}
        .info-row i{width:20px;text-align:center;}
        .comment-input-wrap{display:flex;gap:8px;align-items:center;padding:12px 16px;}
        .comment-box{flex:1;background:var(--bg);border:none;border-radius:20px;padding:8px 16px;font-size:14px;outline:none;font-family:inherit;}
        .nav-icon{width:40px;height:40px;border-radius:50%;background:var(--bg);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .15s;border:none;}
        .nav-icon:hover{background:#e4e6eb;}
    </style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topnav">
    <a href="home.php" style="display:flex;align-items:center;gap:8px;text-decoration:none;">
        <img src="Images/Logo.png" style="width:36px;height:36px;" onerror="this.style.display='none'">
        <span style="font-size:22px;font-weight:900;color:var(--blue);">DCSA</span>
    </a>
    <span style="margin-left:auto;margin-right:auto;font-size:20px;font-weight:800;">
        <?= htmlspecialchars($u['username']) ?>
    </span>
    <div style="display:flex;gap:8px;">
        <a href="home.php" style="text-decoration:none;">
            <button class="btn-secondary"><i class="fa-solid fa-house"></i> Home</button>
        </a>
        <button class="btn-primary" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
    </div>
</nav>

<div style="max-width:940px;margin:0 auto;">
    <!-- COVER PHOTO -->
    <div class="cover-wrap">
        <?php if ($cover_pic): ?><img src="<?= htmlspecialchars($cover_pic) ?>?t=<?= time() ?>"><?php endif; ?>
        <button class="cover-edit-btn" onclick="document.getElementById('coverInput').click()">
            <i class="fa-solid fa-camera"></i> <?= $cover_pic ? 'Edit Cover Photo' : 'Add Cover Photo' ?>
        </button>
    </div>

    <!-- PROFILE HEADER -->
    <div class="profile-section">
        <div style="display:flex;align-items:flex-end;gap:16px;flex-wrap:wrap;padding-bottom:12px;">
            <div class="profile-pfp-wrap" onclick="document.getElementById('photoInput').click()">
                <img src="<?= htmlspecialchars($profile_pic) ?>?t=<?= time() ?>" id="pfpImg" onerror="this.src='uploads/profiles/default.png'">
                <div class="pfp-edit"><i class="fa-solid fa-camera" style="font-size:16px;color:#444;"></i></div>
            </div>

            <div style="flex:1;padding-bottom:8px;min-width:200px;">
                <h1 style="font-size:28px;font-weight:900;margin:0 0 2px;"><?= htmlspecialchars($u['username']) ?></h1>
                <?php if (!empty($u['bio'])): ?>
                    <p style="color:var(--text2);font-size:15px;margin:0 0 8px;"><?= htmlspecialchars($u['bio']) ?></p>
                <?php else: ?>
                    <p style="color:var(--text2);font-size:14px;margin:0 0 8px;font-style:italic;">No bio yet</p>
                <?php endif; ?>
                <p style="color:var(--text2);font-size:14px;font-weight:600;margin:0 0 8px;">
                    <b style="color:var(--text);"><?= $post_count ?></b> Posts
                    &nbsp;·&nbsp; <span style="color:var(--blue);text-transform:capitalize;"><?= htmlspecialchars($u['role']) ?></span>
                    <?php if ($note): ?>&nbsp;·&nbsp; <span style="font-style:italic;">"<?= htmlspecialchars($note['content']) ?>"</span><?php endif; ?>
                </p>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button class="btn-primary" onclick="addNote()">
                        <i class="fa-solid fa-note-sticky"></i> <?= $note ? 'Update Note' : 'Add Note' ?>
                    </button>
                    <button class="btn-secondary" onclick="editBio()">
                        <i class="fa-solid fa-pen"></i> Edit Bio
                    </button>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="tab-bar">
            <button class="tab-btn active" id="tab-posts-btn" onclick="switchTab('posts',this)">Posts</button>
            <button class="tab-btn" id="tab-about-btn" onclick="switchTab('about',this)">About</button>
            <button class="tab-btn" id="tab-photos-btn" onclick="switchTab('photos',this)">Photos</button>
        </div>
    </div>

    <!-- CONTENT -->
    <div style="display:grid;grid-template-columns:340px 1fr;gap:16px;padding:16px;align-items:start;" id="contentGrid">
        <!-- LEFT: INTRO -->
        <div>
            <div style="background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);padding:16px;">
                <h3 style="font-size:20px;font-weight:800;margin:0 0 12px;">Intro</h3>
                <?php if (!empty($u['bio'])): ?>
                    <p style="text-align:center;font-size:15px;color:var(--text);margin-bottom:12px;line-height:1.4;"><?= htmlspecialchars($u['bio']) ?></p>
                <?php endif; ?>
                <button class="btn-secondary" style="width:100%;justify-content:center;margin-bottom:12px;" onclick="editBio()">
                    <?= empty($u['bio']) ? 'Add Bio' : 'Edit Bio' ?>
                </button>
                <hr style="border:none;border-top:1px solid var(--border);margin-bottom:12px;">
                <div class="info-row"><i class="fa-solid fa-id-card" style="color:var(--blue);"></i><span>Student No: <b><?= htmlspecialchars($u['student_no'] ?? 'N/A') ?></b></span></div>
                <div class="info-row"><i class="fa-solid fa-envelope" style="color:var(--blue);"></i><span><?= htmlspecialchars($u['email']) ?></span></div>
                <div class="info-row"><i class="fa-solid fa-user-tag" style="color:var(--blue);"></i><span style="text-transform:capitalize;"><?= htmlspecialchars($u['role']) ?></span></div>
                <div class="info-row"><i class="fa-solid fa-calendar" style="color:var(--blue);"></i><span>Joined <?= date('F Y', strtotime($u['created_at'] ?? 'now')) ?></span></div>
                <?php if (!empty($note['content'])): ?>
                <div class="info-row"><i class="fa-solid fa-quote-left" style="color:var(--blue);"></i><span style="font-style:italic;">"<?= htmlspecialchars($note['content']) ?>"</span></div>
                <?php endif; ?>
                <div class="info-row">
                    <i class="fa-solid fa-circle-check" style="color:<?= $u['is_verified'] ? '#22c55e' : '#ef4444'; ?>;"></i>
                    <span><?= $u['is_verified'] ? 'Email Verified' : 'Not Verified' ?></span>
                </div>
                <div class="info-row">
                    <i class="fa-solid fa-shield-check" style="color:<?= $u['is_approved'] ? '#22c55e' : '#f59e0b'; ?>;"></i>
                    <span><?= $u['is_approved'] ? 'Account Approved' : 'Pending Approval' ?></span>
                </div>
            </div>
        </div>

        <!-- RIGHT: POSTS -->
        <div id="tab-posts">
            <div id="my-posts-container">
                <div style="text-align:center;padding:32px;color:var(--text2);">
                    <i class="fa-solid fa-spinner fa-spin" style="font-size:28px;"></i>
                    <p style="margin-top:8px;">Loading posts...</p>
                </div>
            </div>
        </div>

        <!-- ABOUT TAB (hidden) -->
        <div id="tab-about" style="display:none;grid-column:1/-1;">
            <div style="background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);padding:24px;">
                <h3 style="font-size:20px;font-weight:800;margin:0 0 16px;">About <?= htmlspecialchars($u['username']) ?></h3>
                <div class="info-row"><i class="fa-solid fa-user" style="color:var(--blue);"></i><b style="margin-right:8px;">Full Name:</b><?= htmlspecialchars($u['username']) ?></div>
                <div class="info-row"><i class="fa-solid fa-envelope" style="color:var(--blue);"></i><b style="margin-right:8px;">Email:</b><?= htmlspecialchars($u['email']) ?></div>
                <div class="info-row"><i class="fa-solid fa-id-badge" style="color:var(--blue);"></i><b style="margin-right:8px;">ID Number:</b><?= htmlspecialchars($u['student_no'] ?? 'N/A') ?></div>
                <div class="info-row"><i class="fa-solid fa-user-tag" style="color:var(--blue);"></i><b style="margin-right:8px;">Role:</b><span style="text-transform:capitalize;"><?= htmlspecialchars($u['role']) ?></span></div>
                <div class="info-row"><i class="fa-solid fa-calendar" style="color:var(--blue);"></i><b style="margin-right:8px;">Joined:</b><?= date('F j, Y', strtotime($u['created_at'] ?? 'now')) ?></div>
            </div>
        </div>

        <!-- PHOTOS TAB (hidden) -->
        <div id="tab-photos" style="display:none;grid-column:1/-1;">
            <div style="background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);padding:16px;">
                <h3 style="font-size:20px;font-weight:800;margin:0 0 16px;">Photos</h3>
                <div id="photos-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:4px;border-radius:8px;overflow:hidden;">
                    <p style="color:var(--text2);grid-column:1/-1;text-align:center;padding:24px;">No photos yet.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden file inputs -->
<input type="file" id="photoInput" style="display:none;" accept="image/*" onchange="uploadFile('photo', this)">
<input type="file" id="coverInput" style="display:none;" accept="image/*" onchange="uploadFile('cover', this)">

<script>
function uploadFile(type, input) {
    if (!input.files[0]) return;
    Swal.fire({ title:'Uploading...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
    const fd = new FormData();
    fd.append(type === 'photo' ? 'profile_photo' : 'cover_photo', input.files[0]);
    fetch(`profile_actions.php?action=upload_${type}`, { method:'POST', body:fd })
        .then(r => r.text()).then(d => {
            if (d.trim() === 'success') { Swal.fire({ icon:'success', title:'Updated!', timer:1000, showConfirmButton:false }).then(()=>location.reload()); }
            else Swal.fire('Error', d, 'error');
        });
}

function editBio() {
    Swal.fire({
        title: 'Edit Bio',
        input: 'textarea',
        inputValue: <?= json_encode($u['bio'] ?? '') ?>,
        inputPlaceholder: 'Tell everyone about yourself...',
        confirmButtonColor: '#1877f2',
        showCancelButton: true,
        confirmButtonText: 'Save',
        inputAttributes: { maxlength: 200 }
    }).then(r => {
        if (r.isConfirmed) {
            const fd = new FormData(); fd.append('bio', r.value);
            fetch('profile_actions.php?action=update_bio', { method:'POST', body:fd }).then(()=>location.reload());
        }
    });
}

function addNote() {
    fetch('post_actions.php?action=get_my_note').then(r=>r.json()).then(data => {
        Swal.fire({
            title: data.hasNote ? 'Update Note' : 'Add a Note',
            input: 'text', inputValue: data.note || '',
            inputPlaceholder: 'Max 60 characters...',
            confirmButtonColor: '#1877f2', showCancelButton: true,
            inputValidator: v => { if (!v) return 'Write something!'; if (v.length > 60) return 'Max 60 chars!'; }
        }).then(r => {
            if (r.value) {
                const fd = new FormData(); fd.append('note', r.value);
                fetch('post_actions.php?action=save_note', { method:'POST', body:fd }).then(()=>location.reload());
            }
        });
    });
}

function confirmLogout() {
    Swal.fire({ title:'Log Out?', icon:'question', showCancelButton:true, confirmButtonColor:'#ef4444', confirmButtonText:'Log Out' })
        .then(r => { if (r.isConfirmed) window.location.href = 'logout.php'; });
}

function switchTab(tab, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-posts').style.display  = 'none';
    document.getElementById('tab-about').style.display  = 'none';
    document.getElementById('tab-photos').style.display = 'none';
    document.getElementById('contentGrid').style.gridTemplateColumns = (tab === 'posts') ? '340px 1fr' : '1fr';

    if (tab === 'posts') {
        document.getElementById('tab-posts').style.display = 'block';
    } else if (tab === 'about') {
        document.getElementById('tab-about').style.display = 'block';
    } else {
        document.getElementById('tab-photos').style.display = 'block';
        loadPhotos();
    }
}

function loadMyPosts() {
    fetch('post_actions.php?action=fetch').then(r=>r.text()).then(html => {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        const mine = Array.from(tmp.querySelectorAll('.post-card')).filter(p => p.querySelector('[onclick*="editPost"]'));
        const cont = document.getElementById('my-posts-container');
        if (mine.length === 0) {
            cont.innerHTML = `<div style="text-align:center;padding:40px;color:var(--text2);">
                <i class="fa-solid fa-inbox" style="font-size:36px;opacity:.4;"></i>
                <p style="margin-top:12px;font-size:15px;">No posts yet. Start sharing!</p>
            </div>`;
        } else {
            cont.innerHTML = '';
            mine.forEach(p => cont.appendChild(p));
        }
    });
}

function loadPhotos() {
    fetch('post_actions.php?action=fetch').then(r=>r.text()).then(html => {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        const imgs = tmp.querySelectorAll('.post-media img');
        const grid = document.getElementById('photos-grid');
        if (imgs.length === 0) {
            grid.innerHTML = '<p style="color:var(--text2);grid-column:1/-1;text-align:center;padding:24px;">No photos yet.</p>';
        } else {
            grid.innerHTML = '';
            imgs.forEach(img => {
                const d = document.createElement('div');
                d.style.cssText = 'aspect-ratio:1;overflow:hidden;background:#f0f2f5;';
                d.innerHTML = `<img src="${img.src}" style="width:100%;height:100%;object-fit:cover;">`;
                grid.appendChild(d);
            });
        }
    });
}

/* Post action helpers (needed for rendered posts) */
function toggleMenu(id){document.querySelectorAll('.menu-dropdown').forEach(m=>{if(m.id!=='menu-'+id)m.classList.remove('active');});document.getElementById('menu-'+id)?.classList.toggle('active');}
function editPost(id,c){Swal.fire({title:'Edit Post',input:'textarea',inputValue:c,confirmButtonColor:'#1877f2',showCancelButton:true}).then(r=>{if(r.isConfirmed){const fd=new FormData();fd.append('id',id);fd.append('content',r.value);fetch('post_actions.php?action=edit_post',{method:'POST',body:fd}).then(()=>loadMyPosts());}});}
function changePrivacy(id,cur){Swal.fire({title:'Set Privacy',input:'select',inputOptions:{'public':'🌎 Public','only_me':'🔒 Only Me'},inputValue:cur,confirmButtonColor:'#1877f2',showCancelButton:true}).then(r=>{if(r.value)fetch(`post_actions.php?action=change_privacy&id=${id}&val=${r.value}`).then(()=>loadMyPosts());});}
function postAction(action,id){if(action==='trash'){Swal.fire({title:'Delete Post?',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444'}).then(r=>{if(r.isConfirmed)fetch(`post_actions.php?action=trash&id=${id}`).then(()=>loadMyPosts());});}else{fetch(`post_actions.php?action=${action}&id=${id}`).then(()=>loadMyPosts());}}
function reportPost(id){fetch(`post_actions.php?action=report&id=${id}`).then(()=>Swal.fire({icon:'success',title:'Reported',timer:1200,showConfirmButton:false}));}
function toggleReactionPicker(id){const p=document.getElementById('rxn-'+id);document.querySelectorAll('.reaction-picker').forEach(x=>{if(x.id!=='rxn-'+id)x.classList.remove('active');});p?.classList.toggle('active');}
function reactToPost(id,r){fetch(`post_actions.php?action=react&id=${id}&reaction=${r}`).then(()=>{loadMyPosts();document.getElementById('rxn-'+id)?.classList.remove('active');});}
function toggleComments(id){const s=document.getElementById('comments-'+id);if(s)s.style.display=s.style.display==='none'?'block':'none';if(s&&s.style.display==='block')loadComments(id);}
function loadComments(id){fetch(`post_actions.php?action=get_comments&id=${id}`).then(r=>r.text()).then(html=>{const el=document.getElementById('clist-'+id);if(el)el.innerHTML=html;});}
function postComment(id){const inp=document.getElementById('cinput-'+id);const txt=inp.value.trim();if(!txt)return;const fd=new FormData();fd.append('post_id',id);fd.append('comment',txt);fetch('post_actions.php?action=add_comment',{method:'POST',body:fd}).then(()=>{inp.value='';loadComments(id);loadMyPosts();});}
function sharePost(id){Swal.fire({title:'Share Post',input:'textarea',inputPlaceholder:'Say something...',confirmButtonColor:'#1877f2',showCancelButton:true}).then(r=>{if(r.isConfirmed){const fd=new FormData();fd.append('post_id',id);fd.append('caption',r.value||'');fetch('post_actions.php?action=share',{method:'POST',body:fd}).then(()=>loadMyPosts());}});}

document.addEventListener('click', e => {
    if(!e.target.closest('.menu-dropdown')&&!e.target.closest('[onclick*="toggleMenu"]'))document.querySelectorAll('.menu-dropdown').forEach(m=>m.classList.remove('active'));
    if(!e.target.closest('.reaction-picker')&&!e.target.closest('[onclick*="toggleReactionPicker"]'))document.querySelectorAll('.reaction-picker').forEach(p=>p.classList.remove('active'));
});

loadMyPosts();
</script>
</body>
</html>