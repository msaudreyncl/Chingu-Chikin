/**
 * public/assets/js/flavor-picker.js
 *
 * Flavor picker behavior for the product detail page.
 * Requires CC_VARIANTS and CC_FLAVORS to be defined in the page (PHP inlines them).
 */

(function () {
  'use strict';

  // ── Guard: only run on pages that have the flavor picker ──────
  var noFlavors = (typeof CC_VARIANTS === 'undefined' || typeof CC_FLAVORS === 'undefined');

  // ── State ─────────────────────────────────────────────────────
  var currentVariant = null;

  // ── DOM refs ──────────────────────────────────────────────────
  var flavorSection   = document.getElementById('flavorPickerSection');
  var flavorInfo      = document.getElementById('flavorPickerInfo');
  var remainingEl     = document.getElementById('remainingPieces');
  var totalSurchargeEl= document.getElementById('totalSurcharge');
  var flavorError     = document.getElementById('flavorError');
  var addToCartBtn    = document.getElementById('addToCartBtn');
  var displayUnitEl   = document.getElementById('displayUnitPrice');
  var displaySurcharge= document.getElementById('displaySurcharge');
  var displayTotal    = document.getElementById('displayTotal');
  var qtyInput        = document.getElementById('qtyInput');

  // ── Helper ────────────────────────────────────────────────────
  function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  function getFlavorInputs() {
    return document.querySelectorAll('.flavor-input');
  }

  function resetFlavorInputs() {
    getFlavorInputs().forEach(function (inp) { inp.value = 0; });
  }

  // ── Core: update picker display on variant change ─────────────
  function onVariantChange(variant) {
    currentVariant = variant;

    var pieceCount = parseInt(variant.piece_count, 10);
    var maxFlavors = parseInt(variant.max_flavors, 10);
    var basePrice  = parseFloat(variant.base_price);

    // Update pricing display
    if (displayUnitEl)   displayUnitEl.textContent   = formatCurrency(basePrice);
    if (displaySurcharge) displaySurcharge.textContent = formatCurrency(0);
    if (displayTotal)    displayTotal.textContent    = formatCurrency(basePrice * getQty());

    if (maxFlavors <= 0 || pieceCount <= 0 || !flavorSection) {
      if (flavorSection) flavorSection.style.display = 'none';
      if (addToCartBtn)  addToCartBtn.disabled = false;
      return;
    }

    // Show flavor picker
    flavorSection.style.display = 'block';
    if (flavorInfo) {
      flavorInfo.textContent =
        'Allocate all ' + pieceCount + ' pieces across up to ' + maxFlavors + ' flavor(s).';
    }

    resetFlavorInputs();
    updateRunningTotals();
  }

  // ── Running totals ────────────────────────────────────────────
  function updateRunningTotals() {
    if (!currentVariant) return;

    var pieceCount     = parseInt(currentVariant.piece_count, 10);
    var maxFlavors     = parseInt(currentVariant.max_flavors, 10);
    var basePrice      = parseFloat(currentVariant.base_price);
    var qty            = getQty();

    var totalPieces    = 0;
    var distinctFlavors= 0;
    var surcharge      = 0.0;

    getFlavorInputs().forEach(function (inp) {
      var pieces     = parseInt(inp.value, 10) || 0;
      var surchPer   = parseFloat(inp.dataset.surcharge) || 0;
      if (pieces > 0) {
        totalPieces    += pieces;
        distinctFlavors++;
        surcharge      += pieces * surchPer;
      }
    });

    var remaining = pieceCount - totalPieces;
    if (remainingEl)       remainingEl.textContent       = remaining;
    if (totalSurchargeEl)  totalSurchargeEl.textContent  = formatCurrency(surcharge);
    if (displaySurcharge)  displaySurcharge.textContent  = formatCurrency(surcharge);

    var unitWithSurcharge = basePrice + surcharge;
    if (displayUnitEl)  displayUnitEl.textContent  = formatCurrency(unitWithSurcharge);
    if (displayTotal)   displayTotal.textContent   = formatCurrency(unitWithSurcharge * qty);

    // Validate
    var valid = true;
    var errMsg = '';

    if (totalPieces !== pieceCount) {
      valid  = false;
      errMsg = 'You must allocate exactly ' + pieceCount + ' pieces. ' +
               (remaining > 0 ? remaining + ' pieces remaining.' : Math.abs(remaining) + ' pieces over limit.');
    } else if (distinctFlavors > maxFlavors) {
      valid  = false;
      errMsg = 'You can only pick up to ' + maxFlavors + ' distinct flavor(s). Currently selected: ' + distinctFlavors + '.';
    }

    if (flavorError) {
      if (!valid && totalPieces > 0) {
        flavorError.textContent = errMsg;
        flavorError.classList.remove('d-none');
      } else {
        flavorError.classList.add('d-none');
        flavorError.textContent = '';
      }
    }

    if (addToCartBtn) {
      addToCartBtn.disabled = !valid;
    }
  }

  // ── Qty helpers ───────────────────────────────────────────────
  function getQty() {
    return parseInt((qtyInput ? qtyInput.value : 1), 10) || 1;
  }

  function wireQtyControls() {
    var qInp   = document.getElementById('qtyInput');
    var qMinus = document.getElementById('qtyMinus');
    var qPlus  = document.getElementById('qtyPlus');
    if (!qInp) return;

    if (qMinus) {
      qMinus.addEventListener('click', function () {
        var v = parseInt(qInp.value, 10) || 1;
        if (v > 1) { qInp.value = v - 1; qInp.dispatchEvent(new Event('input')); }
      });
    }
    if (qPlus) {
      qPlus.addEventListener('click', function () {
        var v = parseInt(qInp.value, 10) || 1;
        if (v < 20) { qInp.value = v + 1; qInp.dispatchEvent(new Event('input')); }
      });
    }
    qInp.addEventListener('input', function () {
      updateRunningTotals();
      // Also update total when no flavors
      if (typeof CC_VARIANTS === 'undefined') return;
      if (currentVariant && parseInt(currentVariant.max_flavors, 10) === 0) {
        var bp  = parseFloat(currentVariant.base_price);
        var qty = getQty();
        if (displayTotal)    displayTotal.textContent    = formatCurrency(bp * qty);
        if (displayUnitEl)   displayUnitEl.textContent   = formatCurrency(bp);
        if (displaySurcharge) displaySurcharge.textContent = formatCurrency(0);
      }
    });
  }

  // ── Init ──────────────────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {
    wireQtyControls();

    if (noFlavors) return; // nothing more to do on non-flavor pages

    // Wire variant radios
    var radios = document.querySelectorAll('input[name="variant_id"]');
    radios.forEach(function (radio) {
      radio.addEventListener('change', function () {
        var variantId = parseInt(this.value, 10);
        var variant   = CC_VARIANTS.find(function (v) {
          return parseInt(v.variant_id, 10) === variantId;
        });
        if (variant) onVariantChange(variant);
      });
    });

    // Wire flavor inputs
    document.addEventListener('input', function (e) {
      if (e.target && e.target.classList.contains('flavor-input')) {
        updateRunningTotals();
      }
    });

    // Init with the first checked variant
    var checkedRadio = document.querySelector('input[name="variant_id"]:checked');
    if (checkedRadio) {
      var variantId = parseInt(checkedRadio.value, 10);
      var variant   = CC_VARIANTS.find(function (v) {
        return parseInt(v.variant_id, 10) === variantId;
      });
      if (variant) onVariantChange(variant);
    }

    // Form submit guard
    var form = document.getElementById('addToCartForm');
    if (form && flavorSection) {
      form.addEventListener('submit', function (e) {
        if (currentVariant && parseInt(currentVariant.max_flavors, 10) > 0) {
          if (addToCartBtn && addToCartBtn.disabled) {
            e.preventDefault();
          }
        }
      });
    }
  });
}());
