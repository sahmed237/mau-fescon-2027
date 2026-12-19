/* ==========================================================================
   FESCON 2027 — Interactive Features
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initCountdown();
  initCalendarDownload();
  initThemeSearch();
  initTrackQuickSelect();
  initAbstractHelper();
  initCopyButtons();
  initFlierModal();
  initScrollSpy();
});

/* Toast Notification Helper */
let toastTimer = null;
function showToast(message) {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.textContent = message;
  toast.hidden = false;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toast.hidden = true;
  }, 3000);
}

/* 1. Mobile Navigation */
function initMobileNav() {
  const toggle = document.getElementById('navToggle');
  const nav = document.getElementById('primaryNav');
  if (!toggle || !nav) return;

  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  nav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  });
}

/* 2. Countdown to 5 May 2027 09:00 WAT (UTC+1) */
function initCountdown() {
  const daysEl = document.getElementById('cd-days');
  const hoursEl = document.getElementById('cd-hours');
  const minsEl = document.getElementById('cd-mins');
  const secsEl = document.getElementById('cd-secs');
  if (!daysEl || !hoursEl || !minsEl || !secsEl) return;

  const targetTime = new Date('2027-05-05T09:00:00+01:00').getTime();

  function update() {
    const now = Date.now();
    const diff = targetTime - now;

    if (diff <= 0) {
      daysEl.textContent = '0';
      hoursEl.textContent = '00';
      minsEl.textContent = '00';
      secsEl.textContent = '00';
      return;
    }

    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const mins = Math.floor((diff / (1000 * 60)) % 60);
    const secs = Math.floor((diff / 1000) % 60);

    daysEl.textContent = String(days);
    hoursEl.textContent = String(hours).padStart(2, '0');
    minsEl.textContent = String(mins).padStart(2, '0');
    secsEl.textContent = String(secs).padStart(2, '0');
  }

  update();
  setInterval(update, 1000);
}

/* 3. Add Conference Dates to Calendar (.ics) */
function initCalendarDownload() {
  const btn = document.getElementById('downloadIcsBtn');
  if (!btn) return;

  btn.addEventListener('click', () => {
    const icsContent = [
      'BEGIN:VCALENDAR',
      'VERSION:2.0',
      'PRODID:-//MAU Yola//FESCON 2027//EN',
      'CALSCALE:GREGORIAN',
      'BEGIN:VEVENT',
      'DTSTART;VALUE=DATE:20270505',
      'DTEND;VALUE=DATE:20270509',
      'SUMMARY:International Conference on Environmental Sustainability, Security and Development',
      'DESCRIPTION:Faculty of Environmental Sciences, Modibbo Adama University, Yola. Theme: Pathways to Resilient Communities and Sustainable Futures. Submission email: fescon@mau.edu.ng',
      'LOCATION:Modibbo Adama University, Yola, Adamawa State, Nigeria',
      'END:VEVENT',
      'END:VCALENDAR'
    ].join('\r\n');

    const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'MAU-FESCON-2027.ics';
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
    showToast('Calendar invite downloaded (MAU-FESCON-2027.ics)');
  });
}

/* 4. Sub-Themes Live Search */
function initThemeSearch() {
  const input = document.getElementById('themeSearch');
  const cards = document.querySelectorAll('.theme-card');
  const emptyMsg = document.getElementById('emptySearchMsg');
  if (!input || !cards.length) return;

  input.addEventListener('input', () => {
    const query = input.value.trim().toLowerCase();
    let visibleCount = 0;

    cards.forEach((card) => {
      const text = card.textContent.toLowerCase();
      const matches = !query || text.includes(query);
      card.hidden = !matches;
      if (matches) visibleCount += 1;
    });

    if (emptyMsg) {
      emptyMsg.hidden = visibleCount > 0;
    }
  });
}

/* 5. Quick-Select Sub-Theme into Abstract Form */
function initTrackQuickSelect() {
  const buttons = document.querySelectorAll('[data-select-theme]');
  const trackSelect = document.getElementById('abstractTrack');
  const abstractsSection = document.getElementById('abstracts');
  const titleInput = document.getElementById('paperTitle');
  if (!buttons.length || !trackSelect) return;

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetTrack = btn.getAttribute('data-select-theme');
      if (targetTrack) {
        trackSelect.value = targetTrack;
      }
      if (abstractsSection) {
        abstractsSection.scrollIntoView({ behavior: 'smooth' });
      }
      setTimeout(() => {
        if (titleInput) titleInput.focus();
      }, 450);
      showToast('Sub-theme selected in Abstract Helper');
    });
  });
}

