    /* ---------------- settings ---------------- */
    function renderQueueStats(stats) {
        stats = stats || {};
        var set = function (id, v) {
            var el = $(id);
            if (el) {
                el.textContent = fmtNum(v);
            }
        };
        set('#fd-queue-pending', stats.pending);
        set('#fd-queue-processing', stats.processing);
        set('#fd-queue-done', stats.done);
        set('#fd-queue-failed', stats.failed);
        set('#fd-queue-total', stats.total);
        var last = $('#fd-queue-last');
        if (last) {
            last.textContent = stats.last_processed_at
                ? t('last_processed', 'Last processed') + ': ' + stats.last_processed_at
                : '';
        }
    }

    /* Phone field dropdown: the default phone field first, then the
       client custom fields by name only. Rebuilt only when the
       payload changes, so auto-refresh never closes an open list. */
    var phoneFieldSignature = '';
    function renderPhoneField(phoneField) {
        var select = $('#fd-phone-field-select');
        if (!select || !phoneField) {
            return;
        }
        var signature = JSON.stringify(phoneField);
        if (signature === phoneFieldSignature) {
            return;
        }
        phoneFieldSignature = signature;
        var fields = Array.isArray(phoneField.fields) ? phoneField.fields : [];
        select.innerHTML =
            '<option value="default">' +
            esc(t('phone_field_default', 'Default Mobile Phone Field')) +
            '</option>' +
            fields
                .map(function (f) {
                    return '<option value="client:' + esc(f.id) + '">' + esc(f.name || '') + '</option>';
                })
                .join('');
        select.value = phoneField.source || 'default';
        if (select.value !== (phoneField.source || 'default')) {
            select.value = 'default';
        }
    }

    function loadSettings() {
        return ajax('settings_status').then(function (data) {
            data = data || {};
            var api = data.api || {};
            var badge = $('#fd-api-status');
            if (badge) {
                badge.className = 'fd-badge ' + (api.ok ? 'fd-badge-ok' : 'fd-badge-bad');
                badge.textContent = api.ok ? t('api_connected', 'Connected') : t('api_disconnected', 'Not connected');
            }
            var errEl = $('#fd-api-error');
            if (errEl) {
                errEl.textContent = !api.ok && api.error ? api.error : '';
                errEl.style.display = !api.ok && api.error ? 'block' : 'none';
            }
            var s = data.settings || {};
            var setText = function (id, v) {
                var el = $(id);
                if (el) {
                    el.textContent = v === null || v === undefined || v === '' ? '—' : v;
                }
            };
            setText('#fd-set-base', s.base_url);
            setText('#fd-set-refresh', s.refresh_minutes);
            setText('#fd-set-language', t('language_name', s.language || '—'));
            setText('#fd-set-key', s.api_key_set ? t('api_key_set', 'Set') : t('api_key_not_set', 'Not set'));
            renderQueueStats(data.queue);
            renderPhoneField(data.phone_field);
            /* product groups — keep the current selection across refreshes */
            var select = $('#fd-group-select');
            if (select && Array.isArray(data.groups)) {
                var current = select.value;
                select.innerHTML =
                    '<option value="">' +
                    esc(t('select_group', 'Select a product group')) +
                    '</option>' +
                    data.groups
                        .map(function (g) {
                            return '<option value="' + esc(g.id) + '">' + esc(g.name || '#' + g.id) + '</option>';
                        })
                        .join('');
                if (current) {
                    select.value = current;
                }
            }
            showAlert('');
            var gid = ($('#fd-group-select') || {}).value || '';
            if (gid) {
                return loadProducts();
            }
        });
    }

    function renderProducts() {
        var rows = cache.products;
        var pageRows = paginate('products', rows);
        $('#fd-products-body').innerHTML = pageRows.length
            ? pageRows
                  .map(function (p) {
                      var fields =
                          p.fields_count !== null && p.fields_count !== undefined
                              ? '<span class="fd-badge ' +
                                (Number(p.fields_count) > 0 ? 'fd-badge-ok' : 'fd-badge-warn') +
                                '">' +
                                esc(
                                    Number(p.fields_count) > 0
                                        ? t('fields_exist', 'Fields added')
                                        : t('fields_missing', 'No fields yet'),
                                ) +
                                ' (' +
                                fmtNum(p.fields_count) +
                                ')</span>'
                              : '<span class="fd-muted">—</span>';
                      var moduleSelected =
                          p.module_selected === true || String(p.servertype || '').toLowerCase() === 'flowds';
                      var disabled = moduleSelected ? '' : ' disabled';
                      var notice = moduleSelected
                          ? ''
                          : '<div class="fd-module-notice">' +
                            esc(
                                t(
                                    'module_not_selected',
                                    'The FlowDS module is not selected for this product yet; an admin must ' +
                                        'first select ' +
                                        'the FlowDS module in the product Module Settings.',
                                ),
                            ) +
                            '</div>';
                      var addBtn = p.fields_added
                          ? '<span class="fd-badge fd-badge-ok">' + esc(t('fields_exist', 'Fields added')) + '</span>'
                          : '<button type="button" class="fd-btn fd-btn-sm fd-btn-primary" ' +
                            'data-fd-action="add_fields" data-product-id="' +
                            esc(p.id) +
                            '"' +
                            disabled +
                            '>' +
                            esc(t('add_fields', 'Add fields')) +
                            '</button>';
                      return (
                          '<tr>' +
                          '<td class="fd-num">' +
                          esc(p.id) +
                          '</td>' +
                          '<td>' +
                          esc(p.name || '—') +
                          '</td>' +
                          '<td>' +
                          fields +
                          '</td>' +
                          '<td><div class="fd-product-actions">' +
                          addBtn +
                          '<button type="button" class="fd-btn fd-btn-sm" data-fd-action="refresh_options" ' +
                            'data-product-id="' +
                          esc(p.id) +
                          '"' +
                          disabled +
                          '>' +
                          esc(t('refresh_options', 'Refresh devices/monitors')) +
                          '</button>' +
                          '</div>' +
                          notice +
                          '</td></tr>'
                      );
                  })
                  .join('')
            : emptyRow(4);
    }

    function loadProducts() {
        var gid = ($('#fd-group-select') || {}).value || '';
        if (!gid) {
            cache.products = [];
            renderProducts();
            return Promise.resolve();
        }
        return ajax('products', { gid: gid })
            .then(function (data) {
                cache.products = (data && data.products) || [];
                renderProducts();
            })
            .catch(function (err) {
                showAlert(err.message);
            });
    }

    function mutate(btn, action, params, okKey, okText, after) {
        var originalText = btn ? btn.textContent : '';
        if (btn) {
            btn.disabled = true;
            btn.textContent = t('loading', 'Loading…');
        }
        return ajax(action, params)
            .then(function (data) {
                toast(resultMessage(data, okKey, okText), false);
                showAlert('');
                if (after) {
                    after(data);
                }
            })
            .catch(function (err) {
                toast(err.message, true);
                showAlert(err.message);
            })
            .then(function () {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = originalText;
                }
            });
    }

    /* ---------------- events ---------------- */
    var custSearch = $('#fd-customers-search');
    if (custSearch) {
        var custSearchTimer = null;
        custSearch.addEventListener('input', function () {
            resetPage('customers');
            renderCustomers();
            clearTimeout(custSearchTimer);
            custSearchTimer = setTimeout(function () {
                loadTab('customers', true);
            }, 350);
        });
    }
    var svcSearch = $('#fd-services-search');
    if (svcSearch) {
        svcSearch.addEventListener('input', function () {
            resetPage('services');
            renderServices();
        });
    }

    var purchFilter = $('#fd-purchases-filter');
    if (purchFilter) {
        purchFilter.addEventListener('change', function () {
            resetPage('purchases');
            loadTab('purchases', true);
        });
    }
    var purchSort = $('#fd-purchases-sort');
    if (purchSort) {
        purchSort.addEventListener('change', function () {
            resetPage('purchases');
            loadTab('purchases', true);
        });
    }

    ['#fd-purchases-customer', '#fd-purchases-service'].forEach(function (sel) {
        var el = $(sel);
        if (el) {
            el.addEventListener('change', function () {
                resetPage('purchases');
                loadTab('purchases', true);
            });
        }
    });
    var purchApply = $('#fd-purchases-apply');
    if (purchApply) {
        purchApply.addEventListener('click', function () {
            resetPage('purchases');
            loadTab('purchases', true);
        });
    }
    var purchClear = $('#fd-purchases-clear');
    if (purchClear) {
        purchClear.addEventListener('click', function () {
            ['#fd-purchases-from', '#fd-purchases-to',
             '#fd-purchases-customer', '#fd-purchases-service'].forEach(
                function (sel) {
                    var el = $(sel);
                    if (el) {
                        el.value = '';
                    }
                });
            var f = $('#fd-purchases-filter');
            if (f) {
                f.value = 'all';
            }
            resetPage('purchases');
            loadTab('purchases', true);
        });
    }
    var exportXlsx = $('#fd-purchases-export-xlsx');
    if (exportXlsx) {
        exportXlsx.addEventListener('click', function () {
            exportPurchases('xlsx');
        });
    }
    var exportPdf = $('#fd-purchases-export-pdf');
    if (exportPdf) {
        exportPdf.addEventListener('click', function () {
            exportPurchases('pdf');
        });
    }

    var phoneFieldSelect = $('#fd-phone-field-select');
    if (phoneFieldSelect) {
        phoneFieldSelect.addEventListener('change', function () {
            phoneFieldSelect.disabled = true;
            mutate(
                null,
                'save_phone_field',
                { phone_field: phoneFieldSelect.value },
                'phone_field_saved',
                'The phone field selection was saved.',
                function (data) {
                    if (data && data.phone_field) {
                        renderPhoneField(data.phone_field);
                    }
                },
            ).then(function () {
                phoneFieldSelect.disabled = false;
            });
        });
    }

    var groupSelect = $('#fd-group-select');
    if (groupSelect) {
        groupSelect.addEventListener('change', function () {
            resetPage('products');
            loadProducts();
        });
    }

    var productsBody = $('#fd-products-body');
    if (productsBody) {
        productsBody.addEventListener('click', function (ev) {
            var btn = ev.target.closest ? ev.target.closest('[data-fd-action]') : null;
            if (!btn) {
                return;
            }
            var action = btn.getAttribute('data-fd-action');
            var pid = btn.getAttribute('data-product-id');
            if (action === 'add_fields') {
                mutate(btn, 'add_fields', { product_id: pid }, 'fields_added', 'Fields added', loadProducts);
            } else if (action === 'refresh_options') {
                mutate(
                    btn,
                    'refresh_options',
                    { product_id: pid },
                    'options_refreshed',
                    'Device/monitor options refreshed',
                    loadProducts,
                );
            }
        });
    }

    var refreshAllBtn = $('#fd-refresh-all-btn');
    if (refreshAllBtn) {
        refreshAllBtn.addEventListener('click', function () {
            var gid = ($('#fd-group-select') || {}).value || '';
            if (!gid) {
                toast(t('select_group_first', 'Select a product group first'), true);
                return;
            }
            mutate(
                refreshAllBtn,
                'refresh_options',
                { gid: gid },
                'options_refreshed',
                'Device/monitor options refreshed',
                loadProducts,
            );
        });
    }

    var processBtn = $('#fd-process-queue-btn');
    if (processBtn) {
        processBtn.addEventListener('click', function () {
            mutate(processBtn, 'process_queue', {}, 'queue_processed', 'Queue processed', function (data) {
                if (data && data.queue) {
                    renderQueueStats(data.queue);
                }
                loaded.purchases = false;
            });
        });
    }

    var refreshBtn = $('#fd-refresh-btn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function () {
            refreshBtn.disabled = true;
            loadTab(currentTab, true).then(function () {
                refreshBtn.disabled = false;
            });
        });
    }

    pageRenderers.products = renderProducts;

    /* ---------------- auto-refresh (paused while hidden) ---------------- */
    if (refreshMinutes > 0) {
        var intervalMs = Math.max(15000, refreshMinutes * 60000);
        setInterval(function () {
            if (document.hidden) {
                return;
            }
            loadTab(currentTab, true);
        }, intervalMs);
        document.addEventListener('visibilitychange', function () {
            var dot = $('#fd-live-dot');
            if (dot) {
                dot.classList.toggle('fd-paused', document.hidden);
            }
            if (!document.hidden && Date.now() - lastLoadAt >= intervalMs) {
                loadTab(currentTab, true);
            }
        });
    }

    /* ---------------- init ---------------- */
    var initial = root.getAttribute('data-initial-tab') || '';
    if (!initial && window.location.hash.indexOf('#fd-') === 0) {
        initial = window.location.hash.slice(4);
    }
    activateTab(initial || 'dashboard');
})();
