<?php
/**
 * ESGeneo Theme — functions.php
 * Handles: asset enqueuing, AJAX email sending, DB logging, admin panel
 */

defined( 'ABSPATH' ) || exit;

define( 'ESG_VER',        '1.0.1' );
define( 'ESG_ADMINS',     [ 'info@esgeneo.com', 'register@carbonfree.sk' ] );
define( 'ESG_RESEND_KEY', 're_A2nDam1P_CLf88YfZFuMH3cyBpBgSiAsv' );
define( 'ESG_FROM_EMAIL', 'info@esgeneo.com' );
define( 'ESG_FROM_NAME',  'ESGeneo' );

/* ═══════════════════════════════════════════════
   THEME SETUP
═══════════════════════════════════════════════ */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
} );

/* ═══════════════════════════════════════════════
   DB — vytvorí tabuľku pri aktivácii témy
═══════════════════════════════════════════════ */
add_action( 'after_switch_theme', 'esg_create_table' );
function esg_create_table() {
    global $wpdb;
    $table   = $wpdb->prefix . 'esg_submissions';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS {$table} (
        id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        firma      VARCHAR(255)     NOT NULL DEFAULT '',
        velkost    VARCHAR(30)      NOT NULL DEFAULT '',
        email      VARCHAR(255)     NOT NULL DEFAULT '',
        skore      TINYINT UNSIGNED NOT NULL DEFAULT 0,
        e_skore    TINYINT UNSIGNED NOT NULL DEFAULT 0,
        s_skore    TINYINT UNSIGNED NOT NULL DEFAULT 0,
        g_skore    TINYINT UNSIGNED NOT NULL DEFAULT 0,
        uroven     TINYINT UNSIGNED NOT NULL DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) {$charset};";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

/* ═══════════════════════════════════════════════
   ASSETS
═══════════════════════════════════════════════ */
add_action( 'wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();

    wp_enqueue_style(
        'esg-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap',
        [],
        null
    );
    wp_enqueue_style(  'esg-style',  $uri . '/assets/esg.css', [], ESG_VER );
    wp_enqueue_script( 'esg-script', $uri . '/assets/esg.js',  [], ESG_VER, true );
    wp_localize_script( 'esg-script', 'ESG_AJAX', [
        'url'   => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'esg_send_cert' ),
    ] );
} );

/* ═══════════════════════════════════════════════
   RESEND — HTTP API odosielač
═══════════════════════════════════════════════ */
function esg_resend_mail( $to, $subject, $html_body, $attachments = [] ) {
    $payload = [
        'from'    => ESG_FROM_NAME . ' <' . ESG_FROM_EMAIL . '>',
        'to'      => [ $to ],
        'subject' => $subject,
        'html'    => $html_body,
    ];
    if ( ! empty( $attachments ) ) {
        $payload['attachments'] = $attachments;
    }

    $response = wp_remote_post( 'https://api.resend.com/emails', [
        'timeout' => 20,
        'headers' => [
            'Authorization' => 'Bearer ' . ESG_RESEND_KEY,
            'Content-Type'  => 'application/json',
        ],
        'body' => wp_json_encode( $payload ),
    ] );

    if ( is_wp_error( $response ) ) {
        error_log( 'ESG Resend error: ' . $response->get_error_message() );
        return false;
    }

    $code = wp_remote_retrieve_response_code( $response );
    if ( $code !== 200 && $code !== 201 ) {
        error_log( 'ESG Resend HTTP ' . $code . ': ' . wp_remote_retrieve_body( $response ) );
        return false;
    }

    return true;
}

/* ═══════════════════════════════════════════════
   AJAX — odoslanie certifikátu
═══════════════════════════════════════════════ */
add_action( 'wp_ajax_nopriv_esg_send_cert', 'esg_ajax_send_cert' );
add_action( 'wp_ajax_esg_send_cert',        'esg_ajax_send_cert' );

