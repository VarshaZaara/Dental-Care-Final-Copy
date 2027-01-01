sw.js



What Changed & Why

• IS_LOCALHOST Bypass: On localhost:8000, activate deletes pdc-cache-v1-static and pdc-cache-v1-pages automatically, and fetch steps aside so every refresh shows your latest CSS/HTML without touching DevTools.
• Stale-While-Revalidate for CSS/JS: In production, visitors still get instant offline/cached loads, but the service worker automatically updates app.css in the background whenever you deploy changes (without requiring you to bump CACHE_VERSION every time).
• Safe .catch() Fallback: Added .catch(() => cachedRes) to networkFetch so offline requests never throw an unhandled promise rejection in the console (which caused the red × 1 badge in your screenshot).
If you also want to check your HTML registration script (the navigator.serviceWorker.register('/sw.js') snippet in your pages) so it doesn't register at all on localhost, paste it here and I can clean that up too.
Try without personalization






effects always take splace when i move scroll from top to down

Here is the complete, refactored CSS and JavaScript with:
1. Strictly isolated 6-breakpoint + Micro responsive system (xxl, xl, lg, md, sm, xs, and Micro <= 380px).
2. Whole-page text moving bottom-to-top (translateY(48px) → 0) on every top-to-down scroll.
3. Cards, process steps, and FAQ accordion items sliding right-to-left one by one, with inner card text rising bottom-to-top.
4. Two-column images sliding from left (left side) and right (right side).
5. Glossy button shine sweep and radiant glow across all buttons.


/* =========================================================
 COMPLETE 6-BREAKPOINT RESPONSIVE SYSTEM (+ MICRO SUB-TIER)
• Micro (<= 380px)        : iPhone SE, small Android phones
• 1. xs (< 576px)         : Standard smartphones (portrait)
• 2. sm (576px–767.98px)  : Large phones (landscape), small tablets
• 3. md (768px–991.98px)  : iPad Mini, iPad Air, tablets (portrait)
• 4. lg (992px–1199.98px) : iPad Pro, Nest Hub (1024px), small laptops
• 5. xl (1200px–1399.98px): Standard 13"–15" laptops
• 6. xxl (>= 1400px)      : Desktop monitors, 2K/4K wide screens
========================================================= */
/* =========================================================
   6. COMPLETE 6-BREAKPOINT RESPONSIVE SYSTEM (+ MICRO TIER)
   ========================================================= */





deployment id :

AKfycby8bMWn-3T-t_nVxrWE75WzZas-nzg4W8WznZOl9vAsQpeR6vzWEvP9ChfqXSeTL-VA

web app url:

https://script.google.com/macros/s/AKfycby8bMWn-3T-t_nVxrWE75WzZas-nzg4W8WznZOl9vAsQpeR6vzWEvP9ChfqXSeTL-VA/exec




https://docs.google.com/spreadsheets/d/1TVP72Oew9WAP9QrZq7bpOSTMfR2ijUt3-P0Lgdj0Ghw/edit?gid=0#gid=0


llms.txt
htaccess
robot.txt
xml site map

index page

<section class="section bg-light faq-section" id="faq">
  <div class="container faq-container">
    <div class="section-header text-center">
      <span class="eyebrow">CLINIC OVERVIEW</span>
      <h2>Frequently Asked Questions</h2>
      <p class="section-sub">Everything you need to know before your visit in Tiruvottiyur</p>
    </div>
    <div class="faq-block">
      <details open>
        <summary>Which dental specialists are available at Prem's Dental Care in Chennai?</summary>
        <p>Our multi-specialty dental clinic brings together <strong>5 credentialed specialists</strong>: an endodontist (root canals), an orthodontist (braces and clear aligners), an oral surgeon (dental implants and wisdom tooth surgery), a cosmetic dentist (veneers and teeth whitening), and a pediatric dentist for children.</p>
      </details>
      <details>
        <summary>What dental treatments are offered under one roof in Tiruvottiyur?</summary>
        <p>We provide General Dentistry, Ultrasonic Teeth Cleaning, Single-Sitting Root Canal Therapy, 3D-Guided Titanium Dental Implants, Metal &amp; Ceramic Braces, Clear Aligners, Wisdom Tooth Extractions, Laser Gum Care, Pediatric Dentistry, and Full Mouth Rehabilitation.</p>
      </details>
      <details>
        <summary>Does Prem's Dental Care offer 0% EMI and transparent treatment pricing?</summary>
        <p>Yes. Before starting any procedure, your specialist explains all clinical options on screen with an itemized, upfront quote—plus flexible <strong>0% interest monthly EMI plans</strong> for implants, aligners, and full-mouth rehabilitation.</p>
      </details>
    </div>
  </div>
