/**
 * ICE_QUIZ — light enhancements (focus, reduced motion).
 */
(function () {
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    if (reduceMotion.matches) {
        document.documentElement.style.scrollBehavior = "auto";
    }
})();
