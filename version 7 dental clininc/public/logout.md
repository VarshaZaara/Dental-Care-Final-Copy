
What Already Works

• Full Session Destruction: Clicking Logout in admin.php triggers session_destroy() and redirects back to admin.php (the login screen).
• Cross-Page Protection: Because consent-form.php and save-consent.php both check $_SESSION['admin_logged_in'], logging out of admin.php immediately blocks anyone from accessing or submitting consent-form.php too.
• Per-Browser Isolation: PHP sessions are tied to each visitor's browser cookie, so another user on a different device or browser never inherits your logged-in session.

2 Small Improvements for Shared Clinic Computers

If multiple staff members share the same computer and browser at your front desk:



1. Prevent Browser Back-Button Caching (admin.php & consent-form.php):
After clicking Logout, if someone presses the browser's Back (←) button, the browser might show a cached screenshot of the dashboard (though clicking anything will still force them to log in). Add these 3 cache-control headers right after session_start(); in both admin.php and consent-form.php:php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
Use code with caution.

2. Clear Session Array Completely on Logout (admin.php):
In admin.php, clear $_SESSION = []; before session_destroy(); so the session variable is wiped in memory immediately:php
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}



session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Auto-logout after 10 minutes (600 seconds) of inactivity
$timeoutSeconds = 600;
if (!empty($_SESSION['admin_logged_in'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeoutSeconds) {
        $_SESSION = [];
        session_destroy();
        header('Location: admin.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

date_default_timezone_set('Asia/Kolkata');

require 'db.php';




consent form

<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Auto-logout after 10 minutes (600 seconds) of inactivity
$timeoutSeconds = 600;
if (!empty($_SESSION['admin_logged_in'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeoutSeconds) {
        $_SESSION = [];
        session_destroy();
        header('Location: admin.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}
?>

admin.php
if (isset($_GET['timeout'])) {
    $authError = 'You were logged out due to 5 minutes of inactivity.';
}


admin.js
  // Auto-logout after 5 minutes (300,000 ms) of inactivity
  if (document.getElementById('adminAppointmentForm')) {
    let inactivityTimer;
    const resetInactivityTimer = () => {
      clearTimeout(inactivityTimer);
      inactivityTimer = setTimeout(() => {
        window.location.href = 'admin.php?logout=1&timeout=1';
      }, 5 * 60 * 1000);
    };

    ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach((evt) => {
      document.addEventListener(evt, resetInactivityTimer, { passive: true });
    });

    resetInactivityTimer();
  }



• js/admin.js (): Appointment form validation, delete confirmation modal, and the 10-minute (10 * 60 * 1000) browser inactivity redirect are all cleanly enclosed inside DOMContentLoaded.
• server/admin.php (): Single session_start(), no-cache headers, 10-minute (600 seconds) server timeout, updated logout handler preserving ?timeout=1, and the 📋 Consent Form button in the dashboard top bar are all properly configured. (Optional cleanup: you can remove the duplicate date_default_timezone_set('Asia/Kolkata'); require 'db.php'; on lines 34–36, though require works without error.)
• server/consent-form.php (): Login guard, no-cache headers, 10-minute server and browser timeouts, URL parameter cleanup on load, PDF download links, and complete client-side validation are all properly in place.