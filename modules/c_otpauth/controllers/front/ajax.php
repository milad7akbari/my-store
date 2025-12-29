<?php
/**
 * Controller for c_otpauth module
 */
class c_otpauthajaxModuleFrontController  extends ModuleFrontController
{
    public $ssl = false;
    public $ajax = true;

    public function displayAjax()
    {
        $action = Tools::getValue('action');
        header('Content-Type: application/json');

        switch ($action) {
            case 'send_otp':
                $this->sendOtp();
                break;
            case 'verify_otp':
                $this->verifyOtp();
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid Action']);
        }
        exit;
    }

    protected function sendOtp()
    {
        $mobile = Tools::getValue('mobile');

        // Validation for Mobile (Iran Format)
        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {
            echo json_encode(['success' => false, 'message' => $this->module->l('Invalid mobile number format.', 'ajax')]);
            return;
        }

        $code = rand(10000, 99999);
        $code = 12345;
        $now = date('Y-m-d H:i:s');

        // Insert into DB
        $db = Db::getInstance();
        $db->insert('c_otpauth', [
            'mobile' => pSQL($mobile),
            'code' => pSQL($code),
            'used' => 0,
            'date_add' => $now,
            'date_upd' => $now,
        ]);

        // *** INTEGRATION POINT: SEND SMS HERE ***
        // Example: SmsPanel::send($mobile, $code);

        // Log code to PrestaShop Logs for debugging without SMS panel
        PrestaShopLogger::addLog("OTP Code for $mobile: $code", 1, null, 'COtpAuth', 1);

        echo json_encode(['success' => true, 'message' => $this->module->l('Verification code sent.', 'ajax')]);
    }

    protected function verifyOtp()
    {
        $mobile = Tools::getValue('mobile');
        $code = Tools::getValue('code');

        if (!$mobile || !$code || strlen($code) !== 5) {
            echo json_encode(['success' => false, 'message' => $this->module->l('Incomplete data provided.', 'ajax')]);
            return;
        }

        // Check DB: Valid Code + Not Used + Not Expired (2 mins)
        $sql = new DbQuery();
        $sql->select('id_otp');
        $sql->from('c_otpauth');
        $sql->where("mobile = '" . pSQL($mobile) . "'");
        $sql->where("code = '" . pSQL($code) . "'");
        $sql->where("used = 0");
        $sql->where("date_add >= DATE_SUB(NOW(), INTERVAL 2 MINUTE)");
        $sql->orderBy('id_otp DESC');

        $result = Db::getInstance()->getRow($sql);

        if (!$result) {
            echo json_encode(['success' => false, 'message' => $this->module->l('Invalid or expired code.', 'ajax')]);
            return;
        }

        // Mark as Used
        Db::getInstance()->update(
            'c_otpauth',
            ['used' => 1, 'date_upd' => date('Y-m-d H:i:s')],
            'id_otp = ' . (int)$result['id_otp']
        );

        $this->authenticateUser($mobile);
    }
    protected function authenticateUser($mobile)
    {
        $db = Db::getInstance();

        $sql = "SELECT id_customer FROM " . _DB_PREFIX_ . "customer_mobile WHERE mobile = '" . pSQL($mobile) . "'";
        $id_customer = (int)$db->getValue($sql);

        if ($id_customer > 0) {
            $customer = new Customer($id_customer);
        } else {
            $customer = new Customer();
            $customer->firstname = 'کاربر';
            $customer->lastname = 'گرامی';
            $customer->email = $mobile . '@otp.login';
            $customer->passwd = Tools::encrypt(Tools::passwdGen(8));
            $customer->is_guest = 0;
            $customer->active = 1;

            if ($customer->add()) {
                $db->insert('customer_mobile', [
                    'id_customer' => (int)$customer->id,
                    'mobile' => pSQL($mobile),
                    'date_add' => date('Y-m-d H:i:s'),
                    'date_upd' => date('Y-m-d H:i:s'),
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => $this->module->l('Registration error.')]);
                return;
            }
        }

        if (Validate::isLoadedObject($customer)) {
            $this->context->updateCustomer($customer);
            Hook::exec('actionAuthentication', ['customer' => $this->context->customer]);
            CartRule::autoAddToCart($this->context);

            echo json_encode([
                'success' => true,
                'redirect' => $this->context->link->getPageLink('my-account')
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => $this->module->l('Authentication failed.')]);
        }
    }

}