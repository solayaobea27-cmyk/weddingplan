<!-- Save this as index.html and open in your browser -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Bea C. Solayao — Wedding Planner Portfolio</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --accent:#b565a7;
      --accent-2:#d49acb;
      --muted:#6b6b6b;
      --bg:#fbfbfc;
      --card:#ffffff;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:Inter,system-ui,Arial,sans-serif;
      background:linear-gradient(180deg,#fbf7fb 0%, #ffffff 100%);
      color:#222;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.45;
    }

    /* Header / hero */
    .hero{
      background: linear-gradient(90deg,var(--accent),var(--accent-2));
      color:#fff;
      padding:56px 20px;
      text-align:center;
    }
    .hero .container{max-width:1100px;margin:0 auto}
    .title{font-size:28px;font-weight:700;margin:0 0 8px}
    .subtitle{margin:0;font-weight:300;opacity:.95}

    /* main layout */
    .container{max-width:1100px;margin:30px auto;padding:0 18px}
    .card{
      background:var(--card);
      border-radius:12px;
      padding:20px;
      box-shadow:0 6px 22px rgba(16,16,16,0.06);
    }

    /* two-column layout */
    .grid{
      display:grid;
      grid-template-columns: 1fr 320px;
      gap:20px;
      align-items:start;
    }
    @media (max-width:900px){
      .grid{grid-template-columns:1fr}
    }

    h2{color:var(--accent);margin-top:0}
    p{margin:0 0 12px}

    /* services */
    .services{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:12px;
      margin-top:12px;
    }
    @media (max-width:700px){ .services{grid-template-columns:repeat(2,1fr)} }
    .service{
      background:linear-gradient(180deg,#fff,#fff);
      padding:12px;border-radius:10px;text-align:center;font-weight:600;color:var(--muted)
    }

    /* portfolio */
    .portfolio-grid{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:12px;margin-top:12px;
    }
    @media (max-width:900px){ .portfolio-grid{grid-template-columns:repeat(2,1fr)} }
    @media (max-width:520px){ .portfolio-grid{grid-template-columns:1fr} }

    .proj{
      border-radius:10px;overflow:hidden;background:#fff;display:flex;flex-direction:column;
      box-shadow:0 6px 18px rgba(10,10,10,0.05)
    }
    .proj img{width:100%;height:170px;object-fit:cover;display:block}
    .proj .body{padding:12px}
    .proj h3{margin:0 0 6px;font-size:18px;color:#333}
    .proj p{margin:0;color:var(--muted);font-size:14px}

    /* contact */
    .contact-form{display:flex;flex-direction:column;gap:8px}
    .contact-form input,.contact-form textarea{
      padding:10px;border-radius:8px;border:1px solid #e6e6e6;font-size:14px;
    }
    .btn{
      display:inline-block;padding:10px 16px;border-radius:10px;background:var(--accent);color:#fff;
      text-decoration:none;border:none;cursor:pointer;font-weight:600;
    }

    footer{padding:18px;text-align:center;color:var(--muted);margin-top:20px}
    .small{font-size:13px;color:var(--muted)}
    .contact-card p{margin:6px 0;font-weight:600}
    .tag{font-size:12px;padding:6px 8px;border-radius:999px;background:#fff;display:inline-block;margin-right:8px;border:1px solid #f0e6f4;color:var(--muted)}
  </style>
</head>
<body>

  <header class="hero" role="banner">
    <div class="container">
      <h1 class="title">Bea C. Solayao — Wedding Planner</h1>
      <p class="subtitle">Creating timeless, elegant, and stress-free weddings — full planning, styling & on-the-day coordination.</p>
    </div>
  </header>

  <main class="container" role="main">
    <section class="card" aria-labelledby="about-title">
      <h2 id="about-title">About Me</h2>
      <div class="grid" style="align-items:stretch">
        <div>
          <p>I’m <strong>Bea</strong>, a wedding planner who loves turning couple’s ideas into beautifully executed celebrations. I handle concept design, vendor coordination, timeline & budget planning, and on-the-day management — so the couple can enjoy their day.</p>

          <h3 style="margin-top:12px">Skills & Expertise</h3>
          <div class="services">
            <div class="service">Full Wedding Planning</div>
            <div class="service">Styling & Design</div>
            <div class="service">On-the-Day Coordination</div>
            <div class="service">Budgeting & Contracts</div>
            <div class="service">Vendor Negotiation</div>
            <div class="service">Digital Planning Tools</div>
          </div>

          <h3 style="margin-top:16px">Featured Clients</h3>
          <p class="small">Private clients, boutique hotels, garden venues, seaside ceremonies and church weddings across the Philippines.</p>
        </div>

        <aside class="contact-card card" aria-label="Contact card" style="padding:16px">
          <div style="text-align:center;margin-bottom:8px">
            <div class="tag">Verified Planner</div>
          </div>
          <p>Email<br><a href="mailto:bcs.weddingplan@gmail.com">bcs.weddingplan@gmail.com</a></p>
          <p>Phone<br><a href="tel:+639000000000">09XX-XXX-XXXX</a></p>
          <p class="small" style="margin-top:10px">Location: Philippines</p>
          <div style="margin-top:12px"><a class="btn" href="#contact">Book a consultation</a></div>
        </aside>
      </div>
    </section>

    <section class="card" style="margin-top:20px" aria-labelledby="portfolio-title">
      <h2 id="portfolio-title">Portfolio</h2>
      <p class="small">A selection of past weddings and styled shoots. Click any image to view the full photo (opens in a new tab).</p>

      <div class="portfolio-grid" style="margin-top:12px">
        <!-- Use real images or replace the URLs -->
        <article class="proj">
          <a href="https://source.unsplash.com/collection/190727/800x600" target="_blank" rel="noopener noreferrer" aria-label="Open project image in new tab">
            <img src="https://source.unsplash.com/collection/190727/800x600" alt="Garden Romance Wedding">
          </a>
          <div class="body">
            <h3>Garden Romance Wedding</h3>
            <p>Pastel florals, rustic wooden accents and an intimate garden reception.</p>
          </div>
        </article>

        <article class="proj">
          <a href="https://source.unsplash.com/collection/1424340/800x600" target="_blank" rel="noopener noreferrer">
            <img src="https://source.unsplash.com/collection/1424340/800x600" alt="Classic White Elegance">
          </a>
          <div class="body">
            <h3>Classic White Elegance</h3>
            <p>Minimalist styling, clean lines and an elegant indoor ceremony.</p>
          </div>
        </article>

        <article class="proj">
          <a href="https://source.unsplash.com/collection/888146/800x600" target="_blank" rel="noopener noreferrer">
            <img src="https://source.unsplash.com/collection/888146/800x600" alt="Beach Sunset Ceremony">
          </a>
          <div class="body">
            <h3>Beach Sunset Ceremony</h3>
            <p>Seaside vows at golden hour with a relaxed coastal palette.</p>
          </div>
        </article>

        <article class="proj">
          <a href="https://source.unsplash.com/collection/3652196/800x600" target="_blank" rel="noopener noreferrer">
            <img src="https://source.unsplash.com/collection/3652196/800x600" alt="Rustic Barn Celebration">
          </a>
          <div class="body">
            <h3>Rustic Barn Celebration</h3>
            <p>Warm lighting, long banquet tables and a lively reception.</p>
          </div>
        </article>

        <article class="proj">
          <a href="https://source.unsplash.com/collection/1111575/800x600" target="_blank" rel="noopener noreferrer">
            <img src="https://source.unsplash.com/collection/1111575/800x600" alt="Intimate Micro-Wedding">
          </a>
          <div class="body">
            <h3>Intimate Micro-Wedding</h3>
            <p>Close friends and family with personalized touches and curated menu.</p>
          </div>
        </article>

        <article class="proj">
          <a href="https://source.unsplash.com/collection/1675762/800x600" target="_blank" rel="noopener noreferrer">
            <img src="https://source.unsplash.com/collection/1675762/800x600" alt="Vineyard Celebration">
          </a>
          <div class="body">
            <h3>Vineyard Celebration</h3>
            <p>Scenic views, seasonal florals and wine-pairing reception.</p>
          </div>
        </article>
      </div>
    </section>

    <section class="card" id="contact" aria-labelledby="contact-title" style="margin-top:20px">
      <h2 id="contact-title">Contact & Booking</h2>
      <p class="small">Fill the form below to request availability or a free consultation. (This form is static — if you want it functional I can add PHP handling or integrate with email.)</p>

      <form class="contact-form" style="margin-top:12px" action="#" onsubmit="alert('Form submitted (demo). To make this functional I can add PHP backend or email integration)'); return false;">
        <input type="text" name="name" placeholder="Your full name" required>
        <input type="email" name="email" placeholder="Your email address" required>
        <input type="tel" name="phone" placeholder="Phone (optional)">
        <input type="date" name="event_date" placeholder="Event date">
        <textarea name="details" rows="4" placeholder="Tell me about your wedding (venue, style, guest count)"></textarea>
        <div style="display:flex;gap:8px;align-items:center">
          <button class="btn" type="submit">Send Inquiry</button>
          <a class="btn" href="mailto:bcs.weddingplan@gmail.com" style="background:#fff;color:var(--accent);border:1px solid var(--accent)">Email Directly</a>
        </div>
      </form>
    </section>

  </main>

  <footer>
    <div class="small">© <span id="year"></span> Bea C. Solayao — Wedding Planner • Philippines</div>
  </footer>

  <script>
    // small JS: current year
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
