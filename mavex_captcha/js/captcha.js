(function () {
    'use strict';

    function initText(root) {
        if (root.dataset.mavexReady === '1') return;
        root.dataset.mavexReady = '1';
        var form = root.closest('form');
        if (!form) return;
        var image = root.querySelector('.mavex-captcha__image');
        var refresh = root.querySelector('[data-mavex-captcha-refresh]');
        var tokenField = form.querySelector('input[name="rand_num"]');
        var answer = form.querySelector('input[name="code_verify"]');
        if (!image || !refresh || !tokenField || !answer) return;

        refresh.addEventListener('click', function () {
            if (refresh.disabled) return;
            refresh.disabled = true;
            var body = new URLSearchParams();
            body.set('id', tokenField.value);
            fetch(root.getAttribute('data-refresh-url'), {
                method: 'POST', credentials: 'same-origin',
                headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest'},
                body: body.toString()
            }).then(function (response) {
                if (!response.ok) throw new Error('refresh_failed');
                return response.json();
            }).then(function (data) {
                if (!data || !data.token) throw new Error('invalid_response');
                tokenField.value = data.token;
                image.src = image.src.split('?')[0] + '?id=' + encodeURIComponent(data.token) + '&v=' + Date.now();
                answer.value = '';
                answer.focus();
            }).catch(function () {
                var help = root.querySelector('.mavex-captcha__help');
                if (help) help.textContent = (root.getAttribute('data-msg-refresh-failed') || '');
            }).finally(function () { refresh.disabled = false; });
        });
    }

    function initImage(root) {
        if (root.dataset.mavexReady === '1') return;
        root.dataset.mavexReady = '1';
        var form = root.closest('form');
        if (!form) return;
        var answer = form.querySelector('[data-mavex-captcha-answer]');
        var status = root.querySelector('.mavex-captcha__status');
        var selected = new Set();
        root.querySelectorAll('[data-tile-index]').forEach(function (tile) {
            tile.addEventListener('click', function () {
                var index = String(tile.getAttribute('data-tile-index'));
                if (selected.has(index)) {
                    selected.delete(index); tile.classList.remove('is-selected'); tile.setAttribute('aria-pressed', 'false');
                } else {
                    selected.add(index); tile.classList.add('is-selected'); tile.setAttribute('aria-pressed', 'true');
                }
                answer.value = Array.from(selected).sort(function (a, b) { return Number(a) - Number(b); }).join(',');
                status.textContent = selected.size ? (root.getAttribute('data-msg-selected') || '').replace('%d', selected.size) : (root.getAttribute('data-msg-status') || '');
            });
        });
        form.addEventListener('submit', function (event) {
            if (!answer.value) { event.preventDefault(); status.textContent = root.getAttribute('data-msg-required') || ''; root.classList.add('has-error'); }
        }, true);
    }

    function scan() {
        document.querySelectorAll('[data-mavex-captcha-text]').forEach(initText);
        document.querySelectorAll('[data-mavex-captcha]').forEach(initImage);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan);
    else scan();
})();
