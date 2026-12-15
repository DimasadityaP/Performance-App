(function () {
  var root = document.getElementById('template-app');
  var cfg = JSON.parse(document.getElementById('template-data').textContent);
  var state = cfg.editor;
  var modal = null;

  function el(tag, attrs, children) {
    var node = document.createElement(tag);
    Object.keys(attrs || {}).forEach(function (key) {
      var val = attrs[key];
      if (key === 'class') {
        node.className = val;
      } else if (key === 'text') {
        node.textContent = val;
      } else if (key.indexOf('on') === 0) {
        node.addEventListener(key.slice(2), val);
      } else if (val === true) {
        node.setAttribute(key, '');
      } else if (val !== false && val !== null && val !== undefined) {
        node.setAttribute(key, val);
      }
    });
    (children || []).forEach(function (child) {
      if (child) {
        node.appendChild(typeof child === 'string' ? document.createTextNode(child) : child);
      }
    });
    return node;
  }

  function fmt(n) {
    return (Math.round(n * 100) / 100).toString().replace('.', ',');
  }

  function totalBobot() {
    var total = 0;
    state.kategori.forEach(function (k) {
      k.pertanyaan.forEach(function (p) {
        if (p.aktif) {
          total += parseFloat(p.bobot) || 0;
        }
      });
    });
    return Math.round(total * 100) / 100;
  }

  function showErrors(list) {
    var box = document.getElementById('error-box');
    box.innerHTML = '';
    if (!list || !list.length) {
      box.hidden = true;
      return;
    }
    box.hidden = false;
    box.appendChild(el('strong', { text: 'Template belum dapat disimpan:' }));
    box.appendChild(el('ul', {}, list.map(function (m) {
      return el('li', { text: m });
    })));
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function render() {
    var total = totalBobot();
    var ok = Math.abs(total - 100) < 0.001;
    root.innerHTML = '';

    var divisiSelect = el('select', {
      class: 'input',
      id: 'f-divisi',
      onchange: function (ev) {
        state.id_divisi = ev.target.value;
        if (state.id_divisi === '') {
          state.jabatan = '';
        }
        render();
      }
    }, [el('option', { value: '', text: 'Semua Karyawan (General)', selected: state.id_divisi === '' })].concat(
      cfg.divisi.map(function (d) {
        return el('option', { value: d.id_divisi, text: d.nama_divisi, selected: String(state.id_divisi) === String(d.id_divisi) });
      })
    ));

    var setup = el('div', { class: 'card' }, [
      el('h3', { text: 'Setup Template KPI' }),
      el('div', { class: 'grid-form three' }, [
        el('div', {}, [el('label', { for: 'f-divisi', text: 'Target Divisi / Jabatan' }), divisiSelect]),
        el('div', {}, [
          el('label', { for: 'f-jabatan', text: 'Jabatan target (opsional)' }),
          el('input', {
            class: 'input', id: 'f-jabatan', value: state.jabatan, disabled: state.id_divisi === '',
            placeholder: 'Kosongkan untuk seluruh divisi',
            oninput: function (ev) { state.jabatan = ev.target.value; }
          })
        ]),
        el('div', {}, [
          el('label', { for: 'f-status', text: 'Status template' }),
          el('select', { class: 'input', id: 'f-status', onchange: function (ev) { state.status = ev.target.value; } }, [
            el('option', { value: 'Aktif', text: 'Aktif', selected: state.status === 'Aktif' }),
            el('option', { value: 'Nonaktif', text: 'Nonaktif', selected: state.status === 'Nonaktif' })
          ])
        ])
      ])
    ]);

    var indikator = el('div', { class: 'bobot-box ' + (ok ? 'ok' : 'bad') }, [
      el('span', { text: 'Total Bobot Template' }),
      el('strong', { text: fmt(total) + '%' }),
      el('small', { text: ok ? 'Sudah 100%' : 'Harus tepat 100% (hanya pertanyaan aktif yang dihitung)' })
    ]);

    var header = el('div', { class: 'section-head' }, [
      el('h3', { text: 'Struktur Kompetensi & Pertanyaan' }),
      el('button', { class: 'btn', type: 'button', text: '+ Tambah Kategori Kompetensi', onclick: function () {
        state.kategori.push({ id: 0, nama: '', pertanyaan: [] });
        render();
        var inputs = root.querySelectorAll('.kategori-nama');
        if (inputs.length) { inputs[inputs.length - 1].focus(); }
      } })
    ]);

    var cards = state.kategori.map(function (k, ki) {
      var rows = k.pertanyaan.map(function (p, pi) {
        return el('div', { class: 'q-row' + (p.aktif ? '' : ' off') }, [
          el('span', { class: 'q-no', text: String(pi + 1) }),
          el('div', { class: 'q-text' }, [
            el('p', { text: p.deskripsi }),
            el('small', { class: 'muted', text: p.opsi.length + ' pilihan jawaban' })
          ]),
          el('span', { class: 'badge badge-blue', text: fmt(parseFloat(p.bobot) || 0) + '%' }),
          el('span', { class: 'badge ' + (p.aktif ? 'badge-green' : 'badge-gray'), text: p.aktif ? 'Aktif' : 'Nonaktif' }),
          el('button', { class: 'btn btn-sm', type: 'button', text: 'Atur Jawaban & Score', onclick: function () { openModal(ki, pi); } }),
          el('button', { class: 'btn btn-sm btn-danger', type: 'button', text: 'Hapus', onclick: function () {
            if (window.confirm('Hapus pertanyaan ini dari template? Pertanyaan yang sudah pernah dipakai akan dinonaktifkan, bukan dihapus permanen.')) {
              k.pertanyaan.splice(pi, 1);
              render();
            }
          } })
        ]);
      });
      return el('div', { class: 'card kat-card' }, [
        el('div', { class: 'kat-head' }, [
          el('input', {
            class: 'input kategori-nama', value: k.nama, placeholder: 'Nama kategori kompetensi',
            oninput: function (ev) { k.nama = ev.target.value; }
          }),
          el('button', { class: 'btn btn-sm btn-danger', type: 'button', text: 'Hapus Kategori', onclick: function () {
            if (window.confirm('Hapus kategori kompetensi beserta seluruh pertanyaannya?')) {
              state.kategori.splice(ki, 1);
              render();
            }
          } })
        ]),
        rows.length ? el('div', {}, rows) : el('p', { class: 'muted', text: 'Belum ada pertanyaan pada kategori ini.' }),
        el('button', { class: 'btn btn-sm', type: 'button', text: '+ Tambah Pertanyaan Baru', onclick: function () { openModal(ki, -1); } })
      ]);
    });

    var footer = el('div', { class: 'form-actions' }, [
      el('a', { class: 'btn', href: cfg.backUrl, text: 'Kembali' }),
      el('button', { class: 'btn btn-primary', type: 'button', id: 'btn-simpan', text: 'Simpan Template KPI', onclick: save })
    ]);

    root.appendChild(el('div', { class: 'alert alert-error', id: 'error-box', hidden: true }));
    root.appendChild(setup);
    root.appendChild(indikator);
    root.appendChild(header);
    cards.forEach(function (c) { root.appendChild(c); });
    if (!cards.length) {
      root.appendChild(el('div', { class: 'card empty' }, [el('p', { text: 'Belum ada kategori kompetensi. Tambahkan kategori pertama Anda.' })]));
    }
    root.appendChild(footer);
  }

  function openModal(ki, pi) {
    var baru = pi < 0;
    var asal = baru ? null : state.kategori[ki].pertanyaan[pi];
    var draft = baru
      ? { id: 0, deskripsi: '', bobot: '', aktif: true, opsi: [{ teks: '', score: 1 }, { teks: '', score: 2 }, { teks: '', score: 3 }, { teks: '', score: 4 }] }
      : JSON.parse(JSON.stringify(asal));

    var overlay = el('div', { class: 'modal-overlay' });
    var errBox = el('div', { class: 'alert alert-error', hidden: true });
    var optList = el('div', { class: 'opt-list' });

    function maxScore() {
      var m = null;
      draft.opsi.forEach(function (o) {
        var s = parseInt(o.score, 10);
        if (!isNaN(s) && (m === null || s > m)) { m = s; }
      });
      return m;
    }

    function renderOpts() {
      optList.innerHTML = '';
      var m = maxScore();
      draft.opsi.forEach(function (o, oi) {
        optList.appendChild(el('div', { class: 'opt-row' }, [
          el('input', { class: 'input opt-score', type: 'number', value: o.score, title: 'Score', oninput: function (ev) { o.score = ev.target.value; } }),
          el('input', { class: 'input', value: o.teks, placeholder: 'Teks jawaban', oninput: function (ev) { o.teks = ev.target.value; } }),
          el('span', { class: 'badge ' + (parseInt(o.score, 10) === m ? 'badge-green' : 'badge-gray'), text: parseInt(o.score, 10) === m ? 'Maks' : '' }),
          el('button', { class: 'btn btn-sm btn-danger', type: 'button', text: 'x', title: 'Hapus opsi', onclick: function () {
            draft.opsi.splice(oi, 1);
            renderOpts();
          } })
        ]));
      });
    }
    renderOpts();

    var dialog = el('div', { class: 'modal' }, [
      el('h3', { text: 'Atur Pertanyaan & Jawaban' }),
      errBox,
      el('label', { text: 'Deskripsi pertanyaan / indikator' }),
      el('textarea', { class: 'input', rows: '3', oninput: function (ev) { draft.deskripsi = ev.target.value; } }, [draft.deskripsi]),
      el('label', { text: 'Bobot (%)' }),
      el('input', { class: 'input', type: 'number', step: '0.01', min: '0', max: '100', value: draft.bobot, oninput: function (ev) { draft.bobot = ev.target.value; } }),
      el('label', { text: 'Pilihan jawaban dan Score' }),
      optList,
      el('button', { class: 'btn btn-sm', type: 'button', text: '+ Tambah Opsi Jawaban Lain', onclick: function () {
        var m = maxScore();
        draft.opsi.push({ teks: '', score: m === null ? 1 : m + 1 });
        renderOpts();
      } }),
      el('label', { class: 'check' }, [
        el('input', { type: 'checkbox', checked: draft.aktif, onchange: function (ev) { draft.aktif = ev.target.checked; } }),
        el('span', { text: 'Pertanyaan Aktif' })
      ]),
      el('div', { class: 'form-actions' }, [
        el('button', { class: 'btn', type: 'button', text: 'Batal', onclick: close }),
        el('button', { class: 'btn btn-primary', type: 'button', text: 'Simpan ke Template', onclick: function () {
          var problems = [];
          var bobot = parseFloat(draft.bobot);
          if (!draft.deskripsi.trim()) { problems.push('Deskripsi pertanyaan wajib diisi.'); }
          if (isNaN(bobot) || bobot <= 0 || bobot > 100) { problems.push('Bobot harus lebih dari 0 dan paling besar 100.'); }
          if (draft.opsi.length < 2) { problems.push('Minimal dua pilihan jawaban.'); }
          draft.opsi.forEach(function (o) {
            if (!o.teks.trim() || o.score === '' || isNaN(parseInt(o.score, 10))) {
              if (problems.indexOf('Setiap pilihan jawaban wajib memiliki teks dan score.') < 0) {
                problems.push('Setiap pilihan jawaban wajib memiliki teks dan score.');
              }
            }
          });
          if (problems.length) {
            errBox.hidden = false;
            errBox.innerHTML = '';
            problems.forEach(function (m) { errBox.appendChild(el('div', { text: m })); });
            return;
          }
          draft.bobot = bobot;
          draft.opsi = draft.opsi.map(function (o) { return { teks: o.teks.trim(), score: parseInt(o.score, 10) }; });
          draft.deskripsi = draft.deskripsi.trim();
          if (baru) {
            state.kategori[ki].pertanyaan.push(draft);
          } else {
            state.kategori[ki].pertanyaan[pi] = draft;
          }
          close();
          render();
        } })
      ])
    ]);

    function close() {
      document.body.removeChild(overlay);
      modal = null;
    }

    overlay.appendChild(dialog);
    document.body.appendChild(overlay);
    modal = overlay;
  }

  function save() {
    var btn = document.getElementById('btn-simpan');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';
    fetch(cfg.saveUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': cfg.csrf },
      body: JSON.stringify(state)
    }).then(function (res) {
      return res.json();
    }).then(function (data) {
      if (data.ok) {
        window.location.href = data.redirect;
        return;
      }
      showErrors(data.errors);
      btn.disabled = false;
      btn.textContent = 'Simpan Template KPI';
    }).catch(function () {
      showErrors(['Terjadi kesalahan saat menyimpan. Coba lagi.']);
      btn.disabled = false;
      btn.textContent = 'Simpan Template KPI';
    });
  }

  render();
})();
