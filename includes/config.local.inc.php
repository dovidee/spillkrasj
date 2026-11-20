<?php
// During production, put this file in .gitignore.

/**
 * Local settings for the site.
 *
 * @since 2.0.0
 */

// ------------------------------------ KEY ------------------------------------
// A random 256 bit key that signs the reset link with HMAC. Anyone who
// has it can forge links, so production needs a new one that is not in Git.
const SECRET_KEY = '33e33b51cff7c06430c532139a959aff5699e735d9847af35ff05b34cbf1dd43';

// ---------------------------------- ADDRESS ----------------------------------
// A forged Host header, "Host: evil.no", can give poisoned links for a
// new password. SITE_URL protects against this.
const SITE_URL = 'http://localhost/spillkrasj/';

const DATA_DIR = "C:\\ProgramData\\SpillKrasj";

const MAIL_REDIRECT_TO = "imaptest56@gmail.com";
// --------------------------------- DATABASE ----------------------------------
// app_user only has SELECT, INSERT, UPDATE, DELETE and CREATE on this one
// database. Never connect as root.
const DB_HOST = "localhost";
const DB_USER = "app_user";
const DB_PASS = "donotuseinproduction949";
const DB_NAME = "spillkrasj";
