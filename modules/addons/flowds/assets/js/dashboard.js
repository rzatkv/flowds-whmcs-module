    /* ---------------- dashboard ---------------- */
    /* Two charts, one renderer: traffic per monitor (left in LTR,
       right in RTL) and traffic purchases beside it. Each keeps its
       own range; changing a range re-reads only that chart. The
       traffic selector lists only ranges the FlowDS charts API
       accepts (24h, 7d, month, 30d — per-day points); purchases
       are bucketed server-side, so all ranges work there. */
    var chartState = {
        traffic: { series: [], range: '30d', hover: null, seq: 0, prefix: 'fd-chart' },
        purchases: { series: [], range: '30d', hover: null, seq: 0, prefix: 'fd-purchases-chart' },
    };

    function chartEl(state, suffix) {
        return $('#' + state.prefix + suffix);
    }
    function applyChartData(key, data) {
        var state = chartState[key];
        state.series = Array.isArray(data.series) ? data.series : [];
        if (key === 'traffic') {
            cache.chart = state.series;
        }
        var select = chartEl(state, '-range');
        state.range = data.range || '30d';
        if (select) {
            select.value = state.range;
        }
        renderLegend(state);
        drawChart(state);
    }

    function loadDashboard() {
        return ajax('dashboard', {
            traffic_range: chartState.traffic.range,
            purchases_range: chartState.purchases.range,
        }).then(function (data) {
            data = data || {};
            var cards = data.cards || {};
            $('#fd-card-services').textContent = fmtNum(cards.active_services);
            $('#fd-card-purchased').innerHTML = fmtGb(cards.purchased_gb);
            $('#fd-card-used').innerHTML = fmtGb(cards.used_gb);
            applyChartData('traffic', {
                series: data.series,
                range: data.traffic_range,
            });
            applyChartData('purchases', {
                series: data.purchases_series,
                range: data.purchases_range,
            });
            if (data.errors && data.errors.length) {
                showAlert(data.errors.join(' | '));
            } else {
                showAlert('');
            }
        });
    }

    function loadChart(key) {
        var state = chartState[key];
        var select = chartEl(state, '-range');
        var seq = ++state.seq;
        if (select) {
            select.disabled = true;
        }
        return ajax('dashboard_chart', { chart: key, range: state.range })
            .then(function (data) {
                if (seq !== state.seq) {
                    return; /* a newer selection already won */
                }
                data = data || {};
                applyChartData(key, data);
                if (data.errors && data.errors.length) {
                    showAlert(data.errors.join(' | '));
                }
            })
            .catch(function (err) {
                if (seq === state.seq) {
                    showAlert(err && err.message ? err.message : String(err));
                }
            })
            .then(function () {
                if (select && seq === state.seq) {
                    select.disabled = false;
                }
            });
    }

    /* Vivid series palette, tuned to stay legible on the light chart. */
    var palette = ['#1e9be0', '#0fb5a3', '#7c5cff', '#f59e0b', '#ec4899', '#22b573', '#ff6b5e', '#06b6d4'];

    function renderLegend(state) {
        var el = chartEl(state, '-legend');
        if (!el) {
            return;
        }
        el.innerHTML = state.series
            .map(function (s, i) {
                return (
                    '<span class="fd-legend-item"><span class="fd-legend-swatch" style="background:' +
                    palette[i % palette.length] +
                    '"></span>' +
                    esc(s.name || '#' + (i + 1)) +
                    '</span>'
                );
            })
            .join('');
    }

    function chartScales(state, w, h) {
        var padL = w < 480 ? 76 : 88,
            padR = 16,
            padT = 14,
            padB = 34;
        var minT = Infinity,
            maxT = -Infinity,
            maxV = 0;
        state.series.forEach(function (s) {
            (s.points || []).forEach(function (p) {
                if (p.t !== null && p.t !== undefined) {
                    if (p.t < minT) {
                        minT = p.t;
                    }
                    if (p.t > maxT) {
                        maxT = p.t;
                    }
                }
                if (isFinite(p.v) && p.v > maxV) {
                    maxV = p.v;
                }
            });
        });
        if (!isFinite(minT)) {
            return null;
        }
        if (maxT === minT) {
            minT -= 3600000;
            maxT += 3600000;
        }
        if (maxV <= 0) {
            maxV = 1;
        }
        var pow = Math.pow(10, Math.floor(Math.log10(maxV)));
        var nice = (Math.ceil((maxV / pow) * 2) / 2) * pow;
        if (nice <= maxV) {
            nice = maxV * 1.1;
        }
        return {
            padL: padL,
            padR: padR,
            padT: padT,
            padB: padB,
            minT: minT,
            maxT: maxT,
            maxV: nice,
            x: function (time) {
                return padL + ((time - minT) / (maxT - minT)) * (w - padL - padR);
            },
            y: function (v) {
                return h - padB - (v / nice) * (h - padT - padB);
            },
            timeAt: function (px) {
                return minT + ((px - padL) / (w - padL - padR)) * (maxT - minT);
            },
        };
    }

    function fmtAxisDate(ms, spanMs) {
        var d = new Date(ms);
        var opts = spanMs <= 2 * 86400000
            ? { hour: '2-digit', minute: '2-digit' }
            : spanMs >= 300 * 86400000
                ? { year: 'numeric', month: 'short' }
                : { month: 'short', day: 'numeric' };
        try {
            return new Intl.DateTimeFormat(isFa ? 'fa-IR' : 'en-GB', opts).format(d);
        } catch (e) {
            return d.toISOString().slice(0, 10);
        }
    }
    function fmtTipDate(ms) {
        var d = new Date(ms);
        try {
            return new Intl.DateTimeFormat(isFa ? 'fa-IR' : 'en-GB', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            }).format(d);
        } catch (e) {
            return d.toISOString().slice(0, 16).replace('T', ' ');
        }
    }

    function drawChart(state) {
        state = state || chartState.traffic;
        var canvas = chartEl(state, '');
        var wrap = chartEl(state, '-wrap');
        var empty = chartEl(state, '-empty');
        if (!canvas || !wrap) {
            return;
        }
        var hasPoints = state.series.some(function (s) {
            return s.points && s.points.length;
        });
        if (empty) {
            empty.style.display = hasPoints ? 'none' : 'flex';
        }
        var w = wrap.clientWidth,
            h = wrap.clientHeight;
        if (!w || !h) {
            return;
        }
        var dpr = window.devicePixelRatio || 1;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        var ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);
        var sc = chartScales(state, w, h);
        if (!sc) {
            return;
        }

        ctx.font =
            '500 ' +
            (w < 480 ? 10 : 11) +
            'px ' +
            (lang === 'english' ? 'Inter, Arial, sans-serif' : 'Vazirmatn, Tahoma, Arial, sans-serif');
        /* Axis labels are number + unit (fmtGbText isolate). */
        ctx.direction = 'ltr';
        /* horizontal grid + traffic axis (light theme) */
        var rows = 5;
        for (var i = 0; i <= rows; i++) {
            var v = (sc.maxV * i) / rows;
            var y = sc.y(v);
            ctx.strokeStyle = i === 0 ? '#c9d8ec' : '#e2eaf5';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(sc.padL, y);
            ctx.lineTo(w - sc.padR, y);
            ctx.stroke();
            ctx.fillStyle = '#5b6b84';
            ctx.textAlign = 'right';
            ctx.fillText(fmtGbText(v), sc.padL - 8, y + 4);
        }
        /* vertical grid + time axis */
        var cols = Math.max(3, Math.min(7, Math.floor(w / 130)));
        ctx.direction = isFa ? 'rtl' : 'ltr';
        ctx.textAlign = 'center';
        for (var c = 0; c <= cols; c++) {
            var time = sc.minT + ((sc.maxT - sc.minT) * c) / cols;
            var x = sc.x(time);
            ctx.strokeStyle = 'rgba(226,234,245,.65)';
            ctx.beginPath();
            ctx.moveTo(x, sc.padT);
            ctx.lineTo(x, h - sc.padB);
            ctx.stroke();
            ctx.fillStyle = '#5b6b84';
            /* Keep edge labels inside the plot area. */
            var labelX = Math.max(sc.padL + 20, Math.min(w - sc.padR - 20, x));
            ctx.fillText(fmtAxisDate(time, sc.maxT - sc.minT), labelX, h - sc.padB + 20);
        }

        /* series */
        state.series.forEach(function (s, idx) {
            var pts = (s.points || [])
                .filter(function (p) {
                    return p.t !== null && p.t !== undefined && isFinite(p.v);
                })
                .slice()
                .sort(function (a, b) {
                    return a.t - b.t;
                });
            if (!pts.length) {
                return;
            }
            var color = palette[idx % palette.length];
            /* area */
            ctx.beginPath();
            pts.forEach(function (p, j) {
                var px = sc.x(p.t),
                    py = sc.y(p.v);
                if (j === 0) {
                    ctx.moveTo(px, py);
                } else {
                    ctx.lineTo(px, py);
                }
            });
            ctx.lineTo(sc.x(pts[pts.length - 1].t), h - sc.padB);
            ctx.lineTo(sc.x(pts[0].t), h - sc.padB);
            ctx.closePath();
            var areaGrad = ctx.createLinearGradient(0, sc.padT, 0, h - sc.padB);
            areaGrad.addColorStop(0, color + '33');
            areaGrad.addColorStop(1, color + '05');
            ctx.fillStyle = areaGrad;
            ctx.fill();
            /* line */
            ctx.beginPath();
            pts.forEach(function (p, j) {
                var px = sc.x(p.t),
                    py = sc.y(p.v);
                if (j === 0) {
                    ctx.moveTo(px, py);
                } else {
                    ctx.lineTo(px, py);
                }
            });
            ctx.strokeStyle = color;
            ctx.lineWidth = 2.25;
            ctx.lineJoin = 'round';
            ctx.lineCap = 'round';
            ctx.shadowColor = color + '55';
            ctx.shadowBlur = 5;
            ctx.shadowOffsetY = 2;
            ctx.stroke();
            ctx.shadowColor = 'transparent';
            ctx.shadowBlur = 0;
            ctx.shadowOffsetY = 0;
            if (pts.length <= 40) {
                pts.forEach(function (p) {
                    ctx.beginPath();
                    ctx.arc(sc.x(p.t), sc.y(p.v), 2.6, 0, Math.PI * 2);
                    ctx.fillStyle = color;
                    ctx.fill();
                    ctx.strokeStyle = '#ffffff';
                    ctx.lineWidth = 1.2;
                    ctx.stroke();
                });
            }
        });

        /* hover crosshair */
        if (state.hover !== null && state.hover >= sc.minT && state.hover <= sc.maxT) {
            var hx = sc.x(state.hover);
            ctx.strokeStyle = 'rgba(14,127,214,.45)';
            ctx.lineWidth = 1;
            ctx.setLineDash([4, 4]);
            ctx.beginPath();
            ctx.moveTo(hx, sc.padT);
            ctx.lineTo(hx, h - sc.padB);
            ctx.stroke();
            ctx.setLineDash([]);
            state.series.forEach(function (s, idx) {
                var near = nearestPoint(s, state.hover);
                if (!near) {
                    return;
                }
                ctx.fillStyle = palette[idx % palette.length];
                ctx.beginPath();
                ctx.arc(sc.x(near.t), sc.y(near.v), 4.5, 0, Math.PI * 2);
                ctx.fill();
                ctx.strokeStyle = '#ffffff';
                ctx.lineWidth = 2;
                ctx.stroke();
            });
        }
    }
    function drawCharts() {
        drawChart(chartState.traffic);
        drawChart(chartState.purchases);
    }

    function nearestPoint(series, time) {
        var pts = series.points || [];
        var best = null,
            bestDiff = Infinity;
        pts.forEach(function (p) {
            if (p.t === null || p.t === undefined) {
                return;
            }
            var diff = Math.abs(p.t - time);
            if (diff < bestDiff) {
                bestDiff = diff;
                best = p;
            }
        });
        return best;
    }

    function bindChart(key) {
        var state = chartState[key];
        var canvas = chartEl(state, '');
        var wrap = chartEl(state, '-wrap');
        var tip = chartEl(state, '-tip');
        var select = chartEl(state, '-range');
        if (select) {
            select.addEventListener('change', function () {
                state.range = select.value;
                loadChart(key);
            });
        }
        if (!canvas || !wrap || !tip) {
            return;
        }
        canvas.addEventListener('mousemove', function (ev) {
            var rect = canvas.getBoundingClientRect();
            var px = ev.clientX - rect.left;
            var sc = chartScales(state, wrap.clientWidth, wrap.clientHeight);
            if (!sc) {
                return;
            }
            state.hover = sc.timeAt(px);
            if (state.hover < sc.minT || state.hover > sc.maxT) {
                state.hover = null;
                tip.style.display = 'none';
                drawChart(state);
                return;
            }
            drawChart(state);
            var rowsHtml = state.series
                .map(function (s, idx) {
                    var near = nearestPoint(s, state.hover);
                    if (!near) {
                        return '';
                    }
                    return (
                        '<div class="fd-tip-row"><span><span class="fd-legend-swatch" style="background:' +
                        palette[idx % palette.length] +
                        '"></span> ' +
                        esc(s.name || '') +
                        '</span><strong>' +
                        esc(fmtGbText(near.v)) +
                        '</strong></div>'
                    );
                })
                .join('');
            tip.innerHTML = '<div class="fd-tip-time">' + esc(fmtTipDate(state.hover)) + '</div>' + rowsHtml;
            tip.style.display = 'block';
            var tipW = tip.offsetWidth;
            var left = px + 16;
            if (left + tipW > wrap.clientWidth) {
                left = px - tipW - 16;
            }
            tip.style.left = Math.max(4, left) + 'px';
            tip.style.top = Math.max(4, ev.clientY - rect.top - 10) + 'px';
        });
        canvas.addEventListener('mouseleave', function () {
            state.hover = null;
            tip.style.display = 'none';
            drawChart(state);
        });
        if (window.ResizeObserver) {
            new ResizeObserver(function () {
                if (currentTab === 'dashboard') {
                    drawChart(state);
                }
            }).observe(wrap);
        }
    }
    bindChart('traffic');
    bindChart('purchases');
    window.addEventListener('resize', function () {
        if (currentTab === 'dashboard') {
            drawCharts();
        }
    });
