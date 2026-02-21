<?php
ob_start();
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { ob_clean(); echo "Unauthorized"; exit; }
$u_id   = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

/* =====================================================
   CREATE POST
===================================================== */
if ($action === 'create') {
    $content    = trim($_POST['content'] ?? '');
    $privacy    = in_array($_POST['privacy'] ?? '', ['public','only_me']) ? $_POST['privacy'] : 'public';
    $feeling    = trim($_POST['feeling'] ?? '');
    $media_path = '';
    $media_type = 'none';

    if (!empty($_FILES['media']['name']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $ext      = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
        $is_video = in_array($ext, ['mp4','mov','webm','avi','mkv']);
        $is_image = in_array($ext, ['jpg','jpeg','png','gif','webp','bmp']);
        if (!$is_image && !$is_video) { ob_clean(); echo "Invalid file type ($ext)"; exit; }

        $dir = 'uploads/posts/' . ($is_video ? 'videos/' : 'images/');
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        if (!is_writable($dir)) { ob_clean(); echo "Upload directory not writable"; exit; }

        $fname = time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['media']['tmp_name'], $dir . $fname)) {
            $media_path = $dir . $fname;
            $media_type = $is_video ? 'video' : 'image';
        } else { ob_clean(); echo "File move failed"; exit; }
    }

    if (empty($content) && $media_path === '') { ob_clean(); echo "Post cannot be empty"; exit; }

    $stmt = $conn->prepare("INSERT INTO posts (user_id, content, media_path, media_type, privacy, feeling) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss", $u_id, $content, $media_path, $media_type, $privacy, $feeling);
    ob_clean();
    echo $stmt->execute() ? 'success' : 'DB Error: ' . $stmt->error;
    exit;
}

/* =====================================================
   GET MY NOTE
===================================================== */
if ($action === 'get_my_note') {
    $stmt = $conn->prepare("SELECT content FROM notes WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i", $u_id); $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    ob_clean();
    echo $r ? json_encode(['hasNote'=>true,'note'=>$r['content']]) : json_encode(['hasNote'=>false,'note'=>'']);
    exit;
}

/* =====================================================
   SAVE NOTE
===================================================== */
if ($action === 'save_note') {
    $note = substr(trim($_POST['note'] ?? ''), 0, 60);
    if (!$note) { ob_clean(); echo "Empty note"; exit; }
    $del = $conn->prepare("DELETE FROM notes WHERE user_id=?");
    $del->bind_param("i", $u_id); $del->execute();
    $ins = $conn->prepare("INSERT INTO notes (user_id, content) VALUES (?,?)");
    $ins->bind_param("is", $u_id, $note); $ins->execute();
    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   FETCH NOTES (story bar)
===================================================== */
if ($action === 'fetch_notes') {
    $res = $conn->query("SELECT n.*, u.username, u.profile_photo
                         FROM notes n JOIN users u ON n.user_id=u.id
                         WHERE n.created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
                         ORDER BY n.created_at DESC LIMIT 20");
    ob_clean();
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $pfp  = (!empty($row['profile_photo']) && file_exists($row['profile_photo'])) ? $row['profile_photo'] : 'uploads/profiles/default.png';
            $name = htmlspecialchars(explode(' ', $row['username'])[0]);
            $txt  = htmlspecialchars($row['content']);
            echo "
            <div class='note-item'>
                <div class='note-ring' style='position:relative;'>
                    <img src='{$pfp}' onerror=\"this.src='uploads/profiles/default.png'\">
                    <div style='position:absolute;bottom:-18px;left:50%;transform:translateX(-50%);background:#1877f2;color:#fff;border-radius:12px;padding:2px 8px;font-size:10px;font-weight:700;white-space:nowrap;max-width:80px;overflow:hidden;text-overflow:ellipsis;'>{$txt}</div>
                </div>
                <span class='note-name' style='margin-top:24px;'>{$name}</span>
            </div>";
        }
    }
    exit;
}

