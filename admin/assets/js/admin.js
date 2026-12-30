/**
 * RAINISH Admin — UI helpers + auto fields + CKEditor
 */
(function () {
  const menuBtn = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');

  function closeMenu() {
    sidebar?.classList.remove('is-open');
    overlay?.classList.remove('is-open');
  }
  function openMenu() {
    sidebar?.classList.add('is-open');
    overlay?.classList.add('is-open');
  }

  menuBtn?.addEventListener('click', () => {
    if (sidebar?.classList.contains('is-open')) closeMenu();
    else openMenu();
  });
  overlay?.addEventListener('click', closeMenu);

  document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = btn.parentElement?.querySelector('input');
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      btn.innerHTML = show ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
    });
  });

  const search = document.getElementById('tableSearch');
  const table = document.querySelector('[data-filterable]');
  if (search && table) {
    search.addEventListener('input', () => {
      const q = search.value.toLowerCase().trim();
      table.querySelectorAll('tbody tr').forEach((row) => {
        row.style.display = !q || row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm') || 'Delete this item?';
      if (!window.confirm(msg)) e.preventDefault();
    });
  });

  document.querySelectorAll('[data-repeater-add]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.querySelector(btn.getAttribute('data-repeater-add'));
      if (!target) return;
      const tpl = target.querySelector('[data-repeater-template]');
      if (!tpl) return;
      const clone = tpl.cloneNode(true);
      clone.removeAttribute('data-repeater-template');
      clone.style.display = '';
      clone.querySelectorAll('input, textarea').forEach((el) => { el.value = ''; });
      target.appendChild(clone);
    });
  });

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-repeater-remove]');
    if (!btn) return;
    const row = btn.closest('.repeater-row');
    row?.parentElement?.removeChild(row);
  });

  /* ---------- Auto slug / CTA / keywords ---------- */
  function slugify(text) {
    return String(text || '')
      .toLowerCase()
      .normalize('NFKD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/&/g, ' and ')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
      .replace(/-{2,}/g, '-') || 'item';
  }

  document.querySelectorAll('[data-auto-slug]').forEach((source) => {
    const targetSel = source.getAttribute('data-auto-slug');
    const target = document.querySelector(targetSel);
    if (!target) return;

    let locked = target.value.trim() !== '' && target.getAttribute('data-slug-locked') === '1';
    if (target.value.trim() !== '' && source.value && slugify(source.value) !== target.value.trim()) {
      locked = true;
      target.setAttribute('data-slug-locked', '1');
    }

    target.addEventListener('input', () => {
      locked = true;
      target.setAttribute('data-slug-locked', '1');
    });

    source.addEventListener('input', () => {
      if (locked && target.getAttribute('data-slug-locked') === '1') return;
      target.value = slugify(source.value);
    });
  });

  document.querySelectorAll('[data-auto-cta]').forEach((source) => {
    const target = document.querySelector(source.getAttribute('data-auto-cta'));
    if (!target) return;
    let touched = target.value.trim() !== '';
    target.addEventListener('input', () => { touched = true; });
    source.addEventListener('input', () => {
      if (touched && target.value.trim() !== '') return;
      const name = source.value.trim();
      target.value = name ? 'Enquire about ' + name : '';
      touched = false;
    });
  });

  document.querySelectorAll('[data-auto-keywords]').forEach((source) => {
    const target = document.querySelector(source.getAttribute('data-auto-keywords'));
    if (!target) return;
    let touched = target.value.trim() !== '';
    target.addEventListener('input', () => { touched = true; });
    source.addEventListener('input', () => {
      if (touched && target.value.trim() !== '') return;
      const name = source.value.trim();
      target.value = name
        ? name + ', ' + name + ' Ghaziabad, Aluminium Windows Ghaziabad, uPVC Windows Ghaziabad'
        : '';
      touched = false;
    });
  });

  /* ---------- Upload boxes: instant image/video preview ---------- */
  function bindUploadBox(box) {
    const input = box.querySelector('[data-upload-input]');
    const preview = box.querySelector('[data-upload-preview]');
    const path = box.querySelector('[data-upload-path]');
    const clearBtn = box.querySelector('[data-upload-clear]');
    const nameEl = box.querySelector('[data-upload-name]');
    const kind = box.getAttribute('data-kind') || 'image';
    if (!input || !preview) return;

    const showEmpty = () => {
      preview.innerHTML = kind === 'video'
        ? '<div class="upload-box__empty"><i class="fa-solid fa-video"></i><span>No video yet</span></div>'
        : '<div class="upload-box__empty"><i class="fa-solid fa-image"></i><span>No image yet</span></div>';
      box.classList.remove('has-file');
      if (clearBtn) clearBtn.hidden = true;
      if (nameEl) nameEl.textContent = kind === 'video'
        ? 'Click to choose a video (mp4 / webm). Preview shows instantly.'
        : 'Click to choose an image. Preview shows instantly.';
    };

    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file) return;
      const url = URL.createObjectURL(file);
      if (kind === 'video') {
        preview.innerHTML = '<video src="' + url + '" controls muted playsinline></video>';
      } else {
        preview.innerHTML = '<img src="' + url + '" alt="Preview">';
      }
      box.classList.add('has-file');
      if (clearBtn) clearBtn.hidden = false;
      if (nameEl) nameEl.textContent = 'Selected: ' + file.name + ' (save form to upload)';
    });

    clearBtn?.addEventListener('click', () => {
      input.value = '';
      if (path) path.value = '';
      showEmpty();
    });

    if (path && path.value) box.classList.add('has-file');
  }

  document.querySelectorAll('[data-upload-box]').forEach(bindUploadBox);

  /* Media library dropzone preview */
  const mediaFile = document.getElementById('mediaFileInput');
  const mediaPreview = document.getElementById('mediaDropPreview');
  const mediaKind = document.getElementById('mediaKind');
  const mediaDrop = document.getElementById('mediaDrop');
  if (mediaFile && mediaPreview) {
    const renderMediaPreview = (file) => {
      if (!file) return;
      const url = URL.createObjectURL(file);
      const isVideo = (mediaKind && mediaKind.value === 'video') || /^video\//.test(file.type);
      mediaPreview.innerHTML = isVideo
        ? '<video src="' + url + '" controls muted playsinline></video>'
        : '<img src="' + url + '" alt="Preview">';
      mediaPreview.classList.add('is-on');
      if (mediaKind) {
        mediaKind.value = isVideo ? 'video' : 'image';
      }
    };
    mediaFile.addEventListener('change', () => {
      if (mediaFile.files[0]) renderMediaPreview(mediaFile.files[0]);
    });
    if (mediaDrop) {
      ['dragenter', 'dragover'].forEach((evt) => {
        mediaDrop.addEventListener(evt, (e) => {
          e.preventDefault();
          mediaDrop.classList.add('is-drag');
        });
      });
      ['dragleave', 'drop'].forEach((evt) => {
        mediaDrop.addEventListener(evt, (e) => {
          e.preventDefault();
          mediaDrop.classList.remove('is-drag');
        });
      });
      mediaDrop.addEventListener('drop', (e) => {
        const file = e.dataTransfer?.files?.[0];
        if (!file) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        mediaFile.files = dt.files;
        renderMediaPreview(file);
      });
    }
  }

  /* Tab panels inside page editor */
  document.querySelectorAll('[data-tabs]').forEach((wrap) => {
    const tabs = wrap.querySelectorAll('[data-tab]');
    const panels = wrap.querySelectorAll('[data-tab-panel]');
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const id = tab.getAttribute('data-tab');
        tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
        panels.forEach((p) => p.classList.toggle('is-active', p.getAttribute('data-tab-panel') === id));
      });
    });
  });

  /* CKEditor 5 Classic */
  function initEditors() {
    if (typeof ClassicEditor === 'undefined') return;
    document.querySelectorAll('textarea[data-ckeditor]').forEach((el) => {
      ClassicEditor.create(el, {
        toolbar: [
          'heading', '|',
          'bold', 'italic', 'underline', 'link', '|',
          'bulletedList', 'numberedList', 'blockQuote', '|',
          'insertTable', 'undo', 'redo'
        ]
      }).catch((err) => console.error(err));
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEditors);
  } else {
    initEditors();
  }
})();
