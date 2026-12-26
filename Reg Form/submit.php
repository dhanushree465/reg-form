<?php
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Asia/Kolkata');

// Redirect direct GET access back to the registration form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

/**
 * Safely sanitize a string value from POST input.
 */
function clean_input(string $key): string {
    return trim((string)($_POST[$key] ?? ''));
}

/**
 * Escape output safely for HTML display.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Collect form inputs
$full_name   = clean_input('full_name');
$email       = clean_input('email');
$phone       = clean_input('phone');
$dob         = clean_input('dob');
$gender      = clean_input('gender');
$program     = clean_input('program');
$department  = clean_input('department');
$semester    = clean_input('semester');
$college     = clean_input('college');
$city        = clean_input('city');
$state       = clean_input('state');
$pincode     = clean_input('pincode');
$address     = clean_input('address');
$about       = clean_input('about');
$declaration = clean_input('declaration');

$raw_skills = $_POST['skills'] ?? [];
$skills = [];
if (is_array($raw_skills)) {
    foreach ($raw_skills as $s) {
        $cleaned = trim((string)$s);
        if ($cleaned !== '') {
            $skills[] = $cleaned;
        }
    }
}

// Server-side validation
$errors = [];
if ($full_name === '' || mb_strlen($full_name) < 2) {
    $errors[] = 'Full Name is required and must be at least 2 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if (!preg_match('/^\d{10}$/', $phone)) {
    $errors[] = 'Mobile Number must be exactly 10 digits.';
}
if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
} else {
    $dob_obj = DateTime::createFromFormat('Y-m-d', $dob);
    $today   = new DateTime('today');
    if (!$dob_obj || $dob_obj >= $today) {
        $errors[] = 'Date of Birth must be a valid past date.';
    }
}
if ($gender === '') {
    $errors[] = 'Gender selection is required.';
}
if ($program === '') {
    $errors[] = 'Program / Degree selection is required.';
}
if ($department === '') {
    $errors[] = 'Department / Branch selection is required.';
}
if ($semester === '') {
    $errors[] = 'Current Semester is required.';
}
if ($college === '') {
    $errors[] = 'College / Institution name is required.';
}
if ($city === '' || $state === '') {
    $errors[] = 'City and State are required.';
}
if (!preg_match('/^\d{6}$/', $pincode)) {
    $errors[] = 'PIN Code must be exactly 6 digits.';
}
if ($address === '' || mb_strlen($address) < 8) {
    $errors[] = 'Complete Postal Address is required.';
}
if ($declaration !== 'Agreed') {
    $errors[] = 'You must agree to the declaration checkbox.';
}

// Format display metadata on success
$formatted_dob = $dob;
if (isset($dob_obj) && $dob_obj instanceof DateTime) {
    $formatted_dob = $dob_obj->format('d F Y');
}

$reference_id = 'DHN-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$submitted_at = date('d M Y, h:i A T');
$initial      = strtoupper(mb_substr($full_name !== '' ? $full_name : 'D', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo empty($errors) ? 'Application Submitted | ' . e($full_name) : 'Submission Error | Registration Portal'; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="bg-grid" aria-hidden="true"></div>
  <div class="bg-glow bg-glow-1" aria-hidden="true"></div>
  <div class="bg-glow bg-glow-2" aria-hidden="true"></div>

  <header class="topbar">
    <div class="topbar-inner">
      <a href="index.html" class="brand">
        <span class="brand-mark">D</span>
        <span class="brand-text">
          <strong>Dhanushree</strong>
          <small>Registration Portal</small>
        </span>
      </a>
      <div class="topbar-right">
        <span class="status-pill">
          <span class="status-dot"></span>
          <?php echo empty($errors) ? 'Application Confirmed' : 'Action Required'; ?>
        </span>
      </div>
    </div>
  </header>

  <main class="page-wrapper">
    <?php if (!empty($errors)): ?>
      <section class="card receipt-card">
        <div class="receipt-banner">
          <div class="receipt-banner-left">
            <div class="success-icon" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
            </div>
            <div>
              <span class="receipt-badge">Validation Failed</span>
              <h1 class="receipt-title">Unable to Submit Application</h1>
              <p class="receipt-subtitle">Please review and fix the issues listed below.</p>
            </div>
          </div>
        </div>

        <div class="receipt-body">
          <ul class="error-list">
            <?php foreach ($errors as $error): ?>
              <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
          </ul>

          <div class="receipt-actions">
            <a href="javascript:history.back()" class="btn btn-primary">Go Back &amp; Edit Form</a>
            <a href="index.html" class="btn btn-secondary">Start Fresh</a>
          </div>
        </div>
      </section>
    <?php else: ?>
      <section class="card receipt-card">
        <div class="receipt-banner">
          <div class="receipt-banner-left">
            <div class="success-icon" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
            </div>
            <div>
              <span class="receipt-badge">Registration Successful</span>
              <h1 class="receipt-title">Application Submitted</h1>
              <p class="receipt-subtitle">Thank you, <?php echo e($full_name); ?>. Your details have been recorded and formatted below.</p>
            </div>
          </div>

          <div class="ref-box">
            <small>Reference ID</small>
            <div class="ref-id" id="refIdText"><?php echo e($reference_id); ?></div>
            <div class="ref-date"><?php echo e($submitted_at); ?></div>
          </div>
        </div>

        <div class="receipt-body">
          <!-- Applicant Identity Strip -->
          <div class="profile-strip">
            <div class="avatar-lg" aria-hidden="true"><?php echo e($initial); ?></div>
            <div class="profile-info">
              <h3><?php echo e($full_name); ?></h3>
              <p><?php echo e($program); ?> &middot; <?php echo e($department); ?></p>
            </div>
            <span class="verified-tag">&#10003; Verified Entry</span>
          </div>

          <!-- Personal Information -->
          <div class="summary-section">
            <h2 class="summary-heading">Personal Information</h2>
            <dl class="info-grid">
              <div class="info-cell">
                <dt>Full Name</dt>
                <dd><?php echo e($full_name); ?></dd>
              </div>
              <div class="info-cell">
                <dt>Email Address</dt>
                <dd><?php echo e($email); ?></dd>
              </div>
              <div class="info-cell">
                <dt>Mobile Number</dt>
                <dd>+91 <?php echo e($phone); ?></dd>
              </div>
              <div class="info-cell">
                <dt>Date of Birth</dt>
                <dd><?php echo e($formatted_dob); ?></dd>
              </div>
              <div class="info-cell span-2">
                <dt>Gender</dt>
                <dd><?php echo e($gender); ?></dd>
              </div>
            </dl>
          </div>

          <!-- Academic Details -->
          <div class="summary-section">
            <h2 class="summary-heading">Academic &amp; Program Details</h2>
            <dl class="info-grid">
              <div class="info-cell">
                <dt>Program / Degree</dt>
                <dd><?php echo e($program); ?></dd>
              </div>
              <div class="info-cell">
                <dt>Department / Branch</dt>
                <dd><?php echo e($department); ?></dd>
              </div>
              <div class="info-cell">
                <dt>Current Semester</dt>
                <dd><?php echo e($semester); ?></dd>
              </div>
              <div class="info-cell">
                <dt>College / Institution</dt>
                <dd><?php echo e($college); ?></dd>
              </div>
            </dl>
          </div>

          <!-- Address & Profile -->
          <div class="summary-section">
            <h2 class="summary-heading">Address &amp; Technical Profile</h2>
            <dl class="info-grid">
              <div class="info-cell span-2">
                <dt>Full Postal Address</dt>
                <dd><?php echo nl2br(e($address)); ?></dd>
              </div>
              <div class="info-cell">
                <dt>City &amp; State</dt>
                <dd><?php echo e($city); ?>, <?php echo e($state); ?></dd>
              </div>
              <div class="info-cell">
                <dt>PIN Code</dt>
                <dd><?php echo e($pincode); ?></dd>
              </div>
              <div class="info-cell span-2">
                <dt>Technical Skills &amp; Interests</dt>
                <dd>
                  <?php if (!empty($skills)): ?>
                    <div class="badge-list">
                      <?php foreach ($skills as $skill): ?>
                        <span class="skill-badge"><?php echo e($skill); ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php else: ?>
                    <span style="color: var(--text-muted);">No skills specified</span>
                  <?php endif; ?>
                </dd>
              </div>
              <?php if ($about !== ''): ?>
                <div class="info-cell span-2">
                  <dt>Brief Statement / Goal</dt>
                  <dd><?php echo nl2br(e($about)); ?></dd>
                </div>
              <?php endif; ?>
            </dl>
          </div>

          <!-- Action Buttons -->
          <div class="receipt-actions">
            <a href="index.html" class="btn btn-secondary">&larr; New Registration</a>
            <div class="actions-right">
              <button type="button" class="btn btn-outline" id="copyRefBtn">Copy Reference ID</button>
              <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <footer class="site-footer">
      <p>&copy; 2026 <strong>Dhanushree</strong> &middot; Online Application Confirmation Receipt</p>
    </footer>
  </main>

  <div class="toast hidden" id="toast" role="status" aria-live="polite">Reference ID copied!</div>

  <script>
    (function () {
      var copyBtn = document.getElementById('copyRefBtn');
      var refEl = document.getElementById('refIdText');
      var toast = document.getElementById('toast');

      if (copyBtn && refEl) {
        copyBtn.addEventListener('click', function () {
          var idText = refEl.textContent.trim();
          var showToast = function () {
            toast.classList.remove('hidden');
            setTimeout(function () {
              toast.classList.add('hidden');
            }, 2200);
          };

          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(idText).then(showToast).catch(showToast);
          } else {
            var temp = document.createElement('textarea');
            temp.value = idText;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            showToast();
          }
        });
      }
    })();
  </script>
</body>
</html>