/* 6. Abstract Word Counter & Email Generator */
function initAbstractHelper() {
  const form = document.getElementById('abstractForm');
  const abstractText = document.getElementById('abstractText');
  const wordCounter = document.getElementById('wordCounter');
  const copyDraftBtn = document.getElementById('copyAbstractDraft');
  if (!form || !abstractText || !wordCounter) return;

  function countWords(text) {
    const trimmed = text.trim();
    if (!trimmed) return 0;
    return trimmed.split(/\s+/).length;
  }

  abstractText.addEventListener('input', () => {
    const count = countWords(abstractText.value);
    wordCounter.textContent = `${count} / 250 words`;
    wordCounter.classList.toggle('over-limit', count > 250);
  });

  function buildFormattedDraft() {
    const title = document.getElementById('paperTitle').value.trim();
    const authors = document.getElementById('authorName').value.trim();
    const affiliation = document.getElementById('authorAffiliation').value.trim();
    const track = document.getElementById('abstractTrack').value;
    const body = abstractText.value.trim();
    const keywords = document.getElementById('abstractKeywords').value.trim();

    return [
      `Paper Title: ${title || '[Insert Paper Title]'}`,
      `Author(s): ${authors || '[Insert Author Name(s)]'}`,
      `Affiliation(s): ${affiliation || '[Insert Affiliation(s)]'}`,
      `Sub-Theme: ${track}`,
      '',
      'ABSTRACT:',
      body || '[Attach your 250-word abstract in Word (.doc/.docx) or PDF format, Times New Roman 12pt, single spacing]',
      '',
      `Keywords: ${keywords || '[3 - 5 Keywords]'}`
    ].join('\n');
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const title = document.getElementById('paperTitle').value.trim();
    const subject = encodeURIComponent(`FESCON 2027 Abstract Submission: ${title}`);
    const body = encodeURIComponent(buildFormattedDraft());
    window.location.href = `mailto:fescon@mau.edu.ng?subject=${subject}&body=${body}`;
    showToast('Opening your email client to fescon@mau.edu.ng');
  });

  if (copyDraftBtn) {
    copyDraftBtn.addEventListener('click', () => {
      copyToClipboard(buildFormattedDraft(), 'Formatted abstract draft copied to clipboard');
    });
  }
}

/* 7. Copy to Clipboard Buttons */
function copyToClipboard(text, successMsg) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text)
      .then(() => showToast(successMsg))
      .catch(() => fallbackCopy(text, successMsg));
  } else {
    fallbackCopy(text, successMsg);
  }
}

function fallbackCopy(text, successMsg) {
  const temp = document.createElement('textarea');
  temp.value = text;
  temp.style.position = 'fixed';
  temp.style.opacity = '0';
  document.body.appendChild(temp);
  temp.select();
  try {
    document.execCommand('copy');
    showToast(successMsg);
  } catch {
    showToast('Unable to copy automatically — please copy manually.');
  }
  temp.remove();
}

function initCopyButtons() {
  document.querySelectorAll('.copy-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const value = btn.getAttribute('data-copy');
      if (!value) return;
      copyToClipboard(value, 'Copied to clipboard!');
    });
  });
}

/* 8. Official Flier Lightbox Modal */
function initFlierModal() {
  const modal = document.getElementById('flierModal');
  const openBtn = document.getElementById('openFlierBtn');
  const closeBtn = document.getElementById('closeFlierBtn');
  const backdrop = document.getElementById('flierBackdrop');
  if (!modal || !openBtn) return;

  function openModal() {
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    if (closeBtn) closeBtn.focus();
  }

  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
    openBtn.focus();
  }

  openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (backdrop) backdrop.addEventListener('click', closeModal);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.hidden) {
      closeModal();
    }
  });
}

/* 9. Active Navigation Scroll Spy */
function initScrollSpy() {
  const sections = document.querySelectorAll('main section[id]');
  const navLinks = document.querySelectorAll('.primary-nav a[href^="#"]');
  if (!sections.length || !navLinks.length) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const id = entry.target.getAttribute('id');
        navLinks.forEach((link) => {
          link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
        });
      });
    },
    { rootMargin: '-35% 0px -55% 0px' }
  );

  sections.forEach((sec) => observer.observe(sec));
}
