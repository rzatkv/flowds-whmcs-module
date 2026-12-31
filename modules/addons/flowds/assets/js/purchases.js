    /* ---------------- purchases: filters, Jalali picker, export ---------------- */
    function purchaseParams() {
        return {
            filter: ($('#fd-purchases-filter') || {}).value || 'all',
            sort: ($('#fd-purchases-sort') || {}).value || 'newest',
            date_from: ($('#fd-purchases-from') || {}).value || '',
            date_to: ($('#fd-purchases-to') || {}).value || '',
            customer_id: ($('#fd-purchases-customer') || {}).value || '',
            service_id: ($('#fd-purchases-service') || {}).value || '',
        };
    }
    function fillPurchaseOptions(options) {
        if (!options) {
            return;
        }
        [['#fd-purchases-customer', options.customers],
         ['#fd-purchases-service', options.services]].forEach(function (pair) {
            var select = $(pair[0]);
            if (!select || !Array.isArray(pair[1])) {
                return;
            }
            var current = select.value;
            var first = select.options.length ? select.options[0].text : '';
            select.innerHTML = '';
            var all = document.createElement('option');
            all.value = '';
            all.textContent = first;
            select.appendChild(all);
            pair[1].forEach(function (item) {
                var opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.label;
                select.appendChild(opt);
            });
            select.value = current;
        });
    }
    function exportPurchases(format) {
        var body = new URLSearchParams();
        body.set('flowds_ajax', '1');
        body.set('action', 'export_purchases');
        body.set('format', format);
        if (token) {
            body.set('token', token);
        }
        var params = purchaseParams();
        Object.keys(params).forEach(function (k) {
            if (params[k]) {
                body.set(k, params[k]);
            }
        });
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
            a.download = 'flowds-purchases-report.' + format;
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(function () { URL.revokeObjectURL(url); }, 4000);
        }).catch(function (err) {
            showAlert(String(err && err.message ? err.message : err));
        });
    }

    /* Jalali calendar popup (arithmetic conversion, no library). */
    var JALALI_MONTHS_FA = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد',
        'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
    var JALALI_MONTHS_EN = ['Farvardin', 'Ordibehesht', 'Khordad', 'Tir',
        'Mordad', 'Shahrivar', 'Mehr', 'Aban', 'Azar', 'Dey', 'Bahman',
        'Esfand'];
    function jalaliLeap(y) {
        var breaks = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181,
            1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
        var jp = breaks[0];
        var jump = 0;
        for (var i = 1; i < breaks.length; i++) {
            jump = breaks[i] - jp;
            if (y < breaks[i]) {
                break;
            }
            jp = breaks[i];
        }
        var n = y - jp;
        if (jump - n < 6) {
            n = n - jump + Math.floor((jump + 4) / 33) * 33;
        }
        var leap = ((n + 1) % 33 - 1) % 4;
        if (leap === -1) {
            leap = 4;
        }
        return leap === 0;
    }
    function jalaliMonthDays(y, m) {
        if (m <= 6) {
            return 31;
        }
        if (m <= 11) {
            return 30;
        }
        return jalaliLeap(y) ? 30 : 29;
    }
    function todayJalali() {
        var now = new Date();
        var gy = now.getFullYear();
        var gm = now.getMonth() + 1;
        var gd = now.getDate();
        var gdm = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        var jy = gy - 621;
        if (gm > 2 && ((gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0)) {
            gd += 1;
        }
        var doy = gdm[gm - 1] + gd;
        if (doy > 79) {
            doy -= 79;
            if (doy <= 186) {
                return [jy, 1 + Math.floor((doy - 1) / 31),
                    ((doy - 1) % 31) + 1];
            }
            doy -= 186;
            return [jy, 7 + Math.floor((doy - 1) / 30),
                ((doy - 1) % 30) + 1];
        }
        jy -= 1;
        doy += jalaliLeap(jy) ? 11 : 10;
        return [jy, 7 + Math.floor((doy - 1) / 30), ((doy - 1) % 30) + 1];
    }
    function pad2(n) {
        return (n < 10 ? '0' : '') + n;
    }
    var openCalendar = null;
    function closeCalendar() {
        if (openCalendar) {
            openCalendar.remove();
            openCalendar = null;
        }
    }
    function showCalendar(input) {
        closeCalendar();
        var parts = /^(\d{4})\/(\d{1,2})\/(\d{1,2})$/.exec(input.value || '');
        var today = todayJalali();
        var view = parts
            ? [parseInt(parts[1], 10), parseInt(parts[2], 10)]
            : [today[0], today[1]];
        var pop = document.createElement('div');
        pop.className = 'fd-calendar';
        function render() {
            /* Seasonal scenery follows the displayed Jalali month. */
            pop.dataset.season = view[1] <= 3 ? 'spring'
                : view[1] <= 6 ? 'summer'
                : view[1] <= 9 ? 'autumn' : 'winter';
            var months = isFa ? JALALI_MONTHS_FA : JALALI_MONTHS_EN;
            var days = jalaliMonthDays(view[0], view[1]);
            var yearFrom = Math.min(view[0], today[0]) - 15;
            var yearTo = Math.max(view[0], today[0]) + 2;
            var monthOptions = '';
            months.forEach(function (name, idx) {
                monthOptions += '<option value="' + (idx + 1) + '"'
                    + (idx + 1 === view[1] ? ' selected' : '') + '>'
                    + esc(name) + '</option>';
            });
            var yearOptions = '';
            for (var y = yearFrom; y <= yearTo; y++) {
                yearOptions += '<option value="' + y + '"'
                    + (y === view[0] ? ' selected' : '') + '>'
                    + y + '</option>';
            }
            var html = '<div class="fd-calendar-head">'
                + '<button type="button" data-nav="-1">‹</button>'
                + '<select class="fd-calendar-month" aria-label="'
                + esc(t('calendar_month', 'Month')) + '">'
                + monthOptions + '</select>'
                + '<select class="fd-calendar-year" aria-label="'
                + esc(t('calendar_year', 'Year')) + '">'
                + yearOptions + '</select>'
                + '<button type="button" data-nav="1">›</button></div>'
                + '<div class="fd-calendar-grid">';
            for (var d = 1; d <= days; d++) {
                var selected = parts && parseInt(parts[1], 10) === view[0]
                    && parseInt(parts[2], 10) === view[1]
                    && parseInt(parts[3], 10) === d;
                html += '<button type="button" data-day="' + d + '"'
                    + (selected ? ' class="fd-calendar-selected"' : '')
                    + '>' + d + '</button>';
            }
            pop.innerHTML = html + '</div>';
            pop.querySelectorAll('[data-nav]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    view[1] += parseInt(btn.getAttribute('data-nav'), 10);
                    if (view[1] < 1) { view[1] = 12; view[0] -= 1; }
                    if (view[1] > 12) { view[1] = 1; view[0] += 1; }
                    render();
                });
            });
            pop.querySelector('.fd-calendar-month')
                .addEventListener('change', function () {
                    view[1] = parseInt(this.value, 10);
                    render();
                });
            pop.querySelector('.fd-calendar-year')
                .addEventListener('change', function () {
                    view[0] = parseInt(this.value, 10);
                    render();
                });
            pop.querySelectorAll('[data-day]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    input.value = view[0] + '/' + pad2(view[1]) + '/'
                        + pad2(parseInt(btn.getAttribute('data-day'), 10));
                    closeCalendar();
                    input.dispatchEvent(new Event('change'));
                });
            });
        }
        render();
        input.parentNode.appendChild(pop);
        openCalendar = pop;
    }
    ['#fd-purchases-from', '#fd-purchases-to'].forEach(function (sel) {
        var input = $(sel);
        if (!input) {
            return;
        }
        input.addEventListener('focus', function () { showCalendar(input); });
        input.addEventListener('click', function () { showCalendar(input); });
    });
    document.addEventListener('click', function (ev) {
        if (openCalendar && !openCalendar.contains(ev.target)
            && !ev.target.classList.contains('fd-date-input')) {
            closeCalendar();
        }
    });
