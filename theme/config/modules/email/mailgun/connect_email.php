<?php

/**
* This file contains settings for mailer connection
*
* @package Config
*/

$this->email_connection([
	"type" => "mailgun",
	"api-key" => "###EMAIL_MAILGUN_API_KEY###",
	"domain" => "###EMAIL_MAILGUN_DOMAIN###",
	"region" => "###EMAIL_MAILGUN_REGION###",
]);

