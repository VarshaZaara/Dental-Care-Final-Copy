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

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consent Form - Prem's Dental Care</title>
  
  <!-- Prem's Dental Care Tooth & Sparkles Favicon -->
  <link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='5 4 53 55' fill='none'%3E%3Cpath d='M27 16C20 16 17 22 18 30C19 37 22 49 25 55C26.8 58.2 29.5 56.5 31 50C32.5 43.5 34.2 40.5 37 40.5C39.8 40.5 41.5 43.5 43 50C44.5 56.5 47.2 58.2 49 55C52 49 55 37 56 30C57 22 54 16 47 16C42.5 16 39.8 18.5 37 18.5C34.2 18.5 31.5 16 27 16Z' fill='%23ffffff' stroke='%23AD56C4' stroke-width='4.2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M14 9C14.6 13.4 16.6 15.4 21 16C16.6 16.6 14.6 18.6 14 23C13.4 18.6 11.4 16.6 7 16C11.4 15.4 13.4 13.4 14 9Z' fill='%23FF8DA1'/%3E%3Cpath d='M23 5C23.3 7.5 24.5 8.7 27 9C24.5 9.3 23.3 10.5 23 13C22.7 10.5 21.5 9.3 19 9C21.5 8.7 22.7 7.5 23 5Z' fill='%23FF8DA1'/%3E%3Cpath d='M10 23C10.3 25.5 11.5 26.7 14 27C11.5 27.3 10.3 28.5 10 31C9.7 28.5 8.5 27.3 6 27C8.5 26.7 9.7 25.5 10 23Z' fill='%23FF8DA1'/%3E%3C/svg%3E">

 
  <style>
*, *::before, *::after {
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f4f7fa;
  color: #1f2937;
  margin: 0;
  padding: 20px;
}

.container {
  max-width: 820px;
  margin: 0 auto;
  background: #ffffff;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  border-top: 5px solid #0f4c81;
}

/* ==========================================================================
   HEADER & ACTION BUTTONS
   ========================================================================== */

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 16px;
  margin-bottom: 20px;
}

.clinic-title h1 {
  margin: 0;
  color: #0f4c81;
  font-size: 24px;
  text-transform: uppercase;
  line-height: 1.2;
}

.clinic-title p {
  margin: 4px 0 0;
  color: #6b7280;
  font-size: 13px;
}

.top-bar-actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  align-items: center;
}

.btn {
  padding: 9px 14px;
  border: none;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  transition: background-color 0.2s ease, opacity 0.2s ease;
}

.btn-download {
  background-color: #0f4c81;
  color: #ffffff;
}

.btn-submit {
  background-color: #0f4c81;
  color: #ffffff;
  display: flex !important;
  width: 280px !important;
  max-width: 100% !important;
  padding: 13px 24px;
  font-size: 15.5px;
  margin: 15px auto 0 !important;
}

.btn:hover,
.btn-tamil:hover,
.top-bar-actions a:nth-child(2):hover,
.btn-admin:hover,
.top-bar-actions a:nth-child(3):hover,
.btn-submit:hover {
  opacity: 0.95;
  background-color: #98F516 !important;
  color: #1e1b4b !important;
}

/* ==========================================================================
   FORM LAYOUT & INPUTS
   ========================================================================== */

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-bottom: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.form-group.full-width {
  grid-column: span 2;
}

label {
  font-weight: 600;
  font-size: 13.5px;
  margin-bottom: 6px;
  color: #111827;
}

input, textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  font-size: 14px;
  font-family: inherit;
  background-color: #ffffff;
}

input:focus, textarea:focus {
  outline: none;
  border-color: #0f4c81;
}

.form-error {
  color: #dc2626;
  font-size: 12.5px;
  margin-top: 4px;
  font-weight: 500;
}

/* ==========================================================================
   CONSENT CLAUSES & ALERTS
   ========================================================================== */

.clauses-box {
  background: #f8fafc;
  border: 1px solid #cbd5e1;
  padding: 16px;
  border-radius: 6px;
  margin: 18px 0;
  font-size: 13.5px;
  line-height: 1.55;
}

.clauses-box p {
  margin: 0 0 10px;
  text-align: justify;
  hyphens: auto;
}

.clauses-box p:last-child {
  margin-bottom: 0;
}

.checkbox-agree {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  margin-top: 12px;
  font-weight: 600;
  color: #0f4c81;
  cursor: pointer;
  text-align: left;
}

