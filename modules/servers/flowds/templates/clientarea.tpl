{*
  FlowDS client area — rendered inside the default product details page
  (tabOverviewModuleOutputTemplate). No Ajax: all data is fetched server-side
  by flowds_ClientArea(); the tab switch and chart drawing are local only.
  Light-only by design (fixed light palette, color-scheme:light): the
  card looks the same inside any WHMCS client template. All styles are
  scoped under .flowds-client so no WHMCS theme is disturbed.
*}
<div class="flowds-client" dir="{$flowds_dir|escape}">
<style>
{literal}
/* Light-only by design: every colour below is fixed, so no WHMCS client
   theme (whatever its own palette) can bleed into this card. All rules
   stay scoped under .flowds-client. */
.flowds-client{color-scheme:light;--fdc-text:#16233a;--fdc-muted:#64748b;--fdc-border:#dbe5f3;--fdc-soft:#eef3fb;--fdc-blue:#2563eb;font-family:Vazirmatn,"Segoe UI",Tahoma,Arial,sans-serif;color:var(--fdc-text);background:linear-gradient(180deg,#ffffff 0%,#f7faff 100%);border:1px solid var(--fdc-border);border-radius:18px;box-shadow:0 12px 32px rgba(22,35,58,.08),0 2px 8px rgba(22,35,58,.05);padding:22px;margin:16px 0;box-sizing:border-box;max-width:100%;min-width:0;line-height:1.6}
.flowds-client[dir="rtl"]{text-align:right}
.flowds-client[dir="ltr"]{text-align:left}
.flowds-client *{box-sizing:border-box;max-width:100%}
.flowds-client .flowds-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}
.flowds-client .flowds-title{font-size:19px;font-weight:800;margin:0;color:var(--fdc-text);letter-spacing:-.01em}
.flowds-client .flowds-status{display:inline-flex;align-items:center;gap:7px;padding:4px 13px;border-radius:999px;font-size:12.5px;font-weight:700;background:#ecfdf5;color:#15803d;border:1px solid #bbf7d0;text-align:start;line-height:1.5}
.flowds-client .flowds-status::before{content:"";width:8px;height:8px;border-radius:50%;background:currentColor;flex:0 0 auto}
.flowds-client .flowds-status-blocked,.flowds-client .flowds-status-ended{background:#fef2f2;color:#b91c1c;border-color:#fecaca}
.flowds-client .flowds-status-limited{background:#fffbeb;color:#b45309;border-color:#fde68a}
.flowds-client .flowds-status-unknown{background:#f1f5f9;color:#475569;border-color:#e2e8f0}
.flowds-client .flowds-alert{padding:13px 16px;border-radius:12px;background:#fffbeb;color:#92400e;border:1px solid #fcd34d;margin-bottom:16px;font-size:14px;font-weight:600}
.flowds-client .flowds-tabs{display:flex;gap:5px;flex-wrap:wrap;background:var(--fdc-soft);border:1px solid var(--fdc-border);border-radius:13px;padding:5px;margin-bottom:20px}
.flowds-client .flowds-tab-btn{appearance:none;border:1px solid transparent;background:transparent;color:#475569;font:inherit;font-size:14.5px;font-weight:700;padding:8px 17px;cursor:pointer;border-radius:9px;transition:background .18s ease,color .18s ease,box-shadow .18s ease}
.flowds-client .flowds-tab-btn:hover{color:var(--fdc-text);background:rgba(255,255,255,.65)}
.flowds-client .flowds-tab-btn.flowds-active{color:var(--fdc-blue);background:#ffffff;border-color:var(--fdc-border);box-shadow:0 2px 8px rgba(22,35,58,.09)}
.flowds-client .flowds-tab-btn:focus-visible{outline:3px solid rgba(37,99,235,.4);outline-offset:2px}
.flowds-client .flowds-panel{display:none}
.flowds-client .flowds-panel.flowds-active{display:block}
.flowds-client .flowds-overview{display:flex;gap:28px;align-items:center;flex-wrap:wrap}
.flowds-client .flowds-gauge{position:relative;width:210px;height:210px;flex:0 0 auto;margin:0 auto;filter:drop-shadow(0 8px 18px rgba(37,99,235,.14))}
.flowds-client .flowds-gauge svg{width:210px;height:210px;display:block}
.flowds-client .flowds-gauge-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;pointer-events:none}
.flowds-client .flowds-gauge-percent{font-size:38px;font-weight:800;line-height:1.1;direction:ltr;color:var(--fdc-text)}
.flowds-client .flowds-gauge-caption{font-size:13px;color:var(--fdc-muted);margin-top:4px;font-weight:600}
.flowds-client .flowds-stats{flex:1 1 280px;min-width:min(260px,100%)}
.flowds-client .flowds-stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:12px;margin-bottom:16px}
.flowds-client .flowds-stat{background:linear-gradient(180deg,#ffffff,#f8fbff);border:1px solid var(--fdc-border);border-inline-start:4px solid var(--fdc-blue);border-radius:14px;padding:14px 16px;box-shadow:0 3px 10px rgba(22,35,58,.05);transition:transform .18s ease,box-shadow .18s ease}
.flowds-client .flowds-stat:nth-child(2){border-inline-start-color:#16a34a}
.flowds-client .flowds-stat:nth-child(3){border-inline-start-color:#7c3aed}
.flowds-client .flowds-stat:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(22,35,58,.09)}
.flowds-client .flowds-stat-label{font-size:13px;color:var(--fdc-muted);font-weight:600;margin-bottom:5px}
.flowds-client .flowds-stat-value{font-size:20px;font-weight:800;direction:ltr;text-align:start;color:var(--fdc-text)}
.flowds-client[dir="rtl"] .flowds-stat-value{text-align:right}
.flowds-client .flowds-meta{width:100%;border-collapse:collapse;font-size:14px;background:#ffffff;border:1px solid #e6edf7;border-radius:12px;overflow:hidden}
.flowds-client .flowds-meta th,.flowds-client .flowds-meta td{padding:9px 12px;border-bottom:1px solid #e6edf7;text-align:start;vertical-align:top;background:#ffffff}
.flowds-client .flowds-meta tr:last-child th,.flowds-client .flowds-meta tr:last-child td{border-bottom:0}
.flowds-client .flowds-meta th{font-weight:600;color:var(--fdc-muted);width:38%}
.flowds-client .flowds-meta td{color:var(--fdc-text);font-weight:600;overflow-wrap:anywhere}
.flowds-client .flowds-ips{white-space:pre-line;direction:ltr;text-align:start;unicode-bidi:plaintext}
.flowds-client[dir="rtl"] .flowds-meta td.flowds-num,.flowds-client[dir="rtl"] table.flowds-table td.flowds-num,.flowds-client[dir="rtl"] .flowds-ips{text-align:right}
.flowds-client .flowds-chart-wrap{position:relative;width:100%;background:#ffffff;border:1px solid var(--fdc-border);border-radius:14px;padding:14px 10px 8px;box-shadow:0 3px 10px rgba(22,35,58,.05)}
.flowds-client .flowds-chart-title{font-size:15.5px;font-weight:800;margin:0 0 12px;color:var(--fdc-text)}
.flowds-client canvas.flowds-chart{display:block;width:100%;height:300px}
.flowds-client .flowds-tooltip{position:absolute;pointer-events:none;background:#ffffff;color:var(--fdc-text);border:1px solid var(--fdc-border);box-shadow:0 8px 22px rgba(22,35,58,.16);font-size:12.5px;font-weight:700;padding:6px 11px;border-radius:9px;white-space:nowrap;display:none;z-index:5;direction:ltr}
.flowds-client .flowds-table-wrap{overflow-x:auto;border:1px solid var(--fdc-border);border-radius:14px;background:#ffffff;-webkit-overflow-scrolling:touch}
.flowds-client table.flowds-table{width:100%;border-collapse:collapse;font-size:14px;background:#ffffff}
.flowds-client table.flowds-table th,.flowds-client table.flowds-table td{padding:11px 14px;border-bottom:1px solid #e6edf7;text-align:start;color:var(--fdc-text);background:#ffffff;white-space:nowrap}
.flowds-client table.flowds-table tbody tr:last-child td{border-bottom:0}
.flowds-client table.flowds-table thead th{font-weight:800;background:#eef4fc;color:#334155}
.flowds-client table.flowds-table tbody tr:hover td{background:#f5f9ff}
.flowds-client .flowds-num{direction:ltr;unicode-bidi:plaintext}
.flowds-client .flowds-badge{display:inline-flex;align-items:center;gap:6px;padding:3px 11px;border-radius:999px;font-size:12.5px;font-weight:700;background:#ecfdf5;color:#15803d;border:1px solid #bbf7d0;text-align:start;line-height:1.5}
.flowds-client .flowds-badge::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor;flex:0 0 auto}
.flowds-client .flowds-badge-pending{background:#fffbeb;color:#b45309;border-color:#fde68a}
.flowds-client .flowds-empty{padding:30px 18px;text-align:center;color:var(--fdc-muted);font-size:14.5px;font-weight:600;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:14px}
@media (max-width:560px){
.flowds-client{padding:16px;border-radius:15px}
.flowds-client .flowds-title{font-size:17px}
.flowds-client .flowds-overview{flex-direction:column;align-items:stretch;gap:18px}
.flowds-client .flowds-gauge,.flowds-client .flowds-gauge svg{width:182px;height:182px}
.flowds-client .flowds-gauge-percent{font-size:33px}
.flowds-client canvas.flowds-chart{height:230px}
.flowds-client .flowds-tabs{gap:4px}
.flowds-client .flowds-tab-btn{flex:1 1 auto;padding:8px 9px;font-size:13.5px}
.flowds-client .flowds-meta th{width:auto}
.flowds-client .flowds-stat-value{font-size:17px;white-space:nowrap}
}
@media (prefers-reduced-motion:reduce){
.flowds-client .flowds-tab-btn,.flowds-client .flowds-stat{transition:none}
.flowds-client .flowds-stat:hover{transform:none}
}
{/literal}
</style>

  <div class="flowds-head">
    <h3 class="flowds-title">{$flowds_lang.title|escape}</h3>
    <span class="flowds-status flowds-status-{$flowds_status|escape}">{$flowds_lang.status|escape}: {$flowds_status_label|escape}</span>
  </div>

  {if $flowds_error}
    <div class="flowds-alert">{$flowds_error|escape}</div>
  {/if}

  <div class="flowds-tabs" role="tablist">
    <button type="button" class="flowds-tab-btn flowds-active" data-flowds-tab="overview" role="tab" aria-selected="true">{$flowds_lang.tab_overview|escape}</button>
    <button type="button" class="flowds-tab-btn" data-flowds-tab="chart" role="tab" aria-selected="false">{$flowds_lang.tab_chart|escape}</button>
    <button type="button" class="flowds-tab-btn" data-flowds-tab="purchases" role="tab" aria-selected="false">{$flowds_lang.tab_purchases|escape}</button>
    <button type="button" class="flowds-tab-btn" data-flowds-tab="detail" role="tab" aria-selected="false">{$flowds_lang.tab_detail|escape}</button>
  </div>

  {* ---------- Overview / gauge ---------- *}
  <div class="flowds-panel flowds-active" data-flowds-panel="overview">
    <div class="flowds-overview">
      <div class="flowds-gauge">
        <svg viewBox="0 0 200 200" role="img" aria-label="{$flowds_percent_display|escape}%">
          <circle cx="100" cy="100" r="84" fill="none" stroke="#e6edf7" stroke-width="17"></circle>
          <circle cx="100" cy="100" r="84" fill="none" stroke="{$flowds_gauge_color|escape}" stroke-width="17"
                  stroke-linecap="round" stroke-dasharray="{$flowds_gauge_dasharray|escape}"
                  transform="rotate(-90 100 100)"></circle>
        </svg>
        <div class="flowds-gauge-center">
          <div class="flowds-gauge-percent">{$flowds_percent_display|escape}%</div>
          <div class="flowds-gauge-caption">{$flowds_lang.percent_used|escape}</div>
        </div>
      </div>

      <div class="flowds-stats">
        <div class="flowds-stat-grid">
          <div class="flowds-stat">
            <div class="flowds-stat-label">{$flowds_lang.used|escape}</div>
            <div class="flowds-stat-value">{$flowds_used_display|escape}</div>
          </div>
          <div class="flowds-stat">
            <div class="flowds-stat-label">{$flowds_lang.remaining|escape}</div>
            <div class="flowds-stat-value">{$flowds_remaining_display|escape}</div>
          </div>
          <div class="flowds-stat">
            <div class="flowds-stat-label">{$flowds_lang.total|escape}</div>
            <div class="flowds-stat-value">{$flowds_total_display|escape}</div>
          </div>
        </div>

        <table class="flowds-meta">
          {if $flowds_server_name}
            <tr><th>{$flowds_lang.server_name|escape}</th><td>{$flowds_server_name|escape}</td></tr>
          {/if}
          {if $flowds_ip_addresses}
            <tr><th>{$flowds_lang.ip_addresses|escape}</th><td class="flowds-ips">{$flowds_ip_addresses|escape}</td></tr>
          {/if}
          {if $flowds_bandwidth_display}
            <tr><th>{$flowds_lang.bandwidth|escape}</th><td class="flowds-num">{$flowds_bandwidth_display|escape}</td></tr>
          {/if}
          {if $flowds_period_start || $flowds_period_end}
            <tr>
              <th>{$flowds_lang.period|escape}</th>
              <td>
                {$flowds_lang.period_start|escape}: <span class="flowds-num">{$flowds_period_start|escape}</span>
                &nbsp;—&nbsp;
                {$flowds_lang.period_end|escape}: <span class="flowds-num">{$flowds_period_end|escape}</span>
              </td>
            </tr>
          {/if}
        </table>
      </div>
    </div>
  </div>

  {* ---------- Chart ---------- *}
  <div class="flowds-panel" data-flowds-panel="chart">
    <h4 class="flowds-chart-title">{$flowds_lang.chart_title|escape}</h4>
    {if $flowds_chart_empty}
      <div class="flowds-empty">{$flowds_lang.chart_empty|escape}</div>
    {else}
      <div class="flowds-chart-wrap">
        <canvas class="flowds-chart" id="flowds-chart-canvas"></canvas>
        <div class="flowds-tooltip" id="flowds-chart-tooltip"></div>
      </div>
    {/if}
  </div>

  {* ---------- Purchases ---------- *}
  <div class="flowds-panel" data-flowds-panel="purchases">
    {if $flowds_purchases}
      <div class="flowds-table-wrap">
        <table class="flowds-table">
          <thead>
            <tr>
              <th>{$flowds_lang.col_date|escape}</th>
              <th>{$flowds_lang.col_amount|escape}</th>
              <th>{$flowds_lang.col_status|escape}</th>
            </tr>
          </thead>
          <tbody>
            {foreach $flowds_purchases as $purchase}
              <tr>
                <td class="flowds-num">{$purchase.date|escape}</td>
                <td class="flowds-num">{$purchase.amount_display|escape}</td>
                <td>
                  {if $purchase.status_label}
                    <span class="flowds-badge{if !$purchase.applied} flowds-badge-pending{/if}">{$purchase.status_label|escape}</span>
                  {/if}
                </td>
              </tr>
            {/foreach}
          </tbody>
        </table>
      </div>
    {else}
      <div class="flowds-empty">{$flowds_lang.purchases_empty|escape}</div>
    {/if}
  </div>

  {* ---------- Daily detail ---------- *}
  <div class="flowds-panel" data-flowds-panel="detail">
    {if $flowds_detail_rows}
      <div class="flowds-table-wrap">
        <table class="flowds-table">
          <thead>
            <tr>
              <th>{$flowds_lang.col_date|escape}</th>
              <th>{$flowds_lang.col_usage|escape}</th>
            </tr>
          </thead>
          <tbody>
            {foreach $flowds_detail_rows as $row}
              <tr>
                <td class="flowds-num">{$row.label|escape}</td>
                <td class="flowds-num">{$row.data_display|escape}</td>
              </tr>
            {/foreach}
          </tbody>
        </table>
      </div>
    {else}
      <div class="flowds-empty">{$flowds_lang.detail_empty|escape}</div>
    {/if}
  </div>
</div>

<script>
(function () {
    var flowdsChartData = {$flowds_chart_json nofilter};
{literal}
    var root = document.querySelector('.flowds-client');
    if (!root || root.getAttribute('data-flowds-ready')) { return; }
    root.setAttribute('data-flowds-ready', '1');

    // Local tab switching only — no Ajax, no requests.
    var buttons = root.querySelectorAll('[data-flowds-tab]');
    var panels = root.querySelectorAll('[data-flowds-panel]');
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-flowds-tab');
            buttons.forEach(function (b) { b.classList.toggle('flowds-active', b === btn); b.setAttribute('aria-selected', b === btn ? 'true' : 'false'); });
            panels.forEach(function (p) {
                p.classList.toggle('flowds-active', p.getAttribute('data-flowds-panel') === target);
            });
            if (target === 'chart') { drawChart(); }
        });
    });

    var canvas = root.querySelector('#flowds-chart-canvas');
    var tooltip = root.querySelector('#flowds-chart-tooltip');
    var bars = [];

    function drawChart() {
        if (!canvas || !flowdsChartData || !flowdsChartData.values || !flowdsChartData.values.length) { return; }
        var labels = flowdsChartData.labels || [];
        var values = flowdsChartData.values || [];
        var dpr = window.devicePixelRatio || 1;
        var width = canvas.clientWidth;
        var height = canvas.clientHeight;
        if (!width || !height) { return; }
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        var ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, width, height);

        var padL = 52, padR = 12, padT = 14, padB = 34;
        var plotW = width - padL - padR;
        var plotH = height - padT - padB;
        var max = Math.max.apply(null, values.concat([0]));
        if (max <= 0) { max = 1; }
        // Round the axis ceiling up to a clean step.
        var step = Math.pow(10, Math.floor(Math.log10(max)));
        max = Math.ceil(max / step) * step;

        // Fixed light palette, matching the card above.
        var gridColor = 'rgba(100,116,139,0.18)';
        var textColor = '#64748b';
        ctx.font = '11.5px Vazirmatn, Tahoma, sans-serif';
        ctx.fillStyle = textColor;
        ctx.strokeStyle = gridColor;
        ctx.lineWidth = 1;

        var lines = 4;
        for (var i = 0; i <= lines; i++) {
            var y = padT + plotH - (plotH * i / lines);
            ctx.beginPath();
            ctx.moveTo(padL, y);
            ctx.lineTo(padL + plotW, y);
            ctx.stroke();
            var label = (max * i / lines);
            label = (Math.round(label * 100) / 100).toString();
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            ctx.fillText(label, padL - 7, y);
        }

        var slot = plotW / values.length;
        var barW = Math.max(2, Math.min(30, slot * 0.62));
        var labelEvery = Math.ceil(values.length / Math.max(4, Math.floor(plotW / 74)));
        bars = [];
        values.forEach(function (value, idx) {
            var x = padL + slot * idx + (slot - barW) / 2;
            var h = (value / max) * plotH;
            var y = padT + plotH - h;
            var grad = ctx.createLinearGradient(0, y, 0, padT + plotH);
            grad.addColorStop(0, '#38bdf8');
            grad.addColorStop(1, '#2563eb');
            ctx.fillStyle = grad;
            var r = Math.min(4, barW / 2, h);
            ctx.beginPath();
            if (h > 0 && ctx.roundRect) {
                ctx.roundRect(x, y, barW, h, [r, r, 0, 0]);
            } else {
                ctx.rect(x, y, barW, Math.max(h, 0));
            }
            ctx.fill();
            bars.push({ x: x, y: y, w: barW, h: h, label: labels[idx] || '', value: value });
            if (idx % labelEvery === 0 || idx === values.length - 1) {
                ctx.fillStyle = textColor;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';
                var text = String(labels[idx] || '');
                if (text.length > 12) { text = text.slice(0, 12); }
                ctx.fillText(text, padL + slot * idx + slot / 2, padT + plotH + 8);
            }
        });
    }

    if (canvas && tooltip) {
        canvas.addEventListener('mousemove', function (event) {
            var rect = canvas.getBoundingClientRect();
            var mx = event.clientX - rect.left;
            var my = event.clientY - rect.top;
            var hit = null;
            bars.forEach(function (bar) {
                if (mx >= bar.x - 2 && mx <= bar.x + bar.w + 2 && my >= Math.min(bar.y, rect.height - 34) - 4) {
                    hit = bar;
                }
            });
            if (hit) {
                tooltip.style.display = 'block';
                tooltip.textContent = hit.label + ': ' + (Math.round(hit.value * 100) / 100) + ' ' + (flowdsChartData.unit || 'GB');
                tooltip.style.left = Math.min(mx + 12, rect.width - tooltip.offsetWidth - 4) + 'px';
                tooltip.style.top = Math.max(my - 34, 0) + 'px';
            } else {
                tooltip.style.display = 'none';
            }
        });
        canvas.addEventListener('mouseleave', function () { tooltip.style.display = 'none'; });
        var resizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(drawChart, 150);
        });
    }
})();
{/literal}
</script>
