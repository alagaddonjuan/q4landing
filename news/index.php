<?php
session_start();

$password = "internal123"; // CHANGE THIS TO YOUR DESIRED PASSWORD

if (isset($_POST['password'])) {
    if ($_POST['password'] === $password) {
        $_SESSION['news_authenticated'] = true;
    } else {
        $error = "Incorrect password.";
    }
}

if (!isset($_SESSION['news_authenticated']) || $_SESSION['news_authenticated'] !== true) {
    // Show login form
    ?>
    <!DOCTYPE html>
    <html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Internal News Login - Q4I LTD</title>
        <link href="../assets/fonts/font-awesome.css" rel="stylesheet" type="text/css">
        <link href="../assets/fonts/elegant-fonts.css" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Michroma&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.css" type="text/css">
        <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
        <style>
            :root {
                --primary: #0878F8; --secondary: #0B3A75; --bg-main: #F8FAFC; --surface: #FFFFFF;
                --text-main: #1F2937; --text-muted: #64748B;
            }
            body, html, .page-wrapper, .content-wrapper, .content-main { height: auto !important; overflow: visible !important; pointer-events: auto !important; }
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
                <div class="brand"><a href="../index.html"><img src="../color@6x.png" style="width: auto; max-height: 100px;" alt="Q4I LTD"></a></div>
                <nav>
                    <ul class="navigation">
                        <li><a href="../index.html">Home</a></li>
                    </ul>
                </nav>
            </header>
            <div class="content-wrapper">
                <div class="content-main">
                    <div class="container">
                        <div class="login-box">
                            <h2 style="color: var(--secondary); font-family: 'Michroma', sans-serif;">Internal News</h2>
                            <p style="color: var(--text-muted);">Please enter the password to view this content.</p>
                            <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
                            <form method="POST">
                                <input type="password" name="password" placeholder="Password" required>
                                <button type="submit" class="btn btn-primary">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <footer>
                <div style="text-align: center; padding: 20px 0;">
                    <a href="../privacy.html" style="color: var(--text-muted); font-size: 14px; text-decoration: underline;">Privacy Policy</a>
                </div>
            </footer>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Authenticated, show news
$slug = isset($_GET['slug']) ? basename($_GET['slug']) : '';

if (empty($slug)) {
    echo "<h1>Internal News Hub</h1><p>Please specify a news article URL. Or use the admin panel to create one.</p>";
    exit;
}

$dataFile = __DIR__ . '/../news_data/' . $slug . '.json';
$comments = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_name']) && isset($_POST['comment_text'])) {
    $comment_name = trim($_POST['comment_name']);
    $comment_text = trim($_POST['comment_text']);
    
    if (!empty($comment_name) && !empty($comment_text) && file_exists($dataFile)) {
        $data = json_decode(file_get_contents($dataFile), true);
        if ($data) {
            if (!isset($data['comments'])) $data['comments'] = [];
            $data['comments'][] = [
                'name' => htmlspecialchars($comment_name),
                'comment' => nl2br(htmlspecialchars($comment_text)),
                'date' => date('Y-m-d H:i:s')
            ];
            file_put_contents($dataFile, json_encode($data));
        }
        header("Location: ?slug=" . urlencode($slug) . "#comments");
        exit;
    }
}

