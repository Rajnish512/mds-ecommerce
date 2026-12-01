<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop | Mishra Digital Solutions</title>
    <meta name="description" content="Quality products, fair prices and fast delivery from Mishra Digital Solutions.">
    <style>
        :root {
            --bg: #f7f6f3; --surface: #ffffff; --ink: #1d2433; --muted: #5d6676;
            --line: #e4e1da; --brand: #1f5f8b; --brand-ink: #ffffff; --accent: #f2b544;
        }
        @media (prefers-color-scheme: dark) {
            :root { --bg: #12161d; --surface: #1a202a; --ink: #eef1f5; --muted: #a3acba; --line: #2a3240; --brand: #5aa9dc; --brand-ink: #0d1218; }
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--bg); color: var(--ink); line-height: 1.55; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }

        header { background: var(--surface); border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 10; }
        .nav { display: flex; align-items: center; justify-content: space-between; height: 64px; gap: 16px; }
        .logo { font-weight: 800; font-size: 1.25rem; letter-spacing: -0.02em; }
        .logo span { color: var(--brand); }
        .nav ul { list-style: none; display: flex; gap: 24px; font-size: 0.95rem; color: var(--muted); }
        .nav ul a:hover { color: var(--ink); }

        .hero { padding-top: 72px; padding-bottom: 56px; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 48px; align-items: center; }
        .eyebrow { display: inline-block; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--brand); margin-bottom: 14px; }
        h1 { font-size: clamp(2rem, 4.5vw, 3.2rem); line-height: 1.1; letter-spacing: -0.03em; margin-bottom: 18px; }
        .lead { font-size: 1.1rem; color: var(--muted); max-width: 34em; margin-bottom: 28px; }
        .btn { display: inline-block; background: var(--brand); color: var(--brand-ink); font-weight: 700; padding: 13px 26px; border-radius: 10px; }
        .btn:hover { filter: brightness(1.08); }
        .btn.ghost { background: transparent; color: var(--ink); border: 1px solid var(--line); margin-left: 10px; }
        .hero-art { aspect-ratio: 1 / 1; border-radius: 24px; background: linear-gradient(135deg, var(--brand), #6fb3d9 60%, var(--accent)); position: relative; overflow: hidden; }
        .hero-art::before, .hero-art::after { content: ""; position: absolute; border-radius: 18px; background: rgba(255,255,255,0.88); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .hero-art::before { width: 46%; height: 52%; left: 12%; top: 18%; transform: rotate(-6deg); }
        .hero-art::after { width: 40%; height: 46%; right: 10%; bottom: 12%; transform: rotate(5deg); background: rgba(255,255,255,0.7); }

        section { padding: 56px 0; }
        h2 { font-size: 1.75rem; letter-spacing: -0.02em; margin-bottom: 8px; }
        .sub { color: var(--muted); margin-bottom: 28px; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .card { background: var(--surface); border: 1px solid var(--line); border-radius: 16px; padding: 22px; transition: transform .15s, box-shadow .15s; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(0,0,0,0.07); }
        .icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 1.4rem; margin-bottom: 14px; background: color-mix(in srgb, var(--brand) 14%, transparent); }
        .card h3 { font-size: 1.05rem; margin-bottom: 4px; }
        .card p { font-size: 0.92rem; color: var(--muted); }

        .perks { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .perk { display: flex; gap: 14px; align-items: flex-start; }
        .perk b { display: block; margin-bottom: 2px; }
        .perk span { color: var(--muted); font-size: 0.93rem; }
        .dot { flex: none; width: 10px; height: 10px; border-radius: 50%; background: var(--accent); margin-top: 8px; }

        .cta { background: var(--surface); border: 1px solid var(--line); border-radius: 20px; padding: 40px; display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; }

        footer { border-top: 1px solid var(--line); padding: 28px 0; color: var(--muted); font-size: 0.9rem; margin-top: 24px; }
        footer .wrap { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 860px) {
            .hero { grid-template-columns: 1fr; padding-top: 48px; }
            .hero-art { max-width: 360px; width: 100%; }
            .grid { grid-template-columns: repeat(2, 1fr); }
            .perks { grid-template-columns: 1fr; }
            .nav ul { display: none; }
        }
        @media (max-width: 480px) {
            .grid { grid-template-columns: 1fr; }
            .btn.ghost { margin: 10px 0 0; }
            .cta { padding: 28px 22px; }
        }
    </style>
</head>
<body>
<header>
    <div class="wrap nav">
        <a href="/" class="logo">MDS<span>Shop</span></a>
        <ul>
            <li><a href="#categories">Categories</a></li>
            <li><a href="#why-us">Why us</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>
</header>

<main>
    <div class="wrap hero">
        <div>
            <span class="eyebrow">New season, new arrivals</span>
            <h1>Everything you need, delivered to your door.</h1>
            <p class="lead">Quality products at fair prices, from electronics and fashion to home essentials, with fast delivery and easy returns.</p>
            <a href="#categories" class="btn">Shop categories</a>
            <a href="#contact" class="btn ghost">Contact us</a>
        </div>
        <div class="hero-art" aria-hidden="true"></div>
    </div>

    <section id="categories">
        <div class="wrap">
            <h2>Shop by category</h2>
            <p class="sub">Browse our most popular collections.</p>
            <div class="grid">
                <div class="card"><div class="icon">📱</div><h3>Electronics</h3><p>Phones, audio and accessories.</p></div>
                <div class="card"><div class="icon">👕</div><h3>Fashion</h3><p>Everyday wear for every season.</p></div>
                <div class="card"><div class="icon">🏠</div><h3>Home &amp; Kitchen</h3><p>Essentials for a comfortable home.</p></div>
                <div class="card"><div class="icon">💄</div><h3>Beauty</h3><p>Skincare, grooming and more.</p></div>
            </div>
        </div>
    </section>

    <section id="why-us">
        <div class="wrap">
            <h2>Why shop with us</h2>
            <p class="sub">Simple, reliable and built around you.</p>
            <div class="perks">
                <div class="perk"><i class="dot"></i><div><b>Fast delivery</b><span>Orders dispatched quickly and tracked to your door.</span></div></div>
                <div class="perk"><i class="dot"></i><div><b>Secure checkout</b><span>Your details are protected at every step.</span></div></div>
                <div class="perk"><i class="dot"></i><div><b>Easy returns</b><span>Changed your mind? Returns are simple.</span></div></div>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="wrap">
            <div class="cta">
                <div>
                    <h2>Questions about an order?</h2>
                    <p class="sub" style="margin:0">Our team is happy to help. Get in touch any time.</p>
                </div>
                <a href="https://mishradigitalsolutions.com" class="btn">Contact us</a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="wrap">
        <span>&copy; {{ date('Y') }} Mishra Digital Solutions. All rights reserved.</span>
        <span>ecommerce.mishradigitalsolutions.com</span>
    </div>
</footer>
</body>
</html>
