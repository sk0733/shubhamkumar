NURASLEEP LIVE CHAT - INSTALLATION

आवश्यकताएँ:
- cPanel hosting पर PHP 7.4+ (PHP 8.x recommended)
- MySQL की जरूरत नहीं
- Cron Jobs की जरूरत नहीं
- PHP session और data/chats folder में write permission

INSTALL:
1. ZIP को extract करें और सभी files/folders को public_html/demo/ में upload करें.
2. Browser में https://nurasleep.co.uk/demo/setup.php खोलें.
3. Admin username, 10+ character password और optional report email सेट करें.
4. Setup के बाद cPanel File Manager से setup.php delete कर दें.
5. Customer chat: https://nurasleep.co.uk/demo/
6. Admin panel: https://nurasleep.co.uk/demo/admin.php

HTML WEBSITE में लगाना:
जिस HTML page में chat दिखाना है, उसमें यह iframe जोड़ें:
<iframe src="https://nurasleep.co.uk/demo/" title="NuraSleep live chat" style="position:fixed;right:20px;bottom:20px;width:370px;height:620px;max-width:calc(100vw - 24px);max-height:calc(100vh - 24px);border:0;border-radius:16px;z-index:99999;box-shadow:0 8px 35px #0002" loading="lazy"></iframe>

CSV EXPORT:
Admin login करें और Export CSV दबाएँ. Excel में खुल जाएगा.

EMAIL REPORT:
Setup में report email दें. Admin dashboard में Email report दबाने पर उस समय का report mail होगा.
Cron नहीं होने के कारण यह automatic daily email नहीं है. Automatic daily mail के लिए hosting cron या external scheduler चाहिए.

DATA / BACKUP:
हर conversation data/chats/ में अलग JSON file में save होती है. नियमित backup लें.
data/ folder को public web access से protect करें. यदि Apache hosting है तो data/.htaccess में:
Require all denied
(पुराने Apache के लिए: Deny from all)

SECURITY:
- setup.php को setup के बाद delete करें.
- HTTPS enable रखें.
- मजबूत admin password रखें.
- Admin login session और CSRF token enabled हैं.
- यह basic text-chat starter है; file uploads, typing indicator, read receipts और end-to-end encryption शामिल नहीं हैं.
- Shared hosting पर PHP file locking के साथ JSON storage छोटे/मध्यम traffic के लिए ठीक है; बहुत अधिक concurrent traffic पर database बेहतर होगा.