function esg_ajax_send_cert() {
    check_ajax_referer( 'esg_send_cert', 'nonce' );

    $email   = sanitize_email(      wp_unslash( $_POST['email']   ?? '' ) );
    $firma   = sanitize_text_field( wp_unslash( $_POST['firma']   ?? '' ) );
    $velkost = sanitize_text_field( wp_unslash( $_POST['velkost'] ?? '' ) );
    $skore   = absint( $_POST['skore']   ?? 0 );
    $e_skore = absint( $_POST['e_skore'] ?? 0 );
    $s_skore = absint( $_POST['s_skore'] ?? 0 );
    $g_skore = absint( $_POST['g_skore'] ?? 0 );
    $uroven  = max( 1, min( 3, absint( $_POST['uroven'] ?? 1 ) ) );

    // Sanitize base64 PDF — keep only valid base64 chars, limit to 6 MB
    $pdf_b64 = preg_replace( '/[^A-Za-z0-9+\/=]/', '', wp_unslash( $_POST['pdf_b64'] ?? '' ) );
    if ( strlen( $pdf_b64 ) > 6 * 1024 * 1024 ) {
        $pdf_b64 = '';
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( 'Neplatný e-mail.' );
    }

    // ─── Uložiť do DB ───
    global $wpdb;
    $wpdb->insert(
        $wpdb->prefix . 'esg_submissions',
        compact( 'firma', 'velkost', 'email', 'skore', 'e_skore', 's_skore', 'g_skore', 'uroven' ),
        [ '%s', '%s', '%s', '%d', '%d', '%d', '%d', '%d' ]
    );

    $levels = [ 1 => 'Začiatok cesty', 2 => 'Na správnej ceste', 3 => 'Zodpovedná organizácia' ];
    $level_text = $levels[ $uroven ];

    // ─── Email používateľovi cez Resend (s PDF prílohou) ───
    $attachments = [];
    if ( ! empty( $pdf_b64 ) ) {
        $safe_name   = preg_replace( '/[^a-zA-Z0-9_-]/', '-', $firma );
        $attachments = [ [
            'filename' => 'ESG-Certifikat-' . $safe_name . '.pdf',
            'content'  => $pdf_b64,
        ] ];
    }
    esg_resend_mail(
        $email,
        'Váš ESG certifikát | ESGeneo × CarbonFree',
        esg_cert_email( $firma, $skore, $e_skore, $s_skore, $g_skore, $level_text ),
        $attachments
    );

    // ─── Notifikácia adminov cez Resend ───
    $admin_html = nl2br( esc_html(
        "Nové ESG hodnotenie\n\nFirma: {$firma}\nVeľkosť: {$velkost}\nEmail: {$email}\n"
        . "ESG: {$skore}%  |  E: {$e_skore}%  S: {$s_skore}%  G: {$g_skore}%\n"
        . "Úroveň: {$level_text}\nDátum: " . current_time( 'd.m.Y H:i' )
    ) );

    foreach ( ESG_ADMINS as $admin ) {
        esg_resend_mail(
            $admin,
            "Nové ESG hodnotenie: {$firma} ({$skore}%)",
            "<p style='font-family:Arial,sans-serif;font-size:14px;line-height:1.7'>{$admin_html}</p>"
        );
    }

    wp_send_json_success( 'OK' );
}

