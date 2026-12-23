<?php
namespace RA;

use RA\MailSenderJob;

class MailSender
{
    //lang is the recipient's: the mail is written in it, also when a worker sends it later.
    //without one it's in the language of whoever runs the job
    public static function run($Mail, $to, $params, $lang = null) {
        if ( !$to ) {
            return;
        }

        \Queue::push(new MailSenderJob([
            'to' => $to,
            'Mail' => (new $Mail($params))->locale($lang),
        ]));
    }

    public static function send($Mail, $to, $params, $lang = null) {
        self::run($Mail, $to, $params, $lang);
    }
}
