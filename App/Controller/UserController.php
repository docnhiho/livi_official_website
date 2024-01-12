<?php

namespace App\Controller;

use App\Model\UserModel as UserModel;
use App\Model\ResetPassModel as ResetPassModel;
use App\Helper\InputUtil as Input;
use App\Helper\ApiResultUtil as ApiResult;
use App\Model\ProvinceCodeModel as ProvinceCodeModel;

class UserController extends \App\Base\Controller {

    public function index() {
        if ($this->userInfo == null) {
            $this->redirect("user/login");
        }
        $userId = $this->userInfo['id'];

        $view = new \App\View\User\Index();
        $view->currentUser = new UserModel();
        $view->currentUser->fieldId->setValue($userId);
        $view->currentUser = $view->currentUser->findOne();

        $provinceModel = new ProvinceCodeModel();
        $provinceModel->fieldCode->setOrder(\App\Base\DbIF::ORDER_ASC);
        $view->provinces = $provinceModel->find();
        $this->view($view);
    }

    public function register() {
        $view = new \App\View\User\Register();
        $capchaUtil = new \App\Helper\CapchaUtil();
        $sessionUtil = new \App\Helper\SessionUtil();
        $sessionUtil->set('register-capcha', $capchaUtil->code);
        $view->capchaImage = $capchaUtil->image;

        $provinceModel = new ProvinceCodeModel();
        $provinceModel->fieldCode->setOrder(\App\Base\DbIF::ORDER_ASC);
        $view->provinces = $provinceModel->find();
        $this->view($view);
    }

    public function login() {
        $view = new \App\View\User\LogIn();
        $this->view($view);
    }

    public function logout() {
        $sessionUtil = new \App\Helper\SessionUtil();
        $sessionUtil->remove('user-info');
        $this->redirect(\App\Config\Routes::getBaseUrl());
    }

    public function profile($id = '') {
        $id = (int)$id;
        $userModel = new UserModel();
        $userModel->fieldId->setValue($id);
        $userModel = $userModel->findOne();
        if ($userModel->isEmpty()) {
            $view = new \App\View\User\ProfileNotFound();
            $this->view($view);

        } else {
            $view = new \App\View\User\Profile();
            $view->profileUser = $userModel;
            $this->view($view);
        }
    }

    public function apiRegister() {
        $apiResult = new ApiResult(ApiResult::STATUS_OK, 'Đăng ký thành công');
        $rawJson = Input::rawJson();
        $capchaCode = $rawJson['capcha'];
        $sessionUtil = new \App\Helper\SessionUtil();
        if ($capchaCode == '' || $capchaCode !== $sessionUtil->get('register-capcha')) {
            $apiResult->status = ApiResult::STATUS_NG;
            $apiResult->msg = "Đăng ký không thành công!";
            $apiResult->data = [
                'errors' => [
                    'capcha' => [
                        'Mã bảo mật không chính xác!'
                    ]
                ]
            ];
        } else {
            $userModel = new UserModel();
            $userModel->fieldUsername->setValue($rawJson['username']);
            $userModel->fieldPassword->setValue($rawJson['password']);
            $userModel->fieldName->setValue($rawJson['name']);
            $userModel->fieldGender->setValue($rawJson['gender']);
            $userModel->fieldBirthday->setValue($rawJson['birthday']);
            $userModel->fieldPhone->setValue($rawJson['phone']);
            $userModel->fieldEmail->setValue($rawJson['email']);
            $userModel->fieldProvineCode->setValue($rawJson['provinceCode']);
            $userModel->fieldAddress->setValue($rawJson['address']);
            $userModel->fieldTimeCreate->setValue(time());
            $errors = [];
            $ret = $userModel->add($errors);

            if ($ret !== true) {
                $apiResult->status = ApiResult::STATUS_NG;
                $apiResult->msg = "Đăng ký không thành công";
                $apiResult->data = [
                    'errors' => $errors
                ];
            }
        }

        echo $apiResult->output();
    }

