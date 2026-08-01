<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
ini_set('default_socket_timeout', 10);


class Email extends BaseConfig
{
    public string $fromEmail  = 'quinquin141005@gmail.com';
    public string $fromName   = 'Manga7';
    public string $recipients = '';

    public string $userAgent = 'CodeIgniter';
    public string $protocol = 'smtp';
    public string $mailPath = '/usr/sbin/sendmail';

    // Cấu hình SMTP
    public string $SMTPHost = 'smtp.gmail.com';
    public string $SMTPUser = 'quinquin141005@gmail.com';
    public string $SMTPPass = 'idbx wymg fowl wrsv';  // App password Gmail
    public int    $SMTPPort = 587;
    public int    $SMTPTimeout = 10;
    public bool   $SMTPKeepAlive = false;
    public string $SMTPCrypto = 'tls';
    public bool   $wordWrap = true;
    public int    $wrapChars = 76;
    public string $mailType = 'html';
    public string $charset = 'UTF-8';
    public bool   $validate = false;
    public int    $priority = 3;
    public string $CRLF = "\r\n";
    public string $newline = "\r\n";
    public bool   $BCCBatchMode = false;
    public int    $BCCBatchSize = 200;
    public bool   $DSN = false;
}
