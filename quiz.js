/**
 * Multi-step quiz: next/prev, progress bar, countdown timer.
 */
(function () {
    var shell = document.querySelector("[data-quiz-shell]");
    var form = document.querySelector("[data-quiz-form]");
    if (!shell || !form) return;

    var steps = Array.prototype.slice.call(form.querySelectorAll("[data-quiz-step]"));
    if (steps.length === 0) return;

    var fill = shell.querySelector("[data-progress-fill]");
    var currentEl = shell.querySelector("[data-progress-current]");
    var total = steps.length;
    var idx = 0;
    var timeExpired = false;

    var limitSec = parseInt(shell.getAttribute("data-quiz-time-limit") || "480", 10);
    if (isNaN(limitSec) || limitSec < 60) limitSec = 480;

    var timeHidden = form.querySelector("[data-quiz-time-elapsed]");
    var timeRemainEl = shell.querySelector("[data-quiz-timer-remain]");
    var timeBar = shell.querySelector("[data-quiz-timer-bar]");
    var startMs = Date.now();
    var tickTimer = null;

    function pad2(n) {
        return n < 10 ? "0" + n : String(n);
    }

    function formatRemain(sec) {
        sec = Math.max(0, sec);
        var m = Math.floor(sec / 60);
        var s = sec % 60;
        return m + ":" + pad2(s);
    }

    function setElapsedHidden() {
        if (!timeHidden) return;
        var elapsed = Math.floor((Date.now() - startMs) / 1000);
        if (elapsed > limitSec + 5) elapsed = limitSec + 5;
        timeHidden.value = String(Math.max(0, elapsed));
    }

    function tick() {
        var elapsed = Math.floor((Date.now() - startMs) / 1000);
        var remain = limitSec - elapsed;
        if (remain < 0) remain = 0;
        if (timeRemainEl) timeRemainEl.textContent = formatRemain(remain);
        if (timeBar) timeBar.style.width = limitSec ? (remain / limitSec) * 100 + "%" : "0%";
        setElapsedHidden();
        if (remain <= 0 && !timeExpired) {
            timeExpired = true;
            if (tickTimer !== null) clearInterval(tickTimer);
            if (timeRemainEl) timeRemainEl.setAttribute("aria-live", "assertive");
            form.requestSubmit();
        }
    }

    tick();
    tickTimer = window.setInterval(tick, 1000);

    function show(i) {
        idx = Math.max(0, Math.min(i, total - 1));
        steps.forEach(function (el, j) {
            el.classList.toggle("is-active", j === idx);
        });
        var pct = total ? ((idx + 1) / total) * 100 : 0;
        if (fill) fill.style.width = pct + "%";
        if (currentEl) currentEl.textContent = String(idx + 1);
    }

    form.addEventListener("click", function (e) {
        var t = e.target;
        if (!(t instanceof HTMLElement)) return;

        if (t.hasAttribute("data-quiz-next")) {
            e.preventDefault();
            var step = steps[idx];
            var chosen = step.querySelector('input[type="radio"]:checked');
            if (!chosen) {
                step.classList.add("quiz-step--shake");
                window.setTimeout(function () {
                    step.classList.remove("quiz-step--shake");
                }, 400);
                return;
            }
            show(idx + 1);
        }

        if (t.hasAttribute("data-quiz-prev")) {
            e.preventDefault();
            show(idx - 1);
        }
    });

    form.addEventListener("submit", function (e) {
        setElapsedHidden();

        if (timeExpired) {
            if (tickTimer !== null) {
                clearInterval(tickTimer);
                tickTimer = null;
            }
            return;
        }

        var ok = true;
        steps.forEach(function (step) {
            if (!step.querySelector('input[type="radio"]:checked')) ok = false;
        });
        if (!ok) {
            e.preventDefault();
            var miss = -1;
            for (var k = 0; k < steps.length; k++) {
                if (!steps[k].querySelector('input[type="radio"]:checked')) {
                    miss = k;
                    break;
                }
            }
            if (miss >= 0) show(miss);
            return;
        }

        if (tickTimer !== null) {
            clearInterval(tickTimer);
            tickTimer = null;
        }
    });

    show(0);
})();
