<div id="otp-module-container" class="modern-otp-wrapper">
    <div class="otp-card">

        <div class="error-msg" id="js-error-box"></div>

        <div id="step-1" class="step-visible">
            <div class="otp-header">
                <h2>{l s='Login / Register' mod='c_otpauth'}</h2>
                <p>{l s='Enter your mobile number' mod='c_otpauth'}</p>
            </div>
            <div class="form-group">
                <input type="tel" id="input-mobile" class="custom-input" value="09398200979" placeholder="09xxxxxxxxx" dir="ltr" maxlength="11">
            </div>
            <button type="button" class="btn-otp" id="btn-send-code">
                <span>{l s='Get Code' mod='c_otpauth'}</span>
                <div class="spinner"></div>
            </button>
        </div>

        <div id="step-2" class="step-hidden">
            <div class="otp-header">
                <h2>{l s='Verify' mod='c_otpauth'}</h2>
            </div>
            <div class="number-badge">
                <span id="display-number">...</span>
                <span class="edit-icon" id="btn-edit-number">{l s='Edit' mod='c_otpauth'}</span>
            </div>
            <div class="form-group">
                <input type="text" inputmode="numeric" maxlength="5" id="input-code" value="12345" class="custom-input code-input" placeholder="- - - - -" autocomplete="one-time-code">
            </div>
            <button type="button" class="btn-otp" id="btn-verify">
                <span>{l s='Login' mod='c_otpauth'}</span>
                <div class="spinner"></div>
            </button>
            <div class="otp-actions-row">
                <span class="timer-text" id="timer-box">
                    <span id="countdown">120</span> {l s='seconds' mod='c_otpauth'}
                </span>
                <button type="button" class="btn-text" id="btn-resend" style="display:none;" disabled>
                    {l s='Resend Code' mod='c_otpauth'}
                </button>
            </div>
        </div>

    </div>
</div>