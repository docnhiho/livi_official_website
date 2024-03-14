<?php
namespace App\Helper\Lang;
interface UserIF{
    public function logIn(): string;
    public function logInTitle(): string;
    public function logInUsername(): string;
    public function logInPassword(): string;
    public function logInForgetPwBtn(): string;
    public function logInTransRegisterTitle(): string;

    public function register(): string;
    public function registerStep1(): string;
    public function registerStep2(): string;
    public function registerStep3(): string;
    public function registerGreeting1(): string;
    public function registerGreeting2(): string;
    public function registerGreeting3(): string;
    public function registerGreeting4(): string;
    public function registerUsername(): string;
    public function registerPassword(): string;
    public function registerRepeatPw(): string;
    public function fullName(): string;
    public function gender(): string;
    public function genderF(): string;
    public function genderM(): string;
    public function birthday(): string;
    public function phoneNumber(): string;
    public function emailUser(): string;
    public function addressUser(): string;
    public function registerCaptchaPreface(): string;
    public function registerCaptchaPlaceholder(): string;
    public function registerAcceptCondition(): string;
    public function registerCondition(): string;
    public function registerCancelBtn(): string;
    public function registerNextBtn(): string;

    public function profilePublicPage(): string;
    public function profileRole(): string;
    public function participationTime(): string;
    public function profileEdit(): string;
    public function profileChangeThePw(): string;
    public function profileOldPw(): string;
    public function profileNewPw(): string;
    public function profileUpdateBtn(): string;
    public function publicPageLastAccessTime(): string;
    public function ProfileNotFound1(): string;
    public function ProfileNotFound2(): string;
    public function ProfileNotFound3(): string;
    public function ProfileNotFound4(): string;
    public function resetPw(): string;
    public function resetPwHi(): string;
    public function resetPwGreeting1(): string;
    public function resetPwGreeting2(): string;
    public function resetPwNewPw(): string;
    public function resetPwNewPwRepeat(): string;
    public function resetPwOKBtn(): string;
    public function resetSuccessful(): string;
    public function resetMoveToLogin(): string;



}