/* =====================================================
   REACT
===================================================== */
if ($action === 'react') {
    $p_id    = (int)($_GET['id'] ?? 0);
    $rxn     = $_GET['reaction'] ?? 'like';
    $allowed = ['like','love','care','haha','wow','sad','angry'];
    if (!in_array($rxn, $allowed) || !$p_id) exit;

    $check = $conn->query("SELECT id, type FROM interactions WHERE post_id=$p_id AND user_id=$u_id");
    if ($check && $check->num_rows > 0) {
        $old = $check->fetch_assoc();
        if ($old['type'] === $rxn) {
            $conn->query("DELETE FROM interactions WHERE post_id=$p_id AND user_id=$u_id");
            $conn->query("UPDATE posts SET {$rxn}_count = GREATEST({$rxn}_count-1,0) WHERE id=$p_id");
        } else {
            $conn->query("UPDATE interactions SET type='$rxn' WHERE post_id=$p_id AND user_id=$u_id");
            $conn->query("UPDATE posts SET {$old['type']}_count=GREATEST({$old['type']}_count-1,0), {$rxn}_count={$rxn}_count+1 WHERE id=$p_id");
        }
    } else {
        $conn->query("INSERT INTO interactions (post_id,user_id,type) VALUES ($p_id,$u_id,'$rxn')");
        $conn->query("UPDATE posts SET {$rxn}_count={$rxn}_count+1 WHERE id=$p_id");
        // Notify post owner
        $owner = $conn->query("SELECT user_id FROM posts WHERE id=$p_id")->fetch_assoc()['user_id'] ?? 0;
        if ($owner && $owner != $u_id) {
            $conn->query("INSERT INTO notifications (user_id,from_user_id,post_id,type) VALUES ($owner,$u_id,$p_id,'$rxn')");
        }
    }
    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   ADD COMMENT
===================================================== */
if ($action === 'add_comment') {
    $p_id = (int)($_POST['post_id'] ?? 0);
    $txt  = trim($_POST['comment'] ?? '');
    if (!$p_id || !$txt) exit;

    $stmt = $conn->prepare("INSERT INTO comments (post_id,user_id,content) VALUES (?,?,?)");
    $stmt->bind_param("iis", $p_id, $u_id, $txt); $stmt->execute();
    $conn->query("UPDATE posts SET comments_count=comments_count+1 WHERE id=$p_id");

    $owner = $conn->query("SELECT user_id FROM posts WHERE id=$p_id")->fetch_assoc()['user_id'] ?? 0;
    if ($owner && $owner != $u_id)
        $conn->query("INSERT INTO notifications (user_id,from_user_id,post_id,type) VALUES ($owner,$u_id,$p_id,'comment')");

    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   GET COMMENTS
===================================================== */
if ($action === 'get_comments') {
    $p_id = (int)($_GET['id'] ?? 0);
    $res  = $conn->query("SELECT c.*, u.username, u.profile_photo FROM comments c JOIN users u ON c.user_id=u.id WHERE c.post_id=$p_id ORDER BY c.created_at ASC");
    ob_clean();
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $pfp = (!empty($row['profile_photo']) && file_exists($row['profile_photo'])) ? $row['profile_photo'] : 'uploads/profiles/default.png';
            $txt = htmlspecialchars($row['content']);
            $nm  = htmlspecialchars($row['username']);
            echo "<div style='display:flex;gap:8px;margin-bottom:8px;'>
                <img src='{$pfp}' style='width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0;' onerror=\"this.src='uploads/profiles/default.png'\">
                <div style='background:#f0f2f5;border-radius:18px;padding:8px 12px;flex:1;'>
                    <p style='font-size:13px;font-weight:700;margin-bottom:2px;'>{$nm}</p>
                    <p style='font-size:14px;color:#1c1e21;'>{$txt}</p>
                </div>
            </div>";
        }
    } else {
        echo "<p style='text-align:center;color:#606770;font-size:14px;padding:8px;'>No comments yet. Be the first!</p>";
    }
    exit;
}

