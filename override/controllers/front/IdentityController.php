<?php
// override/controllers/front/IdentityController.php
class IdentityController extends IdentityControllerCore
{
    public function postProcess()
    {
        // فقط وقتی فرم ارسال شده
        if (Tools::isSubmit('submitIdentity')) {
            $customer = $this->context->customer;
            $otp_auth = (bool)$this->context->cookie->otp_auth;

            // --- بخش اعتبارسنجی که مربوط به "رمز فعلی" است ---
            $old_passwd = trim(Tools::getValue('old_passwd'));
            $passwd = trim(Tools::getValue('passwd')); // new password if changing

            // اگر کاربر OTP-auth نشده، رفتار پیش‌فرض را اجرا کن (یعنی چک رمز)
            if (!$otp_auth) {
                if (!empty($old_passwd) && !$customer->checkPassword($old_passwd)) {
                    $this->errors[] = $this->trans('The password you entered is incorrect.', array(), 'Shop.Notifications.Error');
                }
            } else {
                // در صورت استفاده از OTP، می‌توانیم پرچم را مصرف کنیم (یک‌بار قابل استفاده)
                $this->context->cookie->otp_auth = 0;
                $this->context->cookie->write();
            }

            // سپس بقیهٔ منطق به‌روزرسانی مشتری را مثل سابق اجرا کن.
            // برای سادگی: می‌توانی فراخوانی متد والد را ادامه دهی:
            // اما مواظب باش که اگر والد دوباره چک رمز را انجام می‌دهد، باید از آن بلوک جلوگیری شود.
        }

        // اجازه بده ادامهٔ پردازش معمول اجرا شود
        parent::postProcess();
    }
}
