(function () {
    function closeAll(exceptItem) {
        document.querySelectorAll('.credits-nav-item.is-open').forEach(function (item) {
            if (item !== exceptItem) {
                item.classList.remove('is-open');
                var trigger = item.querySelector('.credits-trigger');
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('.credits-trigger');
        var close = event.target.closest('.credits-close');
        var creditsItem = event.target.closest('.credits-nav-item');

        if (trigger && creditsItem) {
            event.preventDefault();
            var willOpen = !creditsItem.classList.contains('is-open');
            closeAll(creditsItem);
            creditsItem.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            return;
        }

        if (close && creditsItem) {
            event.preventDefault();
            creditsItem.classList.remove('is-open');
            var closeTrigger = creditsItem.querySelector('.credits-trigger');
            if (closeTrigger) {
                closeTrigger.setAttribute('aria-expanded', 'false');
            }
            return;
        }

        if (!creditsItem) {
            closeAll(null);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAll(null);
        }
    });
})();