.checkbox-agree input[type="checkbox"] {
  width: 18px;
  height: 18px;
  margin-top: 2px;
  flex-shrink: 0;
}

.alert {
  padding: 12px 16px;
  border-radius: 6px;
  margin-bottom: 18px;
  font-weight: 600;
}

.alert-success {
  background: #dcfce7;
  color: #166534;
  border: 1px solid #86efac;
}

.alert-warning {
  background: #fef9c3;
  color: #854d0e;
  border: 1px solid #fde047;
}

#consentFormMsg {
  margin-top: 12px;
  font-weight: 600;
  font-size: 14px;
  text-align: center;
}

/* ==========================================================================
   RESPONSIVE BREAKPOINTS
   ========================================================================== */

/* 1. Large phones (landscape) & small tablets (576px–767.98px) */
@media (min-width: 576px) and (max-width: 767.98px) {
  body {
    padding: 16px;
  }
  .container {
    max-width: 540px;
    padding: 24px 20px;
  }
  .top-bar {
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 14px;
  }
  .clinic-title {
    width: 100%;
    text-align: center;
  }
  .top-bar-actions {
    width: 100%;
    justify-content: center;
    gap: 8px;
  }
  .top-bar-actions .btn {
    width: auto;
    padding: 8px 14px;
    font-size: 12.5px;
  }
  .form-grid {
    grid-template-columns: 1fr;
    gap: 14px;
    width: 90%;
    margin: 0 auto 16px;
  }
  .form-group.full-width {
    grid-column: span 1;
  }
  .clauses-box {
    width: 90%;
    margin: 18px auto;
  }
  .btn-submit {
    width: 220px !important;
    margin: 18px auto 0 !important;
    padding: 11px 20px;
    font-size: 14px;
  }
}

/* 2. Standard smartphones (portrait) (< 576px) */
@media (max-width: 575.98px) {
  body {
    padding: 12px 10px;
  }
  .container {
    padding: 20px 16px;
    border-radius: 12px;
  }
  .top-bar {
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 14px;
    padding-bottom: 18px;
    margin-bottom: 20px;
  }
  .clinic-title {
    width: 100%;
    text-align: center;
  }
  .clinic-title h1 {
    font-size: 21px;
    letter-spacing: 0.4px;
  }
  .clinic-title p {
    font-size: 13px;
    color: #4b5563;
    margin-top: 4px;
  }
  .top-bar-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    width: 100%;
    max-width: 340px;
    margin: 0 auto;
  }
  .top-bar-actions .btn {
    width: 100% !important;
    max-width: none !important;
    padding: 10px 8px;
    font-size: 12px;
    border-radius: 8px;
    white-space: nowrap;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
  }
  .top-bar-actions .btn:nth-child(3) {
    grid-column: span 2;
    width: 160px !important;
    margin: 2px auto 0;
    padding: 8px 14px;
    font-size: 12px;
  }
  .form-grid {
    grid-template-columns: 1fr;
    gap: 14px;
    width: 92%;
    margin: 0 auto 16px;
  }
  .form-group.full-width {
    grid-column: span 1;
  }
  label {
    font-size: 13px;
    margin-bottom: 5px;
  }
  input, textarea {
    padding: 9px 11px;
    font-size: 14px;
    border-radius: 8px;
  }
  .clauses-box {
    width: 92%;
    margin: 18px auto;
    padding: 14px;
    font-size: 13px;
    border-radius: 8px;
  }
  .btn-submit {
    width: 210px !important;
    max-width: 88% !important;
    margin: 18px auto 4px !important;
    padding: 11px 18px;
    font-size: 14px;
    border-radius: 8px;
  }
}

/* 3. Micro smartphones (<= 380px) — iPhone SE, small Android phones */
@media (max-width: 380px) {
  body {
    padding: 8px 6px;
  }
  .container {
    padding: 16px 12px;
  }
  .clinic-title h1 {
    font-size: 18px;
  }
  .clinic-title p {
    font-size: 12px;
  }
  .top-bar-actions {
    max-width: 300px;
    gap: 6px;
  }
  .top-bar-actions .btn {
    padding: 9px 6px;
    font-size: 11px;
  }
  .form-grid,
  .clauses-box {
    width: 95%;
  }
  label {
    font-size: 12.5px;
  }
  input, textarea {
    padding: 8px 10px;
    font-size: 13.5px;
  }
  .clauses-box {
    padding: 11px;
    font-size: 12.5px;
    line-height: 1.48;
  }
  .checkbox-agree {
    font-size: 12.5px;
    gap: 8px;
  }
  .btn-submit {
    width: 190px !important;
    padding: 10px 14px;
    font-size: 13.5px;
  }
}


