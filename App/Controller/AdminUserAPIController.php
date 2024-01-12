<?php

namespace App\Controller;

use App\Model\UserModel as UserModel;
use App\Helper\ApiResultUtil as ApiResult;

class AdminUserAPIController extends \App\Base\Controller\AdminAPIController {

    public function __construct() {
        parent::__construct();
        return $this;
    }

    public function index() {
        //
    }
    
    public function update() {
        $this->checkRole(UserModel::VALUE_ROLE__ASSISTANT);
        
        $this->api->msg = 'Cập nhật thành công';
        $userModel = new UserModel;
        $userModel->fieldId->setValue($this->rawJson['id']);
        $userModel->fieldRole->setValue($this->rawJson['role']);
        $errors = [];
        $ret = $userModel->update($errors, [
            $userModel->fieldRole
        ]);

        if ($ret !== true) {
            $this->api->setNG('Cập nhật không thành công');
            $this->api->data = [
                'errors' => $errors
            ];
        }

        echo $this->api->output();
    }
    
    public function lock() {
        $this->checkRole(UserModel::VALUE_ROLE__ASSISTANT);
        
        $this->api->msg = 'Khóa thành công';
        $userModel = new UserModel;
        $userModel->fieldId->setValue($this->rawJson['id']);
        $userModel->fieldLock->setValue(UserModel::VALUE_LOCK__YES);
        $errors = [];
        $ret = $userModel->update($errors, [
            $userModel->fieldLock
        ]);

        if ($ret !== true) {
            $this->api->setNG('Khóa không thành công');
            $this->api->data = [
                'errors' => $errors
            ];
        }

        echo $this->api->output();
    }
    
    public function unlock() {
        $this->checkRole(UserModel::VALUE_ROLE__ASSISTANT);
        
        $this->api->msg = 'Mở khóa thành công';
        $userModel = new UserModel;
        $userModel->fieldId->setValue($this->rawJson['id']);
        $userModel->fieldLock->setValue(UserModel::VALUE_LOCK__NO);
        $errors = [];
        $ret = $userModel->update($errors, [
            $userModel->fieldLock
        ]);

        if ($ret !== true) {
            $this->api->setNG('Mở khóa không thành công');
            $this->api->data = [
                'errors' => $errors
            ];
        }

        echo $this->api->output();
    }

    public function delete() {
        $this->checkRole(UserModel::VALUE_ROLE__ASSISTANT);
        
        $this->api->msg = 'Xóa thành công';
        $userModel = new UserModel;
        $userModel->fieldId->setValue($this->rawJson['id']);
        $errors = [];
        $ret = $userModel->delete($errors);

        if ($ret !== true) {
            $this->api->setNG('Xóa không thành công');
            $this->api->data = [
                'errors' => $errors
            ];
        }

        echo $this->api->output();
    }

    public function list() {
        $this->checkRole(UserModel::VALUE_ROLE__ASSISTANT);
        
        $this->api->msg = 'Tải danh sách thành công';
        $userModel = new UserModel;
        $this->api->data = $userModel->list();

        echo $this->api->output();
    }
    
}
