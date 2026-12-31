    /* ---------------- shared table rendering ---------------- */
    function statusItem(status) {
        var s = String(status || '').toLowerCase();
        var map = {
            active: ['fd-badge-ok', t('active', 'Active')],
            enabled: ['fd-badge-ok', t('active', 'Active')],
            running: ['fd-badge-ok', t('active', 'Active')],
            applied: ['fd-badge-ok', t('applied', 'Applied')],
            done: ['fd-badge-ok', t('done', 'Done')],
            pending: ['fd-badge-warn', t('pending', 'Pending')],
            processing: ['fd-badge-info', t('processing', 'Processing')],
            limited: ['fd-badge-warn', t('limited', 'Limited')],
            blocked: ['fd-badge-bad', t('blocked', 'Blocked')],
            suspended: ['fd-badge-bad', t('suspended', 'Suspended')],
            failed: ['fd-badge-bad', t('failed', 'Failed')],
            ended: ['fd-badge', t('ended', 'Ended')],
            terminated: ['fd-badge', t('ended', 'Ended')],
            cancelled: ['fd-badge', t('cancelled', 'Cancelled')],
            canceled: ['fd-badge', t('cancelled', 'Cancelled')],
        };
        return map[s] || ['fd-badge', status || t('unknown', 'Unknown')];
    }
    function statusBadge(status) {
        var item = statusItem(status);
        return '<span class="fd-badge ' + item[0] + '">' + esc(item[1]) + '</span>';
    }

    function emptyRow(cols) {
        return '<tr class="fd-empty-row"><td colspan="' + cols + '">' + esc(t('no_data', 'No data')) + '</td></tr>';
    }
    function setCount(id, n) {
        var el = $(id);
        if (el) {
            el.textContent = t('total_rows', 'Total: {n}').replace('{n}', fmtNum(n));
        }
    }
    /* Search normalisation: Persian/Arabic digits and letters,
       ZWNJ, bidi marks and thousand separators never block a match,
       so «1», «۱» and «١» all find the same rows. */
    function normSearch(value) {
        if (value === null || value === undefined) {
            return '';
        }
        if (Array.isArray(value)) {
            return value.map(normSearch).join(' ');
        }
        return String(value)
            .replace(/[۰-۹]/g, function (c) {
                return String(c.charCodeAt(0) - 0x06f0);
            })
            .replace(/[٠-٩]/g, function (c) {
                return String(c.charCodeAt(0) - 0x0660);
            })
            .replace(/ي/g, 'ی')
            .replace(/ك/g, 'ک')
            .replace(/[\u200c\u200d\u200e\u200f\u2066-\u2069]/g, '')
            .replace(/[,٬]/g, '')
            .toLowerCase()
            .replace(/\s+/g, ' ')
            .trim();
    }
    /* Every query word must appear in some displayed field. */
    function matchesValues(values, query) {
        var q = normSearch(query);
        if (!q) {
            return true;
        }
        var haystack = values.map(normSearch).join(' ');
        return q.split(' ').every(function (word) {
            return haystack.indexOf(word) !== -1;
        });
    }

    /* ---------------- customers ---------------- */
    function renderCustomers() {
        var q = ($('#fd-customers-search') || {}).value || '';
        var rows = cache.customers.filter(function (r) {
            /* Every column of the customers table, as displayed. */
            return matchesValues([
                r.customer_code, r.customer_name, r.name, r.company,
                r.email, r.active_services, r.active_service_names,
                t('view_client', 'Client Profile'),
            ], q);
        });
        var pageRows = paginate('customers', rows);
        $('#fd-customers-body').innerHTML = pageRows.length
            ? pageRows
                  .map(function (r) {
                      var link = r.whmcs_url
                          ? '<a class="fd-btn fd-btn-sm" href="' +
                            esc(r.whmcs_url) +
                            '">' +
                            esc(t('view_client', 'Client Profile')) +
                            '</a>'
                          : '<span class="fd-muted">—</span>';
                      var serviceNames = Array.isArray(r.active_service_names)
                          ? r.active_service_names.filter(Boolean)
                          : [];
                      return (
                          '<tr>' +
                          '<td>' +
                          esc(r.customer_name || r.customer_code || '—') +
                          '</td>' +
                          '<td>' +
                          esc(r.name || '—') +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(r.email || '—') +
                          '</td>' +
                          '<td>' +
                          (serviceNames.length
                              ? serviceNames.map(esc).join('<br>')
                              : '<span class="fd-muted">—</span>') +
                          '</td>' +
                          '<td>' +
                          link +
                          '</td></tr>'
                      );
                  })
                  .join('')
            : emptyRow(5);
        setCount('#fd-customers-count', rows.length);
    }
    function loadCustomers() {
        /* Full list once; search filters it locally over every
           table field, so typing never waits on (or is undone by)
           a server round-trip. */
        return ajax('customers', {}).then(function (data) {
            cache.customers = (data && data.customers) || [];
            renderCustomers();
            showAlert(data && data.errors && data.errors.length ? data.errors.join(' | ') : '');
        });
    }

    /* ---------------- services ---------------- */
    function renderServices() {
        var q = ($('#fd-services-search') || {}).value || '';
        var rows = cache.services.filter(function (r) {
            /* Every column of the services table, as displayed:
               status in both languages, traffic raw and formatted,
               end date in both forms. */
            return matchesValues([
                r.service_code, r.name, r.customer_name, r.customer_code,
                r.device, r.monitor, r.status, statusItem(r.status)[1],
                r.used_gb, fmtGbText(r.used_gb),
                r.total_gb, fmtGbText(r.total_gb),
                r.ends_display, r.ends_at,
                t('view_service', 'View Service'),
            ], q);
        });
        var pageRows = paginate('services', rows);
        $('#fd-services-body').innerHTML = pageRows.length
            ? pageRows
                  .map(function (r) {
                      var link = r.whmcs_url
                          ? '<a class="fd-btn fd-btn-sm" href="' +
                            esc(r.whmcs_url) +
                            '">' +
                            esc(t('view_service', 'View Service')) +
                            '</a>'
                          : '<span class="fd-muted">—</span>';
                      return (
                          '<tr>' +
                          '<td class="fd-num">' +
                          esc(r.service_code || '—') +
                          '</td>' +
                          '<td>' +
                          esc(r.name || '—') +
                          '</td>' +
                          '<td>' +
                          esc(r.customer_name || r.customer_code || '—') +
                          '</td>' +
                          '<td>' +
                          esc(r.device || '—') +
                          '</td>' +
                          '<td>' +
                          esc(r.monitor || '—') +
                          '</td>' +
                          '<td>' +
                          statusBadge(r.status) +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(fmtGbText(r.used_gb)) +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(fmtGbText(r.total_gb)) +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(r.ends_display || r.ends_at || '—') +
                          '</td>' +
                          '<td>' +
                          link +
                          '</td></tr>'
                      );
                  })
                  .join('')
            : emptyRow(10);
        setCount('#fd-services-count', rows.length);
    }
    function loadServices() {
        return ajax('services').then(function (data) {
            cache.services = (data && data.services) || [];
            renderServices();
            showAlert('');
        });
    }

    /* ---------------- purchases ---------------- */
    function fmtPrice(value) {
        if (value === null || value === undefined || value === '') {
            return '—';
        }
        var n = Number(value);
        return isFinite(n) ? fmtNum(Math.round(n * 100) / 100) : esc(value);
    }
    function renderPurchases() {
        var rows = cache.purchases;
        var pageRows = paginate('purchases', rows);
        $('#fd-purchases-body').innerHTML = pageRows.length
            ? pageRows
                  .map(function (r) {
                      var state = r.applied ? 'applied' : r.status || 'pending';
                      var err = r.error
                          ? '<div class="fd-muted">' + esc(r.error) + '</div>'
                          : '';
                      return (
                          '<tr>' +
                          '<td class="fd-num">' +
                          esc(r.created_display || r.created_at || '—') +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(r.service_label || r.service_code || '—') +
                          '</td>' +
                          '<td>' +
                          esc(r.customer_name || r.customer_code || '—') +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(r.customer_email || '—') +
                          '</td>' +
                          '<td class="fd-num">' +
                          fmtGb(r.gb) +
                          '</td>' +
                          '<td class="fd-num">' +
                          fmtPrice(r.price) +
                          '</td>' +
                          '<td>' +
                          statusBadge(state) +
                          err +
                          '</td>' +
                          '<td class="fd-num">' +
                          esc(r.id === null || r.id === undefined ? '—' : r.id) +
                          '</td></tr>'
                      );
                  })
                  .join('')
            : emptyRow(8);
        setCount('#fd-purchases-count', rows.length);
    }
    function loadPurchases() {
        return ajax('purchases', purchaseParams()).then(function (data) {
            cache.purchases = (data && data.purchases) || [];
            fillPurchaseOptions(data && data.options);
            renderPurchases();
            showAlert(data && data.errors && data.errors.length
                ? data.errors.join(' | ') : '');
        });
    }

    pageRenderers.customers = renderCustomers;
    pageRenderers.services = renderServices;
    pageRenderers.purchases = renderPurchases;