</style>
</head>
<body>

  <div class="container">
    <div class="top-bar">
    <div class="clinic-title">
      <h1>Prem's Dental Care</h1>
      <p>Consent Form for Dental Surgery</p>
    </div>
    <div class="top-bar-actions">
      <a href="prems-dental-care-consent-form-en.pdf" 
         download="Prems-Dental-Care-Consent-Form-English.pdf" 
         class="btn btn-download">
        Download PDF (English)
      </a>
      <a href="prems-dental-care-consent-form-ta.pdf" 
         download="Prems-Dental-Care-Consent-Form-Tamil.pdf" 
         class="btn btn-download" 
         style="background-color: #0f766e;">
        Download PDF (தமிழ்)
      </a>
      <a href="admin.php" 
         class="btn btn-download" 
         style="background-color: #475569;">
        Admin Portal
      </a>
    </div>
  </div>



  <?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] === 'saved'): ?>
      <div class="alert alert-success">
        Consent form saved to Google Drive (PDF) and Google Sheets successfully!
      </div>
    <?php else: ?>
      <div class="alert alert-warning">
        Failed to save to Google Drive &amp; Google Sheets.
        <?php if (!empty($_GET['err'])): ?>
          <br><small>Details: <?php echo htmlspecialchars($_GET['err']); ?></small>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <form id="consentForm" action="save-consent.php" method="POST" enctype="multipart/form-data" novalidate>
    <div class="form-grid">
      <div class="form-group">
        <label for="consentDate">Date *</label>
        <input type="date" id="consentDate" name="consent_date" value="<?php echo date('Y-m-d'); ?>">
      </div>
      <div class="form-group">
        <label for="patientId">Patient ID / No.</label>
        <input type="text" id="patientId" name="patient_id" placeholder="e.g., PDC-104">
      </div>
      <div class="form-group">
        <label for="patientName">Patient Name *</label>
        <input type="text" id="patientName" name="patient_name" placeholder="Enter patient name">
      </div>
      <div class="form-group">
        <label for="patientAge">Age (Years) *</label>
        <input type="number" id="patientAge" name="patient_age" min="1" max="120" placeholder="e.g., 32">
      </div>
      <div class="form-group full-width">
        <label for="doctorName">Doctor Name (Dr.) *</label>
        <input type="text" id="doctorName" name="doctor_name" placeholder="Enter doctor's name">
      </div>
      <div class="form-group">
        <label for="dentalProcedure">Procedure *</label>
        <input type="text" id="dentalProcedure" name="dental_procedure" placeholder="e.g., Root Canal / Extraction">
      </div>
      <div class="form-group">
        <label for="toothArea">Tooth / Area *</label>
        <input type="text" id="toothArea" name="tooth_area" placeholder="e.g., Lower Right Molar (46)">
      </div>
      <div class="form-group full-width">
        <label for="medicalHistory">Medical History, Allergies, or Current Medications</label>
        <textarea id="medicalHistory" name="medical_history" rows="3" placeholder="Write any allergies, diabetes, BP, or medicines taken (or write 'None')"></textarea>
      </div>
    </div>

    <div class="clauses-box" id="clausesBox">
      <p><strong>Explanation of Procedure &amp; Risks:</strong> The doctor has explained to me the nature and purpose of the procedure, its expected benefits, available alternatives, and possible risks or complications such as pain, swelling, bleeding, infection, delayed healing, and potential injury to nearby teeth, gums, or nerves.</p>
      <p><strong>Anesthesia &amp; Additional Treatment:</strong> I also give my consent for the administration of local anesthesia and for any additional or modified treatment deemed clinically necessary by the doctor during the course of the procedure.</p>
      <p><strong>Medical History Disclosure:</strong> I confirm that I have accurately informed the doctor about my complete medical history, known allergies, and all current medications or supplements I am taking.</p>

      <label class="checkbox-agree" for="agreeTerms">
        <input type="checkbox" id="agreeTerms">
        <span>I have read and agree to the above dental surgery consent terms.</span>
      </label>
    </div>

    <div class="form-grid">
      <div class="form-group full-width">
        <label for="patientFullName">Patient / Guardian Full Name *</label>
        <input type="text" id="patientFullName" name="patient_full_name" placeholder="Full legal name">
      </div>
      <div class="form-group full-width">
        <label for="signedFile">Upload Signed / Scanned Consent Form (PDF, JPG, PNG - Max 3MB, Optional)</label>
        <input type="file" id="signedFile" name="signed_file" accept=".pdf,.jpg,.jpeg,.png">
      </div>
    </div>

    <p id="consentFormMsg"></p>
    <button type="submit" id="submitBtn" class="btn btn-submit">Save to Google Drive &amp; Sheet</button>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.location.search.includes('status=')) {
    window.history.replaceState({}, document.title, window.location.pathname);
  }

  const form = document.getElementById('consentForm');
  const formMsg = document.getElementById('consentFormMsg');
  const submitBtn = document.getElementById('submitBtn');

  const consentDateEl = document.getElementById('consentDate');
  const patientIdEl = document.getElementById('patientId');
  const patientNameEl = document.getElementById('patientName');
  const patientAgeEl = document.getElementById('patientAge');
  const doctorNameEl = document.getElementById('doctorName');
  const dentalProcedureEl = document.getElementById('dentalProcedure');
  const toothAreaEl = document.getElementById('toothArea');
  const agreeTermsEl = document.getElementById('agreeTerms');
  const clausesBoxEl = document.getElementById('clausesBox');
  const patientFullNameEl = document.getElementById('patientFullName');
  const signedFileEl = document.getElementById('signedFile');

  const validateDate = function (val) {
    if (!val || val.trim() === '') return 'Please select a consent date.';
    return '';
  };

  const validatePatientId = function (val) {
    const trimmed = val.trim();
    if (!trimmed) return '';
    if (!/^[a-zA-Z0-9\-\/]+$/.test(trimmed)) {
      return 'Patient ID can only contain letters, numbers, hyphens, or slashes.';
    }
    return '';
  };

  const validatePersonName = function (val, label) {
    const trimmed = val.trim();
    if (!trimmed) return label + ' cannot be left blank.';
    if (trimmed.length < 3) return 'Please enter at least 3 characters.';
    if (!/^[a-zA-Z\s.]+$/.test(trimmed)) {
      return label + ' can only contain letters, spaces, and dots.';
    }
    return '';
  };

  const validateAge = function (val) {
    const trimmed = val.trim();
    if (!trimmed) return 'Age cannot be left blank.';
    const ageNum = Number(trimmed);
    if (!Number.isInteger(ageNum) || ageNum < 1 || ageNum > 120) {
      return 'Enter a valid age between 1 and 120 years.';
    }
    return '';
  };

  const validateRequiredText = function (val, label, minLen) {
    const trimmed = val.trim();
    if (!trimmed) return label + ' cannot be left blank.';
    if (trimmed.length < minLen) return 'Please enter at least ' + minLen + ' characters.';
    return '';
  };

  const validateCheckbox = function (checked) {
    if (!checked) return 'You must agree to the dental surgery consent terms before submitting.';
    return '';
  };

  const validateFile = function (fileInput) {
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) return '';
    const file = fileInput.files[0];
    const allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
    const ext = file.name.split('.').pop().toLowerCase();
    if (!allowedExts.includes(ext)) {
      return 'Only PDF, JPG, and PNG files are allowed.';
    }
    if (file.size > 3 * 1024 * 1024) {
      return 'File size must be 3 MB or less.';
    }
    return '';
  };

  const setFieldError = function (inputEl, errorId, message, visualEl) {
    if (!inputEl) return;
    let errEl = document.getElementById(errorId);
    if (!errEl) {
      errEl = document.createElement('small');
      errEl.id = errorId;
      errEl.className = 'form-error';
      const anchorEl = visualEl || inputEl;
      anchorEl.insertAdjacentElement('afterend', errEl);
    }
    errEl.innerText = message;
    const borderTarget = visualEl || inputEl;
    borderTarget.style.borderColor = message ? '#dc2626' : '';
  };

  const liveValidations = [
    { el: consentDateEl, id: 'consentDateError', fn: function () { return validateDate(consentDateEl.value); } },
    { el: patientIdEl, id: 'patientIdError', fn: function () { return validatePatientId(patientIdEl.value); } },
    { el: patientNameEl, id: 'patientNameError', fn: function () { return validatePersonName(patientNameEl.value, 'Patient name'); } },
    { el: patientAgeEl, id: 'patientAgeError', fn: function () { return validateAge(patientAgeEl.value); } },
    { el: doctorNameEl, id: 'doctorNameError', fn: function () { return validatePersonName(doctorNameEl.value, 'Doctor name'); } },
    { el: dentalProcedureEl, id: 'dentalProcedureError', fn: function () { return validateRequiredText(dentalProcedureEl.value, 'Procedure', 2); } },
    { el: toothAreaEl, id: 'toothAreaError', fn: function () { return validateRequiredText(toothAreaEl.value, 'Tooth / Area', 1); } },
    { el: patientFullNameEl, id: 'patientFullNameError', fn: function () { return validatePersonName(patientFullNameEl.value, 'Patient / Guardian full name'); } },
    { el: signedFileEl, id: 'signedFileError', fn: function () { return validateFile(signedFileEl); } }
  ];

  liveValidations.forEach(function (item) {
    if (!item.el) return;
    const eventName = (item.el.type === 'file' || item.el.type === 'date') ? 'change' : 'input';
    item.el.addEventListener(eventName, function () {
      setFieldError(item.el, item.id, item.fn(), null);
    });
  });

  if (agreeTermsEl) {
    agreeTermsEl.addEventListener('change', function () {
      setFieldError(agreeTermsEl, 'agreeTermsError', validateCheckbox(agreeTermsEl.checked), clausesBoxEl);
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      const errors = {
        consentDateError: validateDate(consentDateEl.value),
        patientIdError: validatePatientId(patientIdEl.value),
        patientNameError: validatePersonName(patientNameEl.value, 'Patient name'),
        patientAgeError: validateAge(patientAgeEl.value),
        doctorNameError: validatePersonName(doctorNameEl.value, 'Doctor name'),
        dentalProcedureError: validateRequiredText(dentalProcedureEl.value, 'Procedure', 2),
        toothAreaError: validateRequiredText(toothAreaEl.value, 'Tooth / Area', 1),
        agreeTermsError: validateCheckbox(agreeTermsEl.checked),
        patientFullNameError: validatePersonName(patientFullNameEl.value, 'Patient / Guardian full name'),
        signedFileError: validateFile(signedFileEl)
      };

      setFieldError(consentDateEl, 'consentDateError', errors.consentDateError, null);
      setFieldError(patientIdEl, 'patientIdError', errors.patientIdError, null);
      setFieldError(patientNameEl, 'patientNameError', errors.patientNameError, null);
      setFieldError(patientAgeEl, 'patientAgeError', errors.patientAgeError, null);
      setFieldError(doctorNameEl, 'doctorNameError', errors.doctorNameError, null);
      setFieldError(dentalProcedureEl, 'dentalProcedureError', errors.dentalProcedureError, null);
      setFieldError(toothAreaEl, 'toothAreaError', errors.toothAreaError, null);
      setFieldError(agreeTermsEl, 'agreeTermsError', errors.agreeTermsError, clausesBoxEl);
      setFieldError(patientFullNameEl, 'patientFullNameError', errors.patientFullNameError, null);
      setFieldError(signedFileEl, 'signedFileError', errors.signedFileError, null);

      const firstErrorKey = Object.keys(errors).find(function (key) { return errors[key] !== ''; });
      if (firstErrorKey) {
        e.preventDefault();
        if (formMsg) {
          formMsg.style.color = '#dc2626';
          formMsg.textContent = 'Please fix the highlighted fields above before saving.';
        }
        const firstErrEl = document.getElementById(firstErrorKey);
        if (firstErrEl) {
          firstErrEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return false;
      }

      if (formMsg) {
        formMsg.style.color = '#0f766e';
        formMsg.textContent = 'Saving consent form to Google Drive & Google Sheets...';
      }
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';
        submitBtn.textContent = 'Saving...';
      }
    });
  }


  // Auto-logout after 10 minutes (600,000 ms) of inactivity
  let inactivityTimer;
  const resetInactivityTimer = function () {
    clearTimeout(inactivityTimer);
    inactivityTimer = setTimeout(function () {
      window.location.href = 'admin.php?logout=1&timeout=1';
    }, 10 * 60 * 1000);
  };

  ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach(function (evt) {
    document.addEventListener(evt, resetInactivityTimer, { passive: true });
  });

  resetInactivityTimer();



});
</script>
</body>
</html>

