<?php

namespace App\Model;

class UserModel extends \App\Base\Model implements \App\Base\Model\Part\AvataIF {

    use \App\Base\Model\Part\AvataTrait;

    /* /////////////////////////    Enum values    ////////////////////////// */
    const VALUE_GENDER__MALE = 1;
    const VALUE_GENDER__FEMALE = 2;
    // ---------------------
    const VALUE_ROLE__USER = 1;
    const VALUE_ROLE__ASSISTANT = 2;
    const VALUE_ROLE__ADMIN = 3;
    // ---------------------
    const VALUE_LOCK__NO = 0;
    const VALUE_LOCK__YES = 1;

    /* /////////////////////////    Main logic     ////////////////////////// */
    public \App\Base\Model\Field\NumberField $fieldId;
    public \App\Base\Model\Field\StringField $fieldFbToken;
    public \App\Base\Model\Field\StringField $fieldUsername;
    public \App\Base\Model\Field\StringField $fieldPassword;
    public \App\Base\Model\Field\StringField $fieldName;
    public \App\Base\Model\Field\StringField $fieldNameSearch;
    public \App\Base\Model\Field\NumberField $fieldGender;
    public \App\Base\Model\Field\StringField $fieldBirthday;
    public \App\Base\Model\Field\StringField $fieldPhone;
    public \App\Base\Model\Field\StringField $fieldEmail;
    public \App\Base\Model\Field\NumberField $fieldProvineCode;
    public \App\Base\Model\Field\StringField $fieldAddress;
    public \App\Base\Model\Field\NumberField $fieldTimeCreate;
    public \App\Base\Model\Field\NumberField $fieldTimeOnline;
    public \App\Base\Model\Field\NumberField $fieldRole;
    public \App\Base\Model\Field\NumberField $fieldLock;

    public function __construct() {
        parent::__construct();
        $this->fieldId = $this->sf::number('id', 'ID người dùng')
            ->setIsPrimary(true)
            ->setAutoIncrement(true)
            ->setNullAble(false)
            ->createField();

        $this->fieldFbToken = $this->sf::string('m_fb_token', 'Facebook token đăng nhập')
            ->setMaxLength(100)
            ->createField();

        $this->fieldUsername = $this->sf::string('m_username', 'Tên đăng nhập')
            ->setMaxLength(50)
            ->createField();

        $this->fieldPassword = $this->sf::string('m_password', 'Mật khẩu')
            ->setMaxLength(200)
            ->createField();

        $this->fieldName = $this->sf::string('m_name', 'Tên hiển thị')
            ->setNullAble(false)
            ->setMaxLength(200)
            ->createField();

        $this->fieldNameSearch = $this->sf::string('m_name_search', 'Tên hiển thị (tìm kiếm)')
            ->setMaxLength(100)
            ->createField();

        $this->fieldGender = $this->sf::number('m_gender', 'Giới tính')
            ->setNullAble(false)
            ->setEnum([
                self::VALUE_GENDER__MALE   => "nam",
                self::VALUE_GENDER__FEMALE => "nữ"
            ])
            ->createField();

        $this->fieldBirthday = $this->sf::string('m_birthday', 'Ngày sinh')
            ->setMaxLength(30)
            ->createField();

        $this->fieldPhone = $this->sf::string('m_phone', 'Số điện thoại')
            ->setMaxLength(20)
            ->createField();

        $this->fieldEmail = $this->sf::string('m_email', 'Email')
            ->setMaxLength(50)
            ->createField();

        $this->fieldProvineCode = $this->sf::number('m_province_code', 'Tỉnh / Thành phố')
            ->createField();

        $this->fieldAddress = $this->sf::string('m_address', 'Địa chỉ')
            ->setMaxLength(100)
            ->createField();

        $this->fieldTimeCreate = $this->sf::number('m_time_create', 'Thời gian đăng ký')
            ->createField();

        $this->fieldTimeOnline = $this->sf::number('m_time_online', 'Online lần cuối')
            ->createField();

        $this->fieldRole = $this->sf::number('m_role', 'Phân quyền')
            ->setNullAble(false)
            ->setEnum([
                self::VALUE_ROLE__USER      => "Thành viên",
                self::VALUE_ROLE__ASSISTANT => "Cộng tác viên",
                self::VALUE_ROLE__ADMIN     => "Quản trị viên"
            ])
            ->createField();

        $this->fieldLock = $this->sf::number('m_lock', 'Khóa người dùng')
            ->setEnum([
                self::VALUE_LOCK__NO  => "Không khóa",
                self::VALUE_LOCK__YES => "Đã khóa"
            ])
            ->createField();
    }

    /**
     * {@inheritDoc}
     */
    public static function getTableName(): string {
        return 'user';
    }