/* =====================================================
   SHARE
===================================================== */
if ($action === 'share') {
    $orig    = (int)($_POST['post_id'] ?? 0);
    $caption = trim($_POST['caption'] ?? '');
    if (!$orig) exit;
    $stmt = $conn->prepare("INSERT INTO posts (user_id,content,shared_post_id,privacy,media_type) VALUES (?,?,'$orig','public','none')");
    $stmt->bind_param("is", $u_id, $caption); $stmt->execute();
    $conn->query("UPDATE posts SET shares_count=shares_count+1 WHERE id=$orig");
    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   EDIT POST
===================================================== */
if ($action === 'edit_post') {
    $p_id = (int)($_POST['id'] ?? 0);
    $txt  = trim($_POST['content'] ?? '');
    if (!$p_id || !$txt) { ob_clean(); echo "Invalid"; exit; }
    $stmt = $conn->prepare("UPDATE posts SET content=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sii", $txt, $p_id, $u_id); 
    ob_clean(); echo $stmt->execute() ? 'success' : 'DB Error';
    exit;
}

/* =====================================================
   CHANGE PRIVACY
===================================================== */
if ($action === 'change_privacy') {
    $p_id = (int)($_GET['id'] ?? 0);
    $val  = $_GET['val'] ?? '';
    if (!in_array($val, ['public','only_me'])) exit;
    $stmt = $conn->prepare("UPDATE posts SET privacy=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sii", $val, $p_id, $u_id); $stmt->execute();
    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   TRASH (soft delete)
===================================================== */
if ($action === 'trash') {
    $p_id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare("UPDATE posts SET is_trashed=1 WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $p_id, $u_id); $stmt->execute();
    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   REPORT POST
===================================================== */
if ($action === 'report') {
    $p_id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare("UPDATE posts SET is_reported=1 WHERE id=?");
    $stmt->bind_param("i", $p_id); $stmt->execute();
    ob_clean(); echo 'success'; exit;
}

/* =====================================================
   GET NOTIFICATIONS
===================================================== */
if ($action === 'get_notifications') {
    $res = $conn->query("SELECT n.*, u.username, u.profile_photo FROM notifications n
                         JOIN users u ON n.from_user_id=u.id
                         WHERE n.user_id=$u_id ORDER BY n.created_at DESC LIMIT 20");
    ob_clean();
    $reactions = ['like','love','care','haha','wow','sad','angry'];
    if (!$res || $res->num_rows === 0) {
        echo "<div style='padding:20px;text-align:center;color:#606770;font-size:14px;'>No notifications yet.</div>";
    } else {
        while ($row = $res->fetch_assoc()) {
            $pfp  = (!empty($row['profile_photo']) && file_exists($row['profile_photo'])) ? $row['profile_photo'] : 'uploads/profiles/default.png';
            $nm   = htmlspecialchars($row['username']);
            $bg   = $row['is_read'] ? '#fff' : '#e7f3ff';
            $txt  = in_array($row['type'], $reactions) ? "reacted to your post" : ($row['type'] === 'comment' ? "commented on your post" : "shared your post");
            $icon = in_array($row['type'], $reactions) ? '👍' : ($row['type'] === 'comment' ? '💬' : '🔁');
            $time = date('M d, g:i A', strtotime($row['created_at']));
            echo "<div style='display:flex;gap:12px;padding:12px 16px;border-bottom:1px solid #f0f2f5;background:{$bg};align-items:center;'>
                <div style='position:relative;'>
                    <img src='{$pfp}' style='width:44px;height:44px;border-radius:50%;object-fit:cover;' onerror=\"this.src='uploads/profiles/default.png'\">
                    <span style='position:absolute;bottom:-2px;right:-4px;font-size:16px;'>{$icon}</span>
                </div>
                <div style='flex:1;'>
                    <p style='font-size:14px;'><strong>{$nm}</strong> {$txt}.</p>
                    <p style='font-size:12px;color:#1877f2;margin-top:2px;'>{$time}</p>
                </div>
            </div>";
        }
        $conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$u_id");
    }
    exit;
}

/* =====================================================
   FETCH TIMELINE
===================================================== */
if ($action === 'fetch') {
    $res = $conn->query("SELECT p.*, u.username, u.profile_photo,
                         (SELECT type FROM interactions WHERE post_id=p.id AND user_id=$u_id LIMIT 1) AS my_rxn
                         FROM posts p JOIN users u ON p.user_id=u.id
                         WHERE p.is_trashed=0 AND (p.privacy='public' OR p.user_id=$u_id)
                         ORDER BY p.is_pinned DESC, p.created_at DESC LIMIT 30");
    ob_clean();
    if (!$res || $res->num_rows === 0) {
        echo "<div style='text-align:center;padding:40px;color:#606770;'>
                <i class='fa-solid fa-inbox' style='font-size:36px;opacity:.4;'></i>
                <p style='margin-top:12px;font-size:15px;'>No posts yet. Be the first to share!</p>
              </div>";
        exit;
    }

    $emojis = ['like'=>'👍','love'=>'❤️','care'=>'🤗','haha'=>'😂','wow'=>'😮','sad'=>'😢','angry'=>'😠'];

    while ($row = $res->fetch_assoc()) {
        $pfp     = (!empty($row['profile_photo']) && file_exists($row['profile_photo'])) ? $row['profile_photo'] : 'uploads/profiles/default.png';
        $safe_u  = htmlspecialchars($row['username']);
        $safe_c  = nl2br(htmlspecialchars($row['content'] ?? ''));
        $is_mine = ($row['user_id'] == $u_id);
        $p_icon  = $row['privacy'] === 'public' ? 'fa-globe' : 'fa-lock';
        $my_rxn  = $row['my_rxn'] ?? null;
        $rxn_txt = $my_rxn ? ucfirst($my_rxn) : 'Like';
        $rxn_ico = $my_rxn ? ($emojis[$my_rxn] ?? '👍') : '👍';
        $rxn_col = $my_rxn ? '#1877f2' : '#606770';

        $total_rxns  = (int)($row['like_count']??0)+(int)($row['love_count']??0)+(int)($row['care_count']??0)+(int)($row['haha_count']??0)+(int)($row['wow_count']??0)+(int)($row['sad_count']??0)+(int)($row['angry_count']??0);
        $cmt_count   = (int)($row['comments_count'] ?? 0);
        $share_count = (int)($row['shares_count']   ?? 0);
        $feeling_txt = !empty($row['feeling']) ? " — feeling {$row['feeling']}" : '';
        $pinned_tag  = $row['is_pinned'] ? "<span style='font-size:12px;color:#1877f2;margin-left:6px;'>📌 Pinned</span>" : '';

        echo "<div class='post-card'>
            <!-- HEADER -->
            <div class='post-header'>
                <div class='post-author'>
                    <img src='{$pfp}' onerror=\"this.src='uploads/profiles/default.png'\">
                    <div>
                        <div class='post-author-name'>{$safe_u}{$feeling_txt}{$pinned_tag}</div>
                        <div class='post-meta'>
                            <i class='fa-solid {$p_icon}' style='font-size:11px;'></i>
                            " . date('M j, g:i A', strtotime($row['created_at'])) . "
                        </div>
                    </div>
                </div>
                <div style='position:relative;'>
                    <button class='nav-icon' onclick='toggleMenu({$row['id']})' style='font-size:16px;'>
                        <i class='fa-solid fa-ellipsis'></i>
                    </button>
                    <div class='menu-dropdown' id='menu-{$row['id']}'>";

        if ($is_mine) {
            echo "<div class='menu-item' onclick='editPost({$row['id']},`".addslashes(htmlspecialchars($row['content'] ?? ''))."`)'>
                    <i class='fa-solid fa-pen' style='font-size:16px;color:#1877f2;'></i> Edit Post
                  </div>
                  <div class='menu-item' onclick='changePrivacy({$row['id']},\"{$row['privacy']}\")'>
                    <i class='fa-solid fa-lock' style='font-size:16px;color:#059669;'></i> Edit Privacy
                  </div>
                  <div class='menu-item' onclick='postAction(\"trash\",{$row['id']})' style='color:#ef4444;'>
                    <i class='fa-solid fa-trash' style='font-size:16px;color:#ef4444;'></i> Delete Post
                  </div>";
        } else {
            echo "<div class='menu-item' onclick='reportPost({$row['id']})' style='color:#ef4444;'>
                    <i class='fa-solid fa-flag' style='font-size:16px;color:#ef4444;'></i> Report Post
                  </div>";
        }

        echo "  </div>
                </div>
            </div>";

        // Content
        if (!empty($row['content'])) echo "<div class='post-content'>{$safe_c}</div>";

        // Media
        if (!empty($row['media_path']) && $row['media_type'] !== 'none' && file_exists($row['media_path'])) {
            echo "<div class='post-media'>";
            if ($row['media_type'] === 'image') echo "<img src='{$row['media_path']}' alt='post image'>";
            else echo "<video src='{$row['media_path']}' controls preload='metadata'></video>";
            echo "</div>";
        }

        // Counts
        if ($total_rxns || $cmt_count || $share_count) {
            echo "<div class='post-counts'>
                <span style='color:#1877f2;font-weight:600;'>" . ($total_rxns > 0 ? "👍 {$total_rxns}" : "") . "</span>
                <div style='display:flex;gap:12px;'>
                    " . ($cmt_count   ? "<span>{$cmt_count} comments</span>"  : "") . "
                    " . ($share_count ? "<span>{$share_count} shares</span>"  : "") . "
                </div>
            </div>";
        }

        // Actions
        echo "<div class='post-actions-bar'>
            <div style='position:relative;flex:1;display:flex;'>
                <button class='pact-btn " . ($my_rxn ? 'reacted' : '') . "' style='flex:1;color:{$rxn_col};' onclick='toggleReactionPicker({$row['id']})'>
                    {$rxn_ico} {$rxn_txt}
                </button>
                <div class='reaction-picker' id='rxn-{$row['id']}'>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"like\")' title='Like'>👍</span>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"love\")' title='Love'>❤️</span>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"care\")' title='Care'>🤗</span>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"haha\")' title='Haha'>😂</span>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"wow\")' title='Wow'>😮</span>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"sad\")' title='Sad'>😢</span>
                    <span class='rxn' onclick='reactToPost({$row['id']},\"angry\")' title='Angry'>😠</span>
                </div>
            </div>
            <button class='pact-btn' onclick='toggleComments({$row['id']})'>
                <i class='fa-regular fa-comment'></i> Comment
            </button>
            <button class='pact-btn' onclick='sharePost({$row['id']})'>
                <i class='fa-solid fa-share'></i> Share
            </button>
        </div>";

        // Comments section
        echo "<div id='comments-{$row['id']}' style='display:none;' class='post-comments'>
            <div id='clist-{$row['id']}' style='margin-bottom:8px;max-height:300px;overflow-y:auto;'></div>
            <div class='comment-input-wrap'>
                <img src='{$pfp}' onerror=\"this.src='uploads/profiles/default.png'\">
                <input type='text' id='cinput-{$row['id']}' class='comment-box' placeholder='Write a comment...'
                       onkeypress='if(event.key===\"Enter\")postComment({$row['id']})'>
                <button onclick='postComment({$row['id']})' style='background:none;border:none;cursor:pointer;color:#1877f2;font-size:18px;'>
                    <i class='fa-solid fa-paper-plane'></i>
                </button>
            </div>
        </div>";

        echo "</div>"; // end post-card
    }
    exit;
}

ob_end_flush();
?>