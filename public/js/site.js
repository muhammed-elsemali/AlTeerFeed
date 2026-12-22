// حركات الموقع: القائمة، زر الواتساب، الظهور عند التمرير، الأرقام المتحركة، ميلان الطائر.
document.documentElement.classList.add('js');

(function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1) رأس الصفحة يصبح داكناً عند النزول
    const header = document.querySelector('[data-header]');
    const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 20);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // 2) فتح وإغلاق القائمة على الهاتف
    const navToggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');
    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const open = navToggle.getAttribute('aria-expanded') !== 'true';
            navToggle.setAttribute('aria-expanded', String(open));
            nav.classList.toggle('is-open', open);
            header.classList.toggle('is-scrolled', open || window.scrollY > 20);
        });
    }

    // 2-ب) القائمة الفرعية "فروعنا": تفتح وتغلق بالضغط، وتغلق عند الضغط خارجها
    document.querySelectorAll('[data-drop]').forEach((drop) => {
        const btn = drop.querySelector('[data-drop-btn]');
        const setDrop = (open) => {
            drop.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', String(open));
        };
        btn.addEventListener('click', () => setDrop(!drop.classList.contains('is-open')));
        document.addEventListener('click', (e) => { if (!drop.contains(e.target)) setDrop(false); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setDrop(false); });
    });

    // 3) زر الواتساب: يفتح قائمة اختيار الفرع
    const waToggle = document.querySelector('[data-wa-toggle]');
    const waPanel = document.querySelector('[data-wa-panel]');
    if (waToggle && waPanel) {
        const setWa = (open) => {
            waPanel.hidden = !open;
            waToggle.setAttribute('aria-expanded', String(open));
        };
        waToggle.addEventListener('click', () => setWa(waPanel.hidden));
        document.addEventListener('click', (e) => { if (!e.target.closest('[data-wa]')) setWa(false); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setWa(false); });
    }

    // 4) الأرقام المتحركة: تعدّ من رقم بداية إلى الرقم النهائي
    const animateCount = (el) => {
        const to = Number(el.dataset.count);
        const from = Number(el.dataset.countFrom || 0);
        const duration = 1600;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(from + (to - from) * eased);
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    // 5) ظهور العناصر بنعومة عند التمرير
    //    القاعدة: لا شيء مخفي والصفحة ساكنة. أثناء التمرير فقط، نخفي لحظياً العنصر الذي
    //    يقترب من أسفل الشاشة (وهو خارجها أصلاً)، ثم نُظهره بحركة عند دخوله.
    //    إذا توقف التمرير، نُرجع كل ما أخفيناه فوراً. لذلك الحفظ كـ PDF والطباعة
    //    ومحركات البحث ترى كل المحتوى دائماً.
    const items = Array.from(document.querySelectorAll('.reveal'));
    const armed = new Set();   // عناصر مخفية مؤقتاً تنتظر دخول الشاشة
    const done = new WeakSet(); // عناصر ظهرت بالفعل

    const disarmAll = () => {
        armed.forEach((el) => el.classList.remove('is-animating', 'is-pending'));
        armed.clear();
    };

    if (!reduceMotion) {
        const showLine = () => window.innerHeight * 0.9; // العنصر يظهر عندما يتجاوز أعلاه هذا الخط
        const armLine = () => window.innerHeight + 220;  // ونخفيه قبل وصوله بمسافة قصيرة

        // ما يظهر في الشاشة عند فتح الصفحة: يبقى كما هو، ونشغّل عدّاد الأرقام فيه
        items.forEach((el) => {
            if (el.getBoundingClientRect().top < showLine()) {
                done.add(el);
                el.querySelectorAll('[data-count]').forEach(animateCount);
            }
        });

        const reveal = (el) => {
            if (!armed.has(el)) {
                // قفز سريع: العنصر دخل الشاشة قبل أن نخفيه، فنخفيه ونُظهره في نفس اللحظة بحركة
                el.classList.add('is-pending');
            }
            void el.offsetWidth; // يثبّت حالة الإخفاء قبل بدء الحركة
            const siblings = Array.from(el.parentElement.children).filter((c) => c.classList.contains('reveal'));
            const nearby = siblings.filter((c) => armed.has(c) || c === el);
            el.style.transitionDelay = Math.min(nearby.indexOf(el), 4) * 90 + 'ms';
            el.classList.add('is-animating');
            el.classList.remove('is-pending');
            armed.delete(el);
            done.add(el);
            el.querySelectorAll('[data-count]').forEach(animateCount);
        };

        let ticking = false;
        let idleTimer;
        const check = () => {
            ticking = false;
            items.forEach((el) => {
                if (done.has(el)) return;
                const top = el.getBoundingClientRect().top;
                if (top < showLine()) {
                    reveal(el);
                } else if (top < armLine()) {
                    if (!armed.has(el)) { armed.add(el); el.classList.remove('is-animating'); el.classList.add('is-pending'); }
                } else if (armed.has(el)) {
                    armed.delete(el);
                    el.classList.remove('is-pending');
                }
            });
            // توقف التمرير: نُرجع أي عنصر ما زال مخفياً
            clearTimeout(idleTimer);
            idleTimer = setTimeout(disarmAll, 400);
        };
        const onScroll = () => { if (!ticking) { ticking = true; requestAnimationFrame(check); } };
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', disarmAll, { passive: true });
    }

    // عند الطباعة: لا شيء مخفي (احتياط إضافي فوق قواعد الطباعة في CSS)
    window.addEventListener('beforeprint', disarmAll);
    const printQuery = window.matchMedia('print');
    if (printQuery.addEventListener) printQuery.addEventListener('change', (e) => { if (e.matches) disarmAll(); });

    // 8) نافذة الدفع عبر شام كاش
    const payDialog = document.querySelector('[data-pay-dialog]');
    if (payDialog && typeof payDialog.showModal === 'function') {
        const sendBtn = payDialog.querySelector('[data-pay-send]');
        const branches = payDialog.querySelector('[data-pay-branches]');
        const copyBtn = payDialog.querySelector('[data-pay-copy]');
        const copyLabel = payDialog.querySelector('[data-pay-copy-label]');
        const copyStatus = payDialog.querySelector('[data-pay-copy-status]');
        const account = payDialog.querySelector('[data-pay-account]');
        const copyText = copyLabel.textContent;
        let copyTimer;

        const resetDialog = () => {
            branches.hidden = true;
            sendBtn.setAttribute('aria-expanded', 'false');
            copyBtn.classList.remove('is-copied');
            copyLabel.textContent = copyText;
        };

        // فتح: من زر القائمة العلوية أو من سطر "نقبل الدفع" تحت الأسعار
        document.querySelectorAll('[data-pay-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                resetDialog();
                // نغلق قائمة الهاتف إن كانت مفتوحة
                if (navToggle && navToggle.getAttribute('aria-expanded') === 'true') navToggle.click();
                payDialog.showModal();
            });
        });

        // إغلاق: زر X ، أو الضغط خارج النافذة. (زر Esc يغلقها تلقائياً)
        payDialog.querySelector('[data-pay-close]').addEventListener('click', () => payDialog.close());
        payDialog.addEventListener('click', (e) => {
            if (e.target !== payDialog) return;
            const r = payDialog.getBoundingClientRect();
            const inside = e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
            if (!inside) payDialog.close();
        });

        // زر "أرسل الإيصال": يُظهر اختيار الفرع
        sendBtn.addEventListener('click', () => {
            const open = branches.hidden;
            branches.hidden = !open;
            sendBtn.setAttribute('aria-expanded', String(open));
            // على الهاتف: ننزل داخل النافذة حتى يظهر خيارا الفرعين
            if (open) branches.scrollIntoView({ block: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
        });

        // نسخ رقم الحساب
        const fallbackCopy = (text) => {
            const area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.opacity = '0';
            payDialog.appendChild(area);
            area.select();
            let ok = false;
            try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
            area.remove();
            return ok;
        };
        copyBtn.addEventListener('click', async () => {
            const text = account.textContent.trim();
            let ok = false;
            try {
                await navigator.clipboard.writeText(text);
                ok = true;
            } catch (err) {
                ok = fallbackCopy(text);
            }
            if (!ok) {
                // آخر حل: نحدد الرقم ليقوم الزبون بنسخه بنفسه
                const range = document.createRange();
                range.selectNodeContents(account);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
                return;
            }
            copyBtn.classList.add('is-copied');
            copyLabel.textContent = copyBtn.dataset.copied;
            copyStatus.textContent = copyBtn.dataset.copied;
            clearTimeout(copyTimer);
            copyTimer = setTimeout(() => {
                copyBtn.classList.remove('is-copied');
                copyLabel.textContent = copyText;
                copyStatus.textContent = '';
            }, 2500);
        });
    }

    // 6) ميلان العناصر ثلاثية الأبعاد (الطائر وأكياس العلف) مع حركة الفأرة
    if (!reduceMotion && window.matchMedia('(pointer: fine)').matches) {
        document.querySelectorAll('[data-tilt]').forEach((tilt) => {
            const inner = tilt.querySelector('[data-tilt-inner]');
            if (!inner) return;
            const target = tilt.closest('[data-tilt-area], .product-card') || tilt;
            target.addEventListener('pointermove', (e) => {
                const r = target.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                inner.style.transform = `rotateY(${x * 22}deg) rotateX(${-y * 18}deg)`;
            });
            target.addEventListener('pointerleave', () => { inner.style.transform = ''; });
        });
    }

    // 7) زر "اطلب" في جدول الأسعار: يفتح قائمة اختيار الفرع برسالة جاهزة باسم المادة
    document.querySelectorAll('[data-order]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const choices = document.querySelectorAll('.wa__choice');
            if (!choices.length || !waToggle) return;
            e.preventDefault();
            e.stopPropagation();
            choices.forEach((a) => {
                const url = new URL(a.href);
                url.searchParams.set('text', btn.dataset.order);
                a.href = url.toString();
            });
            waPanel.hidden = false;
            waToggle.setAttribute('aria-expanded', 'true');
        });
    });

    // 8) خريطة "مناطق تغطيتنا": الضغط على محافظة يفتح بطاقتها، والبطاقة المفتوحة تُبرز محافظتها على الخريطة
    const govCards = document.querySelectorAll('[data-gov]');
    if (govCards.length) {
        const regionsOf = (id) => document.querySelectorAll('[data-gov-link="' + id + '"]');
        const highlight = () => {
            document.querySelectorAll('[data-gov-link]').forEach((r) => r.classList.remove('is-active'));
            govCards.forEach((card) => { if (card.open) regionsOf(card.id).forEach((r) => r.classList.add('is-active')); });
        };
        govCards.forEach((card) => {
            card.addEventListener('toggle', () => {
                // محافظة واحدة مفتوحة في كل مرة (للمتصفحات القديمة أيضاً)
                if (card.open) govCards.forEach((other) => { if (other !== card) other.open = false; });
                highlight();
            });
        });
        document.querySelectorAll('[data-gov-link]').forEach((region) => {
            region.addEventListener('click', (e) => {
                const card = document.getElementById(region.dataset.govLink);
                if (!card) return;
                e.preventDefault();
                card.open = true;
                highlight();
                card.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest' });
            });
        });
        // رابط مباشر لمحافظة: /coverage#gov-2
        const fromHash = location.hash ? document.getElementById(location.hash.slice(1)) : null;
        if (fromHash && fromHash.matches('[data-gov]')) fromHash.open = true;
        highlight();
    }

    // 9) الخط الزمني في صفحة "من نحن": الخط الذهبي يمتلئ مع التمرير (بدون JS يبقى ممتلئاً)
    const storyLine = document.querySelector('[data-story-line]');
    if (storyLine && !reduceMotion) {
        const fillStory = () => {
            const r = storyLine.getBoundingClientRect();
            const progress = (window.innerHeight * 0.75 - r.top) / r.height;
            storyLine.style.setProperty('--story', Math.min(1, Math.max(0, progress)).toFixed(3));
        };
        fillStory();
        window.addEventListener('scroll', fillStory, { passive: true });
        window.addEventListener('resize', fillStory);
        window.addEventListener('beforeprint', () => storyLine.style.setProperty('--story', '1'));
    }

    // 10) شارة "مفتوح الآن / مغلق الآن": تُحدَّث كل دقيقة حسب توقيت سوريا
    const openBadges = document.querySelectorAll('[data-open-badge]');
    if (openBadges.length) {
        const dayNumbers = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };
        const syriaClock = new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Damascus', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
        const refreshBadges = () => {
            const parts = Object.fromEntries(syriaClock.formatToParts(new Date()).map((p) => [p.type, p.value]));
            const day = dayNumbers[parts.weekday];
            const time = parts.hour + ':' + parts.minute;
            openBadges.forEach((badge) => {
                const isOpen = badge.dataset.days.split(',').map(Number).includes(day)
                    && time >= badge.dataset.open && time < badge.dataset.close;
                badge.classList.toggle('is-open', isOpen);
                badge.querySelector('[data-open-label]').textContent = isOpen ? 'مفتوح الآن' : 'مغلق الآن';
            });
        };
        refreshBadges();
        setInterval(refreshBadges, 60000);
    }

    // 11) أشرطة الأزرار التي تُسحب أفقياً: تلاشٍ على الطرف ما دام هناك أزرار مخفية
    document.querySelectorAll('[data-scroll-fade]').forEach((bar) => {
        const update = () => {
            const hidden = bar.scrollWidth - bar.clientWidth - Math.abs(bar.scrollLeft);
            bar.classList.toggle('is-fading', hidden > 2);
        };
        update();
        bar.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
    });
})();
