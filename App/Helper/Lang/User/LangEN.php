<?php
namespace App\Helper\Lang\User;
class LangEN implements \App\Helper\Lang\UserIF {
    public function logIn(): string
    {
        return "Log In";
    }
    public function logInTitle(): string
    {
        return "Log In your account";
    }

    public function logInUsername(): string
    {
        return "Enter your username";
    }

    public function logInPassword(): string
    {
        return "Enter your password";
    }

    public function logInForgetPwBtn(): string
    {
        return "Forget password";
    }

    public function logInTransRegisterTitle(): string
    {
        return "If you don't have an account, register a new account with one click";
    }

    public function register(): string
    {
        return "Register";
    }

    public function registerStep1(): string
    {
        return "Account Info";
    }

    public function registerStep2(): string
    {
        return "Personal Info";
    }

    public function registerStep3(): string
    {
        return "Authentication";
    }

    public function registerGreeting1(): string
    {
        return "Welcome to LightVison";
    }

    public function registerGreeting2(): string
    {
        return "Please fill in the following information.";
    }

    public function registerGreeting3(): string
    {
        return "If you already have an account, please ";
    }

    public function registerGreeting4(): string
    {
        return "Log In here.";
    }

    public function registerUsername(): string
    {
        return "Username ";
    }

    public function registerPassword(): string
    {
        return "Password ";
    }

    public function registerRepeatPw(): string
    {
        return "Password Repeat ";
    }

    public function fullName(): string
    {
        return "Full name";
    }

    public function gender(): string
    {
        return "Gender";
    }

    public function genderF(): string
    {
        return "Female";
    }

    public function genderM(): string
    {
        return "Male";
    }

    public function birthday(): string
    {
        return "Birthday";
    }

    public function phoneNumber(): string
    {
        return "Phone number";
    }

    public function emailUser(): string
    {
        return "Email";
    }

    public function addressUser(): string
    {
        return "Address";
    }

    public function registerCaptchaPreface(): string
    {
        return "Enter the authentication code correctly and agree to the terms of use to complete the member registration process.";
    }

    public function registerCaptchaPlaceholder(): string
    {
        return "Enter the authentication code";
    }

    public function registerAcceptCondition(): string
    {
        return "I have read and agree to ";
    }

    public function registerCondition(): string
    {
        return "the terms of use";
    }

    public function registerCancelBtn(): string
    {
        return "Previous";
    }

    public function registerNextBtn(): string
    {
        return "Next";
    }

    public function profilePublicPage(): string
    {
        return "Public profile page";
    }

    public function profileRole(): string
    {
        return "Role";
    }

    public function participationTime(): string
    {
        return "Participation time";
    }

    public function profileEdit(): string
    {
        return "Edit Profile";
    }

    public function profileChangeThePw(): string
    {
        return "Change the password";
    }

    public function profileOldPw(): string
    {
        return "Old password";
    }

    public function profileNewPw(): string
    {
        return "New password";
    }

    public function profileUpdateBtn(): string
    {
        return "Update";
    }

    public function publicPageLastAccessTime(): string
    {
        return "Last access time";
    }

    public function ProfileNotFound1(): string
    {
        return "No public member information found.";
    }

    public function ProfileNotFound2(): string
    {
        return "Maybe the URL information is incorrect, or the user has turned off public mode.";
    }

    public function ProfileNotFound3(): string
    {
        return "Return";
    }

    public function ProfileNotFound4(): string
    {
        return "Home page";
    }

    public function resetPw(): string
    {
        return "Reset password"; 
    }

    public function resetPwHi(): string
    {
        return "Hello";
    }

    public function resetPwGreeting1(): string
    {
        return "Your password reset information has been confirmed.";
    }

    public function resetPwGreeting2(): string
    {
        return "You can create a new password to continue using.";
    }

    public function resetPwNewPw(): string
    {
        return "Enter your new password";
    }

    public function resetPwNewPwRepeat(): string
    {
        return "Repeat Password";
    }

    public function resetPwOKBtn(): string
    {
        return "Ok";
    }

    public function resetSuccessful(): string
    {
        return "Your password was successfully changed.";
    }
    public function resetMoveToLogin(): string
    {
        return "Go to login page";
    }
}