<?php
/* ==== Repris tel quel de l'ancien index.php (lecture du .env + formulaire de contact) ====
   Seuls les chemins vers .env et stockage.php ont été adaptés (ce fichier est dans inc/).
   admin.php et stockage.php lisent toujours la même base data/messages.sqlite. */
/* ==== Chargement du fichier .env (secrets) ====
   Aucune dépendance externe (pas de Composer) : on lit .env à la main et on
   pose chaque valeur dans $_ENV / getenv(), pour que ça marche pareil en
   local et une fois hébergé (Hostinger ou autre). Le fichier .env doit être
   placé à côté de index.php et ne doit jamais être commité sur Git. */
function orzeta_charger_env($chemin) {
    if (!is_readable($chemin)) { return; }
    foreach (file($chemin, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $ligne) {
        $ligne = trim($ligne);
        if ($ligne === '' || $ligne[0] === '#' || strpos($ligne, '=') === false) { continue; }
        list($cle, $valeur) = explode('=', $ligne, 2);
        $cle = trim($cle);
        $valeur = trim($valeur);
        // retire les guillemets englobants ("Site Orzeta" -> Site Orzeta)
        if (strlen($valeur) >= 2 && (
            ($valeur[0] === '"' && substr($valeur, -1) === '"') ||
            ($valeur[0] === "'" && substr($valeur, -1) === "'")
        )) {
            $valeur = substr($valeur, 1, -1);
        }
        if ($cle === '') { continue; }
        $GLOBALS['ORZETA_ENV'][$cle] = $valeur;
        $_ENV[$cle] = $valeur;
        if (function_exists('putenv')) { @putenv($cle . '=' . $valeur); }
    }
}

/** Lit une valeur du .env. Marche même si l'hébergeur (ex : InfinityFree) désactive putenv()/getenv(). */
if (!function_exists('orzeta_env')) {
    function orzeta_env($cle) {
        if (isset($GLOBALS['ORZETA_ENV'][$cle])) { return $GLOBALS['ORZETA_ENV'][$cle]; }
        if (isset($_ENV[$cle])) { return $_ENV[$cle]; }
        $v = function_exists('getenv') ? @getenv($cle) : false;
        return $v === false ? false : $v;
    }
}
orzeta_charger_env(dirname(__DIR__) . '/.env');
// Stockage des messages du formulaire (base SQLite dans data/)
if (is_readable(dirname(__DIR__) . '/stockage.php')) { require_once dirname(__DIR__) . '/stockage.php'; }

/* ==== Traitement du formulaire de contact (envoi d'email réel via SMTP) ====
   Fonctionne pareil en local et en hébergement (Hostinger), car l'envoi passe
   directement par le serveur SMTP indiqué ci-dessous, sans dépendre d'un
   serveur mail installé sur la machine (contrairement à mail()).
   Toutes les valeurs sensibles viennent maintenant du fichier .env. */
$CONTACT_TO_EMAIL   = orzeta_env('CONTACT_TO_EMAIL') ?: 'aminelahmer1999@gmail.com'; // destinataire par défaut (en production : CONTACT_TO_EMAIL=contact@orzeta.com dans .env)
$SMTP_HOST          = orzeta_env('SMTP_HOST') ?: 'smtp.gmail.com';
$SMTP_PORT          = (int) (orzeta_env('SMTP_PORT') ?: 587); // STARTTLS
$SMTP_USER          = orzeta_env('SMTP_USER') ?: '';
$SMTP_PASS          = orzeta_env('SMTP_PASS') ?: ''; // mot de passe d'application Gmail (16 caractères, sans espaces)
$SMTP_FROM_NAME     = orzeta_env('SMTP_FROM_NAME') ?: 'Site Orzeta';
// Méthode d'envoi : "smtp" (Gmail ou autre serveur, idéal en local) ou "mail"
// (fonction mail() de l'hébergeur — recommandé chez OVH, sans boîte mail à créer).
$MAIL_METHOD        = strtolower(orzeta_env('MAIL_METHOD') ?: 'smtp');
// Adresse d'expéditeur utilisée avec "mail" : doit être sur le domaine du site (ex : noreply@orzeta.com).
$MAIL_FROM          = orzeta_env('MAIL_FROM') ?: $SMTP_USER;

/**
 * Envoi via la fonction mail() de l'hébergeur (OVH, Hostinger...).
 * Chez OVH, l'adresse From doit appartenir au domaine rattaché à l'hébergement.
 */
function phpSendMail($fromEmail, $fromName, $toEmail, $subject, $body, $replyTo) {
    if (!function_exists('mail')) {
        return ['success' => false, 'error' => "La fonction mail() n'est pas disponible sur ce serveur."];
    }
    $proprete = function ($v) { return str_replace(["\r", "\n"], '', $v); };
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $encodedName    = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
    $headers  = 'From: ' . $encodedName . ' <' . $proprete($fromEmail) . ">\r\n";
    $headers .= 'Reply-To: ' . $proprete($replyTo) . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit";
    $ok = @mail($proprete($toEmail), $encodedSubject, $body, $headers, '-f' . $proprete($fromEmail));
    return $ok ? ['success' => true, 'error' => '']
               : ['success' => false, 'error' => "mail() a refusé l'envoi (vérifie que MAIL_FROM est bien une adresse @ton-domaine)."];
}

/**
 * Envoie un email via SMTP (STARTTLS + AUTH LOGIN), sans dépendance externe.
 * Retourne ['success' => bool, 'error' => string].
 */
function smtpSendMail($host, $port, $user, $pass, $fromEmail, $fromName, $toEmail, $subject, $body, $replyTo) {
    // 1er essai : le port configuré (587 = STARTTLS, 465 = SSL direct).
    // Si la connexion sécurisée échoue sur 587 (antivirus, réseau, pare-feu...),
    // on retente automatiquement en SSL direct sur le port 465.
    $essais = [[(int) $port, ((int) $port === 465) ? 'ssl' : 'starttls']];
    if ((int) $port !== 465) { $essais[] = [465, 'ssl']; }

    $erreurs = [];
    foreach ($essais as $essai) {
        list($p, $mode) = $essai;
        $res = smtpTentative($host, $p, $mode, $user, $pass, $fromEmail, $fromName, $toEmail, $subject, $body, $replyTo);
        if ($res['success']) { return $res; }
        $erreurs[] = "[port $p / $mode] " . $res['error'];
        // Mauvais identifiants ou message refusé : inutile de retenter sur un autre port.
        if ($res['etape'] !== 'connexion' && $res['etape'] !== 'tls') { break; }
    }
    return ['success' => false, 'error' => implode(' | ', $erreurs)];
}

function smtpTentative($host, $port, $mode, $user, $pass, $fromEmail, $fromName, $toEmail, $subject, $body, $replyTo) {
    $readResponse = function ($socket) {
        $data = '';
        while (($line = fgets($socket, 515)) !== false) {
            $data .= $line;
            // Une réponse SMTP se termine par une ligne "CODE ESPACE ..." (pas de tiret après le code).
            if (isset($line[3]) && $line[3] === ' ') { break; }
        }
        return $data;
    };
    $echec = function ($etape, $msg, $socket = null) {
        if ($socket) { @fclose($socket); }
        return ['success' => false, 'etape' => $etape, 'error' => $msg];
    };

    // Options TLS : vérification du certificat activée (sécurité).
    // Si PHP ne trouve pas les certificats racines (fréquent sous Windows),
    // on peut indiquer le fichier cacert.pem via SMTP_CAFILE dans .env.
    $ssl = ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host, 'SNI_enabled' => true];
    // Dépannage LOCAL uniquement : SMTP_VERIFY_SSL=false désactive la vérification du certificat
    // (utile si un antivirus intercepte la connexion sous Windows). Ignoré sur un vrai serveur.
    $enLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
    if ($enLocal && strtolower((string) orzeta_env('SMTP_VERIFY_SSL')) === 'false') {
        $ssl['verify_peer'] = false;
        $ssl['verify_peer_name'] = false;
    }
    $cafile = orzeta_env('SMTP_CAFILE');
    if (!$cafile) {
        $infoCafile = ' [SMTP_CAFILE non défini dans .env]';
    } elseif (is_readable($cafile)) {
        $ssl['cafile'] = $cafile;
        $infoCafile = " [cacert.pem bien chargé depuis $cafile -> la cause est donc probablement l'antivirus]";
    } else {
        $infoCafile = " [SMTP_CAFILE=$cafile INTROUVABLE : vérifie le chemin et le nom exact du fichier]";
    }
    $contexte = stream_context_create(['ssl' => $ssl]);

    // Capture le vrai message d'erreur OpenSSL (sinon il est perdu).
    $dernierAvertissement = '';
    set_error_handler(function ($no, $str) use (&$dernierAvertissement) { $dernierAvertissement = $str; return true; });

    $errno = 0; $errstr = '';
    $prefixe = ($mode === 'ssl') ? 'ssl' : 'tcp';
    $socket = stream_socket_client("$prefixe://$host:$port", $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $contexte);
    if (!$socket) {
        restore_error_handler();
        $detail = trim($errstr . ' ' . $dernierAvertissement);
        return $echec(($mode === 'ssl' && stripos($detail, 'SSL') !== false) ? 'tls' : 'connexion',
            "Connexion SMTP impossible ($detail).");
    }
    stream_set_timeout($socket, 15);

    $banniere = $readResponse($socket);
    if (strpos($banniere, '220') !== 0) {
        restore_error_handler();
        return $echec('connexion', 'Bannière SMTP inattendue : ' . trim($banniere), $socket);
    }

    fwrite($socket, "EHLO orzeta-site\r\n");
    $readResponse($socket);

    if ($mode === 'starttls') {
        fwrite($socket, "STARTTLS\r\n");
        $rep = $readResponse($socket);
        if (strpos($rep, '220') !== 0) {
            restore_error_handler();
            return $echec('tls', 'Le serveur a refusé STARTTLS : ' . trim($rep), $socket);
        }
        $methodes = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) { $methodes |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT; }
        if (!stream_socket_enable_crypto($socket, true, $methodes)) {
            restore_error_handler();
            $detail = $dernierAvertissement;
            while ($e = openssl_error_string()) { $detail .= ' ' . $e; }
            $conseil = (stripos($detail, 'certificate verify failed') !== false)
                ? ' -> PHP ne trouve pas les certificats racines (cacert.pem) OU un antivirus intercepte la connexion.'
                : '';
            return $echec('tls', "Impossible d'établir une connexion sécurisée (TLS). Détail : " . trim($detail) . $conseil . $infoCafile, $socket);
        }
        fwrite($socket, "EHLO orzeta-site\r\n");
        $readResponse($socket);
    }
    restore_error_handler();

    fwrite($socket, "AUTH LOGIN\r\n");
    $readResponse($socket);
    fwrite($socket, base64_encode($user) . "\r\n");
    $readResponse($socket);
    fwrite($socket, base64_encode($pass) . "\r\n");
    $authResp = $readResponse($socket);
    if (strpos($authResp, '235') !== 0) {
        return $echec('auth', "Authentification SMTP refusée. Vérifie l'adresse et le mot de passe d'application.", $socket);
    }

    fwrite($socket, "MAIL FROM:<$fromEmail>\r\n");
    $readResponse($socket);

    fwrite($socket, "RCPT TO:<$toEmail>\r\n");
    $rcptResp = $readResponse($socket);
    if (strpos($rcptResp, '250') !== 0 && strpos($rcptResp, '251') !== 0) {
        return $echec('envoi', "Le serveur SMTP a refusé le destinataire.", $socket);
    }

    fwrite($socket, "DATA\r\n");
    $readResponse($socket);

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $headers  = "From: $fromName <$fromEmail>\r\n";
    $headers .= "To: <$toEmail>\r\n";
    $headers .= "Reply-To: " . str_replace(["\r", "\n"], '', $replyTo) . "\r\n";
    $headers .= "Subject: $encodedSubject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "\r\n";

    // Doubler les points en début de ligne (échappement SMTP standard).
    $escapedBody = preg_replace('/^\./m', '..', $body);

    fwrite($socket, $headers . $escapedBody . "\r\n.\r\n");
    $dataResp = $readResponse($socket);

    fwrite($socket, "QUIT\r\n");
    $readResponse($socket);
    fclose($socket);

    if (strpos($dataResp, '250') !== 0) {
        return ['success' => false, 'etape' => 'envoi', 'error' => "Le serveur mail a refusé le message."];
    }
    return ['success' => true, 'etape' => 'ok', 'error' => ''];
}

