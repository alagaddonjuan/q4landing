<?php
session_start();

$admin_password = "P@ssw0rds2479"; // CHANGE THIS ADMIN PASSWORD

if (isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $admin_password) {
        $_SESSION['news_admin'] = true;
    } else {
        $error = "Incorrect admin password.";
    }
}

if (!isset($_SESSION['news_admin']) || $_SESSION['news_admin'] !== true) {
    // Show admin login
    ?>
    <!DOCTYPE html>
    <html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>News Admin Login - Q4I LTD</title>
        <link href="assets/fonts/font-awesome.css" rel="stylesheet" type="text/css">
        <link href="assets/fonts/elegant-fonts.css" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Michroma&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css" type="text/css">
        <link rel="stylesheet" href="assets/css/style.css" type="text/css">
        <style>
            :root {
                --primary: #0878F8; --secondary: #0B3A75; --bg-main: #F8FAFC; --surface: #FFFFFF;
                --text-main: #1F2937; --text-muted: #64748B;
            }
            body { background-color: var(--bg-main); color: var(--text-main); }
            .login-box { background: var(--surface); padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 450px; margin: 60px auto; text-align: center; }
            input[type="password"] { padding: 12px; width: 100%; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
            .btn-primary { background-color: var(--primary); color: #fff; border: none; padding: 12px 30px; font-weight: bold; border-radius: 4px; }
            .btn-primary:hover { background-color: var(--secondary); }
            .error { color: #EF4444; margin-bottom: 15px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="page-wrapper">
            <header>
                <div class="brand"><a href="index.html"><img src="color@6x.png" style="width: auto; max-height: 100px;" alt="Q4I LTD"></a></div>
            </header>
            <div class="content-wrapper">
                <div class="content-main">
                    <div class="container">
                        <div class="login-box">
                            <h2 style="color: var(--secondary); font-family: 'Michroma', sans-serif;">News Admin</h2>
                            <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
                            <form method="POST">
                                <input type="password" name="admin_password" placeholder="Admin Password" required>
                                <button type="submit" class="btn btn-primary">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <footer>
                <div style="text-align: center; padding: 20px 0;">
                    <a href="privacy.html" style="color: var(--text-muted); font-size: 14px; text-decoration: underline;">Privacy Policy</a>
                </div>
            </footer>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Log out logic
if (isset($_GET['logout'])) {
    unset($_SESSION['news_admin']);
    header("Location: news_admin.php");
    exit;
}

function createSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    return $slug;
}

$message = "";
$edit_title = "";
$edit_content = "";
$original_slug = "";

if (isset($_GET['edit'])) {
    $edit_slug = basename($_GET['edit']);
    $edit_file = __DIR__ . '/news_data/' . $edit_slug . '.json';
    if (file_exists($edit_file)) {
        $edit_data = json_decode(file_get_contents($edit_file), true);
        if ($edit_data) {
            $edit_title = $edit_data['title'];
            $edit_content = $edit_data['content'];
            $original_slug = $edit_slug;
        }
    }
}

if (isset($_POST['title']) && isset($_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $posted_original_slug = isset($_POST['original_slug']) ? trim($_POST['original_slug']) : '';
    
    if (!empty($title) && !empty($content)) {
        $slug = !empty($posted_original_slug) ? $posted_original_slug : createSlug($title);
        $data = [
            'title' => $title,
            'content' => $content,
            'date' => date('Y-m-d H:i:s')
        ];
        
        $filePath = __DIR__ . '/news_data/' . $slug . '.json';
        file_put_contents($filePath, json_encode($data));
        
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $domainName = $_SERVER['HTTP_HOST'];
        $basePath = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $full_url = $protocol . $domainName . $basePath . "/news/index.php?slug=" . $slug;
        
        if (!empty($posted_original_slug)) {
            $message = "News article updated successfully! URL: <a href='$full_url' target='_blank'>$full_url</a> <button type='button' class='btn-copy' onclick=\"copyToClipboard('$full_url', this)\">Copy URL</button>";
        } else {
            $message = "News created successfully! URL: <a href='$full_url' target='_blank'>$full_url</a> <button type='button' class='btn-copy' onclick=\"copyToClipboard('$full_url', this)\">Copy URL</button>";
        }
        
        // Clear edit state after successful post
        $edit_title = "";
        $edit_content = "";
        $original_slug = "";
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Internal News - Q4I LTD</title>
    <link href="assets/fonts/font-awesome.css" rel="stylesheet" type="text/css">
    <link href="assets/fonts/elegant-fonts.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Michroma&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css" type="text/css">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <style>
        :root {
            --primary: #0878F8; --secondary: #0B3A75; --bg-main: #F8FAFC; --surface: #FFFFFF;
            --text-main: #1F2937; --text-muted: #64748B;
        }
        body, html, .page-wrapper, .content-wrapper, .content-main { height: auto !important; overflow: visible !important; pointer-events: auto !important; }
        body { background-color: var(--bg-main); color: var(--text-main); }
        .admin-panel { background: var(--surface); padding: 40px; border-radius: 12px; max-width: 800px; margin: 40px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2, h3 { color: var(--secondary); font-family: 'Michroma', sans-serif; }
        .form-group { margin-bottom: 20px; }
        label { font-weight: bold; color: var(--text-muted); margin-bottom: 5px; display: block; }
        input[type="text"], textarea { width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; }
        textarea { height: 250px; resize: vertical; }
        .btn-success { background-color: #108981; color: white; border: none; padding: 12px 30px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        .btn-success:hover { background-color: #0b6b64; }
        .logout { float: right; color: #EF4444; text-decoration: none; font-weight: bold; }
        .message { padding: 15px; background: #e0f2fe; color: #0284c7; border-radius: 4px; margin-bottom: 25px; border-left: 4px solid #0284c7; }
        ul.news-list { list-style-type: none; padding: 0; }
        ul.news-list li { padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
        ul.news-list li a { text-decoration: none; color: var(--primary); font-weight: 500; }
        ul.news-list li a:hover { color: var(--secondary); text-decoration: underline; }
        .btn-copy { background-color: var(--primary); color: white; border: none; padding: 6px 12px; font-size: 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-copy:hover { background-color: var(--secondary); }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <header>
            <div class="brand"><a href="index.html"><img src="color@6x.png" style="width: auto; max-height: 100px;" alt="Q4I LTD"></a></div>
        </header>
        <div class="content-wrapper">
            <div class="content-main">
                <div class="container">
                    <div class="admin-panel">
                        <a href="?logout=1" class="logout">Logout</a>
                        <h2>Create Internal News</h2>
                        <?php if(!empty($message)) echo "<div class='message'>$message</div>"; ?>
                        
                        <form method="POST" action="news_admin.php">
                            <?php if(!empty($original_slug)): ?>
                                <input type="hidden" name="original_slug" value="<?php echo htmlspecialchars($original_slug); ?>">
                            <?php endif; ?>
                            <div class="form-group">
                                <label>Title:</label>
                                <input type="text" name="title" required placeholder="e.g. Q4 Important Updates" value="<?php echo htmlspecialchars($edit_title); ?>">
                            </div>
                            <div class="form-group">
                                <label>Content (HTML tags allowed):</label>
                                <textarea name="content" placeholder="Write your news content here..."><?php echo htmlspecialchars($edit_content); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-success"><?php echo empty($original_slug) ? "Publish Article" : "Update Article"; ?></button>
                            <?php if(!empty($original_slug)): ?>
                                <a href="news_admin.php" style="margin-left: 15px; color: var(--text-muted); text-decoration: underline;">Cancel Edit</a>
                            <?php endif; ?>
                        </form>
                        
                        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #e2e8f0;">
                        
                        <h3>Existing News Articles:</h3>
                        <ul class="news-list">
                        <?php
                        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                        $domainName = $_SERVER['HTTP_HOST'];
                        $basePath = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                        
                        $files = glob(__DIR__ . '/news_data/*.json');
                        if (empty($files)) {
                            echo "<li><span style='color: #94a3b8;'>No news articles created yet.</span></li>";
                        } else {
                            foreach($files as $file) {
                                $basename = basename($file, '.json');
                                $full_url = $protocol . $domainName . $basePath . "/news/index.php?slug=" . $basename;
                                echo "<li style='display: flex; justify-content: space-between; align-items: center;'><a href='$full_url' target='_blank'>$basename</a> <div><a href='?edit=$basename' class='btn-copy' style='background:#f59e0b; text-decoration:none; margin-right:5px;'>Edit</a><button type='button' class='btn-copy' onclick=\"copyToClipboard('$full_url', this)\">Copy URL</button></div></li>";
                            }
                        }
                        ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <footer>
            <div style="text-align: center; padding: 20px 0;">
                <a href="privacy.html" style="color: var(--text-muted); font-size: 14px; text-decoration: underline;">Privacy Policy</a>
            </div>
        </footer>
    </div>
    
    <script>
    function fallbackCopyTextToClipboard(text, btn) {
      var textArea = document.createElement("textarea");
      textArea.value = text;
      textArea.style.top = "0";
      textArea.style.left = "0";
      textArea.style.position = "fixed";
      document.body.appendChild(textArea);
      textArea.focus();
      textArea.select();
      try {
        var successful = document.execCommand('copy');
        if(successful) {
            btn.innerText = 'Copied!';
            setTimeout(() => btn.innerText = 'Copy URL', 2000);
        } else {
            btn.innerText = 'Failed';
        }
      } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
      }
      document.body.removeChild(textArea);
    }

    function copyToClipboard(text, btn) {
      if (!navigator.clipboard || !window.isSecureContext) {
        fallbackCopyTextToClipboard(text, btn);
        return;
      }
      navigator.clipboard.writeText(text).then(function() {
        btn.innerText = 'Copied!';
        setTimeout(() => btn.innerText = 'Copy URL', 2000);
      }, function(err) {
        fallbackCopyTextToClipboard(text, btn);
      });
    }
    </script>
    
    <!-- TinyMCE HTML Editor -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.7/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: 'textarea[name="content"]',
            height: 400,
            menubar: false,
            plugins: [
                'advlist autolink lists link image charmap print preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount emoticons'
            ],
            toolbar: 'undo redo | formatselect | ' +
            'bold italic backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | emoticons | code | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
            branding: false
        });
    </script>
</body>
</html>
