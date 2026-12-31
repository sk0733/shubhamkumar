<?php require __DIR__.'/config.php'; $csrf=csrf_token(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=htmlspecialchars(APP_NAME)?></title><link rel="stylesheet" href="assets/style.css"></head>
<body class="customer-page"><main class="chat-shell">
<header class="topbar"><div class="brand-mark">N</div><div><strong>NuraSleep Support</strong><small>Typically replies within a few minutes</small></div><span class="online-dot"></span></header>
<section id="welcome" class="welcome"><div class="avatar">N</div><h1>How can we help?</h1><p>Send us a message and our team will reply here.</p><label>Your name<input id="customerName" maxlength="80" placeholder="Enter your name"></label><button id="startBtn" class="primary">Start chat</button></section>
<section id="chatArea" class="chat-area hidden"><div id="messages" class="messages"></div><form id="sendForm" class="composer"><input id="messageInput" maxlength="2000" autocomplete="off" placeholder="Type a message…" required><button class="send-btn" aria-label="Send">➤</button></form></section>
<footer>Secure support chat · <a href="admin.php">Admin</a></footer></main>
<script>window.CHAT_CONFIG={csrf:<?=json_encode($csrf)?>,poll:3000};</script><script src="assets/chat.js"></script></body></html>