if (file_exists($dataFile)) {
    $data = json_decode(file_get_contents($dataFile), true);
    if (!$data) {
        $title = "Error";
        $content = "Could not parse the news file.";
    } else {
        $title = htmlspecialchars($data['title']);
        $content = $data['content'];
        $date = htmlspecialchars($data['date']);
        if (isset($data['comments'])) {
            $comments = $data['comments'];
        }
    }
} else {
    header("HTTP/1.0 404 Not Found");
    $title = "404 Not Found";
    $content = "The news article '$slug' does not exist.";
    $date = "";
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Internal News - Q4I LTD</title>
    <link href="../assets/fonts/font-awesome.css" rel="stylesheet" type="text/css">
    <link href="../assets/fonts/elegant-fonts.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Michroma&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.css" type="text/css">
    <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
    <style>
        :root {
            --primary: #0878F8; --secondary: #0B3A75; --bg-main: #F8FAFC; --surface: #FFFFFF;
            --text-main: #1F2937; --text-muted: #64748B;
        }
        body, html, .page-wrapper, .content-wrapper, .content-main { height: auto !important; overflow: visible !important; pointer-events: auto !important; }
        body { background-color: var(--bg-main); color: var(--text-main); }
        .article { background: var(--surface); padding: 40px; border-radius: 12px; max-width: 800px; margin: 40px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: left; }
        h1 { margin-top: 0; color: var(--secondary); font-family: 'Michroma', sans-serif; font-size: 28px; line-height: 1.4; margin-bottom: 10px; }
        .date { color: var(--text-muted); font-size: 0.9em; margin-bottom: 30px; font-family: 'Montserrat', sans-serif; }
        .content { line-height: 1.8; font-size: 16px; color: #111827; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--primary); font-weight: bold; text-decoration: none; }
        .back-link:hover { color: var(--secondary); }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <header>
            <div class="brand"><a href="../index.html"><img src="../color@6x.png" style="width: auto; max-height: 100px;" alt="Q4I LTD"></a></div>
            <nav>
                <ul class="navigation">
                    <li><a href="../index.html">Home</a></li>
                </ul>
            </nav>
        </header>
        <div class="content-wrapper">
            <div class="content-main">
                <div class="container">
                    <div class="article">
                        <a href="../index.html" class="back-link">&larr; Back to Home</a>
                        <h1><?= $title ?></h1>
                        <?php if(!empty($date)): ?><div class="date">Published on: <?= date('F j, Y, g:i a', strtotime($date)) ?></div><?php endif; ?>
                        <div class="content">
                            <?= $content ?>
                        </div>
                        
                        <?php if ($title !== "Error" && $title !== "404 Not Found"): ?>
                        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #e2e8f0;">
                        
                        <div id="comments">
                            <h3 style="color: var(--secondary); font-family: 'Michroma', sans-serif;">Comments</h3>
                            
                            <?php if (!empty($comments)): ?>
                                <?php foreach($comments as $c): ?>
                                    <div style="background: #f1f5f9; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                                        <div style="font-weight: bold; color: var(--primary); margin-bottom: 5px;"><?= $c['name'] ?> <span style="color: var(--text-muted); font-size: 12px; font-weight: normal; margin-left: 10px;"><?= date('F j, Y, g:i a', strtotime($c['date'])) ?></span></div>
                                        <div style="color: var(--text-main); line-height: 1.5;"><?= $c['comment'] ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p style="color: var(--text-muted);">No comments yet. Be the first to comment!</p>
                            <?php endif; ?>
                            
                            <h4 style="margin-top: 30px; color: var(--secondary);">Leave a Comment</h4>
                            <form method="POST" action="?slug=<?= urlencode($slug) ?>#comments" style="margin-top: 15px;">
                                <div style="margin-bottom: 15px;">
                                    <input type="text" name="comment_name" placeholder="Your Name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit;">
                                </div>
                                <div style="margin-bottom: 15px; position: relative;">
                                    <textarea id="comment_text" name="comment_text" placeholder="Write your comment..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; height: 100px; resize: vertical; font-family: inherit;"></textarea>
                                    <button type="button" id="emoji-btn" style="position: absolute; bottom: 10px; right: 10px; background: none; border: none; cursor: pointer; font-size: 20px; padding: 0;">😀</button>
                                    <div id="emoji-picker-container" style="display: none; position: absolute; bottom: 40px; right: 0; z-index: 100; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 8px;">
                                        <emoji-picker></emoji-picker>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary" style="background-color: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">Post Comment</button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <footer>
            <div style="text-align: center; padding: 20px 0;">
                <a href="../privacy.html" style="color: var(--text-muted); font-size: 14px; text-decoration: underline;">Privacy Policy</a>
            </div>
        </footer>
    </div>
    
    <script type="module" src="https://unpkg.com/emoji-picker-element@1"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const emojiBtn = document.getElementById('emoji-btn');
            const pickerContainer = document.getElementById('emoji-picker-container');
            const picker = document.querySelector('emoji-picker');
            const textarea = document.getElementById('comment_text');

            if (emojiBtn && pickerContainer && picker && textarea) {
                emojiBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    pickerContainer.style.display = pickerContainer.style.display === 'none' ? 'block' : 'none';
                });

                picker.addEventListener('emoji-click', event => {
                    const cursorPosition = textarea.selectionStart;
                    const textBefore = textarea.value.substring(0, cursorPosition);
                    const textAfter = textarea.value.substring(cursorPosition, textarea.value.length);
                    textarea.value = textBefore + event.detail.unicode + textAfter;
                    textarea.selectionStart = textarea.selectionEnd = cursorPosition + event.detail.unicode.length;
                    textarea.focus();
                    pickerContainer.style.display = 'none';
                });

                document.addEventListener('click', event => {
                    if (!pickerContainer.contains(event.target) && event.target !== emojiBtn) {
                        pickerContainer.style.display = 'none';
                    }
                });
            }
        });
    </script>
</body>
</html>
