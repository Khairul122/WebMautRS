<?php

define('APP_URL', 'http://localhost/WebMautRS');

// Brevo (Sendinblue) transactional email settings.
// Get your API key from https://app.brevo.com/settings/keys/api
define('BREVO_API_KEY', getenv('BREVO_API_KEY') ?: 'YOUR_BREVO_API_KEY');
define('BREVO_SENDER_EMAIL', 'no-reply@webmautrs.local');
define('BREVO_SENDER_NAME', 'Sistem Informasi Rumah Sakit');
