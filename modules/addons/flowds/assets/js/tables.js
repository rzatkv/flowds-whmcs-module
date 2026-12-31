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


    /* Inline SVG icons for table/popup buttons (same stroke style
       as the tabs and cards; currentColor follows the button). */
    var FD_BTN_ICONS = {
        user: '<rect x="3" y="5" width="18" height="14" rx="2"/>' +
            '<circle cx="8.5" cy="11" r="2.2"/>' +
            '<path d="M5.8 16.5a3 3 0 0 1 5.4 0M14.5 9.5h4M14.5 13h4"/>',
        list: '<path d="M8.5 6h12M8.5 12h12M8.5 18h12"/>' +
            '<path d="M4 6h.01M4 12h.01M4 18h.01"/>',
        eye: '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/>' +
            '<circle cx="12" cy="12" r="3"/>',
        eyeGo: '<path d="M2.5 12S6 5.5 12 5.5c2.4 0 4.4 1 6 2.3"/>' +
            '<path d="M2.5 12S6 18.5 12 18.5c2.4 0 4.4-1 6-2.3"/>' +
            '<circle cx="11" cy="12" r="2.6"/>' +
            '<path d="M17.5 16.5h4M19.8 14.8l1.7 1.7-1.7 1.7"/>',
    };
    function btnIcon(name) {
        return '<svg class="fd-btn-icon" viewBox="0 0 24 24" fill="none" ' +
            'stroke="currentColor" stroke-width="2" stroke-linecap="round" ' +
            'stroke-linejoin="round" aria-hidden="true">' +
            (FD_BTN_ICONS[name] || '') + '</svg>';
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
                          ? '<a class="fd-btn fd-btn-sm" target="_blank" ' +
                            'rel="noopener" href="' +
                            esc(r.whmcs_url) +
                            '">' + btnIcon('user') +
                            esc(t('view_client', 'Client Profile')) +
                            '</a>'
                          : '<span class="fd-muted">—</span>';
                      var serviceList = Array.isArray(r.active_service_list)
                          ? r.active_service_list : [];
                      var serviceCount = serviceList.length ||
                          (Array.isArray(r.active_service_names)
                              ? r.active_service_names.filter(Boolean).length
                              : 0);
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
                          (serviceCount
                              ? '<button type="button" class="fd-btn fd-btn-sm" ' +
                                'data-fd-services="' + esc(r.customer_code || '') +
                                '">' + btnIcon('list') +
                                esc(t('view_services', 'View Services')) +
                                ' (' + esc(fmtNum(serviceCount)) + ')</button>'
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
            bindServicesModal();
            renderCustomers();
            showAlert(data && data.errors && data.errors.length ? data.errors.join(' | ') : '');
        });
    }


    /* ---------------- customer active-services popup ---------------- */
    var servicesModalCustomer = null;
    function servicesModalRows() {
        var list = servicesModalCustomer &&
            Array.isArray(servicesModalCustomer.active_service_list)
            ? servicesModalCustomer.active_service_list : [];
        var q = ($('#fd-services-modal-search') || {}).value || '';
        var status = ($('#fd-services-modal-status') || {}).value || '';
        var device = ($('#fd-services-modal-device') || {}).value || '';
        return list.filter(function (r) {
            if (status && String(r.status || '') !== status) {
                return false;
            }
            if (device && String(r.device || '') !== device) {
                return false;
            }
            return matchesValues([
                r.service_code, r.name, r.device, r.monitor,
                r.status, statusItem(r.status)[1],
                r.used_gb, fmtGbText(r.used_gb),
                r.total_gb, fmtGbText(r.total_gb),
                r.ends_display, r.ends_at,
                r.amount, r.currency_suffix,
                t('view_service', 'View Service'),
            ], q);
        });
    }
    function renderServicesModal() {
        var allRows = servicesModalRows();
        var rows = paginate('services-modal', allRows);
        $('#fd-services-modal-body').innerHTML = rows.length
            ? rows.map(function (r) {
                  var link = r.whmcs_url
                      ? '<a class="fd-btn fd-btn-sm" target="_blank" ' +
                        'rel="noopener" href="' + esc(r.whmcs_url) +
                        '">' + btnIcon('eye') +
                        esc(t('view_service', 'View Service')) + '</a>'
                      : '<span class="fd-muted">—</span>';
                  return '<tr><td class="fd-num">' +
                      esc(r.service_code || '—') + '</td><td>' +
                      esc(r.name || '—') + '</td><td>' +
                      esc(r.device || '—') + '</td><td>' +
                      esc(r.monitor || '—') + '</td><td>' +
                      statusBadge(r.status) + '</td><td class="fd-num">' +
                      esc(fmtGbText(r.used_gb)) + '</td><td class="fd-num">' +
                      esc(fmtGbText(r.total_gb)) + '</td><td class="fd-num">' +
                      esc(r.ends_display || r.ends_at || '—') +
                      '</td><td class="fd-num">' +
                      fmtPrice(r.amount, r.currency_suffix) +
                      '</td><td>' + link + '</td></tr>';
              }).join('')
            : emptyRow(10);
        setCount('#fd-services-modal-count', allRows.length);
    }
    function fillServicesModalFilter(id, values) {
        var select = $(id);
        if (!select) {
            return;
        }
        var first = select.options.length ? select.options[0].text : '';
        select.innerHTML = '';
        var all = document.createElement('option');
        all.value = '';
        all.textContent = first;
        select.appendChild(all);
        values.forEach(function (item) {
            var opt = document.createElement('option');
            opt.value = item.value;
            opt.textContent = item.label;
            select.appendChild(opt);
        });
    }
    function openServicesModal(customer) {
        servicesModalCustomer = customer;
        var list = Array.isArray(customer.active_service_list)
            ? customer.active_service_list : [];
        $('#fd-services-modal-title').textContent =
            t('customer_services', 'Customer Active Services') + ' — ' +
            (customer.name || customer.customer_code || '');
        $('#fd-services-modal-search').value = '';
        var statuses = [];
        var devices = [];
        list.forEach(function (r) {
            if (r.status && statuses.indexOf(String(r.status)) === -1) {
                statuses.push(String(r.status));
            }
            if (r.device && devices.indexOf(String(r.device)) === -1) {
                devices.push(String(r.device));
            }
        });
        fillServicesModalFilter('#fd-services-modal-status',
            statuses.map(function (st) {
                return { value: st, label: statusItem(st)[1] };
            }));
        fillServicesModalFilter('#fd-services-modal-device',
            devices.map(function (d) { return { value: d, label: d }; }));
        resetPage('services-modal');
        renderServicesModal();
        $('#fd-services-modal').hidden = false;
        var search = $('#fd-services-modal-search');
        if (search) {
            search.focus();
        }
    }
    function closeServicesModal() {
        var modal = $('#fd-services-modal');
        if (modal) {
            modal.hidden = true;
        }
        servicesModalCustomer = null;
    }
    function exportServicesModal(format) {
        if (!servicesModalCustomer) {
            return;
        }
        var body = new URLSearchParams();
        body.set('flowds_ajax', '1');
        body.set('action', 'export_customer_services');
        body.set('format', format);
        body.set('customer_code',
            servicesModalCustomer.customer_code || '');
        var q = ($('#fd-services-modal-search') || {}).value || '';
        var status = ($('#fd-services-modal-status') || {}).value || '';
        var device = ($('#fd-services-modal-device') || {}).value || '';
        if (q) { body.set('q', q); }
        if (status) { body.set('status', status); }
        if (device) { body.set('device', device); }
        if (token) {
            body.set('token', token);
        }
        fetch(moduleLink, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: body.toString(),
        }).then(function (res) {
            if (!res.ok) {
                throw new Error(t('load_error', 'Failed to load data'));
            }
            return res.blob();
        }).then(function (blob) {
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'flowds-customer-services-' +
                (servicesModalCustomer.customer_code || '') + '.' + format;
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(function () { URL.revokeObjectURL(url); }, 4000);
        }).catch(function (err) {
            showAlert(String(err && err.message ? err.message : err));
        });
    }
    var servicesModalBound = false;
    function bindServicesModal() {
        if (servicesModalBound) {
            return;
        }
        servicesModalBound = true;
        var body = $('#fd-customers-body');
        if (body) {
            body.addEventListener('click', function (event) {
                var btn = event.target.closest('[data-fd-services]');
                if (!btn) {
                    return;
                }
                var code = btn.getAttribute('data-fd-services');
                var customer = cache.customers.filter(function (r) {
                    return String(r.customer_code || '') === String(code);
                })[0];
                if (customer) {
                    openServicesModal(customer);
                }
            });
        }
        var modal = $('#fd-services-modal');
        if (!modal) {
            return;
        }
        modal.addEventListener('click', function (event) {
            if (event.target.closest('[data-fd-modal-close]')) {
                closeServicesModal();
            }
        });
        ['#fd-services-modal-search', '#fd-services-modal-status',
         '#fd-services-modal-device'].forEach(function (id) {
            var el = $(id);
            if (el) {
                var onFilter = function () {
                    resetPage('services-modal');
                    renderServicesModal();
                };
                el.addEventListener('input', onFilter);
                el.addEventListener('change', onFilter);
            }
        });
        var xlsx = $('#fd-services-modal-xlsx');
        if (xlsx) {
            xlsx.addEventListener('click', function () {
                exportServicesModal('xlsx');
            });
        }
        var pdf = $('#fd-services-modal-pdf');
        if (pdf) {
            pdf.addEventListener('click', function () {
                exportServicesModal('pdf');
            });
        }
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.hidden) {
                closeServicesModal();
            }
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
                          ? '<a class="fd-btn fd-btn-sm" target="_blank" ' +
                            'rel="noopener" href="' +
                            esc(r.whmcs_url) +
                            '">' + btnIcon('eyeGo') +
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
    function fmtPrice(value, suffix) {
        if (value === null || value === undefined || value === '') {
            return '—';
        }
        var n = Number(value);
        if (!isFinite(n)) {
            return esc(value);
        }
        /* Amount first, WHMCS currency suffix after it, in every
           language (the suffix itself comes from WHMCS). */
        var text = fmtNum(Math.round(n * 100) / 100);
        if (suffix) {
            text += ' ' + suffix;
        }
        var rtl = /[\u0590-\u08FF]/.test(suffix || '');
        return '<span dir="' + (rtl ? 'rtl' : 'ltr') + '">' +
            esc(text) + '</span>';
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
                          esc(r.id === null || r.id === undefined ? '—' : r.id) +
                          '</td>' +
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
                          fmtPrice(r.price, r.currency_suffix) +
                          '</td>' +
                          '<td>' +
                          statusBadge(state) +
                          err +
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
    pageRenderers['services-modal'] = renderServicesModal;
    pageRenderers.services = renderServices;
    pageRenderers.purchases = renderPurchases;
