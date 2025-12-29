document.addEventListener("DOMContentLoaded", function() {
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const inputMobile = document.getElementById('input-mobile');
    const inputCode = document.getElementById('input-code');
    const displayNumber = document.getElementById('display-number');
    const btnSend = document.getElementById('btn-send-code');
    const btnVerify = document.getElementById('btn-verify');
    const btnEdit = document.getElementById('btn-edit-number');
    const btnResend = document.getElementById('btn-resend');
    const errorBox = document.getElementById('js-error-box');
    const timerBox = document.getElementById('timer-box');
    const countdownSpan = document.getElementById('countdown');

    if (!step1) return; // Exit if form not found

    let timerInterval;

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.style.display = 'block';
    }
    function hideError() { errorBox.style.display = 'none'; }

    function toggleLoading(btn, isLoading) {
        if (isLoading) {
            btn.classList.add('btn-loading');
            btn.disabled = true;
        } else {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
        }
    }

    function startTimer() {
        let timeLeft = 120;
        timerBox.style.display = 'block';
        btnResend.style.display = 'none';
        countdownSpan.textContent = timeLeft;
        clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            timeLeft--;
            countdownSpan.textContent = timeLeft;
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerBox.style.display = 'none';
                btnResend.style.display = 'block';
                btnResend.disabled = false;
            }
        }, 1000);
    }

    btnSend.addEventListener('click', function() {
        const mobile = inputMobile.value.trim();
        hideError();
        if (!/^09[0-9]{9}$/.test(mobile)) {
            showError(cOtpLang.invalid_mobile);
            return;
        }
        toggleLoading(btnSend, true);
        const urlSeparator = cOtpUrl.includes('?') ? '&' : '?';
        fetch(cOtpUrl + urlSeparator + 'action=send_otp&mobile=' + mobile)
            .then(res => res.json())
            .then(data => {
                toggleLoading(btnSend, false);
                if (data.success) {
                    displayNumber.textContent = mobile;
                    step1.classList.remove('step-visible');
                    step1.classList.add('step-hidden');
                    step2.classList.remove('step-hidden');
                    step2.classList.add('step-visible');
                    inputCode.focus();
                    startTimer();
                } else {
                    showError(data.message);
                }
            }).catch(() => { toggleLoading(btnSend, false); showError(cOtpLang.network_error); });
    });

    btnVerify.addEventListener('click', function() {
        const mobile = inputMobile.value.trim();
        const code = inputCode.value.trim();
        hideError();
        if (code.length !== 5) { showError(cOtpLang.invalid_code); return; }

        toggleLoading(btnVerify, true);
        fetch(cOtpUrl + '&action=verify_otp&mobile=' + mobile + '&code=' + code)
            .then(res => res.json())
            .then(data => {
                if (data.success) window.location.href = data.redirect;
                else { toggleLoading(btnVerify, false); showError(data.message); }
            }).catch(() => { toggleLoading(btnVerify, false); showError(cOtpLang.network_error); });
    });

    btnEdit.addEventListener('click', function() {
        step2.classList.remove('step-visible'); step2.classList.add('step-hidden');
        step1.classList.remove('step-hidden'); step1.classList.add('step-visible');
        clearInterval(timerInterval); hideError();
    });

    btnResend.addEventListener('click', function() { btnSend.click(); });

    // Filters
    inputCode.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });
    inputMobile.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });
});