</section>



appointmnet page

<section class="section bg-light faq-section">
  <div class="container faq-container">
    <div class="section-header text-center">
      <span class="eyebrow">SCHEDULING HELP</span>
      <h2>Appointment &amp; Booking FAQs</h2>
    </div>
    <div class="faq-block">
      <details open>
        <summary>How do I confirm my dental appointment slot on WhatsApp?</summary>
        <p>Fill out the booking form on the Prem's Dental Care Appointments page with your treatment, specialist, date, and preferred time. Clicking <strong>Book via WhatsApp</strong> opens a pre-filled message to <strong>+91 9176620666</strong> for instant reception confirmation.</p>
      </details>
      <details>
        <summary>Are same-day emergency dental visits available at Prem's Dental Care?</summary>
        <p>Yes. Prem's Dental Care reserves daily priority slots between <strong>10:00 AM to 1:00 PM and 5:00 PM to 9:00 PM</strong> (Monday to Saturday) for acute toothaches, swelling, and urgent dental care.</p>
      </details>
      <details>
        <summary>Can I reschedule or cancel my booked appointment?</summary>
        <p>Yes. Simply call or send a WhatsApp message to <strong>+91 9176620666</strong> at least 2 hours before your scheduled time slot, and our reception team will gladly move your visit to another convenient slot at zero fee.</p>
      </details>
    </div>
  </div>
</section>


1. Why Add It to All Public Content Pages?

• Consistent Behavior Across Pages: Every public page (index.html, about.html, treatment.html, facilities.html, blog.html, and service pages) contains below-the-fold images (clinic photos, treatment images, Google Maps embeds). Including lazyloading.js on all of them ensures every page loads faster on mobile connections.
• Automatic Handling: If lazyloading.js automatically finds images or iframes on the page (for example, using IntersectionObserver on data-src or data-bg), each HTML page needs that script loaded so those elements actually appear when a visitor scrolls down.
• Browser Caching Makes It Free: Once a visitor loads lazyloading.js on your Home page, their browser caches it. Navigating to About Us or Treatments loads it from local cache in 0 milliseconds—it does not re-download it.

2. Which Pages Do NOT Need It?

You can safely omit lazyloading.js from pages with no heavy images or embeds:
• public/contact.html (unless you lazy-load the Google Map <iframe>)
• public/appointment.html
• server/admin.php and server/consent-form.php

3. Alternative: Native Browser Lazy Loading (Zero JS Needed)

For standard <img> and <iframe> tags, modern browsers already support native lazy loading without any JavaScript file at all—just add loading="lazy" directly to the tag:
html
<img src="/images/clinic-suite.webp" alt="..." width="800" height="533" loading="lazy">




User-agent: *
Allow: /
Disallow: /db.php
Disallow: /save_appointment.php
Disallow: /admin.php
Disallow: /server/
Disallow: /PHPMailer/

Sitemap: https://premsdentalcare.in/sitemap.xml



document.addEventListener('DOMContentLoaded', () => {

  // Clean ?status=saved from URL so browser refresh starts fresh
  if (window.location.search.includes('status=')) {
    window.history.replaceState({}, document.title, window.location.pathname);
  }
