
Final Security Checklist

• .htaccess: Blocks /server/uploads/, /PHPMailer/, db.php, and sends X-Robots-Tag: noindex, nofollow, noarchive for /server/.
• robots.txt: Disallows /server/ and /PHPMailer/ for all crawlers.
• admin.php & consent-form.php: Enforces session login and 10-minute inactivity timeout.
• save-consent.php: Blocks unauthenticated POST requests with 403 Forbidden.
• save_appointment.php: Restricts submissions to POST requests from premsdentalcare.in.




1. Test .htaccess Folder & File Blocks (Expect 403 Forbidden)

These commands verify that direct browser access to internal files and uploads is denied:
bash
# 1. Check db.php is blocked (Expect: HTTP/2 403)
curl -I https://premsdentalcare.in

# 2. Check uploaded consent forms folder is blocked (Expect: HTTP/2 403)
curl -I https://premsdentalcare.in

# 3. Check PHPMailer folder is blocked (Expect: HTTP/2 403)
curl -I https://premsdentalcare.in
Use code with caution.

2. Test Crawler noindex Header on /server/ (Expect X-Robots-Tag)

Verify that your server sends the noindex directive to search engines and AI bots:
bash
curl -I https://premsdentalcare.in
Use code with caution.
• Expected output in headers: X-Robots-Tag: noindex, nofollow, noarchive

3. Test save-consent.php Session Block (Expect 403 Forbidden)

Verify that unauthenticated POST requests cannot bypass the admin login:
bash
curl -i -X POST https://premsdentalcare.in \
  -d "patient_name=TestUser"
Use code with caution.
• Expected output: HTTP/2 403 and Unauthorized access.

4. Test save_appointment.php Method & Origin Checks

Run these two checks to confirm external websites are blocked while your own website can still submit bookings:
bash
# A. Direct GET request (Expect: HTTP/2 405 Method Not Allowed)
curl -i https://premsdentalcare.in

# B. POST request from an unauthorized external domain (Expect: HTTP/2 403 Forbidden origin)
curl -i -X POST https://premsdentalcare.in \
  -H "Content-Type: application/json" \
  -H "Origin: https://evil-site.com" \
  -d '{"patient_name":"Bot Test","patient_phone":"9876543210"}'
Use code with caution.

Important Reminder Before Uploading

In the previous snippet of save_appointment.php, $GOOGLE_SCRIPT_URL had a placeholder (https://google.com). Make sure you keep your real Apps Script URL in server/save_appointment.php:
php
$GOOGLE_SCRIPT_URL = "https://google.com";
Use code with caution.
If any of those curl checks return a 200 or 302 instead of 403, share the response headers here and I can help adjust the rule for your hosting environment.







1. Test .htaccess Folder & File Blocks (Expect 403 Forbidden)

powershell
# 1. Check db.php is blocked (Expect: 403 Forbidden)
curl.exe -I https://premsdentalcare.in

# 2. Check uploaded consent forms folder is blocked (Expect: 403 Forbidden)
curl.exe -I https://premsdentalcare.in

# 3. Check PHPMailer folder is blocked (Expect: 403 Forbidden)
curl.exe -I https://premsdentalcare.in
Use code with caution.

2. Test Crawler noindex Header on /server/ (Expect X-Robots-Tag)

powershell
curl.exe -I https://premsdentalcare.in
Use code with caution.
• Expected output in headers: X-Robots-Tag: noindex, nofollow, noarchive

3. Test save-consent.php Session Block (Expect 403 Forbidden)

powershell
curl.exe -i -X POST https://premsdentalcare.in -d "patient_name=TestUser"
Use code with caution.
• Expected output: HTTP/2 403 and Unauthorized access.

4. Test save_appointment.php Method & Origin Checks

powershell
# A. Direct GET request (Expect: 405 Method Not Allowed)
curl.exe -i https://premsdentalcare.in

# B. POST request from an unauthorized external domain (Expect: 403 Forbidden origin)
curl.exe -i -X POST https://premsdentalcare.in -H "Content-Type: application/json" -H "Origin: https://evil-site.com" -d '{\"patient_name\":\"Bot Test\",\"patient_phone\":\"9876543210\"}'
Use code with caution.

Note on $GOOGLE_SCRIPT_URL in save_appointment.php

Before testing save_appointment.php, make sure $GOOGLE_SCRIPT_URL in your file uses your actual Google Apps Script deployment URL (https://google.com) rather than https://google.com.
Once you run those curl.exe commands, paste the output here if any endpoint returns an unexpected status code so I can help troubleshoot it.
