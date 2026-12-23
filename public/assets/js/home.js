/* Home page motion. Without JS, or with reduced motion on, every section shows its finished state. */
(function () {
    var root = document.getElementById('yd-home');
    if (!root || matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    root.classList.add('yd-anim');

    function onceVisible(el, amount, run) {
        var io = new IntersectionObserver(function (entries) {
            if (entries.some(function (e) { return e.isIntersecting; })) { io.disconnect(); run(); }
        }, { threshold: amount });
        io.observe(el);
    }

    function countTo(el, from, to, ms, suffix) {
        var start = performance.now(), run = (el._run = (el._run || 0) + 1);
        (function step(now) {
            if (el._run !== run) return;
            var t = Math.min(1, Math.max(0, (now - start) / ms));
            el.textContent = Math.round(from + (to - from) * t).toLocaleString('en-US') + (suffix || '');
            if (t < 1) requestAnimationFrame(step);
        })(start);
    }

    // Hero map
    var map = root.querySelector('.yd-map');
    onceVisible(map, 0.25, function () { map.classList.add('is-playing'); });

    // Numbers
    var numbers = root.querySelector('.yd-numbers');
    onceVisible(numbers, 0.4, function () {
        numbers.querySelectorAll('[data-count]').forEach(function (el) {
            countTo(el, 0, +el.dataset.count, 1100, el.dataset.suffix);
        });
    });

    // Typed search
    var typed = root.querySelector('[data-type]');
    onceVisible(typed, 1, function () {
        var words = typed.dataset.type.split('|'), w = 0, n = words[0].length, erasing = true;
        (function tick() {
            var wait = erasing ? 45 : 95;
            n += erasing ? -1 : 1;
            typed.textContent = words[w].slice(0, n);
            if (erasing && n === 0) { erasing = false; w = (w + 1) % words.length; wait = 250; }
            else if (!erasing && n === words[w].length) { erasing = true; wait = 2200; }
            setTimeout(tick, wait);
        })();
    });

    // 400 emails -> 40 replies -> 8 clients
    var math = root.querySelector('[data-math]'), replay = math.querySelector('[data-replay]');
    var nums = math.querySelectorAll('[data-n]'), timers = [];
    function arm() {
        timers.forEach(clearTimeout); timers = [];
        math.classList.remove('st-1', 'st-2', 'st-3');
        math.classList.add('is-armed');
        nums.forEach(function (b) { b._run = (b._run || 0) + 1; b.textContent = '0'; });
    }
    function play() {
        arm();
        math.offsetWidth; // restart transitions
        [[60, 1900], [2200, 700], [3300, 600]].forEach(function (s, i) {
            timers.push(setTimeout(function () {
                math.classList.add('st-' + (i + 1));
                countTo(nums[i], 0, +nums[i].dataset.n, s[1]);
            }, s[0]));
        });
    }
    arm();
    onceVisible(math.querySelector('.yd-dots'), 0.45, play);
    replay.hidden = false;
    replay.addEventListener('click', play);

    // Reviews: duplicate each set so the loop has no seam
    var reviews = root.querySelector('.yd-reviews'), pause = reviews.querySelector('[data-pause]');
    reviews.querySelectorAll('.yd-lane').forEach(function (lane) {
        var copy = lane.querySelector('.yd-set').cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        copy.querySelectorAll('img').forEach(function (i) { i.alt = ''; });
        lane.querySelector('.yd-track').appendChild(copy);
        lane.querySelectorAll('img').forEach(function (i) { i.loading = 'eager'; });
        lane.classList.add('is-moving');
    });
    pause.hidden = false;
    pause.addEventListener('click', function () {
        var paused = reviews.classList.toggle('is-paused');
        pause.textContent = paused ? 'Play reviews' : 'Pause reviews';
    });
})();
