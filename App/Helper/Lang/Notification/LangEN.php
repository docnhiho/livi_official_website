<?php
namespace App\Helper\Lang\Notification;
class LangEN implements \App\Helper\Lang\NotificationIF {

    public function anErrorOccurred(): string
    {
        return "An error occurred! ";
    }

    public function tryAgainLater(): string
    {
        return "Please try again later.";
    }

    public function anErrorOccurredFull(): string
    {
        return "An error occurred, please try again later!";
    }

    public function userModeGenderMale(): string
    {
        return "Male";
    }
    public function userModeGenderFemale(): string
    {
        return "Female";
    }
    public function userModeRoleMember(): string
    {
        return "Member";
    }

    public function userModeRoleCollaborator(): string
    {
        return "Collaborator";
    }

    public function userModeRoleAdmin(): string
    {
        return "Admin";
    }
    public function userModeStatusLocked(): string
    {
        return "Locked";
    }
    public function userModeStatusAvailable(): string
    {
        return "Available";
    }
    public function userModeUsernameExisted(): string
    {
        return "Username already exists";
    }

    public function userModeAccountIncorrect(): string
    {
        return "Username or password is incorrect";
    }

    public function userModeEmailExisted(): string
    {
        return "Email already exists";
    }

    public function resetPwEmailNoExist(): string
    {
        return "There is no user associated with the email address";
    }

    public function resetPwRequestBeSentBefore(): string
    {
        return "Password reset information has been previously created, please check your email again, or try again later.";
    }

    public function resetPwRequestNotFound(): string
    {
        return "Password reset information not found!";
    }

    public function resetPwRequestOverTime(): string
    {
        return "Password reset time has expired, please try again later.";
    }

    public function resetPwIncorrectToken(): string
    {
        return "The authentication code is incorrect, please check the information again!";
    }

    public function resetPwUserNotFound(): string
    {
        return "User information not found!";
    }

    public function addForm(): string
    {
        return "Create new item Form";
    }

    public function editForm(): string
    {
        return "Edit Form";
    }

    public function deleteConfirm(): string
    {
        return "Delete Confirm";
    }

    public function deletedSuccessfully(): string
    {
        return "Deleted successfully";
    }

    public function addedSuccessfully(): string
    {
        return "Added successfully";
    }

    public function updatedSuccessfully(): string
    {
        return "Update successful";
    }

    public function deleteFailed(): string
    {
        return "Delete failed";
    }

    public function addFailed(): string
    {
        return "New add failed";
    }

    public function updateFailed(): string
    {
        return "Update failed";
    }

    public function userControllerEnterOldPw(): string
    {
        return "To change your password, please enter your old password";
    }

    public function userControllerOldPwIncorrect(): string
    {
        return "The old password is incorrect.";
    }

    public function userControllerRepeatPwIncorrect(): string
    {
        return "Repeated password is incorrect";
    }

    public function userControllerLoginToUpdateAvatar(): string
    {
        return "Please log in to update your avatar";
    }

    public function userAPIInfoSentSuccessfully(): string
    {
        return "Information sent successfully";
    }

    public function userAPIUnableToSendInfo(): string
    {
        return "Unable to send information";
    }

    public function userAPIUnableToSendAuthenticationInfo(): string
    {
        return "Unable to send authentication information";
    }

    public function registeredSuccessful(): string
    {
        return "Successful account registration";
    }

    public function registerFailed(): string
    {
        return "Account registration failed!";
    }

    public function securityIncorrect(): string
    {
        return "Security code is incorrect!";
    }

    public function loggedInSuccessful(): string
    {
        return "Log in to your account successfully";
    }

    public function logInFailed(): string
    {
        return "Account login failed!";
    }
}