    public function apiLogin() {
        $apiResult = new ApiResult(ApiResult::STATUS_OK, "Đăng nhập thành công.");
        $user = new UserModel();
        $user->fieldUsername->setValue(Input::post('username'));
        $user->fieldPassword->setValue(Input::post('password'));
        $errors = [];
        $ret = $user->login($errors);

        if ($ret !== true) {
            $apiResult->status = ApiResult::STATUS_NG;
            $apiResult->msg = "Đăng nhập không thành công";
            $apiResult->data = [
                'errors' => $errors
            ];
        } else {
            // Set the logged in session
            $sessionUtil = new \App\Helper\SessionUtil();
            $sessionUtil->set('user-info', [
                'id'       => $user->fieldId->getValue(),
                'username' => $user->fieldUsername->getValue(),
                'name'     => $user->fieldName->getValue(),
                'role'     => $user->fieldRole->getValue(),
                'gender'   => $user->fieldGender->getValue(),
            ]);
        }
        echo $apiResult->output();
    }

    public function apiUpdate() {
        $apiResult = new ApiResult(ApiResult::STATUS_OK, 'Cập nhật thành công.');
        $rawJson = Input::rawJson();

        $userModel = new UserModel();
        $userModel->fieldId->setValue($rawJson['id']);
        $userModel->fieldName->setValue($rawJson['name']);
        $userModel->fieldGender->setValue((int)$rawJson['gender']);
        $userModel->fieldBirthday->setValue($rawJson['birthday']);
        $userModel->fieldPhone->setValue($rawJson['phone']);
        $userModel->fieldEmail->setValue($rawJson['email']);
        $userModel->fieldProvineCode->setValue($rawJson['provinceCode']);
        $userModel->fieldAddress->setValue($rawJson['address']);
        $errors = [];

        if (isset($rawJson['password']) && $rawJson['password'] != '') {
            if (!isset($rawJson['oldPassword'])){
                $errors['old_password'] = ['Để đổi mật khẩu, vui lòng nhập mật khẩu cũ'];

            } else if(!$userModel->isPasswordCorrect($rawJson['oldPassword'])){
                $errors['old_password'] = ['Mật khẩu cũ không đúng'];

            } else {
                $userModel->fieldPassword->setValue($rawJson['password']);
            }
        }

        if (empty($errors)){
            $userModel->update($errors);
        }

        if (!empty($errors)) {
            $apiResult->setNG("Cập nhật không thành công");
            $apiResult->data = [
                'errors' => $errors
            ];
        }

        echo $apiResult->output();
    }

    public function apiUpdateAvatar() {
        $apiResult = new ApiResult(ApiResult::STATUS_OK, 'Cập nhật thành công.');
        $rawJson = Input::rawJson();

        if (empty($this->userInfo)) {
            $apiResult->setNG("Vui lòng đăng nhập để cập nhật hình đại diện");
        } else {
            $userModel = new UserModel();
            $userModel->fieldId->setValue($this->userInfo['id']);
            $ret = $userModel->setAvataOriginal($rawJson['avatar']);

            if ($ret !== true) {
                $apiResult->setNG("Cập nhật không thành công");
            }
        }

        echo $apiResult->output();
    }

    public function resetPass($userId = -1, $token = '') {
        // Check information
        $resetPassModel = new ResetPassModel();
        $resetPassModel->fieldIdUser->setValue($userId);
        $resetPassModel->fieldToken->setValue($token);
        $errors = [];
        $userModel = $resetPassModel->checkInfo($errors);
        if ($userModel->isEmpty()) {
            $view = new \App\View\User\ResetPassError();
            $view->errors = $errors;
            $this->view($view);
            return false;
        }

        $errors = [];
        $isSubmit = Input::post('submit');
        if ($isSubmit !== null) {
            $password = Input::post('password');
            $repassword = Input::post('repassword');
            if ($password != $repassword) {
                $errors = ['Mật khẩu lặp lại không đúng!'];
            } else {
                $ret = $resetPassModel->updatePass($password, $errors);
                if ($ret) {
                    $view = new \App\View\User\ResetPassSuccess();
                    $view->user = $userModel;
                    $this->view($view);
                    return true;
                }
            }
        }

        $view = new \App\View\User\ResetPass();
        $view->user = $userModel;
        $view->errors = $errors;
        $this->view($view);
    }

}
