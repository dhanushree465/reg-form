/* =========================================================
   Dhanushree — Registration Form Validation & UI Logic
   Built with JavaScript & jQuery
   ========================================================= */

$(function () {
  const $form = $('#registrationForm');
  const $progressBar = $('#progressBar');
  const $progressText = $('#progressText');
  const $progressTrack = $('.progress-track');
  const $liveApplicantName = $('#liveApplicantName');
  const $skillsCount = $('#skillsCount');
  const $formAlert = $('#formAlert');
  const $formAlertText = $('#formAlertText');
  const $previewModal = $('#previewModal');
  const $previewContent = $('#previewContent');

  // Required field names used for live completion calculation
  const requiredFields = [
    'full_name',
    'email',
    'phone',
    'dob',
    'gender',
    'program',
    'department',
    'semester',
    'college',
    'city',
    'state',
    'pincode',
    'address',
    'declaration'
  ];

  // Clear field error helper
  function clearError(name) {
    const $err = $('[data-error="' + name + '"]');
    $err.removeClass('visible').text('');
    $err.closest('.field').removeClass('has-error');
  }

  // Show field error helper
  function showError(name, message) {
    const $err = $('[data-error="' + name + '"]');
    $err.text(message).addClass('visible');
    $err.closest('.field').addClass('has-error');
  }

  // Single-field validation
  function validateField(name) {
    switch (name) {
      case 'full_name': {
        const val = $.trim($('#full_name').val());
        if (!val) {
          showError(name, 'Please enter your full name.');
          return false;
        }
        if (val.length < 2) {
          showError(name, 'Name must be at least 2 characters.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'email': {
        const val = $.trim($('#email').val());
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (!val || !emailRegex.test(val)) {
          showError(name, 'Please enter a valid email address.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'phone': {
        const val = $.trim($('#phone').val());
        if (!/^\d{10}$/.test(val)) {
          showError(name, 'Enter a valid 10-digit mobile number.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'dob': {
        const val = $('#dob').val();
        if (!val) {
          showError(name, 'Please select your date of birth.');
          return false;
        }
        const selected = new Date(val);
        const today = new Date();
        if (selected >= today) {
          showError(name, 'Date of birth must be in the past.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'gender': {
        if (!$('input[name="gender"]:checked').val()) {
          showError(name, 'Please select a gender option.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'program':
      case 'department':
      case 'semester': {
        const val = $('#' + name).val();
        if (!val) {
          showError(name, 'Please choose an option.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'college':
      case 'city':
      case 'state': {
        const val = $.trim($('#' + name).val());
        if (!val || val.length < 2) {
          showError(name, 'This field is required.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'pincode': {
        const val = $.trim($('#pincode').val());
        if (!/^\d{6}$/.test(val)) {
          showError(name, 'Enter a valid 6-digit PIN code.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'address': {
        const val = $.trim($('#address').val());
        if (!val || val.length < 8) {
          showError(name, 'Please enter your complete postal address.');
          return false;
        }
        clearError(name);
        return true;
      }

      case 'declaration': {
        if (!$('#declaration').is(':checked')) {
          showError(name, 'Please accept the declaration to proceed.');
          return false;
        }
        clearError(name);
        return true;
      }

      default:
        return true;
    }
  }

  // Validate entire form
  function validateAll() {
    let firstInvalid = null;
    let valid = true;

    $.each(requiredFields, function (_, name) {
      const ok = validateField(name);
      if (!ok) {
        valid = false;
        if (!firstInvalid) {
          firstInvalid = name;
        }
      }
    });

    if (!valid) {
      $formAlertText.text('Please fix the highlighted fields before continuing.');
      $formAlert.removeClass('hidden').addClass('shake');
      setTimeout(() => $formAlert.removeClass('shake'), 420);

      const $target = $('[name="' + firstInvalid + '"]').first();
      if ($target.length) {
        $('html, body').animate({ scrollTop: $target.offset().top - 120 }, 320);
        $target.trigger('focus');
      }
    } else {
      $formAlert.addClass('hidden');
    }

    return valid;
  }

  // Calculate live completion percentage
  function updateProgress() {
    let filled = 0;

    $.each(requiredFields, function (_, name) {
      if (name === 'gender') {
        if ($('input[name="gender"]:checked').val()) filled++;
      } else if (name === 'declaration') {
        if ($('#declaration').is(':checked')) filled++;
      } else {
        const val = $.trim($('#' + name).val() || '');
        if (val.length > 0) filled++;
      }
    });

    const pct = Math.round((filled / requiredFields.length) * 100);
    $progressBar.css('width', pct + '%');
    $progressText.text(pct + '%');
    $progressTrack.attr('aria-valuenow', pct);
  }

  // Update applicant name pill & skills count
  function updateMeta() {
    const name = $.trim($('#full_name').val());
    $liveApplicantName.text(name || 'Applicant');
    $skillsCount.text($('input[name="skills[]"]:checked').length);
  }

  // Update character counters
  function updateCounters() {
    const addrLen = $('#address').val().length;
    const aboutLen = $('#about').val().length;
    $('#addressCount').text(addrLen + ' / 220');
    $('#aboutCount').text(aboutLen + ' / 300');
  }

  // Digits-only filtering for Phone and PIN Code
  $('#phone, #pincode').on('input', function () {
    this.value = this.value.replace(/\D/g, '');
  });

  // Live bindings
  $form.on('input change', 'input, select, textarea', function () {
    const name = $(this).attr('name');
    if (name && name !== 'skills[]') {
      if ($(this).closest('.field').hasClass('has-error') || name === 'declaration') {
        validateField(name);
      }
    }
    updateProgress();
    updateMeta();
    updateCounters();
  });

  // Auto-Fill Demo Data for Dhanushree
  $('#fillDemoBtn').on('click', function () {
    $('#full_name').val('Dhanushree');
    $('#email').val('dhanushree.dev@example.com');
    $('#phone').val('9876543210');
    $('#dob').val('2004-06-15');
    $('input[name="gender"][value="Female"]').prop('checked', true);
    $('#program').val('B.E. / B.Tech');
    $('#department').val('Computer Science & Engineering');
    $('#semester').val('5th Semester');
    $('#college').val('Institute of Technology & Engineering');
    $('#city').val('Bengaluru');
    $('#state').val('Karnataka');
    $('#pincode').val('560001');
    $('#address').val('No. 42, 4th Cross, MG Road, Indiranagar, Bengaluru');
    $('#about').val('Passionate about building modern web applications, clean UI/UX design, and scalable cloud-hosted systems.');

    // Select a few relevant skills
    $('input[name="skills[]"]').prop('checked', false);
    ['HTML5 & CSS3', 'JavaScript', 'jQuery', 'PHP', 'UI/UX Design'].forEach(function (skill) {
      $('input[name="skills[]"][value="' + skill + '"]').prop('checked', true);
    });

    $('#declaration').prop('checked', true);

    // Clear previous errors & refresh metrics
    $('.field-error').removeClass('visible').text('');
    $('.field').removeClass('has-error');
    $formAlert.addClass('hidden');
    updateProgress();
    updateMeta();
    updateCounters();
  });

  // Safe Preview Modal Renderer (uses .text() to prevent XSS)
  function renderPreview() {
    $previewContent.empty();

    const skills = [];
    $('input[name="skills[]"]:checked').each(function () {
      skills.push($(this).val());
    });

    const items = [
      { label: 'Full Name', value: $.trim($('#full_name').val()) },
      { label: 'Email', value: $.trim($('#email').val()) },
      { label: 'Mobile', value: '+91 ' + $.trim($('#phone').val()) },
      { label: 'Date of Birth', value: $('#dob').val() },
      { label: 'Gender', value: $('input[name="gender"]:checked').val() },
      { label: 'Program', value: $('#program').val() },
      { label: 'Department', value: $('#department').val() },
      { label: 'Semester', value: $('#semester').val() },
      { label: 'Institution', value: $.trim($('#college').val()), full: true },
      { label: 'City / State / PIN', value: $.trim($('#city').val()) + ', ' + $.trim($('#state').val()) + ' — ' + $.trim($('#pincode').val()), full: true },
      { label: 'Postal Address', value: $.trim($('#address').val()), full: true },
      { label: 'Skills & Interests', value: skills.length ? skills.join(', ') : 'None selected', full: true }
    ];

    const aboutVal = $.trim($('#about').val());
    if (aboutVal) {
      items.push({ label: 'Statement / Goal', value: aboutVal, full: true });
    }

    $.each(items, function (_, item) {
      const $box = $('<div>').addClass('preview-item');
      if (item.full) $box.addClass('full');
      $box.append($('<small>').text(item.label));
      $box.append($('<span>').text(item.value));
      $previewContent.append($box);
    });
  }

  // Open Preview Modal
  $('#previewBtn').on('click', function () {
    if (!validateAll()) return;
    renderPreview();
    $previewModal.removeClass('hidden').hide().fadeIn(180);
  });

  // Close Preview Modal
  function closePreview() {
    $previewModal.fadeOut(160, function () {
      $(this).addClass('hidden');
    });
  }

  $('#closePreviewBtn, #editAgainBtn').on('click', closePreview);
  $previewModal.on('click', function (e) {
    if (e.target === this) closePreview();
  });

  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && !$previewModal.hasClass('hidden')) {
      closePreview();
    }
  });

  // Confirm submit inside modal
  $('#confirmSubmitBtn').on('click', function () {
    closePreview();
    $form.trigger('submit');
  });

  // Submit Handler
  $form.on('submit', function (e) {
    if (!validateAll()) {
      e.preventDefault();
      return false;
    }

    const $btn = $('#submitBtn');
    $btn.prop('disabled', true);
    $btn.find('.btn-label').text('Submitting...');
    $btn.find('.btn-arrow').addClass('hidden');
    $btn.find('.btn-spinner').removeClass('hidden');
    return true;
  });

  // Reset Handler
  $('#resetBtn').on('click', function () {
    setTimeout(function () {
      $('.field-error').removeClass('visible').text('');
      $('.field').removeClass('has-error');
      $formAlert.addClass('hidden');
      $('#full_name').val('Dhanushree');
      updateProgress();
      updateMeta();
      updateCounters();
    }, 0);
  });

  // Initial state calculation
  updateProgress();
  updateMeta();
  updateCounters();
});
