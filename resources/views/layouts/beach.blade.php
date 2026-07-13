<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'AzulShore') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
      :root {
        --bg: #f1f4f0;
        --surface: #ffffff;
        --surface-soft: #f8f7f3;
        --text: #0b1721;
        --muted: #64707b;
        --primary: #0f8c76;
        --primary-dark: #0a5f47;
        --accent: #4ac5a2;
        --shadow: 0 20px 56px rgba(10, 35, 40, 0.12);
      }

      * { box-sizing: border-box; }
      body {
        margin: 0;
        font-family: 'Poppins', system-ui, Arial, Helvetica, sans-serif;
        background: linear-gradient(180deg, #f6f8f5 0%, #eef2eb 100%);
        color: var(--text);
      }

      .navbar-brand {
        font-weight: 700;
        letter-spacing: 0.06em;
      }

      .navbar {
        padding: 1rem 0;
      }

      .navbar-dark .navbar-nav .nav-link {
        color: rgba(255,255,255,0.82);
        font-weight: 500;
      }

      .navbar-dark .navbar-nav .nav-link.active,
      .navbar-dark .navbar-nav .nav-link:hover {
        color: #ffffff;
      }

      .navbar-custom {
        background: radial-gradient(circle at top left, rgba(74,197,162,0.14), transparent 38%),
                    linear-gradient(90deg, rgba(4,55,48,0.98), rgba(4,55,48,0.95));
      }

      .btn-primary-custom {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
      }

      .btn-primary-custom:hover,
      .btn-outline-primary-custom:hover {
        background: var(--primary-dark);
        color: #fff;
      }

      .btn-outline-primary-custom {
        border-color: rgba(255,255,255,0.55);
        color: #fff;
        background: transparent;
      }

      .card-rounded {
        border-radius: 1.75rem;
        background: var(--surface);
        box-shadow: var(--shadow);
        border: none;
      }

      .hero-overlay {
        background: rgba(5, 35, 36, 0.56);
      }

      .section-title {
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--primary);
        font-size: 0.8rem;
      }

      .display-heading {
        font-size: clamp(2.8rem, 5vw, 5rem);
        line-height: 1.02;
        font-weight: 800;
      }

      .hero-subtitle {
        font-size: 1.05rem;
        color: rgba(255,255,255,0.85);
      }

      .feature-card {
        border-radius: 1.5rem;
        background: #fff;
        box-shadow: 0 10px 38px rgba(15, 23, 42, 0.08);
      }

      .feature-card .icon {
        width: 54px;
        height: 54px;
        background: rgba(74,197,162,0.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
        color: var(--primary);
      }

      .form-card {
        border-radius: 2rem;
        background: rgba(255,255,255,0.95);
        box-shadow: 0 30px 80px rgba(15, 23, 42, 0.1);
        border: 1px solid rgba(15, 23, 42, 0.06);
      }

      .form-control,
      .form-select,
      textarea {
        border-radius: 1rem;
        border: 1px solid #e4e7e3;
        background: #fbfaf7;
      }

      .form-control:focus,
      .form-select:focus,
      textarea:focus {
        border-color: rgba(15, 140, 118, 0.5);
        box-shadow: 0 0 0 0.15rem rgba(74,197,162,0.16);
      }

      .footer-dark {
        background: #10231f;
        color: rgba(255,255,255,0.78);
      }

      .footer-dark a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
      }

      .footer-dark a:hover {
        color: #fff;
      }

      .letter-spacing-2 {
        letter-spacing: 0.18em;
      }

      .text-glow {
        text-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
      }
    </style>
  </head>
  <body>
    @include('partials.navbar')

    <main>@yield('content')</main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    @if(session('toast'))
      @php $t = session('toast'); @endphp
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          Swal.fire({
            title: {!! json_encode($t['title']) !!},
            html: {!! json_encode(nl2br(e($t['message']))) !!},
            icon: {!! json_encode($t['type'] ?? 'success') !!},
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
          });
        });
      </script>
    @endif
  </body>
</html>
