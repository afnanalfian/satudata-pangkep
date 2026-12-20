// Alpine.js sudah dibundel oleh Livewire. Komponen Alpine global didaftarkan di sini.
const fmt = (n, dec = null) => {
    if (n == null || isNaN(n)) return '–';
    const d = dec ?? (Math.abs(n) < 100 && n % 1 !== 0 ? 2 : 0);
    return Number(n).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: d });
};
const short = (n) => {
    const a = Math.abs(n);
    if (a >= 1e12) return fmt(n / 1e12, 1) + ' T';
    if (a >= 1e9) return fmt(n / 1e9, 1) + ' M';
    if (a >= 1e6) return fmt(n / 1e6, 1) + ' jt';
    if (a >= 1e4) return fmt(n / 1e3, 0) + ' rb';
    return fmt(n, a < 10 ? 1 : 0);
};
const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]);

document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    // Jam WITA real-time
    Alpine.data('clock', () => ({
        time: '', date: '',
        init() {
            const tick = () => {
                const now = new Date(), opt = { timeZone: 'Asia/Makassar' };
                this.time = now.toLocaleTimeString('id-ID', { ...opt, hour: '2-digit', minute: '2-digit' }).replaceAll('.', ':');
                this.date = now.toLocaleDateString('id-ID', { ...opt, weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
            };
            tick();
            setInterval(tick, 15000);
        },
    }));

    // Angka berjalan saat terlihat
    Alpine.data('counter', (target, decimals = 0) => ({
        shown: '0',
        run() {
            const start = performance.now(), dur = 1400;
            const step = (t) => {
                const p = Math.min(1, (t - start) / dur), e = 1 - Math.pow(1 - p, 3);
                this.shown = (target * e).toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        },
    }));

    // Efek ketik pada placeholder pencarian
    Alpine.data('typer', (words) => ({
        text: '', i: 0,
        init() {
            let w = 0, c = 0, del = false;
            const loop = () => {
                const word = words[w % words.length];
                c += del ? -1 : 1;
                this.text = word.slice(0, c);
                let wait = del ? 28 : 60;
                if (!del && c === word.length) { del = true; wait = 1800; }
                else if (del && c === 0) { del = false; w++; wait = 350; }
                setTimeout(loop, wait);
            };
            loop();
        },
    }));

    // Gulir horizontal dengan tombol (carousel sederhana)
    Alpine.data('rail', () => ({
        atStart: true, atEnd: false,
        init() { this.check(); },
        check() {
            const el = this.$refs.track;
            if (!el) return;
            this.atStart = el.scrollLeft < 8;
            this.atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 8;
        },
        go(dir) { const el = this.$refs.track; el.scrollBy({ left: dir * el.clientWidth * 0.8, behavior: 'smooth' }); },
    }));

    /**
     * Grafik batang / garis / area dalam SVG buatan sendiri (tanpa pustaka).
     * labels: ['2020', ...], series: [{ name, color, data: [..] }], unit: 'Jiwa'.
     * SVG dirender lewat x-html karena <template x-for> tidak bisa di dalam elemen SVG.
     */
    Alpine.data('chart', ({ type = 'bar', labels = [], series = [], unit = '', height = 280, percent = false, onPick = null }) => ({
        type, labels, series, unit, percent, hover: null, w: 720, h: height, baseH: height, pad: { l: 52, r: 12, t: 16, b: 34 },
        init() {
            new ResizeObserver(([e]) => {
                this.w = Math.max(260, e.contentRect.width);
                this.h = this.w < 520 ? Math.min(this.baseH, 230) : this.baseH;
            }).observe(this.$el);
        },
        get scale() {
            const vals = this.series.flatMap((s) => s.data).filter((v) => v != null);
            const m = Math.max(0, ...vals);
            if (m === 0) return { max: 1, step: 0.25 };
            const raw = m / 4, p = Math.pow(10, Math.floor(Math.log10(raw))), n = raw / p;
            const step = (n <= 1 ? 1 : n <= 2 ? 2 : n <= 2.5 ? 2.5 : n <= 5 ? 5 : 10) * p;
            return { max: step * Math.ceil(m / step - 1e-9), step };
        },
        get max() { return this.scale.max; },
        get iw() { return this.w - this.pad.l - this.pad.r; },
        get ih() { return this.h - this.pad.t - this.pad.b; },
        y(v) { return this.pad.t + this.ih * (1 - (v ?? 0) / this.max); },
        band() { return this.iw / Math.max(1, this.labels.length); },
        cx(i) { return this.type === 'bar' ? this.pad.l + this.band() * (i + 0.5) : this.pad.l + (this.labels.length < 2 ? this.iw / 2 : (this.iw * i) / (this.labels.length - 1)); },
        tick(v) { return this.percent ? fmt(v, 0) + '%' : short(v); },
        svg() {
            const { w, h, pad } = this, out = [], n = this.labels.length;
            const { step } = this.scale, ticks = Math.round(this.max / step);
            for (let k = 0; k <= ticks; k++) {
                const v = step * k, yy = this.y(v).toFixed(1);
                out.push(`<line x1="${pad.l}" x2="${w - pad.r}" y1="${yy}" y2="${yy}" stroke="${k ? '#e3e7f1' : '#cfd5e4'}" ${k ? 'stroke-dasharray="2 4"' : ''}/>`);
                out.push(`<text x="${pad.l - 10}" y="${+yy + 4}" text-anchor="end" font-size="11" fill="#6b7387" font-family="JetBrains Mono Variable, monospace">${this.tick(v)}</text>`);
            }
            const every = Math.max(1, Math.ceil(n / Math.floor(this.iw / (this.type === 'bar' ? 46 : 58))));
            this.labels.forEach((l, i) => {
                if (i % every && !(i === n - 1 && (n - 1) % every >= every / 2)) return;
                const t = String(l).length > 10 ? String(l).slice(0, 9) + '…' : l;
                out.push(`<text x="${this.cx(i).toFixed(1)}" y="${h - 12}" text-anchor="middle" font-size="11" fill="#6b7387">${esc(t)}</text>`);
            });
            if (this.hover !== null) {
                const x = this.type === 'bar' ? this.pad.l + this.band() * this.hover : this.cx(this.hover);
                if (this.type === 'bar') out.push(`<rect x="${x + 2}" y="${pad.t}" width="${this.band() - 4}" height="${this.ih}" rx="6" fill="#2f4bff" fill-opacity=".06"/>`);
                else out.push(`<line x1="${x}" x2="${x}" y1="${pad.t}" y2="${h - pad.b}" stroke="#10131c" stroke-opacity=".25"/>`);
            }
            if (this.type === 'bar') {
                const k = this.series.length, gap = 2, bw = Math.max(3, Math.min(34, (this.band() * 0.68 - gap * (k - 1)) / k));
                this.series.forEach((s, si) => s.data.forEach((v, i) => {
                    if (v == null) return;
                    const x = this.cx(i) - ((bw + gap) * k - gap) / 2 + si * (bw + gap), y0 = this.y(0), y1 = this.y(v), hh = Math.max(1, y0 - y1);
                    const r = Math.min(4, bw / 2, hh);
                    const d = `M${x},${y0} V${y1 + r} Q${x},${y1} ${x + r},${y1} H${x + bw - r} Q${x + bw},${y1} ${x + bw},${y1 + r} V${y0} Z`;
                    const dim = this.hover !== null && this.hover !== i ? ' fill-opacity=".45"' : '';
                    out.push(`<path class="grow-y" style="--d:${i * 40}ms;transform-box:fill-box" d="${d}" fill="${(s.colors && s.colors[i]) || s.color}"${dim}/>`);
                }));
            } else {
                this.series.forEach((s, si) => {
                    const pts = s.data.map((v, i) => (v == null ? null : [this.cx(i), this.y(v)])).filter(Boolean);
                    if (!pts.length) return;
                    const line = pts.map((p, i) => `${i ? 'L' : 'M'}${p[0].toFixed(1)},${p[1].toFixed(1)}`).join(' ');
                    if (this.type === 'area' || (si === 0 && this.series.length === 1)) {
                        const id = 'g' + Math.random().toString(36).slice(2, 7);
                        out.push(`<defs><linearGradient id="${id}" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="${s.color}" stop-opacity=".22"/><stop offset="1" stop-color="${s.color}" stop-opacity="0"/></linearGradient></defs>`);
                        out.push(`<path d="${line} L${pts.at(-1)[0]},${this.y(0)} L${pts[0][0]},${this.y(0)} Z" fill="url(#${id})"/>`);
                    }
                    out.push(`<path d="${line}" fill="none" stroke="${s.color}" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>`);
                    if (pts.length <= 14) pts.forEach((p) => out.push(`<circle cx="${p[0]}" cy="${p[1]}" r="3.5" fill="#fff" stroke="${s.color}" stroke-width="2"/>`));
                    if (this.hover !== null && s.data[this.hover] != null) out.push(`<circle cx="${this.cx(this.hover)}" cy="${this.y(s.data[this.hover])}" r="5.5" fill="${s.color}" stroke="#fff" stroke-width="2.5"/>`);
                });
            }
            return `<svg viewBox="0 0 ${w} ${h}" width="100%" height="${h}" style="display:block;overflow:visible" role="img">${out.join('')}</svg>`;
        },
        move(e) {
            const r = this.$refs.plot.getBoundingClientRect();
            const px = ((e.touches?.[0]?.clientX ?? e.clientX) - r.left) * (this.w / r.width);
            const n = this.labels.length;
            if (!n || px < this.pad.l - 10) { this.hover = null; return; }
            const i = this.type === 'bar' ? Math.floor((px - this.pad.l) / this.band()) : Math.round(((px - this.pad.l) / this.iw) * (n - 1));
            this.hover = Math.min(n - 1, Math.max(0, i));
        },
        pick() { if (onPick && this.hover !== null) onPick(this.hover); },
        get tipLeft() { return this.hover === null ? 0 : (this.cx(this.hover) / this.w) * 100; },
        val(v) { return v == null ? '–' : fmt(v) + (this.unit ? (this.percent || this.unit === '%' ? (this.unit === '%' ? '%' : ' ' + this.unit) : ' ' + this.unit) : ''); },
    }));

    // Grafik donat dengan sorotan saat disentuh
    Alpine.data('donut', ({ items = [], unit = '' }) => ({
        items, unit, hover: null,
        get total() { return this.items.reduce((a, b) => a + (b.value || 0), 0) || 1; },
        arcs() {
            let a0 = -Math.PI / 2;
            const R = 80, r = 54, gap = this.items.length > 1 ? 0.025 : 0;
            return this.items.map((it, i) => {
                const frac = (it.value || 0) / this.total, a1 = a0 + frac * Math.PI * 2;
                const s = a0 + gap, e = Math.max(s, a1 - gap), large = e - s > Math.PI ? 1 : 0;
                const p = (rad, ang) => `${(100 + rad * Math.cos(ang)).toFixed(2)},${(100 + rad * Math.sin(ang)).toFixed(2)}`;
                const d = `M${p(R, s)} A${R},${R} 0 ${large} 1 ${p(R, e)} L${p(r, e)} A${r},${r} 0 ${large} 0 ${p(r, s)} Z`;
                a0 = a1;
                return { d, color: it.color, i, frac };
            });
        },
        svg() {
            return `<svg viewBox="0 0 200 200" width="100%" style="display:block">${this.arcs().map((a) =>
                `<path d="${a.d}" fill="${a.color}" ${this.hover !== null && this.hover !== a.i ? 'fill-opacity=".3"' : ''} data-i="${a.i}" style="transition:fill-opacity .2s;cursor:pointer"/>`).join('')}</svg>`;
        },
        over(e) { const i = e.target?.dataset?.i; this.hover = i === undefined ? null : +i; },
        get current() { return this.hover === null ? null : this.items[this.hover]; },
        pct(v) { return fmt((v / this.total) * 100, 1) + '%'; },
        fmt,
    }));
});

window.fmtAngka = fmt;
