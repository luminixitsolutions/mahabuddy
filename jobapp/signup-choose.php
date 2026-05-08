<?php
$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$segs = array_values(array_filter(explode('/', trim($path, '/'))));
if (count($segs) >= 2) {
    array_pop($segs);
    $appRoot = '/' . implode('/', $segs);
} else {
    $appRoot = '';
}
$employerSignupUrl = $appRoot . '/jobcompany/signup.php';
$candidateSignupUrl = 'signup.php';
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Maha Buddy — create an employer or candidate account">
    <title>Maha Buddy — Sign up</title>

    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="manifest.json" />

    <link rel="apple-touch-icon" href="assets/img/favicon180.png" sizes="180x180">
    <link rel="icon" href="assets/img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/favicon16.png" sizes="16x16" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="font/bootstrap-icons.css">

    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --card: rgba(255, 255, 255, 0.92);
            --employer: #0d3b66;
            --employer-bright: #125e4e;
            --candidate: #3c63e2;
            --candidate-deep: #2d4db8;
            --glow: rgba(60, 99, 226, 0.35);
        }

        * {
            box-sizing: border-box;
        }

        body.portal-landing {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        .portal-landing__bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 120% 80% at 50% -20%, rgba(60, 99, 226, 0.28), transparent 55%),
                radial-gradient(ellipse 90% 60% at 100% 50%, rgba(18, 94, 78, 0.22), transparent 50%),
                radial-gradient(ellipse 80% 50% at 0% 80%, rgba(13, 59, 102, 0.2), transparent 45%),
                linear-gradient(165deg, #e8f0ff 0%, #f0f4ff 35%, #eef6f3 70%, #e5edf8 100%);
        }

        .portal-landing__bg::after {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0.4;
            background-image: url("data:image/svg+xml,%3Csvg width='72' height='72' viewBox='0 0 72 72' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%233c63e2' fill-opacity='0.06' d='M0 0h36v36H0V0zm36 36h36v36H36V36z'/%3E%3C/svg%3E");
        }

        .portal-landing__wrap {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1.25rem 2rem;
        }

        .portal-landing__brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .portal-landing__brand img {
            height: 48px;
            width: auto;
            margin-bottom: 1rem;
        }

        .portal-landing__brand h1 {
            margin: 0 0 0.5rem;
            font-size: clamp(1.5rem, 4vw, 1.85rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .portal-landing__brand p {
            margin: 0;
            font-size: 1rem;
            color: var(--muted);
            max-width: 22rem;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.5;
        }

        .portal-landing__cards {
            width: 100%;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .portal-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: var(--card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 1.125rem;
            padding: 1.35rem 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow:
                0 4px 6px -1px rgba(15, 23, 42, 0.06),
                0 20px 40px -12px rgba(15, 23, 42, 0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .portal-card:hover {
            transform: translateY(-3px);
            box-shadow:
                0 8px 12px -2px rgba(15, 23, 42, 0.08),
                0 24px 48px -12px rgba(15, 23, 42, 0.18);
        }

        .portal-card--employer:hover {
            border-color: rgba(18, 94, 78, 0.35);
        }

        .portal-card--candidate:hover {
            border-color: rgba(60, 99, 226, 0.4);
        }

        .portal-card__inner {
            display: flex;
            align-items: center;
            gap: 1.1rem;
        }

        .portal-card__icon {
            flex-shrink: 0;
            width: 3.25rem;
            height: 3.25rem;
            border-radius: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .portal-card--employer .portal-card__icon {
            background: linear-gradient(145deg, var(--employer) 0%, var(--employer-bright) 100%);
            color: #fff;
            box-shadow: 0 8px 20px -6px rgba(13, 59, 102, 0.55);
        }

        .portal-card--candidate .portal-card__icon {
            background: linear-gradient(145deg, var(--candidate) 0%, var(--candidate-deep) 100%);
            color: #fff;
            box-shadow: 0 8px 20px -6px var(--glow);
        }

        .portal-card__text {
            flex: 1;
            min-width: 0;
        }

        .portal-card__text strong {
            display: block;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            margin-bottom: 0.2rem;
        }

        .portal-card__text span {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.4;
        }

        .portal-card__go {
            flex-shrink: 0;
            color: var(--muted);
            font-size: 1.25rem;
            opacity: 0.7;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .portal-card:hover .portal-card__go {
            transform: translateX(4px);
            opacity: 1;
        }

        .portal-landing__footer {
            margin-top: 2.25rem;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .portal-landing__footer a {
            color: var(--candidate);
            font-weight: 500;
            text-decoration: none;
        }

        .portal-landing__footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 portal-landing" data-page="signup-choose">

    <div class="portal-landing__bg" aria-hidden="true"></div>

    <div class="portal-landing__wrap">
        <header class="portal-landing__brand">
            <img src="logo.png" alt="Maha Buddy" />
            <h1>Create an account</h1>
            <p>Register as a company to post jobs, or as a job seeker to apply and get hired.</p>
        </header>

        <div class="portal-landing__cards" role="navigation" aria-label="Sign up options">
            <a href="<?php echo htmlspecialchars($employerSignupUrl, ENT_QUOTES, 'UTF-8'); ?>" class="portal-card portal-card--employer">
                <div class="portal-card__inner">
                    <div class="portal-card__icon" aria-hidden="true">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <div class="portal-card__text">
                        <strong>Employer Signup</strong>
                        <span>Register your organization and start hiring</span>
                    </div>
                    <span class="portal-card__go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                </div>
            </a>

            <a href="<?php echo htmlspecialchars($candidateSignupUrl, ENT_QUOTES, 'UTF-8'); ?>" class="portal-card portal-card--candidate">
                <div class="portal-card__inner">
                    <div class="portal-card__icon" aria-hidden="true">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div class="portal-card__text">
                        <strong>Candidate Signup</strong>
                        <span>Create your profile to search and apply for jobs</span>
                    </div>
                    <span class="portal-card__go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <p class="portal-landing__footer">Already have an account? <a href="index.php">Back to sign in</a></p>
    </div>

</body>

</html>