/* ═══════════════════════════════════════════════
   HTML EMAIL — certifikát
═══════════════════════════════════════════════ */
function esg_cert_email( $firma, $skore, $e, $s, $g, $level ) {
    $firma    = esc_html( $firma );
    $logo_url = get_template_directory_uri() . '/assets/cistelogo.png';
    $e_w      = round( $e / 100 * 200 );
    $s_w      = round( $s / 100 * 200 );
    $g_w      = round( $g / 100 * 200 );
    return <<<HTML
<!DOCTYPE html>
<html lang="sk">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:20px;background:#EEECEA;font-family:'Helvetica Neue',Arial,sans-serif">
<div style="max-width:540px;margin:0 auto">

  <!-- Certificate card -->
  <div style="background:linear-gradient(150deg,#002D10 0%,#004A1A 55%,#001F0B 100%);border-radius:20px 20px 0 0;padding:32px 28px 28px;position:relative;overflow:hidden">
    <!-- Deco -->
    <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;border:1.5px solid rgba(62,222,122,.1);pointer-events:none"></div>

    <!-- Logo row -->
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
      <img src="{$logo_url}" alt="CarbonFree" style="height:26px;width:auto;display:block">
      <span style="font-size:10px;font-weight:700;color:rgba(255,255,255,.4);letter-spacing:.08em;text-transform:uppercase">× ESGeneo</span>
    </div>

    <div style="font-size:9px;letter-spacing:.22em;text-transform:uppercase;color:rgba(62,222,122,.6);margin-bottom:8px">Orientačný ESG certifikát</div>
    <div style="font-size:26px;font-weight:800;color:#fff;margin-bottom:20px;letter-spacing:-0.8px;line-height:1.15">{$firma}</div>

    <!-- Score + pillars -->
    <table cellpadding="0" cellspacing="0" style="width:100%;margin-bottom:16px"><tr>
      <td style="width:110px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:14px;padding:14px 18px;text-align:center;vertical-align:middle">
        <div style="font-size:38px;font-weight:800;color:#fff;line-height:1;letter-spacing:-2px">{$skore}%</div>
        <div style="font-size:8px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.12em;margin-top:4px">ESG skóre</div>
      </td>
      <td style="padding-left:16px;vertical-align:middle">
        <div style="margin-bottom:8px">
          <div style="font-size:11px;color:rgba(255,255,255,.55);margin-bottom:4px">🌱 Environment</div>
          <div style="background:rgba(255,255,255,.1);border-radius:4px;height:7px;width:200px">
            <div style="background:#4AC31F;height:7px;border-radius:4px;width:{$e_w}px"></div>
          </div>
          <div style="font-size:10px;color:#fff;font-weight:700;margin-top:2px">{$e}%</div>
        </div>
        <div style="margin-bottom:8px">
          <div style="font-size:11px;color:rgba(255,255,255,.55);margin-bottom:4px">🤝 Social</div>
          <div style="background:rgba(255,255,255,.1);border-radius:4px;height:7px;width:200px">
            <div style="background:#FFB700;height:7px;border-radius:4px;width:{$s_w}px"></div>
          </div>
          <div style="font-size:10px;color:#fff;font-weight:700;margin-top:2px">{$s}%</div>
        </div>
        <div>
          <div style="font-size:11px;color:rgba(255,255,255,.55);margin-bottom:4px">⚖️ Governance</div>
          <div style="background:rgba(255,255,255,.1);border-radius:4px;height:7px;width:200px">
            <div style="background:#7DC19E;height:7px;border-radius:4px;width:{$g_w}px"></div>
          </div>
          <div style="font-size:10px;color:#fff;font-weight:700;margin-top:2px">{$g}%</div>
        </div>
      </td>
    </tr></table>

    <div style="display:inline-block;background:rgba(62,222,122,.13);border:1px solid rgba(62,222,122,.25);border-radius:100px;padding:5px 14px;font-size:11px;font-weight:700;color:#7AFFA0">{$level}</div>
  </div>

  <!-- White body -->
  <div style="background:#fff;border-radius:0 0 20px 20px;padding:26px 28px 28px;box-shadow:0 8px 40px rgba(0,0,0,.1)">
    <p style="color:#3D5440;font-size:14px;line-height:1.75;margin:0 0 12px">Ďakujeme za vyplnenie ESG hodnotenia. Váš orientačný certifikát je priložený k tomuto emailu ako PDF.</p>
    <p style="color:#3D5440;font-size:14px;line-height:1.75;margin:0 0 22px">Ak máte záujem o podrobnejšiu analýzu alebo konzultáciu, neváhajte nás kontaktovať na <a href="mailto:register@carbonfree.sk" style="color:#215C28;font-weight:600;text-decoration:none">register@carbonfree.sk</a>.</p>

    <!-- RegisterCO2 CTA block -->
    <div style="background:linear-gradient(135deg,#F0FAF2 0%,#E4F5E8 100%);border:1.5px solid #C2DECA;border-radius:16px;padding:20px 22px;margin-bottom:22px">
      <div style="font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#215C28;margin-bottom:6px">Pomôžte nám — a získajte odmenu</div>
      <p style="color:#3D5440;font-size:13px;line-height:1.7;margin:0 0 14px">Tento ESG nástroj je súčasťou <strong>študentského projektu</strong>. Potrebujeme <strong>500 firiem</strong> zaregistrovaných na platforme CO₂ register, aby sme mohli byť uznaní ako modul <strong>Finstat</strong>.</p>
      <p style="color:#3D5440;font-size:13px;line-height:1.7;margin:0 0 16px">Registrácia je <strong>bezplatná</strong>. Ako poďakovanie získate <strong>20 % zľavu od CarbonFree</strong> na výpočet uhlíkovej stopy vašej organizácie.</p>
      <a href="https://registerco2.com/register" target="_blank"
         style="display:inline-block;background:#215C28;color:#fff;text-decoration:none;font-weight:800;font-size:14px;padding:13px 26px;border-radius:100px;letter-spacing:.02em">
        Zaregistrovať sa zadarmo →
      </a>
    </div>

    <a href="mailto:register@carbonfree.sk"
       style="display:inline-block;border:1.5px solid #C2DECA;color:#215C28;text-decoration:none;font-weight:700;font-size:13px;padding:10px 22px;border-radius:100px">
      Kontaktovať CarbonFree
    </a>

    <hr style="border:none;border-top:1px solid #E8F0EA;margin:22px 0">
    <p style="color:#9AAD9C;font-size:11px;margin:0;line-height:1.6">
      CarbonFree × ESGeneo &nbsp;·&nbsp;
      <a href="mailto:register@carbonfree.sk" style="color:#215C28;text-decoration:none">register@carbonfree.sk</a>
    </p>
  </div>

</div>
</body></html>
HTML;
}

