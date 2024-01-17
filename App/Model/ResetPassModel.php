<?php

namespace App\Model;

use App\Model\UserModel as UserModel;

class ResetPassModel extends \App\Base\Model {

    public \App\Base\Model\Field\NumberField $fieldId;
    public \App\Base\Model\Field\NumberField $fieldIdUser;
    public \App\Base\Model\Field\StringField $fieldToken;
    public \App\Base\Model\Field\NumberField $fieldTime;
    public \App\Base\Model\Field\NumberField $fieldNumcheck;

    public function __construct() {
        parent::__construct();
        $this->fieldId = $this->sf::number('id', 'ID quên mật khẩu')
            ->setIsPrimary(true)
            ->setAutoIncrement(true)
            ->createField();

        $this->fieldIdUser = $this->sf::number('m_id_user', 'ID người dùng')
            ->createField();

        $this->fieldToken = $this->sf::string('m_token', 'Reset token')
            ->setMaxLength(256)
            ->createField();

        $this->fieldTime = $this->sf::number('m_time', 'Thời gian')
            ->createField();

        $this->fieldNumcheck = $this->sf::number('m_numcheck', 'Số lần thực hiện kiểm tra')
            ->createField();
    }

    public function createInfo(UserModel &$userModel, string $email = '', &$errors = [], &$token = '', ): bool {
        // Get user information
        $userModel->fieldEmail->setValue($email);
        $userModel = $userModel->findOne();
        if ($userModel->isEmpty()) {
            $errors = ['There is no user associated with the email address'];
            return false;
        }
        // Check if exists information before
        $resetPassModel = new ResetPassModel();
        $resetPassModel->fieldIdUser->setValue($userModel->fieldId->getValue());
        $resetPassModel = $resetPassModel->findOne();

        if (!$resetPassModel->isEmpty()) {
            $errors = ['Password reset information has been previously created, please check your email again, or try again later.'];
            return false;
        }

        // Create record
        $code = $this->genCode();
        $token = $this->encryptCode($code);

        $this->fieldIdUser->setValue($userModel->fieldId->getValue());
        $this->fieldToken->setValue($token);
        $this->fieldTime->setValue(time());
        if (!$this->add()) {
            $errors = ['An error occurred, please try again later!'];
            return false;
        }

        return true;
    }

    public function checkInfo(&$errors): UserModel{
        $userModel = new UserModel();
        // Check record exist
        $resetPass = $this->findOne($errors, [$this->fieldIdUser]);
        if ($resetPass->isEmpty()){
            $errors = ['Password reset information not found!'];
            return $userModel;
        }
        $token = $this->fieldToken->getValue();
        $this->bindFrom($resetPass);

        // Check time is in 1 hour
        if (time() - $this->fieldTime->getValue() > 60 * 60){
            $errors = ['The password reset deadline has passed, please try again!'];
            $this->delete();
            return $userModel;
        }

        // Check token is correct
        if ($token != $this->fieldToken->getValue()){
            $errors = ['The authentication code is incorrect, please check the information again!'];
            if ($this->fieldNumcheck->getValue() >= 3){
                $this->delete();
            } else{
                $this->fieldNumcheck->setValue($this->fieldNumcheck->getValue() + 1);
                $temp = [];
                $this->update($temp, [
                    $this->fieldNumcheck
                ]);
            }
            return $userModel;
        }

        // Check information of user relative
        $userModel->fieldId->setValue($this->fieldIdUser->getValue());
        $userModel = $userModel->findOne();
        if ($userModel->isEmpty()){
            $errors = ['User information not found!'];
            $this->delete();
            return $userModel;
        }

        return $userModel;
    }

    public function updatePass($password, &$errors = []): bool{
        // Update password for user
        $userModel = new UserModel();
        $userModel->fieldId->setValue($this->fieldIdUser->getValue());
        if ($userModel->resetPassword($password, $errors) == false){
            return false;
        }
        // Delete record
        $this->delete();
        return true;
    }

    public static function getTableName(): string {
        return 'reset_pass';
    }



    // For internal use ONLY
    private function genCode(): string {
        $array = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "A", "B", "C", "E", "F", "H"];
        $keys = array_rand($array, 6);
        $result = [];
        foreach ($keys as $key) {
            $result[] = $array[$key];
        }
        return implode('', $result);
    }

    private function encryptCode(string $code = ''): string {
        return sha1($code);
    }
}