/**
 * public/assets/js/admin.js
 *
 * Canvas API bar charts for the admin reports page.
 * Requires CC_WEEKLY_TREND and CC_TOP_PRODUCTS to be set by PHP.
 */

(function () {
  'use strict';

  /**
   * Draws a simple bar chart on a canvas element.
   * @param {string} canvasId
   * @param {string[]} labels
   * @param {number[]} values
   * @param {string} color   CSS color string
   */
  function drawBarChart(canvasId, labels, values, color) {
    var canvas = document.getElementById(canvasId);
    if (!canvas) return;
    var ctx    = canvas.getContext('2d');
    var W      = canvas.offsetWidth || canvas.width;
    var H      = canvas.offsetHeight || canvas.height;
    canvas.width  = W;
    canvas.height = H;

    if (!labels.length) {
      ctx.fillStyle = '#adb5bd';
      ctx.font      = '14px system-ui, sans-serif';
      ctx.textAlign = 'center';
      ctx.fillText('No data for this period', W / 2, H / 2);
      return;
    }

    var padL  = 50;
    var padR  = 10;
    var padT  = 10;
    var padB  = 40;
    var maxVal = Math.max.apply(null, values) || 1;
    var barW  = (W - padL - padR) / labels.length;

    ctx.clearRect(0, 0, W, H);

    // Draw bars
    for (var i = 0; i < labels.length; i++) {
      var barH = ((values[i] / maxVal) * (H - padT - padB));
      var x    = padL + i * barW + barW * 0.1;
      var y    = H - padB - barH;
      ctx.fillStyle = color || '#d32f2f';
      ctx.fillRect(x, y, barW * 0.8, barH);

      // Label
      ctx.fillStyle = '#6c757d';
      ctx.font      = '10px system-ui, sans-serif';
      ctx.textAlign = 'center';
      var labelText = labels[i];
      if (labelText.length > 10) labelText = labelText.substring(0, 9) + '…';
      ctx.fillText(labelText, x + barW * 0.4, H - padB + 14);
    }

    // Y-axis ticks
    var ticks = 4;
    for (var t = 0; t <= ticks; t++) {
      var yPos = H - padB - (t / ticks) * (H - padT - padB);
      var val  = (maxVal * t / ticks);
      ctx.fillStyle   = '#6c757d';
      ctx.font        = '10px system-ui, sans-serif';
      ctx.textAlign   = 'right';
      ctx.fillText(val >= 1000 ? (val / 1000).toFixed(1) + 'k' : val.toFixed(0), padL - 4, yPos + 4);
      ctx.strokeStyle = '#e9ecef';
      ctx.lineWidth   = 1;
      ctx.beginPath();
      ctx.moveTo(padL, yPos);
      ctx.lineTo(W - padR, yPos);
      ctx.stroke();
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Weekly trend chart
    if (typeof CC_WEEKLY_TREND !== 'undefined' && CC_WEEKLY_TREND.length > 0) {
      var wLabels = CC_WEEKLY_TREND.map(function (d) { return d.day ? d.day.substring(5) : ''; });
      var wValues = CC_WEEKLY_TREND.map(function (d) { return parseFloat(d.revenue) || 0; });
      drawBarChart('weeklyTrendChart', wLabels, wValues, '#d32f2f');
    } else if (typeof CC_WEEKLY_TREND !== 'undefined') {
      drawBarChart('weeklyTrendChart', [], [], '#d32f2f');
    }

    // Top products chart
    if (typeof CC_TOP_PRODUCTS !== 'undefined' && CC_TOP_PRODUCTS.length > 0) {
      var pLabels = CC_TOP_PRODUCTS.map(function (p) { return p.product_name || ''; });
      var pValues = CC_TOP_PRODUCTS.map(function (p) { return parseInt(p.total_qty, 10) || 0; });
      drawBarChart('topProductsChart', pLabels, pValues, '#f9a825');
    } else if (typeof CC_TOP_PRODUCTS !== 'undefined') {
      drawBarChart('topProductsChart', [], [], '#f9a825');
    }
  });
}());
