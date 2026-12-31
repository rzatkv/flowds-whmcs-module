/* FlowDS WHMCS addon — admin UI.
   Vanilla JS, no external libraries (offline / theme safe).
   All data comes from POST Ajax to the addon module link; the server
   answers JSON. Auto-refreshes the visible tab every refresh_minutes
   and pauses while the browser tab is hidden. */
(function () {
    'use strict';

    var root = document.querySelector('.flowds-admin');
    if (!root) {
        return;
    }

    var moduleLink = root.getAttribute('data-modulelink') || '';
    var token = root.getAttribute('data-token') || '';
    var refreshMinutes = parseFloat(root.getAttribute('data-refresh-minutes') || '2');
    if (!isFinite(refreshMinutes) || refreshMinutes < 0) {
        refreshMinutes = 2;
    }
    var lang = root.getAttribute('data-language') || 'farsi';
    var isFa = lang === 'farsi' || lang === 'fa';

    var i18n = {};
    var i18nEl = root.querySelector('.fd-i18n');
    if (i18nEl) {
        try {
            i18n = JSON.parse(i18nEl.textContent || '{}');
        } catch (e) {
            i18n = {};
        }
    }
    function t(key, fallback) {
        return i18n && i18n[key] ? i18n[key] : fallback || key;
    }

    /* ---------------- helpers ---------------- */
    function $(sel, ctx) {
        return (ctx || root).querySelector(sel);
    }
    function $all(sel, ctx) {
        return Array.prototype.slice.call((ctx || root).querySelectorAll(sel));
    }

    function esc(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function fmtNum(value) {
        if (value === null || value === undefined || value === '' || !isFinite(Number(value))) {
            return '—';
        }
        return Number(value).toLocaleString('en-US', { maximumFractionDigits: 6 });
    }
    /* Traffic display — mirror of the shared PHP formatter
       (Support/TrafficFormat): decimal auto-scale by 1000 over
       B/KB/MB/GB/TB/PB (3000 GB = 3 TB), max 2 decimals trimmed,
       number before unit in reading order. Persian units take an
       RTL isolate so the number sits first in RTL reading order
       («10 گیگابایت», never «گیگابایت 10»); Latin units take LTR.
       Display only. */
    function fmtGbParts(value) {
        var v = Number(value);
        if (value === null || value === undefined || value === '' || !isFinite(v)) {
            return null;
        }
        var units = isFa
            ? ['بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت', 'ترابایت', 'پتابایت']
            : ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        var idx = 3; /* GB */
        while (Math.abs(v) >= 1000 && idx < 5) {
            v /= 1000;
            idx++;
        }
        while (v !== 0 && Math.abs(v) < 1 && idx > 0) {
            v *= 1000;
            idx--;
        }
        if (Math.abs(Math.round(v * 100) / 100) >= 1000 && idx < 5) {
            v = Math.round(v * 100) / 100 / 1000;
            idx++;
        }
        return { n: Math.round(v * 100) / 100, unit: units[idx] };
    }
    function fmtGb(value) {
        var p = fmtGbParts(value);
        return p
            ? '<span class="fd-traffic" dir="' + (isFa ? 'rtl' : 'ltr')
                + '">' + fmtNum(p.n)
                + ' <span class="fd-unit">' + p.unit + '</span></span>'
            : '—';
    }
    function fmtGbText(value) {
        var p = fmtGbParts(value);
        return p
            ? (isFa ? '\u2067' : '\u2066') + fmtNum(p.n) + ' ' + p.unit
                + '\u2069'
            : '—';
    }

    var toastTimer = null;
    function toast(message, isError) {
        var el = $('#fd-toast');
        if (!el) {
            return;
        }
        el.textContent = message;
        el.className = 'fd-toast fd-show' + (isError ? ' fd-toast-error' : '');
        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = setTimeout(
            function () {
                el.className = 'fd-toast';
            },
            isError ? 8000 : 4500,
        );
    }

    function showAlert(message) {
        var el = $('#fd-alert');
        if (!el) {
            return;
        }
        if (!message) {
            el.className = 'fd-alert';
            el.textContent = '';
            return;
        }
        el.className = 'fd-alert fd-alert-error fd-show';
        el.textContent = message;
    }

    function setUpdated() {
        var el = $('#fd-updated');
        if (!el) {
            return;
        }
        var now = new Date();
        var time = now.toLocaleString(isFa ? 'fa-IR' : 'en-GB', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        });
        el.innerHTML =
            '<span class="fd-live-dot" id="fd-live-dot"></span>' +
            esc(t('last_updated', 'Last updated')) +
            ': ' +
            esc(time);
    }

    /* ---------------- Ajax ---------------- */
    function ajax(action, params) {
        var body = new URLSearchParams();
        body.set('flowds_ajax', '1');
        body.set('action', action);
        if (token) {
            body.set('token', token);
        }
        params = params || {};
        Object.keys(params).forEach(function (k) {
            if (params[k] !== null && params[k] !== undefined && params[k] !== '') {
                body.set(k, params[k]);
            }
        });
        return fetch(moduleLink, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: body.toString(),
        }).then(function (res) {
            return res.text().then(function (text) {
                var json = null;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    /* not pure JSON */
                }
                if (!json) {
                    /* WHMCS may wrap the answer in the admin template:
                       recover the JSON envelope if it is embedded. */
                    var start = text.indexOf('{"ok"');
                    var end = text.lastIndexOf('}');
                    if (start !== -1 && end > start) {
                        try {
                            json = JSON.parse(text.slice(start, end + 1));
                        } catch (e2) {
                            json = null;
                        }
                    }
                }
                if (!json) {
                    var snippet = text
                        .replace(/<[^>]*>/g, ' ')
                        .replace(/\s+/g, ' ')
                        .trim()
                        .slice(0, 180);
                    throw new Error(
                        t('load_error', 'Failed to load data') +
                            ' (HTTP ' +
                            res.status +
                            ')' +
                            (snippet ? ': ' + snippet : ''),
                    );
                }
                if (!json.ok) {
                    throw new Error(json.error || t('load_error', 'Failed to load data'));
                }
                return json.data;
            });
        });
    }

    function resultMessage(data, fallbackKey, fallbackText) {
        if (data && typeof data === 'object') {
            if (data.message) {
                return String(data.message);
            }
            var parts = [];
            ['created', 'updated', 'existing', 'skipped'].forEach(function (k) {
                if (Array.isArray(data[k]) && data[k].length) {
                    parts.push(k + ': ' + data[k].join(', '));
                }
            });
            if (parts.length) {
                return t(fallbackKey, fallbackText) + ' — ' + parts.join(' | ');
            }
            if (data.result && typeof data.result === 'object' && data.result.message) {
                return String(data.result.message);
            }
        }
        return t(fallbackKey, fallbackText);
    }

    /* ---------------- state ---------------- */
    var currentTab = 'dashboard';
    var loaded = {};
    var loading = {};
    var cache = { customers: [], services: [], purchases: [], products: [], chart: [] };
    var lastLoadAt = 0;

    /* ---------------- pagination (all admin tables) ---------------- */
    var pageState = {};
    var pageRenderers = {};
    function pagerState(key) {
        if (!pageState[key]) {
            pageState[key] = { page: 1, size: 10 };
        }
        return pageState[key];
    }
    function resetPage(key) {
        pagerState(key).page = 1;
    }
    function paginate(key, rows) {
        var st = pagerState(key);
        var total = rows.length;
        var size = st.size > 0 ? st.size : Math.max(total, 1);
        var pages = Math.max(1, Math.ceil(total / size));
        if (st.page > pages) {
            st.page = pages;
        }
        if (st.page < 1) {
            st.page = 1;
        }
        var start = (st.page - 1) * size;
        renderPager(key, total, pages, start);
        return rows.slice(start, start + size);
    }
    function renderPager(key, total, pages, start) {
        var el = $('#fd-' + key + '-pager');
        if (!el) {
            return;
        }
        var st = pagerState(key);
        var size = st.size > 0 ? st.size : Math.max(total, 1);
        var from = total === 0 ? 0 : start + 1;
        var to = Math.min(total, start + size);
        var nums = [];
        var lo = Math.max(1, Math.min(st.page - 2, pages - 4));
        var hi = Math.min(pages, lo + 4);
        for (var i = lo; i <= hi; i++) {
            nums.push(i);
        }
        var opts = [5, 10, 20, 50, 0]
            .map(function (n) {
                var label = n === 0 ? t('pager_all', 'All') : String(n);
                return (
                    '<option value="' + n + '"' + (st.size === n ? ' selected' : '') + '>' + esc(label) + '</option>'
                );
            })
            .join('');
        el.innerHTML =
            '<label class="fd-pager-size">' +
            esc(t('pager_per_page', 'Rows per page')) +
            ' <select class="fd-select fd-pager-select" data-fd-pager-size="' +
            key +
            '">' +
            opts +
            '</select></label>' +
            '<span class="fd-pager-info">' +
            esc(
                t('pager_showing', 'Showing {from}–{to} of {total}')
                    .replace('{from}', fmtNum(from))
                    .replace('{to}', fmtNum(to))
                    .replace('{total}', fmtNum(total)),
            ) +
            '</span>' +
            '<span class="fd-pager-btns">' +
            '<button type="button" class="fd-btn fd-btn-sm" data-fd-pager="' +
            key +
            '" data-page="' +
            (st.page - 1) +
            '"' +
            (st.page <= 1 ? ' disabled' : '') +
            '>' +
            esc(t('pager_prev', 'Previous')) +
            '</button>' +
            nums
                .map(function (n) {
                    return (
                        '<button type="button" class="fd-btn fd-btn-sm' +
                        (n === st.page ? ' fd-btn-primary' : '') +
                        '" data-fd-pager="' +
                        key +
                        '" data-page="' +
                        n +
                        '">' +
                        fmtNum(n) +
                        '</button>'
                    );
                })
                .join('') +
            '<button type="button" class="fd-btn fd-btn-sm" data-fd-pager="' +
            key +
            '" data-page="' +
            (st.page + 1) +
            '"' +
            (st.page >= pages ? ' disabled' : '') +
            '>' +
            esc(t('pager_next', 'Next')) +
            '</button>' +
            '</span>';
    }
    root.addEventListener('click', function (ev) {
        var btn = ev.target.closest ? ev.target.closest('[data-fd-pager]') : null;
        if (!btn || btn.disabled) {
            return;
        }
        var key = btn.getAttribute('data-fd-pager');
        pagerState(key).page = parseInt(btn.getAttribute('data-page'), 10) || 1;
        if (pageRenderers[key]) {
            pageRenderers[key]();
        }
    });
    root.addEventListener('change', function (ev) {
        var sel = ev.target.closest ? ev.target.closest('[data-fd-pager-size]') : null;
        if (!sel) {
            return;
        }
        var key = sel.getAttribute('data-fd-pager-size');
        pagerState(key).size = parseInt(sel.value, 10) || 0;
        pagerState(key).page = 1;
        if (pageRenderers[key]) {
            pageRenderers[key]();
        }
    });

    var tabs = $all('.fd-tab');
    var panels = $all('.fd-panel');

    function activateTab(tab, skipLoad) {
        var known = tabs.some(function (b) {
            return b.getAttribute('data-tab') === tab;
        });
        if (!known) {
            tab = 'dashboard';
        }
        currentTab = tab;
        tabs.forEach(function (b) {
            b.classList.toggle('fd-active', b.getAttribute('data-tab') === tab);
        });
        panels.forEach(function (p) {
            p.classList.toggle('fd-active', p.getAttribute('data-panel') === tab);
        });
        try {
            history.replaceState(null, '', '#fd-' + tab);
        } catch (e) {
            /* ignore */
        }
        if (!skipLoad && !loaded[tab]) {
            loadTab(tab);
        }
        if (tab === 'dashboard' && cache.chart.length) {
            drawCharts();
        }
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activateTab(btn.getAttribute('data-tab'));
        });
    });

    function loadTab(tab, force) {
        if (tab === 'help') {
            loaded[tab] = true;
            return Promise.resolve();
        }
        if (loading[tab] && !force) {
            return Promise.resolve();
        }
        loading[tab] = true;
        var done = function () {
            loading[tab] = false;
            loaded[tab] = true;
            lastLoadAt = Date.now();
            setUpdated();
        };
        var fail = function (err) {
            loading[tab] = false;
            showAlert(err && err.message ? err.message : t('load_error', 'Failed to load data'));
        };
        var p;
        if (tab === 'dashboard') {
            p = loadDashboard();
        } else if (tab === 'customers') {
            p = loadCustomers();
        } else if (tab === 'services') {
            p = loadServices();
        } else if (tab === 'purchases') {
            p = loadPurchases();
        } else if (tab === 'settings') {
            p = loadSettings();
        } else {
            p = Promise.resolve();
        }
        return p.then(done, fail);
    }
