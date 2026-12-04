function switchRecoveryTab(mode) {
    const isPin = mode === 'pin';
    const panelPin = document.getElementById('panelPin');
    const panelSupport = document.getElementById('panelSupport');
    const tabPinBtn = document.getElementById('tabPinBtn');
    const tabSupportBtn = document.getElementById('tabSupportBtn');
    if (panelPin) panelPin.style.display = isPin ? 'block' : 'none';
    if (panelSupport) panelSupport.style.display = isPin ? 'none' : 'block';
    if (tabPinBtn) tabPinBtn.classList.toggle('active', isPin);
    if (tabSupportBtn) tabSupportBtn.classList.toggle('active', !isPin);
}

(function initForgotPasswordPolling() {
    const mainEl = document.getElementById('forgotPasswordMain');
    if (!mainEl) return;
    const isActive = mainEl.getAttribute('data-poll-active') === '1';
    const statusUrl = mainEl.getAttribute('data-poll-url');
    if (!isActive || !statusUrl) return;

    const timer = setInterval(function () {
        fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data && data.approved && data.redirect_url) {
                    clearInterval(timer);
                    window.location.href = data.redirect_url;
                }
            })
            .catch(function () {});
    }, 3500);
})();