    protected function beforeAdd(array &$errors = []): bool {
        // Check duplicate user
        if ($this->isDuplicateUserName()) {
            $errors[$this->fieldUsername->schema()->name][] = 'Username đã tồn tại';
            return false;
        }

        if ($this->isDuplicateEmail()) {
            $errors[$this->fieldUsername->schema()->name][] = 'Email đã tồn tại';
            return false;
        }
        // encrypt password
        $this->fieldPassword->setValue(sha1($this->fieldPassword->getValue()));

        // For name search
        $this->setFieldNameSearch();

        return true;
    }

    protected function beforeUpdate(array &$errors = []): bool {
        // If change email > check new email is duplicate
        $oldUser = $this->findOne($errors, [$this->fieldId]);
        if (!$oldUser->isEmpty()) {
            if ($oldUser->fieldEmail->getValue() != $this->fieldEmail->getValue()) {
                if ($this->isDuplicateEmail()) {
                    $errors[$this->fieldUsername->schema()->name][] = 'Email đã tồn tại';
                    return false;
                }
            }
        }

        // For name search
        $this->setFieldNameSearch();

        // For password
        if ($this->fieldPassword->isSettedValue()) {
            $this->fieldPassword->setValue(sha1($this->fieldPassword->getValue()));
        }

        return true;
    }

    public function isPasswordCorrect(string $plainPassword): bool{
        $errors = [];
        $userModel = $this->findOne($errors, [$this->fieldId]);
        if ($userModel->isEmpty()){
            return false;
        }
        return sha1($plainPassword) == $userModel->fieldPassword->getValue();
    }

    public function resetPassword($password, &$errors = []): bool {
        $this->fieldPassword->setValue($password);
        return parent::update($errors);
    }

    public function list(): array {
        $list = $this->db
            ->reset()
            ->get();

        foreach ($list as $key => $value) {
            unset($list[$key][$this->fieldFbToken->schema()->name]);
            unset($list[$key][$this->fieldPassword->schema()->name]);
        }

        return $list;
    }

    public function login(array &$errors = []): bool {
        // encrypt password
        $this->fieldPassword->setValue(sha1($this->fieldPassword->getValue()));
        $userModel = $this->findOne($errors, [
            $this->fieldUsername,
            $this->fieldPassword
        ]);

        if ($userModel->isEmpty()) {
            if ($this->db->getErrorText() != '') {
                $errors['dbError'] = [$this->db->getErrorText()];
            } else {
                $errors['usernameOrPassword'] = ['Tên đăng nhập hoặc mật khẩu không đúng'];
            }

            return false;
        } else {
            $this->bindFrom($userModel);
            $this->fieldPassword->unsetValue();
            // Update last logged in time
            $this->fieldTimeOnline->setValue(time());
            $temp = [];
            $this->update($temp, [
                $this->fieldTimeOnline
            ]);
        }
        return true;
    }

    protected function getAvataDefault(): string {
        return 'assets/img/default/user.png';
    }

    public function getAvataByGender(string $avata) {
        if ($avata == $this->getAvataDefault()) {
            if ($this->fieldGender->getValue() == self::VALUE_GENDER__MALE) {
                return 'assets/img/default/user-male.jpg';
            }
            if ($this->fieldGender->getValue() == self::VALUE_GENDER__FEMALE) {
                return 'assets/img/default/user-female.jpg';
            }
        }
        return $avata;
    }

    protected function getAvataFolder(): string {
        return 'upload/img/user/original/';
    }

    protected function getAvataFolderVirtual(): string {
        return '';
    }

    protected function getAvataThumbConfig(): array {
        return [
            'verysmall' => array('path' => "upload/img/user/verysmall/", 'width' => 100, 'height' => 100),
            'small'     => array('path' => "upload/img/user/small/", 'width' => 200, 'height' => 200),
            'medium'    => array('path' => "upload/img/user/medium/", 'width' => 600, 'height' => 600),
            'large'     => array('path' => "upload/img/user/large/", 'width' => 900, 'height' => 900),
        ];
    }

    protected function getAvataThumbQuality(): int {
        return 80;
    }

    ///////////////////////// For internal use only ////////////////////////////
    private function setFieldNameSearch(): void {
        if ($this->fieldName->isSettedValue()) {
            $nameSearch = $this->calcFulltextSearch($this->fieldName->getValue());
            $this->fieldNameSearch->setValue($nameSearch);
        }
    }

    private function isDuplicateUserName(): bool {
        $user = $this->db->reset()->where([
            $this->fieldUsername->schema()->name => $this->fieldUsername->getValue()
        ])->get();

        if (empty($user)) {
            return false;
        }
        return true;
    }

    private function isDuplicateEmail(): bool {
        if ($this->fieldEmail->getValue() === '') {
            return false;
        }
        $user = $this->db
            ->reset()
            ->where([
                $this->fieldEmail->schema()->name => $this->fieldEmail->getValue()
            ])
            ->get();

        if (empty($user)) {
            return false;
        }
        return true;
    }

}
