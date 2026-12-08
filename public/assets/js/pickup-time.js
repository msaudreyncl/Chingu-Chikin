/**
 * public/assets/js/pickup-time.js
 *
 * Populates the pickup date selector (today + 3 days) and
 * generates 30-min time slots 10:00 – 20:30, disabling past slots for today.
 */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var asapRadio       = document.getElementById('pickupAsap');
    var scheduledRadio  = document.getElementById('pickupScheduled');
    var section         = document.getElementById('scheduledPickupSection');
    var dateSelect      = document.getElementById('pickupDateSelect');
    var timeSelect      = document.getElementById('pickupTimeSelect');

    if (!asapRadio || !scheduledRadio || !section) return;

    // ── Show / hide scheduled section ────────────────────────
    function toggleSection() {
      if (scheduledRadio.checked) {
        section.style.display = 'block';
      } else {
        section.style.display = 'none';
      }
    }

    asapRadio.addEventListener('change', toggleSection);
    scheduledRadio.addEventListener('change', toggleSection);

    // ── Build date options ────────────────────────────────────
    function buildDates() {
      dateSelect.innerHTML = '<option value="">— Select date —</option>';
      var now   = new Date();
      var days  = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
      var months= ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

      for (var i = 0; i <= 3; i++) {
        var d     = new Date(now.getFullYear(), now.getMonth(), now.getDate() + i);
        var label = (i === 0 ? 'Today' : days[d.getDay()]) +
                    ' — ' + months[d.getMonth()] + ' ' + d.getDate();
        var val   = d.getFullYear() + '-' +
                    String(d.getMonth() + 1).padStart(2, '0') + '-' +
                    String(d.getDate()).padStart(2, '0');
        var opt   = document.createElement('option');
        opt.value = val;
        opt.textContent = label;
        dateSelect.appendChild(opt);
      }
    }

    // ── Build time slots for selected date ───────────────────
    function buildTimes() {
      timeSelect.innerHTML = '<option value="">— Select time —</option>';
      var selectedDate = dateSelect.value;
      if (!selectedDate) return;

      var now       = new Date();
      var todayStr  = now.getFullYear() + '-' +
                      String(now.getMonth() + 1).padStart(2, '0') + '-' +
                      String(now.getDate()).padStart(2, '0');
      var isToday   = (selectedDate === todayStr);

      for (var h = 10; h <= 20; h++) {
        var minutes = [0, 30];
        for (var m = 0; m < minutes.length; m++) {
          var min = minutes[m];
          var timeVal = String(h).padStart(2, '0') + ':' + String(min).padStart(2, '0');
          var slotTime = new Date(selectedDate + 'T' + timeVal + ':00');
          var isPast  = isToday && slotTime <= now;

          var ampm  = h < 12 ? 'AM' : 'PM';
          var hour12 = h > 12 ? h - 12 : h;
          var label = hour12 + ':' + String(min).padStart(2, '0') + ' ' + ampm;

          var opt = document.createElement('option');
          opt.value = timeVal;
          opt.textContent = label;
          if (isPast) {
            opt.disabled = true;
            opt.textContent += ' (past)';
          }
          timeSelect.appendChild(opt);
        }
      }
    }

    dateSelect.addEventListener('change', buildTimes);

    toggleSection();
    buildDates();
    dateSelect.value = dateSelect.dataset.previous || '';
    buildTimes();
    timeSelect.value = timeSelect.dataset.previous || '';
  });
}());
