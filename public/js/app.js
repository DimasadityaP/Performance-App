document.addEventListener('DOMContentLoaded', function () {
  var sidebar = document.getElementById('sidebar');
  document.querySelectorAll('[data-toggle="sidebar"]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      sidebar.classList.toggle('open');
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (!window.confirm(form.getAttribute('data-confirm'))) {
        ev.preventDefault();
      }
    });
  });

  document.querySelectorAll('[data-print]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.print();
    });
  });

  document.querySelectorAll('.toast').forEach(function (t) {
    setTimeout(function () {
      t.classList.add('hide');
    }, 4000);
  });

  var form = document.getElementById('form-penilaian');
  if (form) {
    var total = parseInt(form.getAttribute('data-total'), 10) || 0;
    var bar = document.getElementById('progress-bar');
    var text = document.getElementById('progress-text');
    var update = function () {
      var done = 0;
      form.querySelectorAll('[data-soal]').forEach(function (soal) {
        var answered = soal.querySelector('input[type="radio"]:checked') !== null;
        var badge = soal.querySelector('.status-jawab');
        if (badge) {
          badge.hidden = !answered;
        }
        soal.classList.toggle('answered', answered);
        if (answered) {
          done += 1;
        }
      });
      var pct = total ? Math.round(done / total * 100) : 0;
      bar.style.width = pct + '%';
      text.textContent = pct + '%';
      return done;
    };
    form.addEventListener('change', update);
    form.addEventListener('submit', function (ev) {
      var done = update();
      if (done < total) {
        ev.preventDefault();
        window.alert('Masih ada ' + (total - done) + ' pertanyaan yang belum dijawab. Lengkapi semua jawaban sebelum mengirim penilaian.');
        var first = form.querySelector('[data-soal]:not(.answered)');
        if (first) {
          first.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }
    });
    update();
  }
});
