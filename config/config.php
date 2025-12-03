<?php
/**
 * Config Automad
 *
 * Options SMTP :
 * - MAIL_METHOD: 'mail' ou 'smtp' (défaut PHP mail()).
 * - MAIL_FROM_ADDRESS / MAIL_FROM_NAME : expéditeur utilisé dans tous les e-mails.
 * - MAIL_SMTP_HOST / PORT / USERNAME / PASSWORD : serveur SMTP.
 * - MAIL_SMTP_SECURE : 'tls', 'ssl' ou '' (vide si connexion sans chiffrement).
 *
 * Si tu veux ajouter d’autres options (par ex. un champ `MAIL_REPLY_TO`), ajoute-les dans le JSON et rends-les disponibles dans `automad/src/System/Mail.php` ou au moment d’appeler `Mail::send()`.
 */ 
return <<< JSON
{
    "AM_ALLOWED_FILE_TYPES": "dmg, iso, rar, tar, zip, aiff, m4a, mp3, ogg, wav, ai, dxf, eps, gif, ico, jpg, jpeg, png, psd, svg, tga, tiff, avi, flv, mov, mp4, mpeg, css, js, md, pdf",
    "AM_CACHE_ENABLED": true,
    "AM_CACHE_LIFETIME": 43200,
    "AM_CACHE_MONITOR_DELAY": 120,
    "AM_DEBUG_ENABLED": false,
    "AM_FEED_ENABLED": true,
    "AM_FEED_FIELDS": "+hero, +main",
    "AM_FILE_GUI_TRANSLATION": "",
    "AM_HEADLESS_ENABLED": false
    , "MAIL_METHOD": "mail"
    , "MAIL_FROM_ADDRESS": "b.oussama@proxiweb.tn"
    , "MAIL_FROM_NAME": "Automad Site"
    , "MAIL_SMTP_HOST": "smtp.example.com"
    , "MAIL_SMTP_PORT": 587
    , "MAIL_SMTP_USERNAME": "smtp-user"
    , "MAIL_SMTP_PASSWORD": "smtp-password"
    , "MAIL_SMTP_SECURE": "tls"
}
JSON;
