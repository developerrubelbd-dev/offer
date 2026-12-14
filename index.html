<?php
session_start();
require_once 'db.php';
$stmt = $pdo->query("SELECT * FROM site_settings WHERE id = 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

$allowedThemes = [
    'theme_crimson',
    'theme_emerald',
    'theme_midnight',
    'theme_rose',
    'theme_amber',
    'theme_ocean',
    'theme_lavender',
    'theme_mint_sand',
    'theme_obsidian_gold',
    'theme_velvet_plum'
];
$rawTheme = trim((string)($settings['active_theme'] ?? 'theme_crimson'));
$active_theme = in_array($rawTheme, $allowedThemes, true) ? $rawTheme : 'theme_crimson';

$site_title = htmlspecialchars(!empty($settings['site_title']) ? $settings['site_title'] : 'স্টুডেন্ট বাজেট কালেকশন');
$site_subtitle = htmlspecialchars(!empty($settings['site_subtitle']) ? $settings['site_subtitle'] : 'পছন্দের ডিজাইন নির্বাচন করুন এবং নিচে কালার ও সাইজ দিয়ে অর্ডার কনফার্ম করুন');
$logo_url = htmlspecialchars(!empty($settings['logo_url']) ? $settings['logo_url'] : 'https://offer.dhakaborka.com/wp-content/uploads/2026/10/1780350238-gemini_generated_image_bk7y21bk7y21bk7y.webp');
$footer_link = 'https://ismailhossainkh.blogspot.com/p/rakibul-islam-rubel-professional.html?m=1';
$hotline_phone = htmlspecialchars(!empty($settings['hotline_phone']) ? $settings['hotline_phone'] : '09658085033');
$footer_location = htmlspecialchars(!empty($settings['site_location']) ? $settings['site_location'] : 'Dhaka Bangladesh');

$rawAbout = $settings['about_us'] ?? ($settings['about_text'] ?? '');
$rawReturn = $settings['return_policy'] ?? '';
$rawTerms = $settings['terms_conditions'] ?? ($settings['terms_and_conditions'] ?? '');

$about_text = htmlspecialchars(!empty($rawAbout) ? $rawAbout : 'আমরা মানসম্মত বোরকা, আবায়া এবং প্রয়োজনীয় ফ্যাশন পণ্য সাশ্রয়ী মূল্যে সারাদেশে ডেলিভারি দিয়ে থাকি। গ্রাহকের আস্থা ও পণ্যের গুণগত মান আমাদের প্রধান অগ্রাধিকার।');
$return_policy_text = htmlspecialchars(!empty($rawReturn) ? $rawReturn : 'ডেলিভারি ম্যানের সামনে প্রোডাক্ট চেক করে দেখবেন। পছন্দ না হলে বা ত্রুটি থাকলে ডেলিভারি চার্জ (ঢাকার ভেতরে ৮০ টাকা এবং ঢাকার বাইরে ১৫০ টাকা) প্রদান সাপেক্ষে রিটার্ন বা এক্সচেঞ্জ করার সুযোগ রয়েছে।');
$terms_conditions_text = htmlspecialchars(!empty($rawTerms) ? $rawTerms : 'ওয়েবসাইট থেকে অর্ডার করার মাধ্যমে গ্রাহক আমাদের ক্যাশ অন ডেলিভারি, ডেলিভারি চার্জ এবং রিটার্ন নীতিমালায় সম্মত বলে গণ্য হবেন। স্টক ও মূল্য পূর্ব ঘোষণা ছাড়া পরিবর্তিত হতে পারে।');
$delivery_rules_text = htmlspecialchars('সারা বাংলাদেশে ক্যাশ অন ডেলিভারিতে পার্সেল পাঠানো হয়। সাধারণত ঢাকার ভেতরে ১-২ কার্যদিবস এবং ঢাকার বাইরে ২-৪ কার্যদিবসের মধ্যে ডেলিভারি সম্পন্ন হয়। ডেলিভারি ম্যানের সামনে চেক করে নেওয়ার অনুরোধ রইল।');
$privacy_policy_text = htmlspecialchars('আপনার নাম, মোবাইল নাম্বার, ঠিকানা এবং অর্ডার সংক্রান্ত তথ্য শুধুমাত্র ডেলিভারি ও কাস্টমার সাপোর্টের কাজে ব্যবহৃত হয়। ভুয়া অর্ডার প্রতিরোধে প্রয়োজনীয় তথ্য সংরক্ষণ করা হতে পারে।');

$fb_link = trim((string)($settings['facebook_url'] ?? 'https://www.facebook.com/dhakaborkabd'));
$insta_link = trim((string)($settings['instagram_url'] ?? ''));
$yt_link = trim((string)($settings['youtube_url'] ?? 'https://www.youtube.com'));
$tiktok_link = trim((string)($settings['tiktok_url'] ?? ''));

$rawWaSetting = trim((string)($settings['whatsapp_url'] ?? ''));
if ($rawWaSetting !== '') {
    $waDigitsOnly = preg_replace('/\D+/', '', $rawWaSetting);
    if (preg_match('/^https?:\/\//i', $rawWaSetting)) {
        $wa_link = $rawWaSetting;
    } elseif ($waDigitsOnly !== '') {
        if (strlen($waDigitsOnly) === 11 && substr($waDigitsOnly, 0, 2) === '01') {
            $waDigitsOnly = '88' . $waDigitsOnly;
        }
        $wa_link = 'https://wa.me/' . $waDigitsOnly;
    } else {
        $wa_link = $rawWaSetting;
    }
} else {
    $wa_link = 'https://wa.me/message/MTUF3TYZKTG4B1';
}

$fb_pixel = htmlspecialchars($settings['fb_pixel'] ?? '');
$gtm_id = htmlspecialchars($settings['gtm_id'] ?? '');
$tiktok_pixel = htmlspecialchars($settings['tiktok_pixel'] ?? '');
$snapchat_pixel = htmlspecialchars($settings['snapchat_pixel'] ?? '');
$cooldown_minutes = isset($settings['order_cooldown_minutes']) ? min(4320, max(0, intval($settings['order_cooldown_minutes']))) : 1;
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $site_title ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <?php if (!empty($gtm_id)): ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?= $gtm_id ?>');</script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $gtm_id ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= $gtm_id ?>');
    </script>
    <?php endif; ?>

    <?php if (!empty($fb_pixel)): ?>
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?= $fb_pixel ?>');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?= $fb_pixel ?>&ev=PageView&noscript=1"
    /></noscript>
    <?php endif; ?>

    <?php if (!empty($tiktok_pixel)): ?>
    <script>
    !function (w, d, t) {
      w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
      ttq.load('<?= $tiktok_pixel ?>');
      ttq.page();
    }(window, document, 'ttq');
    </script>
    <?php endif; ?>

    <?php if (!empty($snapchat_pixel)): ?>
    <script type='text/javascript'>
    (function(e,t,n){if(e.snaptr)return;var a=e.snaptr=function()
    {a.handleRequest?a.handleRequest.apply(a,arguments):a.queue.push(arguments)};
    a.queue=[];var s='script';r=t.createElement(s);r.async=!0;
    r.src=n;var u=t.getElementsByTagName(s)[0];
    u.parentNode.insertBefore(r,u);})(window,document,
    'https://sc-static.net/scevent.min.js');
    snaptr('init', '<?= $snapchat_pixel ?>');
    snaptr('track', 'PAGE_VIEW');
    </script>
    <?php endif; ?>

    <style>
        :root {
            --primary-color: #991b1b;
            --primary-dark: #7f1d1d;
            --primary-bright: #dc2626;
            --accent-color: #059669;
            --accent-hover: #047857;
            --yellow-color: #f59e0b;
            --highlight-text: #fef08a;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --soft-surface: #f8fafc;
            --soft-tint: #fef2f2;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --radius: 12px;
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            --bkash-color: #e2136e;
        }

        body.theme_crimson { --primary-color: #991b1b; --primary-dark: #7f1d1d; --primary-bright: #dc2626; --accent-color: #059669; --accent-hover: #047857; --yellow-color: #f59e0b; --highlight-text: #fef08a; --bg-color: #fff5f5; --card-bg: #ffffff; --soft-surface: #fffafa; --soft-tint: #fef2f2; --text-main: #1e293b; --text-muted: #64748b; --border-color: #fecaca; }
        body.theme_emerald { --primary-color: #047857; --primary-dark: #064e3b; --primary-bright: #059669; --accent-color: #0d9488; --accent-hover: #0f766e; --yellow-color: #34d399; --highlight-text: #a7f3d0; --bg-color: #ecfdf5; --card-bg: #ffffff; --soft-surface: #f4fdf9; --soft-tint: #d1fae5; --text-main: #064e3b; --text-muted: #475569; --border-color: #a7f3d0; }
        body.theme_midnight { --primary-color: #0284c7; --primary-dark: #0f172a; --primary-bright: #38bdf8; --accent-color: #10b981; --accent-hover: #059669; --yellow-color: #fbbf24; --highlight-text: #fde68a; --bg-color: #0f172a; --card-bg: #1e293b; --soft-surface: #0f172a; --soft-tint: #172554; --text-main: #f8fafc; --text-muted: #cbd5e1; --border-color: #334155; }
        body.theme_rose { --primary-color: #be123c; --primary-dark: #881337; --primary-bright: #e11d48; --accent-color: #db2777; --accent-hover: #be185d; --yellow-color: #fda4af; --highlight-text: #ffe4e6; --bg-color: #fff1f2; --card-bg: #ffffff; --soft-surface: #fff8f9; --soft-tint: #ffe4e6; --text-main: #4c0519; --text-muted: #6b7280; --border-color: #fecdd3; }
        body.theme_amber { --primary-color: #b45309; --primary-dark: #78350f; --primary-bright: #d97706; --accent-color: #c2410c; --accent-hover: #9a3412; --yellow-color: #fcd34d; --highlight-text: #fef3c7; --bg-color: #fffbeb; --card-bg: #ffffff; --soft-surface: #fffdf5; --soft-tint: #fef3c7; --text-main: #451a03; --text-muted: #78350f; --border-color: #fde68a; }
        body.theme_ocean { --primary-color: #0369a1; --primary-dark: #0c4a6e; --primary-bright: #0284c7; --accent-color: #0891b2; --accent-hover: #0e7490; --yellow-color: #22d3ee; --highlight-text: #cffafe; --bg-color: #f0f9ff; --card-bg: #ffffff; --soft-surface: #f7fcff; --soft-tint: #e0f2fe; --text-main: #0c4a6e; --text-muted: #475569; --border-color: #bae6fd; }
        body.theme_lavender { --primary-color: #6d28d9; --primary-dark: #4c1d95; --primary-bright: #7c3aed; --accent-color: #8b5cf6; --accent-hover: #7c3aed; --yellow-color: #c084fc; --highlight-text: #f3e8ff; --bg-color: #f5f3ff; --card-bg: #ffffff; --soft-surface: #faf8ff; --soft-tint: #ede9fe; --text-main: #2e1065; --text-muted: #5b21b6; --border-color: #ddd6fe; }
        body.theme_mint_sand { --primary-color: #0f766e; --primary-dark: #134e4a; --primary-bright: #0d9488; --accent-color: #ea580c; --accent-hover: #c2410c; --yellow-color: #fb923c; --highlight-text: #ffedd5; --bg-color: #fafaf9; --card-bg: #ffffff; --soft-surface: #f5f5f4; --soft-tint: #f0fdfa; --text-main: #1c1917; --text-muted: #57534e; --border-color: #d6d3d1; }
        body.theme_obsidian_gold { --primary-color: #ca8a04; --primary-dark: #111111; --primary-bright: #eab308; --accent-color: #d97706; --accent-hover: #b45309; --yellow-color: #facc15; --highlight-text: #fef08a; --bg-color: #111111; --card-bg: #1c1c1c; --soft-surface: #141414; --soft-tint: #27272a; --text-main: #fefce8; --text-muted: #d4d4d8; --border-color: #3f3f46; }
        body.theme_velvet_plum { --primary-color: #9d174d; --primary-dark: #831843; --primary-bright: #be185d; --accent-color: #c026d3; --accent-hover: #a21caf; --yellow-color: #f472b6; --highlight-text: #fce7f3; --bg-color: #fdf2f8; --card-bg: #ffffff; --soft-surface: #fef9fc; --soft-tint: #fce7f3; --text-main: #500724; --text-muted: #701a75; --border-color: #fbcfe8; }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Hind Siliguri', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 40px; transition: background-color 0.25s ease, color 0.25s ease; }

        .top-utility-bar {
            background: var(--primary-dark);
            color: #ffffff;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
            border-bottom: 2px solid var(--yellow-color);
            position: sticky;
            top: 0;
            z-index: 9998;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .top-bar-right-group {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
            margin-left: auto;
        }
        .top-bar-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .btn-track-parcel { background: var(--yellow-color); color: #0f172a; flex-shrink: 0; }
        .btn-track-parcel:hover { filter: brightness(0.92); }
        .btn-customer-auth { background: var(--accent-color); color: #ffffff; border: 1px solid rgba(255,255,255,0.25); flex-shrink: 0; }
        .btn-customer-auth:hover { background: var(--accent-hover); }
        .btn-customer-logout { background: #334155; color: #f8fafc; border: 1px solid #64748b; flex-shrink: 0; }
        .btn-customer-logout:hover { background: #475569; }
        .customer-badge-text { font-size: 12.5px; font-weight: 700; color: var(--highlight-text); padding: 2px 6px; white-space: nowrap; }

        .auth-tabs { display: flex; gap: 8px; margin-bottom: 16px; }
        .auth-tab-btn { flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f8fafc; font-weight: 700; font-size: 15px; cursor: pointer; color: #334155; }
        .auth-tab-btn.active { background: var(--accent-color); color: #ffffff; border-color: var(--accent-color); }
        .auth-form-box { text-align: left; }
        .auth-form-box .form-group { margin-bottom: 14px; }
        .auth-form-box input { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc; }
        .auth-submit-btn { width: 100%; background: var(--accent-color); color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; }
        .auth-submit-btn:hover { background: var(--accent-hover); }
        .auth-feedback { margin-top: 10px; font-size: 13px; font-weight: 700; text-align: center; }

        .header { background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-bright) 100%); color: #ffffff; text-align: center; padding: 30px 20px; margin-bottom: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18); position: relative; overflow: hidden; border-bottom: 4px solid var(--yellow-color); }
        .header-logo { max-width: 200px; height: auto; margin-bottom: 15px; border-radius: 8px; background: #ffffff; padding: 5px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .header h1 { font-size: 38px; margin-bottom: 8px; font-weight: 700; color: #ffffff; }
        .header p { font-size: 18px; color: var(--highlight-text); max-width: 650px; margin: 0 auto; font-weight: 600; }

        .bkash-top-banner { background: linear-gradient(90deg, var(--bkash-color), var(--primary-color)); color: #ffffff; text-align: center; padding: 16px 20px; font-size: 22px; font-weight: 800; border-radius: var(--radius); margin-bottom: 20px; box-shadow: 0 8px 20px rgba(226, 19, 110, 0.25); border: 2px solid var(--border-color); animation: pulse 2s infinite; line-height: 1.4; }
        .bkash-top-banner .highlight-text { color: #fef08a; font-size: 26px; font-weight: 800; text-decoration: underline; text-underline-offset: 4px; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.015); } 100% { transform: scale(1); } }

        .offer-timer-banner { background: var(--soft-tint); color: var(--primary-dark); border: 2px dashed var(--yellow-color); border-radius: var(--radius); padding: 15px; text-align: center; margin-bottom: 25px; box-shadow: var(--shadow); }
        .offer-timer-banner h3 { font-size: 18px; font-weight: 700; margin-bottom: 8px; color: var(--primary-color); }
        .timer-boxes { display: flex; justify-content: center; align-items: center; gap: 10px; }
        .timer-unit { background: var(--primary-bright); color: white; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 18px; min-width: 60px; }
        .timer-unit span { display: block; font-size: 11px; font-weight: 500; color: var(--highlight-text); }

        .container { max-width: 1140px; margin: 0 auto; padding: 0 20px; }

        .fabric-badge { background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%); color: white; text-align: center; padding: 16px 20px; border-radius: var(--radius); margin-bottom: 35px; font-size: 16px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12); }
        .fabric-badge span { font-size: 20px; font-weight: 700; display: block; margin-bottom: 2px; color: var(--highlight-text); }

        .faq-wrapper { background: var(--card-bg); border-radius: var(--radius); padding: 25px; margin-bottom: 35px; box-shadow: var(--shadow); border: 1px solid var(--border-color); }
        .faq-title { font-size: 22px; font-weight: 700; color: var(--primary-color); margin-bottom: 18px; text-align: center; border-bottom: 2px solid var(--primary-bright); padding-bottom: 8px; }
        .faq-item { border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 12px; overflow: hidden; background: var(--soft-surface); }
        .faq-question { width: 100%; background: none; border: none; padding: 15px 18px; text-align: left; font-size: 16px; font-weight: 700; color: var(--text-main); display: flex; justify-content: space-between; align-items: center; cursor: pointer; outline: none; transition: background 0.2s; }
        .faq-question:hover { background: var(--soft-tint); }
        .faq-question .icon { font-size: 18px; transition: transform 0.3s ease; color: var(--primary-bright); }
        .faq-item.active .faq-question .icon { transform: rotate(180deg); }
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.3s ease, padding 0.3s ease; background: var(--card-bg); font-size: 15px; color: var(--text-main); line-height: 1.6; padding: 0 18px; }
        .faq-item.active .faq-answer { max-height: 200px; padding: 15px 18px; border-top: 1px solid var(--border-color); }

        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .product-card { background: var(--card-bg); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between; padding: 18px; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.15); }
        .img-container { width: 100%; text-align: center; margin-bottom: 12px; position: relative; }
        .discount-badge { position: absolute; top: 10px; right: 10px; background: var(--primary-bright); color: white; padding: 5px 10px; border-radius: 6px; font-size: 14px; font-weight: 700; z-index: 2; box-shadow: 0 2px 8px rgba(0,0,0,0.2); border: 1px solid var(--primary-dark); }
        .main-img { width: 100%; height: 350px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); }
        .thumb-gallery { display: flex; gap: 8px; margin-top: 10px; justify-content: flex-start; overflow-x: auto; padding-bottom: 5px; }
        .thumb-box { display: flex; flex-direction: column; align-items: center; cursor: pointer; }
        .thumb-img { width: 58px; height: 58px; object-fit: cover; border-radius: 6px; border: 2px solid var(--border-color); transition: 0.2s; flex-shrink: 0; }
        .thumb-box span { font-size: 11px; font-weight: 600; color: var(--text-muted); margin-top: 2px; }
        .thumb-box.active .thumb-img { border-color: var(--primary-bright); transform: scale(1.05); }
        .thumb-box.active span { color: var(--primary-bright); font-weight: 700; }

        .product-title { font-size: 20px; font-weight: 700; margin: 12px 0 4px; color: var(--text-main); }
        .price-container { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
        .product-price { font-size: 22px; color: var(--primary-bright); font-weight: 700; }
        .original-price { font-size: 15px; color: var(--text-muted); text-decoration: line-through; font-weight: 600; }

        .option-row { display: flex; gap: 10px; margin-bottom: 12px; align-items: center; }
        .option-row select, .option-row input[type="number"] { flex: 1; padding: 9px 12px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 14px; background: var(--soft-surface); color: var(--text-main); font-weight: 500; outline: none; transition: border-color 0.2s; }
        .option-row select:focus, .option-row input:focus { border-color: var(--primary-bright); }
        .option-row label { font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 4px; }
        .option-group { flex: 1; }

        .card-hijab-addon { background: var(--soft-tint); padding: 10px 12px; border-radius: 6px; border: 1px dashed var(--border-color); margin-bottom: 15px; font-size: 14px; font-weight: 600; color: var(--primary-color); display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .card-hijab-addon input { accent-color: var(--primary-bright); width: 18px; height: 18px; }

        .add-cart-btn { width: 100%; background: var(--accent-color); color: white; border: none; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14); }
        .add-cart-btn:hover { background: var(--accent-hover); }

        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 10000; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .modal-overlay.active { opacity: 1; pointer-events: auto; }
        .modal-box { background: #fff; color: #1e293b; width: 92%; max-width: 480px; border-radius: 16px; padding: 28px 22px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15); transform: translateY(-20px); transition: transform 0.3s ease; max-height: 90vh; overflow-y: auto; }
        .modal-overlay.active .modal-box { transform: translateY(0); }
        .modal-icon { font-size: 48px; color: var(--accent-color); margin-bottom: 10px; }
        .modal-title { font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .modal-desc { font-size: 15px; color: #64748b; margin-bottom: 22px; line-height: 1.5; }
        .modal-actions { display: flex; flex-direction: column; gap: 10px; }
        .btn-checkout { background: var(--accent-color); color: white; padding: 12px; border-radius: 8px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; font-size: 16px; }
        .btn-continue { background: #f0fdf4; color: var(--accent-color); padding: 12px; border-radius: 8px; font-weight: 700; text-decoration: none; border: 1px solid var(--accent-color); cursor: pointer; font-size: 15px; }

        .cart-wrapper { background: var(--card-bg); border-radius: var(--radius); padding: 25px; margin-bottom: 35px; box-shadow: var(--shadow); border: 1px solid var(--border-color); }
        .cart-title { font-size: 22px; font-weight: 700; color: var(--primary-color); margin-bottom: 18px; text-align: center; border-bottom: 2px solid var(--primary-bright); padding-bottom: 8px; }
        .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .cart-table th, .cart-table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--border-color); font-size: 15px; }
        .cart-table th { background: var(--soft-surface); font-weight: 700; color: var(--text-main); }
        .remove-btn { background: #ef4444; color: white; border: none; padding: 5px 10px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; }

        .free-shipping-note { background: var(--soft-tint); color: var(--primary-dark); padding: 12px; border-radius: 8px; text-align: center; font-weight: 700; font-size: 15px; margin-bottom: 18px; border: 1px solid var(--border-color); }

        .checkout-wrapper { background: var(--card-bg); padding: 35px; border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border-color); max-width: 620px; margin: 0 auto; }
        .form-title { text-align: center; color: var(--primary-color); font-size: 24px; font-weight: 700; margin-bottom: 18px; border-bottom: 2px solid var(--primary-bright); padding-bottom: 10px; }

        .fake-order-notice { background: var(--soft-tint); border: 1px dashed var(--primary-bright); border-left: 5px solid var(--primary-bright); color: var(--primary-dark); padding: 12px 15px; border-radius: 8px; margin-bottom: 22px; font-size: 14px; display: flex; align-items: center; gap: 12px; line-height: 1.5; }
        .fake-order-notice span { font-size: 22px; flex-shrink: 0; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 15px; color: var(--text-main); }
        .form-group input[type="text"], .form-group input[type="tel"], .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 15px; background: var(--soft-surface); color: var(--text-main); outline: none; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--primary-bright); background: var(--card-bg); }

        .payment-options { display: flex; gap: 12px; margin-bottom: 10px; }
        .payment-card { flex: 1; padding: 12px 10px; border: 2px solid var(--border-color); border-radius: 8px; text-align: center; cursor: pointer; font-weight: 600; font-size: 15px; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; background: var(--soft-surface); }
        .payment-card input { accent-color: var(--primary-bright); width: 18px; height: 18px; }
        .payment-card.active-cod { border-color: var(--primary-bright); background: var(--soft-tint); color: var(--primary-color); font-weight: 700; }
        .payment-card.active-bkash { border-color: var(--bkash-color); background: #fff0f6; color: var(--bkash-color); font-weight: 700; }

        .bkash-container { background: #fff0f6; border: 2px dashed var(--bkash-color); padding: 20px; border-radius: 12px; margin-top: 15px; margin-bottom: 20px; text-align: center; color: #1e293b; }
        .bkash-title { color: var(--bkash-color); font-size: 18px; font-weight: 700; margin-bottom: 12px; }
        .bkash-qr-img { max-width: 220px; width: 100%; height: auto; border-radius: 8px; border: 2px solid var(--bkash-color); margin-bottom: 12px; box-shadow: 0 4px 12px rgba(226,19,110,0.15); }
        .bkash-instructions { font-size: 14px; color: #334155; line-height: 1.6; text-align: left; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #fbcfe8; margin-bottom: 15px; }
        .bkash-offer-banner { background: #dcfce7; color: #15803d; border: 1px dashed #22c55e; padding: 10px; border-radius: 8px; font-weight: 700; margin-bottom: 12px; font-size: 15px; text-align: center; }

        .total-price-box { background: var(--primary-dark); color: white; padding: 18px; border-radius: 8px; text-align: center; margin-bottom: 20px; }
        .price-line { font-size: 15px; margin-bottom: 5px; color: var(--highlight-text); }
        .grand-total { font-size: 22px; font-weight: 700; color: #fef08a; margin-top: 5px; }

        #submit-btn { width: 100%; background: var(--accent-color); color: white; border: none; padding: 15px; font-size: 18px; font-weight: 700; border-radius: 8px; cursor: pointer; margin-top: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); transition: 0.2s; }
        #submit-btn:hover { background: var(--accent-hover); }

        .hidden { display: none !important; }
        .success-card { text-align: center; padding: 15px; }
        .check-icon { width: 65px; height: 65px; background: var(--accent-color); color: white; font-size: 38px; line-height: 65px; border-radius: 50%; margin: 0 auto 15px; }
        .order-id-badge { background: #e0f2fe; border: 2px dashed #0284c7; color: #0369a1; font-size: 18px; font-weight: 800; padding: 10px 15px; border-radius: 8px; display: inline-block; margin: 12px 0 18px 0; letter-spacing: 1px; }

        .floating-chat-container { position: fixed; bottom: 25px; right: 25px; display: flex; flex-direction: column; gap: 12px; z-index: 9999; }
        .chat-btn { width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(0,0,0,0.2); text-decoration: none; transition: transform 0.2s; }
        .chat-btn:hover { transform: scale(1.1); }
        .whatsapp-btn { background-color: #25D366; }
        .messenger-btn { background: linear-gradient(135deg, #00B2FF 0%, #006AFF 100%); }
        .chat-btn svg { width: 30px; height: 30px; fill: white; }

        .custom-footer-shell {
            margin-top: 40px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .footer-top-viewmore { text-align: center; padding: 18px 16px 6px; }
        .footer-view-more-btn { display: inline-block; background: var(--primary-bright); color: #ffffff; text-decoration: none; font-weight: 700; font-size: 14px; padding: 8px 20px; border-radius: 4px; transition: opacity 0.2s, transform 0.2s; }
        .footer-view-more-btn:hover { opacity: 0.92; transform: translateY(-1px); }
        .footer-brand-block { text-align: center; padding: 18px 20px 22px; }
        .footer-brand-logo { max-width: 150px; max-height: 62px; object-fit: contain; background: #ffffff; padding: 4px 8px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 10px; }
        .footer-location-text { font-size: 16px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .footer-hotline-link { display: inline-block; font-size: 17px; font-weight: 700; color: var(--text-main); text-decoration: none; letter-spacing: 0.3px; }
        .footer-hotline-link:hover { color: var(--primary-bright); }

        .footer-two-col-links { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; max-width: 540px; margin: 6px auto 26px; padding: 0 20px; text-align: center; }
        .footer-col-heading { font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 12px; }
        .footer-link-list { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .footer-link-list a, .footer-link-list button { background: none; border: none; padding: 0; font-size: 14.5px; font-weight: 500; color: var(--text-muted); text-decoration: none; cursor: pointer; display: inline-block; transition: color 0.2s; }
        .footer-link-list a:hover, .footer-link-list button:hover { color: var(--primary-bright); }

        .footer-follow-block { text-align: center; padding: 0 20px 26px; }
        .footer-follow-title { font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 12px; }
        .footer-social-icons { display: flex; justify-content: center; align-items: center; gap: 12px; flex-wrap: wrap; }
        .footer-social-square { width: 38px; height: 38px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: transform 0.2s, opacity 0.2s; }
        .footer-social-square:hover { transform: translateY(-2px); opacity: 0.92; }
        .footer-social-square svg { width: 20px; height: 20px; fill: #ffffff; }
        .soc-fb { background: #1877f2; }
        .soc-wa { background: #25d366; }
        .soc-yt { background: #ff0000; }
        .soc-ig { background: linear-gradient(45deg, #f58529, #dd2a7b, #8134af); }
        .soc-tt { background: #111827; }

        .footer-copyright-bar { background: var(--primary-bright); color: #ffffff; text-align: center; padding: 14px 18px; font-size: 13.5px; font-weight: 500; line-height: 1.5; }
        .footer-copyright-bar a { color: #ffffff; font-weight: 700; text-decoration: underline; text-underline-offset: 2px; }

        .alert-modal-box { background: #ffffff; border-top: 5px solid var(--primary-bright); }
        .alert-btn { background: var(--primary-bright); color: white; padding: 12px; border-radius: 8px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; font-size: 16px; }

        .track-item-card { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 5px solid var(--accent-color); border-radius: 8px; padding: 14px; margin-bottom: 12px; text-align: left; }
        .track-status-pill { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #dcfce7; color: #166534; }

        @media (max-width: 600px) {
            .top-utility-bar { padding: 8px 10px; gap: 6px; }
            .top-bar-btn { padding: 6px 8px; font-size: 11.5px; gap: 4px; }
            .customer-badge-text { font-size: 11px; padding: 2px 4px; max-width: 115px; overflow: hidden; text-overflow: ellipsis; }
            .header h1 { font-size: 28px; }
            .header-logo { max-width: 160px; }
            .cart-table th, .cart-table td { font-size: 13px; padding: 8px; }
            .checkout-wrapper { padding: 20px; }
            .payment-options { flex-direction: column; gap: 8px; }
            .bkash-top-banner { font-size: 17px; padding: 12px 15px; }
            .bkash-top-banner .highlight-text { font-size: 20px; }
            .footer-two-col-links { gap: 14px; padding: 0 12px 20px; }
        }
    </style>
</head>
<body class="<?= $active_theme ?>">

<div class="top-utility-bar">
    <button class="top-bar-btn btn-track-parcel" onclick="openTrackingModal()">📦 পার্সেল ট্র্যাকিং</button>
    <div class="top-bar-right-group" id="customer-auth-controls">
        <button class="top-bar-btn btn-customer-auth" onclick="openCustomerAuthModal('login')">🔐 কাস্টমার লগইন / সাইন আপ</button>
    </div>
</div>

<div class="header">
    <img src="<?= $logo_url ?>" alt="ঢাকা বোরকা লোগো" class="header-logo">
    <h1><?= $site_title ?></h1>
    <p><?= $site_subtitle ?></p>
</div>

<div class="container">

    <div class="bkash-top-banner">
        💖 বিকাশ স্পেশাল অফার: বিকাশ পেমেন্টে পাচ্ছেন <span class="highlight-text">ফ্ল্যাট ৫% ডিসকাউন্ট!</span> 💥
    </div>

    <div class="offer-timer-banner">
        <h3>⚡ স্পেশাল ডিসকাউন্ট অফার শেষ হতে সময় বাকি:</h3>
        <div class="timer-boxes">
            <div class="timer-unit"><span id="offer-hours">০৭</span>ঘণ্টা</div>
            <div class="timer-unit"><span id="offer-mins">৩৯</span>মিনিট</div>
            <div class="timer-unit"><span id="offer-secs">০০</span>সেকেন্ড</div>
        </div>
    </div>

    <div class="fabric-badge">
        <span>✨ ১০০% প্রিমিয়াম কোয়ালিটি নিশ্চিত ✨</span>
        আমাদের প্রতিটি বোরকা তৈরি করা হয়েছে অরজিনাল দুবাই চেরি ফেব্রিক্স দিয়ে।
    </div>

    <div class="product-grid" id="product-grid"></div>

    <div class="faq-wrapper">
        <h3 class="faq-title">সাধারণ কিছু প্রশ্ন ও উত্তর (FAQ)</h3>
        
        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>প্রশ্ন: আপনাদের এই বোরকাটি কি ফেব্রিক্স দিয়ে তৈরি?</span>
                <span class="icon">▼</span>
            </button>
            <div class="faq-answer">
                উত্তর: আমাদের সকল বোরকা অরজিনাল দুবাই চেরি প্রিমিয়াম ফেব্রিক্স দিয়ে তৈরি করা হয়।
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>প্রশ্ন: আপনাদের প্রোডাক্ট নেওয়ার পর পছন্দ না হলে কি রিটার্ন করা যাবে?</span>
                <span class="icon">▼</span>
            </button>
            <div class="faq-answer">
                উত্তর: ডেলিভারি ম্যান যাওয়ার পর প্রোডাক্ট চেক করে দেখবেন, পছন্দ হলে রাখবেন। পছন্দ না হলে শুধুমাত্র ডেলিভারি চার্জ দিয়ে রিটার্ন করে দিতে পারবেন।
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>প্রশ্ন: একজাস্ট কোটি বোরকাটির গিয়ার কত ইঞ্চি?</span>
                <span class="icon">▼</span>
            </button>
            <div class="faq-answer">
                উত্তর: একজাস্ট কোটি বোরকাটির গিয়ার ১০০ ইঞ্চি।
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>প্রশ্ন: প্রোডাক্ট নেওয়ার পর যদি সাইজ ঠিকমতো না হয় তাহলে কি এক্সচেঞ্জ করার অপশন আছে?</span>
                <span class="icon">▼</span>
            </button>
            <div class="faq-answer">
                উত্তর: জি, প্রোডাক্টের সাইজ অথবা কালার যদি আপনার সঠিকভাবে না হয় আপনি অবশ্যই এক্সচেঞ্জ করে নিতে পারবেন। সেক্ষেত্রে শুধুমাত্র ডেলিভারি চার্জ দিতে হবে অগ্রিম।
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">
                <span>প্রশ্ন: আপনাদের কি কোনো বিকাশ নাম্বার আছে?</span>
                <span class="icon">▼</span>
            </button>
            <div class="faq-answer">
                উত্তর: জি অবশ্যই, আমাদের একটি বিকাশ মার্চেন্ট নাম্বার আছে যেখানে আপনারা কোনো চার্জ ছাড়া পেমেন্ট করতে পারবেন: <b>01910919875</b>
            </div>
        </div>
    </div>

    <div class="cart-wrapper hidden" id="cart-section">
        <h3 class="cart-title">আপনার সিলেক্টকৃত আইটেমসমূহ</h3>
        <div id="free-shipping-msg" class="free-shipping-note">
            🎉 যে কোনো ৩টি বোরকা অর্ডার করলেই সম্পূর্ণ ফ্রি ডেলিভারি!
        </div>
        <div style="overflow-x:auto;">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>প্রোডাক্ট</th>
                        <th>কালার ও সাইজ</th>
                        <th>দাম</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody id="cart-items-body"></tbody>
            </table>
        </div>
    </div>

    <div class="checkout-wrapper hidden" id="checkout-section">
        <h3 class="form-title">অর্ডার কনফার্ম করতে ফর্মটি পূরণ করুন</h3>

        <div class="fake-order-notice">
            <span>🚨</span>
            <div>
                <b>জরুরি নোটিশ:</b> অনাকাঙ্ক্ষিত বা ভুয়া (Fake) অর্ডার করা থেকে বিরত থাকুন। পেমেন্ট বা তথ্য যাচাইয়ের জন্য আমাদের প্রতিনিধি আপনাকে কল করবেন। ভুয়া অর্ডার রোধে গ্রাহকের IP ও তথ্য ট্র্যাক করা হয়।
            </div>
        </div>
        
        <form id="order-form" onsubmit="handleOrderSubmit(event)">
            <div class="form-group">
                <label>আপনার নাম *</label>
                <input type="text" id="cust-name" placeholder="আপনার সম্পূর্ণ নাম লিখুন" required>
            </div>
            
            <div class="form-group">
                <label>মোবাইল নাম্বার *</label>
                <input type="tel" id="cust-phone" placeholder="১১ ডিজিটের মোবাইল নাম্বার দিন" pattern="[0-9]{11}" required>
            </div>

            <div class="form-group">
                <label>সম্পূর্ণ ঠিকানা *</label>
                <textarea id="cust-address" rows="3" placeholder="জেলা, থানা ও এলাকার নাম বিস্তারিত লিখুন" required></textarea>
            </div>

            <div class="form-group">
                <label>ডেলিভারি এরিয়া *</label>
                <select id="delivery-area" onchange="calculateGrandTotal()" required>
                    <option value="150" selected>ঢাকার বাইরে (৳ ১৫০)</option>
                    <option value="80">ঢাকার ভেতরে (৳ ৮০)</option>
                </select>
            </div>

            <div class="form-group">
                <label>পেমেন্ট মেথড নির্বাচন করুন *</label>
                <div class="payment-options">
                    <label class="payment-card active-cod" id="card-cod" onclick="switchPaymentMethod('cod')">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <span>ক্যাশ অন ডেলিভারি</span>
                    </label>
                    <label class="payment-card" id="card-bkash" onclick="switchPaymentMethod('bkash')">
                        <input type="radio" name="payment_method" value="bkash">
                        <span>বিকাশ পেমেন্ট (Bangla QR)</span>
                    </label>
                </div>
            </div>

            <div id="bkash-details-box" class="bkash-container hidden">
                <div class="bkash-title">বিকাশ মার্চেন্ট পেমেন্ট ইনস্ট্রাকশন</div>
                
                <div class="bkash-offer-banner">
                    🎁 স্পেশাল অফার: বিকাশ পেমেন্টে পাচ্ছেন ৫% স্পেশাল ডিসকাউন্ট!
                </div>

                <img src="https://offer.dhakaborka.com/wp-content/uploads/2026/10/bKash-Merchant-QR_01910919875_2026_10_08_01_06_37.jpg" alt="bKash Merchant QR Code" class="bkash-qr-img">
                
                <div class="bkash-instructions">
                    <b>পেমেন্ট করার নিয়মাবলী:</b><br>
                    ১. বিকাশ অ্যাপে গিয়ে <b>'Make Payment'</b> এ চেপে ওপরের QR Code স্ক্যান করুন অথবা সরাসরি মার্চেন্ট নাম্বার <b>01910919875</b> এ পেমেন্ট করুন।<br>
                    ২. সর্বমোট টাকার পরিমাণ (ডিসকাউন্ট কাটার পর) পেমেন্ট করে সফল বার্তা প্রাপ্তির পর নিচের বক্সে আপনার বিকাশ নাম্বার ও Transaction ID (TrxID) প্রদান করুন।
                </div>

                <div class="form-group" style="text-align: left; margin-bottom: 12px;">
                    <label>যে বিকাশ নম্বর থেকে পেমেন্ট করেছেন *</label>
                    <input type="tel" id="bkash-number" placeholder="১১ ডিজিটের বিকাশ নম্বর দিন" pattern="[0-9]{11}">
                </div>

                <div class="form-group" style="text-align: left; margin-bottom: 5px;">
                    <label>বিকাশ ট্রানজেকশন আইডি (TrxID) *</label>
                    <input type="text" id="bkash-trxid" placeholder="যেমন: 9J87X5Y2">
                </div>
            </div>

            <div class="total-price-box">
                <div class="price-line">সাবটোটাল: ৳ <span id="subtotal-val">0</span></div>
                <div class="price-line hidden" id="bkash-discount-row" style="color: #4ade80; font-weight: 700;">
                    বিকাশ পেমেন্ট ডিসকাউন্ট: -৳ <span id="bkash-discount-val">0</span>
                </div>
                <div class="price-line">ডেলিভারি চার্জ: ৳ <span id="shipping-val">150</span></div>
                <div class="grand-total">সর্বমোট: ৳ <span id="grand-total-val">0</span></div>
            </div>

            <button type="submit" id="submit-btn">অর্ডার সম্পূর্ণ করুন (ক্যাশ অন ডেলিভারি)</button>
        </form>

        <div id="success-msg" class="success-card hidden">
            <div class="check-icon">✓</div>
            <h2 style="color: #059669; margin-bottom: 8px;">ধন্যবাদ! আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে।</h2>
            
            <div class="order-id-badge">
                অর্ডার আইডি: <span id="display-order-id">DB-000000</span>
            </div>

            <p style="color: #475569;">আমাদের প্রতিনিধি খুব শীঘ্রই আপনার সাথে কল করে অর্ডারটি কনফার্ম করবেন। প্রয়োজনে অর্ডার আইডিটি সংরক্ষণ করুন।</p>
        </div>
    </div>

    <footer class="custom-footer-shell" id="site-footer">
        <div class="footer-top-viewmore">
            <a href="#product-grid" class="footer-view-more-btn">View More</a>
        </div>

        <div class="footer-brand-block">
            <img src="<?= $logo_url ?>" alt="<?= $site_title ?>" class="footer-brand-logo">
            <div class="footer-location-text"><?= $footer_location ?></div>
            <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $hotline_phone)) ?>" class="footer-hotline-link"><?= $hotline_phone ?></a>
        </div>

        <div class="footer-two-col-links">
            <div>
                <h4 class="footer-col-heading">Useful Link</h4>
                <ul class="footer-link-list">
                    <li><button type="button" onclick="openFooterInfoModal('Contact Us', 'হটলাইন নম্বর: <?= $hotline_phone ?>\nঠিকানা: <?= $footer_location ?>\n\nযেকোনো অর্ডার বা সাপোর্টের জন্য কল বা WhatsApp করুন।')">Contact Us</button></li>
                    <li><a href="#checkout-section" onclick="scrollToCheckout(); return false;">Order Procedure</a></li>
                    <li><button type="button" onclick="openFooterInfoModal('Delivery Rules', '<?= addslashes($delivery_rules_text) ?>')">Delivery Rules</button></li>
                    <li><button type="button" onclick="openFooterInfoModal('Return Policy', '<?= addslashes($return_policy_text) ?>')">Return Policy</button></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-col-heading">Link</h4>
                <ul class="footer-link-list">
                    <li><a href="#product-grid">All Products</a></li>
                    <li><button type="button" onclick="openFooterInfoModal('Delivery Rules', '<?= addslashes($delivery_rules_text) ?>')">Delivery Rules</button></li>
                    <li><button type="button" onclick="openFooterInfoModal('Return Policy', '<?= addslashes($return_policy_text) ?>')">Return Policy</button></li>
                    <li><button type="button" onclick="openFooterInfoModal('Terms & Conditions', '<?= addslashes($terms_conditions_text) ?>')">Terms &amp; Conditions</button></li>
                    <li><button type="button" onclick="openFooterInfoModal('Privacy Policy', '<?= addslashes($privacy_policy_text) ?>')">Privacy Policy</button></li>
                    <li><button type="button" onclick="openFooterInfoModal('About Us', '<?= addslashes($about_text) ?>')">About Us</button></li>
                </ul>
            </div>
        </div>

        <div class="footer-follow-block">
            <h4 class="footer-follow-title">Follow Us</h4>
            <div class="footer-social-icons">
                <?php if ($fb_link !== ''): ?>
                    <a href="<?= htmlspecialchars($fb_link) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-square soc-fb" aria-label="Facebook" title="Facebook">
                        <svg viewBox="0 0 24 24"><path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V22h3.2z"/></svg>
                    </a>
                <?php endif; ?>

                <?php if ($wa_link !== ''): ?>
                    <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-square soc-wa" aria-label="WhatsApp" title="WhatsApp">
                        <svg viewBox="0 0 32 32"><path d="M16 2a14 14 0 0 0-11.4 22.1L3 29l5.1-1.5A14 14 0 1 0 16 2zm0 25.6a11.5 11.5 0 0 1-5.9-1.6l-.4-.2-3.1.9.9-3-.3-.4A11.6 11.6 0 1 1 16 27.6zm6.4-8.7c-.3-.2-2-1-2.3-1.1s-.5-.2-.7.2-.8 1.1-1 1.3-.4.2-.7 0a9 9 0 0 1-2.6-1.6 9.8 9.8 0 0 1-1.8-2.3c-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.4.3-.6s0-.4-.1-.6-.7-1.7-1-2.3c-.3-.6-.6-.5-.8-.5h-.7c-.2 0-.7.1-1 .5a4.3 4.3 0 0 0-1.3 3.2c0 1.9 1.4 3.7 1.6 3.9s2.7 4.2 6.6 5.9c1 .4 1.7.7 2.3.9.9.3 1.8.3 2.5.2.8-.1 2.3-.9 2.6-1.8s.3-1.7.2-1.8-.1-.1-.3-.2-.6-.4z"/></svg>
                    </a>
                <?php endif; ?>

                <?php if ($yt_link !== ''): ?>
                    <a href="<?= htmlspecialchars($yt_link) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-square soc-yt" aria-label="YouTube" title="YouTube">
                        <svg viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                    </a>
                <?php endif; ?>

                <?php if ($insta_link !== ''): ?>
                    <a href="<?= htmlspecialchars($insta_link) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-square soc-ig" aria-label="Instagram" title="Instagram">
                        <svg viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25zM12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
                    </a>
                <?php endif; ?>

                <?php if ($tiktok_link !== ''): ?>
                    <a href="<?= htmlspecialchars($tiktok_link) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-square soc-tt" aria-label="TikTok" title="TikTok">
                        <svg viewBox="0 0 24 24"><path d="M19.6 6.5a4.8 4.8 0 0 1-3.1-4.1V2h-3.3v13.6a2.9 2.9 0 1 1-2.9-2.9c.3 0 .6 0 .9.1V9.5a6.2 6.2 0 0 0-.9-.1A6.2 6.2 0 1 0 16.5 15.6V8.8a8.1 8.1 0 0 0 4.7 1.5V7c-.6 0-1.1-.2-1.6-.5z"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-copyright-bar">
            Copyright &copy; <?= date('Y') ?> <?= $site_title ?>. All rights reserved | <a href="<?= htmlspecialchars($footer_link) ?>" target="_blank" rel="noopener noreferrer">ডেভেলপার</a>
        </div>
    </footer>

</div>

<div class="modal-overlay" id="footer-info-modal">
    <div class="modal-box alert-modal-box">
        <div class="modal-icon">📄</div>
        <div class="modal-title" id="footer-info-title">তথ্য</div>
        <div class="modal-desc" id="footer-info-desc" style="text-align: left; white-space: pre-line; color: #334155;"></div>
        <div class="modal-actions">
            <button type="button" class="alert-btn" onclick="closeFooterInfoModal()">বন্ধ করুন</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="customer-auth-modal">
    <div class="modal-box" style="border-top: 5px solid #059669;">
        <div class="modal-icon">👤</div>
        <div class="modal-title">কাস্টমার অ্যাকাউন্ট</div>
        <div class="modal-desc" style="margin-bottom: 14px;">একবার আইডি ও পাসওয়ার্ড তৈরি করলে পরের অর্ডারে সহজেই লগইন করতে পারবেন।</div>

        <div class="auth-tabs">
            <button type="button" class="auth-tab-btn active" id="tab-login-btn" onclick="switchAuthTab('login')">লগইন</button>
            <button type="button" class="auth-tab-btn" id="tab-signup-btn" onclick="switchAuthTab('signup')">নতুন অ্যাকাউন্ট (সাইন আপ)</button>
        </div>

        <form id="customer-login-form" class="auth-form-box" onsubmit="handleCustomerLogin(event)">
            <div class="form-group">
                <label>ফোন নাম্বার বা ইমেইল অ্যাড্রেস *</label>
                <input type="text" id="login-identifier" placeholder="01XXXXXXXXX অথবা email@example.com" required>
            </div>
            <div class="form-group">
                <label>পাসওয়ার্ড *</label>
                <input type="password" id="login-password" placeholder="আপনার পাসওয়ার্ড দিন" required>
            </div>
            <button type="submit" class="auth-submit-btn">লগইন করুন</button>
        </form>

        <form id="customer-signup-form" class="auth-form-box hidden" onsubmit="handleCustomerSignup(event)">
            <div class="form-group">
                <label>আপনার নাম *</label>
                <input type="text" id="signup-name" placeholder="পূর্ণ নাম লিখুন" required>
            </div>
            <div class="form-group">
                <label>পার্সোনাল ফোন নাম্বার (১১ ডিজিট) *</label>
                <input type="tel" id="signup-phone" placeholder="01XXXXXXXXX" pattern="[0-9]{11}" required>
            </div>
            <div class="form-group">
                <label>ইমেইল অ্যাড্রেস *</label>
                <input type="email" id="signup-email" placeholder="example@gmail.com" required>
            </div>
            <div class="form-group">
                <label>পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর) *</label>
                <input type="password" id="signup-password" placeholder="পাসওয়ার্ড তৈরি করুন" minlength="6" required>
            </div>
            <div class="form-group">
                <label>ডিফল্ট ঠিকানা (ঐচ্ছিক)</label>
                <input type="text" id="signup-address" placeholder="অর্ডারের জন্য সংরক্ষিত ঠিকানা">
            </div>
            <button type="submit" class="auth-submit-btn">অ্যাকাউন্ট তৈরি করুন</button>
        </form>

        <div id="auth-feedback-msg" class="auth-feedback"></div>

        <div class="modal-actions" style="margin-top: 14px;">
            <button type="button" class="alert-btn" style="background: #1e293b;" onclick="closeCustomerAuthModal()">বন্ধ করুন</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="tracking-modal">
    <div class="modal-box" style="border-top: 5px solid #f59e0b;">
        <div class="modal-icon">📦</div>
        <div class="modal-title">পার্সেল ট্র্যাকিং</div>
        <div class="modal-desc" style="margin-bottom: 15px;">অর্ডার করার সময় ব্যবহৃত ১১ ডিজিটের মোবাইল নাম্বার দিয়ে আপনার পার্সেলের বর্তমান অবস্থা দেখুন।</div>
        <div style="display: flex; gap: 8px; margin-bottom: 15px;">
            <input type="tel" id="track-phone-input" placeholder="01XXXXXXXXX" style="flex:1; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:15px;">
            <button onclick="searchParcelByPhone()" style="background:#059669; color:white; border:none; padding:0 18px; border-radius:8px; font-weight:700; cursor:pointer;">খুঁজুন</button>
        </div>
        <div id="tracking-results-area" style="max-height: 280px; overflow-y: auto; margin-bottom: 15px;"></div>
        <div class="modal-actions">
            <button class="alert-btn" style="background: #1e293b;" onclick="closeTrackingModal()">বন্ধ করুন</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="cart-modal">
    <div class="modal-box">
        <div class="modal-icon">🛍️</div>
        <div class="modal-title">আইটেমটি যুক্ত হয়েছে!</div>
        <div class="modal-desc">আপনার নির্বাচিত বোরকাটি কার্টে যোগ করা হয়েছে। আপনি কি এখনই অর্ডার শেষ করতে চান নাকি আরও কেনাকাটা করবেন?</div>
        <div class="modal-actions">
            <button class="btn-checkout" onclick="scrollToCheckout()">অর্ডার কনফার্ম করুন</button>
            <button class="btn-continue" onclick="closeModal()">আরও কেনাকাটা করুন</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="alert-modal">
    <div class="modal-box alert-modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title" id="alert-title">সতর্কতা</div>
        <div class="modal-desc" id="alert-desc">দয়া করে কার্টে অন্তত একটি প্রোডাক্ট যোগ করুন।</div>
        <div class="modal-actions">
            <button class="alert-btn" onclick="closeAlertModal()">ঠিক আছে</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="cooldown-modal">
    <div class="modal-box alert-modal-box" style="border-top-color: #f59e0b;">
        <div class="modal-icon">⏳</div>
        <div class="modal-title" style="color: #b45309;">অর্ডার লিমিট নির্দেশিকা</div>
        <div class="modal-desc">
            <p style="margin-bottom: 12px; font-weight: 600; color: #1e293b;">
                আপনি ইতোমধ্যেই একটি অর্ডার সফলভাবে সম্পন্ন করেছেন। পুনরায় অর্ডার করতে আপনাকে অপেক্ষা করতে হবে:
            </p>
            <div style="background: #fef3c7; border: 2px dashed #f59e0b; padding: 12px; border-radius: 8px; font-weight: 700; font-size: 20px; color: #b45309; margin-bottom: 15px;">
                ⏱️ <span id="cooldown-timer-display">০১ মিনিট ০০ সেকেন্ড</span>
            </div>
            <p style="font-size: 14px; color: #475569; margin-bottom: 15px;">
                যেকোনো জরুরি তথ্য, সংশোধন বা নতুন অর্ডারের প্রয়োজনে সরাসরি আমাদের সাথে যোগাযোগ করুন:
            </p>
            
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $hotline_phone)) ?>" style="background: #dc2626; color: white; padding: 10px 16px; border-radius: 8px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; box-shadow: 0 4px 10px rgba(220,38,38,0.3);">
                    📞 হটলাইন কল করুন
                </a>
                <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" style="background: #25D366; color: white; padding: 10px 16px; border-radius: 8px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; box-shadow: 0 4px 10px rgba(37,211,102,0.3);">
                    💬 হোয়াটসঅ্যাপ চ্যাট
                </a>
            </div>
        </div>
        <div class="modal-actions" style="margin-top: 15px;">
            <button class="alert-btn" onclick="closeCooldownModal()" style="background: #1e293b;">ঠিক আছে</button>
        </div>
    </div>
</div>

<div class="floating-chat-container">
    <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" class="chat-btn whatsapp-btn" title="WhatsApp Chat">
        <svg viewBox="0 0 32 32">
            <path d="M16 2a14 14 0 0 0-11.4 22.1L3 29l5.1-1.5A14 14 0 1 0 16 2zm0 25.6a11.5 11.5 0 0 1-5.9-1.6l-.4-.2-3.1.9.9-3-.3-.4A11.6 11.6 0 1 1 16 27.6zm6.4-8.7c-.3-.2-2-1-2.3-1.1s-.5-.2-.7.2-.8 1.1-1 1.3-.4.2-.7 0a9 9 0 0 1-2.6-1.6 9.8 9.8 0 0 1-1.8-2.3c-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.4.3-.6s0-.4-.1-.6-.7-1.7-1-2.3c-.3-.6-.6-.5-.8-.5h-.7c-.2 0-.7.1-1 .5a4.3 4.3 0 0 0-1.3 3.2c0 1.9 1.4 3.7 1.6 3.9s2.7 4.2 6.6 5.9c1 .4 1.7.7 2.3.9.9.3 1.8.3 2.5.2.8-.1 2.3-.9 2.6-1.8s.3-1.7.2-1.8-.1-.1-.3-.2-.6-.4z"/>
        </svg>
    </a>
    <a href="https://m.me/dhakaborkabd" target="_blank" class="chat-btn messenger-btn" title="Messenger Chat">
        <svg viewBox="0 0 32 32">
            <path d="M16 2C8.3 2 2 7.9 2 15.2c0 4.2 2 7.9 5.2 10.3V29l3.3-1.8c1.7.5 3.6.8 5.5.8 7.7 0 14-5.9 14-13.2S23.7 2 16 2zm1.6 17.8l-3.6-3.8-7 3.8 7.7-8.2 3.7 3.8 6.9-3.8-7.7 8.2z"/>
        </svg>
    </a>
</div>

<script>
    const TELEGRAM_TOKEN = "8329131844:AAGhjx5mxK8djw2q2aqOIMRHqI2SQTneV2Q";
    const TELEGRAM_CHAT_ID = "8763624743";
    const COOLDOWN_MINUTES = <?= $cooldown_minutes ?>;
    const COOLDOWN_DURATION_MS = COOLDOWN_MINUTES * 60 * 1000;
    let cooldownTimerInterval = null;
    let loggedInCustomer = null;

    const productsData = [
        {
            id: 1,
            title: "এডজাস্ট কোটি বোরকা",
            price: "৳ ৭৯৯",
            numericPrice: 799,
            regularPrice: 1065,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/received_1387280466207370.jpeg", color: "ব্ল্যাক" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1785008063518-1.png", color: "জলপাই" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1785008098574.png", color: "কলিজা" }
            ]
        },
        {
            id: 2,
            title: "Premium Leica Borka",
            price: "৳ ১,২৪৯",
            numericPrice: 1249,
            regularPrice: 1665,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1772308375-fb_img_17548106005151756119846.jpg", color: "কালো" }
            ]
        },
        {
            id: 3,
            title: "১ পার্ট মরিয়ম বোরকা",
            price: "৳ ৬৯৯",
            numericPrice: 699,
            regularPrice: 999,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000037822.jpg", color: "কালো" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000037820.jpg", color: "কলিজা" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000037819.jpg", color: "জলপাই" }
            ]
        },
        {
            id: 4,
            title: "মরিয়ম বোরকা এস পাথর",
            price: "৳ ৬৯৯",
            numericPrice: 699,
            regularPrice: 999,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/clean-1000040634.jpg", color: "কালো" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/1790887957325.jpg", color: "কলিজা" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/Screenshot_2024-10-23-22-09-53-47_f598e1360c96b5a5aa16536c303cff92.jpg", color: "জলপাই" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/Screenshot_2024-10-23-22-10-50-32_f598e1360c96b5a5aa16536c303cff92.jpg", color: "মেরুন" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/Screenshot_2024-10-23-22-08-35-78_f598e1360c96b5a5aa16536c303cff92.jpg", color: "মাংস" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/Screenshot_2024-10-23-22-09-07-16_f598e1360c96b5a5aa16536c303cff92.jpg", color: "ইয়ালু" }
            ]
        },
        {
            id: 5,
            title: "এক পার্ট লেইস বোরকা",
            price: "৳ ৭৯৯",
            numericPrice: 799,
            regularPrice: 1050,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/IMG-20260726-WA0003.jpg", color: "কালো" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1785005295909.png", color: "কলিজা" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1789755367986.png", color: "জলপাই" }
            ]
        },
        {
            id: 6,
            title: "মরিয়ম কুচি বোরকা",
            price: "৳ ১,১৪৯",
            numericPrice: 1149,
            regularPrice: 1750,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1772315045-img-20250616-wa00031750102269.jpg", color: "জলপাই" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1772315045-img_20250616_1754421750102921-1.jpg", color: "কালো" }
            ]
        },
        {
            id: 7,
            title: "স্টুডেন্ট আবায়া",
            price: "৳ ৬৯৯",
            numericPrice: 699,
            regularPrice: 999,
            hasHijabAddon: true,
            hasSize: true,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/IMG-20260718-WA0007.jpg", color: "কালো" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/1789727044951.png", color: "জলপাই" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/09/IMG-20260718-WA0005.jpg", color: "কলিজা" }
            ]
        },
        {
            id: 8,
            title: "ইনস্ট্যান্ট রেডি হিজাব",
            price: "৳ ৯৯৯",
            numericPrice: 999,
            regularPrice: 1350,
            hasHijabAddon: false,
            hasSize: false,
            images: [
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709993542.jpg", color: "কালো" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709743082.jpg", color: "কলিজা" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709816592.jpg", color: "পানি" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709721962.jpg", color: "জলপাই" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709966412.jpg", color: "লাক্স" },
                { url: "https://offer.dhakaborka.com/wp-content/uploads/2026/10/FB_IMG_17909709465272.jpg", color: "দুধ কপি" }
            ]
        }
    ];

    let cart = [];

    function openFooterInfoModal(title, desc) {
        document.getElementById('footer-info-title').innerText = title;
        document.getElementById('footer-info-desc').innerText = desc;
        document.getElementById('footer-info-modal').classList.add('active');
    }

    function closeFooterInfoModal() {
        document.getElementById('footer-info-modal').classList.remove('active');
    }

    function renderCustomerBar() {
        const container = document.getElementById('customer-auth-controls');
        if (loggedInCustomer) {
            container.innerHTML = `
                <span class="customer-badge-text">👋 ${loggedInCustomer.full_name} (${loggedInCustomer.phone})</span>
                <button class="top-bar-btn btn-customer-logout" onclick="handleCustomerLogout()">লগআউট</button>
            `;
        } else {
            container.innerHTML = `
                <button class="top-bar-btn btn-customer-auth" onclick="openCustomerAuthModal('login')">🔐 কাস্টমার লগইন / সাইন আপ</button>
            `;
        }
    }

    function applyCustomerToOrderForm(customer) {
        if (!customer) return;
        const nameEl = document.getElementById('cust-name');
        const phoneEl = document.getElementById('cust-phone');
        const addrEl = document.getElementById('cust-address');
        if (nameEl && customer.full_name) nameEl.value = customer.full_name;
        if (phoneEl && customer.phone) phoneEl.value = customer.phone;
        if (addrEl && customer.default_address && !addrEl.value.trim()) {
            addrEl.value = customer.default_address;
        }
    }

    function checkCustomerSession() {
        fetch('customer-auth.php?action=session')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'logged_in' && data.customer) {
                    loggedInCustomer = data.customer;
                    renderCustomerBar();
                    applyCustomerToOrderForm(loggedInCustomer);
                }
            })
            .catch(() => {});
    }

    function openCustomerAuthModal(defaultTab = 'login') {
        document.getElementById('auth-feedback-msg').innerText = '';
        switchAuthTab(defaultTab);
        document.getElementById('customer-auth-modal').classList.add('active');
    }

    function closeCustomerAuthModal() {
        document.getElementById('customer-auth-modal').classList.remove('active');
    }

    function switchAuthTab(tab) {
        const loginBtn = document.getElementById('tab-login-btn');
        const signupBtn = document.getElementById('tab-signup-btn');
        const loginForm = document.getElementById('customer-login-form');
        const signupForm = document.getElementById('customer-signup-form');
        document.getElementById('auth-feedback-msg').innerText = '';

        if (tab === 'signup') {
            signupBtn.classList.add('active');
            loginBtn.classList.remove('active');
            signupForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
        } else {
            loginBtn.classList.add('active');
            signupBtn.classList.remove('active');
            loginForm.classList.remove('hidden');
            signupForm.classList.add('hidden');
        }
    }

    function handleCustomerSignup(e) {
        e.preventDefault();
        const feedback = document.getElementById('auth-feedback-msg');
        feedback.style.color = '#334155';
        feedback.innerText = 'অ্যাকাউন্ট তৈরি হচ্ছে...';

        const payload = {
            action: 'signup',
            full_name: document.getElementById('signup-name').value.trim(),
            phone: document.getElementById('signup-phone').value.trim(),
            email: document.getElementById('signup-email').value.trim(),
            password: document.getElementById('signup-password').value,
            default_address: document.getElementById('signup-address').value.trim()
        };

        fetch('customer-auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                loggedInCustomer = data.customer;
                renderCustomerBar();
                applyCustomerToOrderForm(loggedInCustomer);
                feedback.style.color = '#059669';
                feedback.innerText = data.message;
                setTimeout(() => closeCustomerAuthModal(), 800);
            } else {
                feedback.style.color = '#dc2626';
                feedback.innerText = data.message || 'সাইন আপ ব্যর্থ হয়েছে।';
            }
        })
        .catch(() => {
            feedback.style.color = '#dc2626';
            feedback.innerText = 'সার্ভার সংযোগে সমস্যা হয়েছে।';
        });
    }

    function handleCustomerLogin(e) {
        e.preventDefault();
        const feedback = document.getElementById('auth-feedback-msg');
        feedback.style.color = '#334155';
        feedback.innerText = 'লগইন হচ্ছে...';

        const payload = {
            action: 'login',
            identifier: document.getElementById('login-identifier').value.trim(),
            password: document.getElementById('login-password').value
        };

        fetch('customer-auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                loggedInCustomer = data.customer;
                renderCustomerBar();
                applyCustomerToOrderForm(loggedInCustomer);
                feedback.style.color = '#059669';
                feedback.innerText = data.message;
                setTimeout(() => closeCustomerAuthModal(), 800);
            } else {
                feedback.style.color = '#dc2626';
                feedback.innerText = data.message || 'লগইন ব্যর্থ হয়েছে।';
            }
        })
        .catch(() => {
            feedback.style.color = '#dc2626';
            feedback.innerText = 'সার্ভার সংযোগে সমস্যা হয়েছে।';
        });
    }

    function handleCustomerLogout() {
        fetch('customer-auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'logout' })
        })
        .then(() => {
            loggedInCustomer = null;
            renderCustomerBar();
        })
        .catch(() => {
            loggedInCustomer = null;
            renderCustomerBar();
        });
    }

    function generateOrderId() {
        const date = new Date();
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const randomHex = Math.floor(Math.random() * 0x10000).toString(16).toUpperCase().padStart(4, '0');
        return `DB-${year}${month}${day}-${randomHex}`;
    }

    function convertToBn(num) {
        const bnDigits = {'0':'০', '1':'১', '2':'২', '3':'৩', '4':'৪', '5':'৫', '6':'৬', '7':'৭', '8':'৮', '9':'৯'};
        return num.toString().replace(/[0-9]/g, w => bnDigits[w]);
    }

    function toBnNumerals(num) {
        const bnDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return String(num).padStart(2, '0').split('').map(d => bnDigits[d] || d).join('');
    }

    function renderProducts() {
        const grid = document.getElementById('product-grid');
        grid.innerHTML = '';

        productsData.forEach(prod => {
            let thumbHTML = '';
            prod.images.forEach((imgObj, idx) => {
                const isActive = idx === 0 ? 'active' : '';
                thumbHTML += `
                    <div class="thumb-box ${isActive}" onclick="changeProductImage(${prod.id}, ${idx}, '${imgObj.color}', this)">
                        <img src="${imgObj.url}" class="thumb-img" alt="${imgObj.color}">
                        <span>${imgObj.color}</span>
                    </div>
                `;
            });

            const discountPercent = Math.round(((prod.regularPrice - prod.numericPrice) / prod.regularPrice) * 100);
            const formattedRegularPrice = convertToBn(prod.regularPrice);
            const formattedDiscount = convertToBn(discountPercent);

            let sizeSelectHTML = '';
            if (prod.hasSize) {
                sizeSelectHTML = `
                    <div class="option-group">
                        <label>সাইজ:</label>
                        <select id="size-select-${prod.id}">
                            <option value="50 (বডি 44)">৫০ - বডি ৪৪</option>
                            <option value="52 (বডি 46)">৫২ - বডি ৪৬</option>
                            <option value="54 (বডি 48)">৫৪ - বডি ৪৮</option>
                            <option value="56 (বডি 48)">৫৬ - বডি ৪৮</option>
                            <option value="58 (বডি 48)">৫৮ - বডি ৪৮</option>
                        </select>
                    </div>
                `;
            }

            let hijabAddonHTML = '';
            if (prod.hasHijabAddon) {
                hijabAddonHTML = `
                    <label class="card-hijab-addon">
                        <input type="checkbox" id="hijab-check-${prod.id}">
                        <span>ম্যাচিং হিজাব যুক্ত করুন (+৳২৫০)</span>
                    </label>
                `;
            }

            const card = document.createElement('div');
            card.className = 'product-card';
            card.id = `product-card-${prod.id}`;
            card.innerHTML = `
                <div>
                    <div class="img-container">
                        <div class="discount-badge">${formattedDiscount}% ছাড়</div>
                        <img id="main-img-${prod.id}" class="main-img" src="${prod.images[0].url}" alt="${prod.title}">
                        <div class="thumb-gallery">${thumbHTML}</div>
                    </div>
                    <div class="product-title">${prod.title}</div>
                    
                    <div class="price-container">
                        <div class="product-price">${prod.price}</div>
                        <div class="original-price">৳ ${formattedRegularPrice}</div>
                    </div>
                    
                    <div class="option-row">
                        <div class="option-group">
                            <label>কালার:</label>
                            <select id="color-select-${prod.id}">
                                ${prod.images.map(imgObj => `<option value="${imgObj.color}">${imgObj.color}</option>`).join('')}
                            </select>
                        </div>
                        ${sizeSelectHTML}
                    </div>

                    <div class="option-row">
                        <div class="option-group">
                            <label>পরিমাণ:</label>
                            <input type="number" id="qty-input-${prod.id}" value="1" min="1" style="width:100%;">
                        </div>
                    </div>

                    ${hijabAddonHTML}
                </div>

                <button class="add-cart-btn" onclick="addToCart(${prod.id})">কার্টে যোগ করুন</button>
            `;
            grid.appendChild(card);
        });
    }

    function changeProductImage(prodId, imgIdx, colorName, thumbElem) {
        const prod = productsData.find(p => p.id === prodId);
        if (!prod) return;

        document.getElementById(`main-img-${prodId}`).src = prod.images[imgIdx].url;
        document.getElementById(`color-select-${prodId}`).value = colorName;

        const parentCard = document.getElementById(`product-card-${prodId}`);
        const thumbs = parentCard.querySelectorAll('.thumb-box');
        thumbs.forEach(t => t.classList.remove('active'));
        thumbElem.classList.add('active');
    }

    function addToCart(prodId) {
        const prod = productsData.find(p => p.id === prodId);
        if (!prod) return;

        const selectedColor = document.getElementById(`color-select-${prodId}`).value;
        const selectedSize = prod.hasSize ? document.getElementById(`size-select-${prodId}`).value : 'প্রযোজ্য নয়';
        const quantity = parseInt(document.getElementById(`qty-input-${prodId}`).value) || 1;
        
        let hasHijab = false;
        if (prod.hasHijabAddon) {
            hasHijab = document.getElementById(`hijab-check-${prodId}`).checked;
        }

        const itemPrice = prod.numericPrice + (hasHijab ? 250 : 0);
        const itemTitle = prod.title + (hasHijab ? " (+হিজাব)" : "");

        const existingIdx = cart.findIndex(item => 
            item.id === prodId && item.color === selectedColor && item.size === selectedSize && item.hasHijab === hasHijab
        );

        if (existingIdx > -1) {
            cart[existingIdx].qty += quantity;
        } else {
            cart.push({
                id: prodId,
                title: itemTitle,
                price: itemPrice,
                color: selectedColor,
                size: selectedSize,
                qty: quantity,
                hasHijab: hasHijab
            });
        }

        renderCart();
        openModal();
    }

    function renderCart() {
        const cartSection = document.getElementById('cart-section');
        const cartBody = document.getElementById('cart-items-body');
        const checkoutSection = document.getElementById('checkout-section');
        
        if (cart.length === 0) {
            cartSection.classList.add('hidden');
            if (checkoutSection && document.getElementById('success-msg').classList.contains('hidden')) {
                checkoutSection.classList.add('hidden');
            }
            calculateGrandTotal();
            return;
        }

        cartSection.classList.remove('hidden');
        cartBody.innerHTML = '';

        cart.forEach((item, index) => {
            const tr = document.createElement('tr');
            let sizeInfoText = item.size !== 'প্রযোজ্য নয়' ? `, সাইজ: ${item.size}` : '';
            tr.innerHTML = `
                <td><b>${item.title}</b></td>
                <td>কালার: ${item.color}${sizeInfoText}<br>পরিমাণ: ${item.qty} টি</td>
                <td>৳ ${item.price * item.qty}</td>
                <td><button class="remove-btn" onclick="removeFromCart(${index})">মুছে ফেলুন</button></td>
            `;
            cartBody.appendChild(tr);
        });

        calculateGrandTotal();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function calculateGrandTotal() {
        let subtotal = 0;
        let totalItems = 0;
        let hasAnyHijab = false;

        cart.forEach(item => {
            subtotal += item.price * item.qty;
            totalItems += item.qty;
            if (item.hasHijab) {
                hasAnyHijab = true;
            }
        });

        let shippingCost = parseInt(document.getElementById('delivery-area').value) || 150;
        
        if (totalItems >= 3) {
            shippingCost = 0;
            document.getElementById('free-shipping-msg').style.background = '#dcfce7';
            document.getElementById('free-shipping-msg').style.color = '#166534';
            document.getElementById('free-shipping-msg').innerHTML = '🎉 অভিনন্দন! আপনি ৩টি বা তার বেশি প্রোডাক্ট অর্ডার করায় ফ্রি ডেলিভারি পাচ্ছেন!';
        } else {
            document.getElementById('free-shipping-msg').style.background = 'var(--soft-tint)';
            document.getElementById('free-shipping-msg').style.color = 'var(--primary-dark)';
            document.getElementById('free-shipping-msg').innerHTML = '🎉 যে কোনো ৩টি বোরকা অর্ডার করলেই সম্পূর্ণ ফ্রি ডেলিভারি!';
        }

        const selectedPayment = document.querySelector('input[name="payment_method"]:checked')?.value || 'cod';
        let bkashDiscount = 0;

        if (selectedPayment === 'bkash' && subtotal > 0) {
            const discountRate = hasAnyHijab ? 0.05 : 0.03;
            const rawDiscount = Math.round(subtotal * discountRate);
            bkashDiscount = Math.min(rawDiscount, 150);
        }

        const discountRow = document.getElementById('bkash-discount-row');
        if (bkashDiscount > 0) {
            discountRow.classList.remove('hidden');
            document.getElementById('bkash-discount-val').innerText = bkashDiscount;
        } else {
            discountRow.classList.add('hidden');
            document.getElementById('bkash-discount-val').innerText = '0';
        }

        const grandTotal = subtotal - bkashDiscount + shippingCost;

        document.getElementById('subtotal-val').innerText = subtotal;
        document.getElementById('shipping-val').innerText = shippingCost;
        document.getElementById('grand-total-val').innerText = grandTotal;
    }

    function switchPaymentMethod(method) {
        const cardCod = document.getElementById('card-cod');
        const cardBkash = document.getElementById('card-bkash');
        const bkashBox = document.getElementById('bkash-details-box');
        const bkashNumInput = document.getElementById('bkash-number');
        const bkashTrxInput = document.getElementById('bkash-trxid');
        const submitBtn = document.getElementById('submit-btn');

        if (method === 'bkash') {
            document.querySelector('input[value="bkash"]').checked = true;
            cardBkash.classList.add('active-bkash');
            cardCod.classList.remove('active-cod');
            bkashBox.classList.remove('hidden');
            
            bkashNumInput.setAttribute('required', 'true');
            bkashTrxInput.setAttribute('required', 'true');
            submitBtn.innerText = "অর্ডার সম্পূর্ণ করুন (বিকাশ পেমেন্ট)";
        } else {
            document.querySelector('input[value="cod"]').checked = true;
            cardCod.classList.add('active-cod');
            cardBkash.classList.remove('active-bkash');
            bkashBox.classList.add('hidden');
            
            bkashNumInput.removeAttribute('required');
            bkashTrxInput.removeAttribute('required');
            submitBtn.innerText = "অর্ডার সম্পূর্ণ করুন (ক্যাশ অন ডেলিভারি)";
        }

        calculateGrandTotal();
    }

    function getRemainingCooldownSecs() {
        if (COOLDOWN_DURATION_MS <= 0) {
            localStorage.removeItem('dhaka_borka_last_order_time');
            return 0;
        }
        const lastOrderTime = localStorage.getItem('dhaka_borka_last_order_time');
        if (!lastOrderTime) return 0;

        const elapsed = Date.now() - parseInt(lastOrderTime, 10);
        if (elapsed < COOLDOWN_DURATION_MS) {
            return Math.ceil((COOLDOWN_DURATION_MS - elapsed) / 1000);
        } else {
            localStorage.removeItem('dhaka_borka_last_order_time');
            return 0;
        }
    }

    function showCooldownModal(remainingSecs) {
        clearInterval(cooldownTimerInterval);
        let currentRemaining = remainingSecs;

        function updateDisplay() {
            if (currentRemaining <= 0) {
                clearInterval(cooldownTimerInterval);
                closeCooldownModal();
                localStorage.removeItem('dhaka_borka_last_order_time');
                return;
            }
            const hrs = Math.floor(currentRemaining / 3600);
            const mins = Math.floor((currentRemaining % 3600) / 60);
            const secs = currentRemaining % 60;
            const text = hrs > 0
                ? `${toBnNumerals(hrs)} ঘণ্টা ${toBnNumerals(mins)} মিনিট ${toBnNumerals(secs)} সেকেন্ড`
                : `${toBnNumerals(mins)} মিনিট ${toBnNumerals(secs)} সেকেন্ড`;
            
            const timerElem = document.getElementById('cooldown-timer-display');
            if (timerElem) timerElem.innerText = text;

            currentRemaining--;
        }

        updateDisplay();
        cooldownTimerInterval = setInterval(updateDisplay, 1000);
        document.getElementById('cooldown-modal').classList.add('active');
    }

    function closeCooldownModal() {
        document.getElementById('cooldown-modal').classList.remove('active');
        clearInterval(cooldownTimerInterval);
    }

    function sendOrderToTelegram(orderData) {
        let itemsText = '';
        orderData.cart.forEach((item, idx) => {
            let sizeDetails = item.size !== 'প্রযোজ্য নয়' ? ` | সাইজ: ${item.size}` : '';
            itemsText += `${idx + 1}. *${item.title}*\n   • কালার: ${item.color}${sizeDetails}\n   • পরিমাণ: ${item.qty} টি | মূল্য: ৳${item.price * item.qty}\n`;
        });

        let paymentDetails = `💳 *পেমেন্ট পদ্ধতি:* ${orderData.paymentMethod === 'bkash' ? 'বিকাশ পেমেন্ট' : 'ক্যাশ অন ডেলিভারি'}\n`;
        if (orderData.paymentMethod === 'bkash') {
            paymentDetails += `   • বিকাশ নাম্বার: \`${orderData.bkashNum}\`
   • TrxID: \`${orderData.bkashTrx}\`\n`;
        }

        let discountText = orderData.bkashDiscount > 0 ? `• বিকাশ ডিসকাউন্ট: -৳${orderData.bkashDiscount}\n` : '';

        const textMessage = `🛍️ *নতুন অর্ডার এসেছে!*
🆔 *অর্ডার আইডি:* \`${orderData.orderId}\`

👤 *গ্রাহকের তথ্য:*
• নাম: ${orderData.name}
• ফোন: ${orderData.phone}
• ঠিকানা: ${orderData.address}
• ডেলিভারি এরিয়া: ${orderData.deliveryAreaText}

${paymentDetails}
📦 *অর্ডারকৃত আইটেম:*
${itemsText}
💰 *মূল্যের হিসাব:*
• সাবটোটাল: ৳${orderData.subtotal}
${discountText}• ডেলিভারি চার্জ: ৳${orderData.shipping}
• *সর্বমোট: ৳${orderData.grandTotal}*`;

        const apiEndpoint = `https://api.telegram.org/bot${TELEGRAM_TOKEN}/sendMessage`;
        
        fetch(apiEndpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                chat_id: TELEGRAM_CHAT_ID,
                text: textMessage,
                parse_mode: 'Markdown'
            })
        }).catch(err => console.error('Telegram Notification Error:', err));
    }

    function handleOrderSubmit(e) {
        e.preventDefault();

        const remainingSecs = getRemainingCooldownSecs();
        if (remainingSecs > 0) {
            showCooldownModal(remainingSecs);
            return;
        }

        if (cart.length === 0) {
            showAlertModal('সতর্কতা', 'আপনার কার্ট খালি! দয়া করে অন্তত একটি প্রোডাক্ট যোগ করুন।');
            return;
        }

        const name = document.getElementById('cust-name').value;
        const phone = document.getElementById('cust-phone').value;
        const address = document.getElementById('cust-address').value;
        const deliverySelect = document.getElementById('delivery-area');
        const deliveryAreaText = deliverySelect.options[deliverySelect.selectedIndex].text;
        
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        let bkashNum = '';
        let bkashTrx = '';

        if (!name || !phone || !address) {
            showAlertModal('তথ্য অসম্পূর্ণ', 'দয়া করে আপনার নাম, মোবাইল নাম্বার এবং সম্পূর্ণ ঠিকানা প্রদান করুন।');
            return;
        }

        if (paymentMethod === 'bkash') {
            bkashNum = document.getElementById('bkash-number').value.trim();
            bkashTrx = document.getElementById('bkash-trxid').value.trim();

            if (!bkashNum || !bkashTrx) {
                showAlertModal('তথ্য অসম্পূর্ণ', 'দয়া করে পেমেন্টকৃত বিকাশ নাম্বার এবং ট্রানজেকশন আইডি (TrxID) প্রদান করুন।');
                return;
            }
        }

        const orderId = generateOrderId();
        const subtotal = parseInt(document.getElementById('subtotal-val').innerText) || 0;
        const bkashDiscount = parseInt(document.getElementById('bkash-discount-val').innerText) || 0;
        const shipping = parseInt(document.getElementById('shipping-val').innerText) || 0;
        const grandTotal = parseInt(document.getElementById('grand-total-val').innerText) || 0;

        const orderPayload = {
            orderId: orderId,
            customerId: loggedInCustomer ? loggedInCustomer.id : null,
            name: name,
            phone: phone,
            address: address,
            deliveryAreaText: deliveryAreaText,
            paymentMethod: paymentMethod,
            bkashNum: bkashNum,
            bkashTrx: bkashTrx,
            cart: [...cart],
            subtotal: subtotal,
            bkashDiscount: bkashDiscount,
            shipping: shipping,
            grandTotal: grandTotal
        };

        sendOrderToTelegram(orderPayload);

        fetch('save-order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(orderPayload)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Database Save Response:', data);
        })
        .catch(err => {
            console.error('Database Save Error:', err);
        });

        if (COOLDOWN_DURATION_MS > 0) {
            localStorage.setItem('dhaka_borka_last_order_time', Date.now().toString());
        }

        document.getElementById('display-order-id').innerText = orderId;
        document.getElementById('order-form').classList.add('hidden');
        document.getElementById('success-msg').classList.remove('hidden');

        if (typeof fbq !== 'undefined') {
            fbq('track', 'Purchase', {
                value: grandTotal,
                currency: 'BDT'
            });
        }
        if (typeof ttq !== 'undefined') {
            ttq.track('CompletePayment', {
                value: grandTotal,
                currency: 'BDT'
            });
        }
    }

    function openTrackingModal() {
        document.getElementById('tracking-modal').classList.add('active');
    }
    function closeTrackingModal() {
        document.getElementById('tracking-modal').classList.remove('active');
    }
    function searchParcelByPhone() {
        const phone = document.getElementById('track-phone-input').value.trim();
        const resultArea = document.getElementById('tracking-results-area');
        if (!phone) {
            resultArea.innerHTML = '<p style="color:#dc2626; font-weight:600;">দয়া করে আপনার মোবাইল নাম্বার লিখুন।</p>';
            return;
        }
        resultArea.innerHTML = '<p style="color:#64748b;">তথ্য খোঁজা হচ্ছে...</p>';

        fetch('track-parcel.php?phone=' + encodeURIComponent(phone))
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.orders.length > 0) {
                    let html = '';
                    data.orders.forEach(ord => {
                        let courierInfo = ord.steadfast_tracking_code 
                            ? `<div style="margin-top:6px; padding:6px 10px; background:#eff6ff; border-radius:6px; border:1px dashed #3b82f6; font-size:13px;">
                                🚚 <b>Steadfast Tracking Code:</b> ${ord.steadfast_tracking_code} <br>
                                📡 <b>কুরিয়ার লাইভ স্ট্যাটাস:</b> <span style="color:#1d4ed8; font-weight:700;">${ord.live_courier_status || 'In Transit'}</span>
                               </div>`
                            : `<div style="margin-top:6px; font-size:13px; color:#64748b;">⏳ পার্সেলটি প্যাকিং/প্রসেসিং পর্যায়ে আছে।</div>`;

                        html += `
                            <div class="track-item-card">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                                    <b style="color:#0f172a;">🆔 ${ord.order_id}</b>
                                    <span class="track-status-pill">${ord.order_status}</span>
                                </div>
                                <div style="font-size:13px; color:#334155;">
                                    <b>নাম:</b> ${ord.name} | <b>মোট বিল:</b> ৳${ord.grand_total}<br>
                                    <b>ঠিকানা:</b> ${ord.address}<br>
                                    <b>তারিখ:</b> ${ord.created_at}
                                </div>
                                ${courierInfo}
                            </div>
                        `;
                    });
                    resultArea.innerHTML = html;
                } else {
                    resultArea.innerHTML = '<p style="color:#dc2626; font-weight:600;">এই নাম্বারে কোনো অর্ডার পাওয়া যায়নি!</p>';
                }
            })
            .catch(() => {
                resultArea.innerHTML = '<p style="color:#dc2626;">সার্ভার সংযোগে সমস্যা হয়েছে।</p>';
            });
    }

    function openModal() {
        document.getElementById('cart-modal').classList.add('active');
    }
    function closeModal() {
        document.getElementById('cart-modal').classList.remove('active');
    }
    function scrollToCheckout() {
        closeModal();
        if (cart.length === 0) {
            showAlertModal('সতর্কতা', 'আপনার কার্ট খালি! অর্ডার ফর্ম দেখতে দয়া করে আগে অন্তত একটি প্রোডাক্ট কার্টে যোগ করুন।');
            return;
        }
        const checkoutSection = document.getElementById('checkout-section');
        checkoutSection.classList.remove('hidden');
        checkoutSection.scrollIntoView({ behavior: 'smooth' });
    }

    function showAlertModal(title, desc) {
        document.getElementById('alert-title').innerText = title;
        document.getElementById('alert-desc').innerText = desc;
        document.getElementById('alert-modal').classList.add('active');
    }
    function closeAlertModal() {
        document.getElementById('alert-modal').classList.remove('active');
    }

    function toggleFaq(btn) {
        const item = btn.parentElement;
        item.classList.toggle('active');
    }

    function startTimer() {
        let duration = (7 * 3600) + (39 * 60);
        setInterval(() => {
            let hours = Math.floor(duration / 3600);
            let minutes = Math.floor((duration % 3600) / 60);
            let seconds = duration % 60;

            document.getElementById('offer-hours').innerText = hours < 10 ? '০' + hours : toBnNumerals(hours);
            document.getElementById('offer-mins').innerText = minutes < 10 ? '০' + minutes : toBnNumerals(minutes);
            document.getElementById('offer-secs').innerText = seconds < 10 ? '০' + seconds : toBnNumerals(seconds);

            if (duration > 0) {
                duration--;
            } else {
                duration = (7 * 3600) + (39 * 60);
            }
        }, 1000);
    }

    window.onload = function() {
        renderProducts();
        startTimer();
        checkCustomerSession();
    };
</script>

</body>
</html>
