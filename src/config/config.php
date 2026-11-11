<?php

##################SQL#########################

    ### TABLES
    const USER_TABLE = 'users';
    const IMAGES_TABLE = 'images';
    const OVERLAYS_TABLE = 'overlays';
    const COMMENTS_TABLE = 'comments';
    const LIKES_TABLE = 'likes';

    ### COLS
    const ID = 'id';
    const USERNAME = 'username';
    const EMAIL = 'email';
    const PASSWORD_HASH = 'password_hash';
    const CREATED_AT = 'created_at';
    const TOKEN_HASH = 'token_hash';
    const TOKEN_CREATION_TIME = 'token_creation_time';
    const TOKEN_EXPIRES_AT = 'token_expires_at';
    const RESET_TOKEN_HASH = 'reset_token_hash';
    const RESET_TOKEN_EXPIRES_AT = 'reset_token_expires_at';
    const IS_VERIFIED = 'is_verified';
    const IS_DEFAULT = 'is_default';
    const USER_ID = 'user_id';
    const FILE_PATH = 'file_path';
    const IMAGE_ID = 'image_id';
    const CONTENT = 'content';
    const NOTIFY_ON_COMMENT = 'notify_on_comment';


############# RESPONSE KEYS ##############

    ## BASIC
    const SUCCESS = 'success';

    const ERROR = 'error';
    const MESSAGE = 'message';
    const AUTHENTICATED = "authenticated";
    const SERVER_ERROR = "SERVER_ERROR";
    const NOT_AUTHENTICATED = "NOT_AUTHENTICATED";
    const INVALID_CSRF = "INVALID_CSRF";
    const NOT_FOUND = "NOT_FOUND";
    const INVALID_REQUEST = "INVALID_REQUEST";

    ## SIGN UP
    const EMAIL_INVALID =  "EMAIL_INVALID";
    const USERNAME_INVALID =  "USERNAME_INVALID";
    const PASSWORD_INVALID = "PASSWORD_INVALID";
    const DUPLICATE_USER = "USER_ALREADY_EXIST";
    const TOKEN_SENT = "TOKEN_SENT";

    ## LOGIN
    const LOGIN_SUCCESS = "LOGIN_SUCCESS";
    const LOGIN_FAILURE = "LOGIN_FAILURE";
    const WRONG_PASSWORD = "WRONG_PASSWORD";
    const NOT_VERIFIED = "NOT_VERIFIED";

    ## USER VERIFICATION
    const EXPIRED_TOKEN = "EXPIRED_TOKEN";

    ## PASSWORD RESET
    const RESET_SENT = "RESET_SENT";

    ## EDITING
    const INVALID_IMAGE = "INVALID_IMAGE";
    const INVALID_OVERLAY = "INVALID_OVERLAY";
    const COMMENT_INVALID = "COMMENT_INVALID";

############# VALIDATION ##############

    const PASSWORD_REGEXP = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s])(?!.*\s).{8,72}$/';
    const USERNAME_REGEXP = '/^[A-Za-z0-9](?:[A-Za-z0-9_]{0,20}[A-Za-z0-9])$/';
    const GALLERY_PAGE_SIZE = 6;
    const MAX_COMMENT_LENGTH = 500;
    const MAX_IMAGE_BYTES = 8388608; // 8 MB
    const MAX_IMAGE_SIDE = 4096; // px, keeps GD under the memory limit
    const MAX_OVERLAYS = 10;

################ ENV #####################

define('GMAIL_USER', getenv('GMAIL_USER'));
define('GMAIL_PASS', getenv('GMAIL_PASS'));
define('APP_URL', getenv('APP_URL') ?: 'http://localhost:8080');
define('PUBLIC_DIR', realpath(__DIR__ . '/../public'));