/* ═══════════════════════════════════════════════
   ADMIN PANEL — prehľad hodnotení
═══════════════════════════════════════════════ */
add_action( 'admin_menu', function () {
    add_menu_page(
        'ESG Hodnotenia', 'ESG Hodnotenia', 'manage_options',
        'esg-submissions', 'esg_admin_page',
        'dashicons-chart-bar', 30
    );
} );

function esg_admin_page() {
    global $wpdb;
    $table = $wpdb->prefix . 'esg_submissions';

    if ( isset( $_GET['export'] ) && $_GET['export'] === 'csv' && current_user_can( 'manage_options' ) ) {
        esg_export_csv( $table ); exit;
    }

    $rows   = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC" );
    $labels = [ 1 => '🌱 Začiatok', 2 => '📈 Na ceste', 3 => '⭐ Zodpovedná' ];
    ?>
    <div class="wrap">
      <h1 style="display:flex;align-items:center;gap:10px">
        ESG Hodnotenia
        <span style="font-size:13px;background:#e8f5e9;color:#215C28;padding:3px 12px;border-radius:100px;font-weight:600"><?= count($rows) ?> záznamov</span>
        <a href="<?= esc_url( add_query_arg('export','csv') ) ?>" class="button button-primary">⬇ Stiahnuť CSV</a>
      </h1>
      <?php if ( empty($rows) ): ?>
        <p style="color:#666;margin-top:20px">Zatiaľ žiadne hodnotenia.</p>
      <?php else: ?>
      <table class="wp-list-table widefat fixed striped" style="margin-top:16px">
        <thead><tr>
          <th>Firma</th><th>Veľkosť</th><th>E-mail</th>
          <th>ESG</th><th>E</th><th>S</th><th>G</th><th>Úroveň</th><th>Dátum</th>
        </tr></thead>
        <tbody>
        <?php foreach ( $rows as $r ): ?>
          <tr>
            <td><strong><?= esc_html($r->firma) ?></strong></td>
            <td><?= esc_html($r->velkost) ?></td>
            <td><a href="mailto:<?= esc_attr($r->email) ?>"><?= esc_html($r->email) ?></a></td>
            <td><strong><?= (int)$r->skore ?>%</strong></td>
            <td><?= (int)$r->e_skore ?>%</td>
            <td><?= (int)$r->s_skore ?>%</td>
            <td><?= (int)$r->g_skore ?>%</td>
            <td><?= esc_html( $labels[(int)$r->uroven] ?? '-' ) ?></td>
            <td><?= esc_html( wp_date('d.m.Y H:i', strtotime($r->created_at)) ) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
    <?php
}

function esg_export_csv( $table ) {
    global $wpdb;
    $rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A );
    header( 'Content-Type: text/csv; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename="esg-hodnotenia-' . gmdate('Y-m-d') . '.csv"' );
    $out = fopen( 'php://output', 'w' );
    fputs( $out, "\xEF\xBB\xBF" );
    fputcsv( $out, ['ID','Firma','Veľkosť','E-mail','ESG%','E%','S%','G%','Úroveň','Dátum'], ';' );
    foreach ( $rows as $r ) {
        fputcsv( $out, [ $r['id'], $r['firma'], $r['velkost'], $r['email'],
            $r['skore'], $r['e_skore'], $r['s_skore'], $r['g_skore'],
            $r['uroven'], $r['created_at'] ], ';' );
    }
    fclose( $out );
}