// Longueur d'un texte en caractères (fonctionne même si l'extension mbstring est absente)
function orzeta_len($t) { return function_exists('mb_strlen') ? mb_strlen($t, 'UTF-8') : (int) preg_match_all('/./us', $t); }

$contactSuccess = false;
$contactError = '';
$isAjaxContact = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['orzeta_contact'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $TYPES_CONTACT = ['particulier' => 'Particulier', 'distributeur' => 'Distributeur / importateur', 'restaurant' => 'Restaurant & hôtel', 'epicerie' => 'Épicerie fine', 'cadeaux' => "Cadeaux d'entreprise", 'autre' => 'Autre'];
    $typeContact = $TYPES_CONTACT[$_POST['type_contact'] ?? ''] ?? '';
    $typeAutre = trim(str_replace(["\r", "\n"], ' ', $_POST['type_contact_autre'] ?? ''));
    if (($_POST['type_contact'] ?? '') === 'autre') {
        if ($typeAutre === '' || orzeta_len($typeAutre) > 60) { $typeContact = ''; }
        else { $typeContact = 'Autre : ' . $typeAutre; }
    }
    $honeypot = trim($_POST['website'] ?? ''); // champ piège anti-spam, doit rester vide

    if ($honeypot !== '') {
        // Probable robot : on affiche un succès factice sans envoyer d'email.
        $contactSuccess = true;
    } elseif ($typeContact === '' || $name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
              || orzeta_len($name) > 80 || orzeta_len($subject) > 120 || orzeta_len($message) < 10 || orzeta_len($message) > 2000) {
        $contactError = "Merci de remplir tous les champs obligatoires avec une adresse email valide.";
    } else {
        $mailSubject = 'Nouveau message du site Orzeta [' . $typeContact . ']' . ($subject !== '' ? ' — ' . $subject : '');
        $body = "Type de contact : $typeContact\n"
              . "Nom : $name\n"
              . "Email : $email\n"
              . "Sujet : " . ($subject !== '' ? $subject : '(non précisé)') . "\n\n"
              . "Message :\n$message\n";

        // 1) on enregistre d'abord le message dans la base (il est gardé même si le mail échoue)
        $idMessage = function_exists('orzeta_enregistrer_message')
            ? orzeta_enregistrer_message($typeContact, $name, $email, $subject, $message) : 0;

        // 2) puis on envoie le mail de notification
        if ($MAIL_METHOD === 'mail') {
            $result = phpSendMail($MAIL_FROM, $SMTP_FROM_NAME, $CONTACT_TO_EMAIL, $mailSubject, $body, $email);
        } else {
            $result = smtpSendMail(
                $SMTP_HOST, $SMTP_PORT, $SMTP_USER, $SMTP_PASS,
                $SMTP_USER, $SMTP_FROM_NAME, $CONTACT_TO_EMAIL,
                $mailSubject, $body, $email
            );
            // Filet de sécurité en ligne : si le SMTP est refusé par l'hébergeur,
            // on retente avec la fonction mail() du serveur (expéditeur = adresse du domaine).
            $surServeur = !in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
            if (!$result['success'] && $surServeur && function_exists('mail')) {
                error_log('Orzeta : SMTP en échec (' . $result['error'] . '), nouvel essai avec mail().');
                $result = phpSendMail($MAIL_FROM ?: $SMTP_USER, $SMTP_FROM_NAME, $CONTACT_TO_EMAIL, $mailSubject, $body, $email);
            }
        }

        if ($idMessage) { orzeta_marquer_mail_envoye($idMessage, $result['success']); }
        if (!$result['success']) {
            error_log('Orzeta contact form SMTP error: ' . $result['error']);
        }
        // Succès si le message est parti par mail OU s'il est bien enregistré dans la base
        if ($result['success'] || $idMessage) {
            $contactSuccess = true;
        } else {
            $contactError = "Une erreur est survenue lors de l'envoi. Merci de réessayer, ou de nous contacter directement par email.";
        }
    }

    if ($isAjaxContact) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $contactSuccess, 'error' => $contactError]);
        exit;
    }
}

