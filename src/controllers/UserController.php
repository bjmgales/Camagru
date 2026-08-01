<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../bootstrap.php';

class UserController
{
    private User $_user;

    public function __construct(User $user)
    {
        $this->_user = $user;
    }
    ####################### PUBLIC #########################

    public function register()
    {
        $valid = $this->_validate_fields();
        if (!$valid[SUCCESS]) {
            error_response(422, $valid[ERROR]);
            exit;
        }
        $this->_user->save();
        success_response([SUCCESS => true, MESSAGE => TOKEN_SENT]);
        exit;
    }

    public function retrieve()
    {
        $user_data = $this->_user->retrieve_from_db();
        if (!$user_data) {
            error_response(401, LOGIN_FAILURE);
            exit;
        }
        $row = $user_data[0];
        if (!password_verify($this->_user->get_password(), $row[PASSWORD_HASH])) {
            error_response(401, WRONG_PASSWORD);
            exit;
        }
        if (!$row[IS_VERIFIED]) {
            error_response(403, NOT_VERIFIED);
            exit;
        }
        session_regenerate_id(true);
        $_SESSION[USER_ID] = (int) $row[ID];
        $_SESSION[EMAIL] = $row[EMAIL];
        $_SESSION[USERNAME] = $row[USERNAME];
        success_response([SUCCESS => true]);
        exit;
    }
    ####################### PRIVATE #########################


    private function _validate_fields(): array
    {
        if (!filter_var($this->_user->get_mail(), FILTER_VALIDATE_EMAIL)) {
            return [SUCCESS => false, ERROR => EMAIL_INVALID];
        } else if (!preg_match(USERNAME_REGEXP, $this->_user->get_username())) {
            return [SUCCESS => false, ERROR => USERNAME_INVALID];
        } else if (!preg_match(PASSWORD_REGEXP, $this->_user->get_password())) {
            return [SUCCESS => false, ERROR => PASSWORD_INVALID];
        } else if ($this->_user->exists()) {
            return [SUCCESS => false, ERROR => DUPLICATE_USER];
        }

        return [SUCCESS => true];
    }
}
