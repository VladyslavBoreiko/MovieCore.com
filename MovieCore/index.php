<?php
/* =========================================================
   MOVIES LIST — pages/index.php
   Main dashboard showing all films with search, sort,
   genre filter, pagination, watchlist and rating features.
   Requires: session (user_id), db, header, footer
========================================================= */

session_start();
require_once "config/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Movie Core</title>

    <!-- GOOGLE FONTS -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Poppins:wght@200;300;400;500;600&display=swap"
        rel="stylesheet"
    >

    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <!-- CSS -->
    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<section class="hero">

    <!-- OVERLAY -->

    <div class="overlay"></div>

    <!-- NAVBAR -->

    <nav class="navbar">

        <!-- LEFT -->

        <div class="nav-left">

            <div class="logo">

                <div class="logo-symbol">
                    MC
                </div>

                <span>
                    Movie Core
                </span>

            </div>

        </div>

        <!-- CENTER -->

        <div class="nav-center">

            <a href="#feature">
                Discover
            </a>

            <a href="pages/top.php">
                Top Movie Today
            </a>

            <a href="#testimonials">
                Reviews
            </a>

            <a href="#join">
                Community
            </a>

            <a href="#join">
                Become a Critic
            </a>

        </div>

        <!-- RIGHT -->

        <div class="nav-right">

            <a href="#">
                <i class="fa-brands fa-instagram"></i>
            </a>

            <a href="#">
                <i class="fa-brands fa-x-twitter"></i>
            </a>

            <a href="#">
                <i class="fa-brands fa-youtube"></i>
            </a>

        </div>

    </nav>
    
    <!-- HERO CONTENT -->

     <div class="hero-content">

        <p class="hero-small">
            welcome to
        </p>

        <h1>
            Explore. Review. Discuss.
        </h1>

        <p class="hero-description">
            The Ultimate Movie Community
        </p>

        <!-- BUTTONS -->

         <div class="hero-buttons">

            <a href="pages/index.php"" class="btn-secondary">
                Discover Movies
            </a>

            <a href="pages/register.php" class="btn-primary">
                Join Community
            </a>

            <a  href="pages/register.php" class="btn-secondary">
                Become a Critic
            </a>

        </div>

    </div>
<div class="ticker-wrap">
      <div class="ticker-track">
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
          <span>Vladyslav Boreiko</span>
          <span class="ticker-dot">✦</span>
      </div>
    </div>

</section>

<!-- ══════════════════════════════════════════════
     SECTION 1 — FEATURE / ABOUT
═══════════════════════════════════════════════ -->
<section id="feature">

  <!-- LEFT — IMAGE -->
  <div class="feature-image-side">
    <img src="assets/images/morgan.jpg" alt="">

    <!-- floating info badge -->
    <div class="feature-badge">
      <div class="badge-icon"><i class="fa-solid fa-film"></i></div>
      <div class="badge-text">
        <div class="label">Rated today</div>
        <div class="value">2,400+ new reviews</div>
      </div>
    </div>
  </div>

  <!-- RIGHT — TEXT -->
  <div class="feature-text-side">
    <p class="eyebrow">Who we are</p>

    <h2 class="feature-title">
      The place where<br>cinema <em>lives</em><br>and breathes.
    </h2>

    <p class="feature-desc">
      Movie Core is a community-driven film database built for people who take cinema seriously. Discover hidden gems, write honest reviews, and connect with critics and fans who share your taste.
    </p>

    <!-- Stats row -->
    <div class="feature-stats">
      <div class="f-stat">
        <div class="f-stat-num">2.4M</div>
        <div class="f-stat-label">Films</div>
      </div>
      <div class="f-stat">
        <div class="f-stat-num">840K</div>
        <div class="f-stat-label">Reviews</div>
      </div>
      <div class="f-stat">
        <div class="f-stat-num">190K</div>
        <div class="f-stat-label">Members</div>
      </div>
    </div>

    <div class="feature-actions">
      <a href="#" class="btn-primary">Explore the Database</a>
      <a href="#" class="btn-ghost">Learn more →</a>
    </div>
  </div>

</section>


<!-- ══════════════════════════════════════════════
     SECTION 2 — TESTIMONIALS
═══════════════════════════════════════════════ -->
<section id="testimonials">

  <div class="section-header">
    <div>
      <p class="eyebrow" style="margin-bottom:12px;">Community voices</p>
      <h2 class="section-title">What our members<br><span>are saying</span></h2>
    </div>
    <div class="slider-nav">
      <button class="s-btn" id="prevBtn" aria-label="Previous">&#8592;</button>
      <button class="s-btn" id="nextBtn" aria-label="Next">&#8594;</button>
    </div>
  </div>

  <div class="slider-outer">
    <div class="slider-track" id="sliderTrack">

      <!-- ── SLIDE 1 ── -->
      <div class="slide">

        <div class="r-card featured">
          <div class="r-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <div class="r-quote">&ldquo;</div>
          <p class="r-text">Movie Core completely changed the way I watch films. The ratings here are honest and nuanced — I never waste an evening on something mediocre anymore.</p>
          <div class="r-user">
            <div class="r-avatar">JM</div>
            <div class="r-user-info">
              <div class="r-name">James Morrison</div>
              <div class="r-meta">317 films watched</div>
            </div>
          </div>
        </div>

        <div class="r-card">
          <div class="r-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <div class="r-quote">&ldquo;</div>
          <p class="r-text">The live discussions in the comments are what keep me coming back. I've found people with the same taste and discovered arthouse gems I never would have found alone.</p>
          <div class="r-user">
            <div class="r-avatar">SC</div>
            <div class="r-user-info">
              <div class="r-name">Sofia Chen</div>
              <div class="r-meta">142 films watched</div>
            </div>
          </div>
        </div>

        <div class="r-card">
          <div class="r-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <div class="r-quote">&ldquo;</div>
          <p class="r-text">The personal lists and recommendation algorithm are brilliant. It feels like the platform genuinely understands my taste rather than pushing mainstream blockbusters.</p>
          <div class="r-user">
            <div class="r-avatar">DP</div>
            <div class="r-user-info">
              <div class="r-name">Daniel Park</div>
              <div class="r-meta">589 films watched</div>
            </div>
          </div>
        </div>

      </div><!-- /slide 1 -->

      <!-- ── SLIDE 2 ── -->
      <div class="slide">

        <div class="r-card">
          <div class="r-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <div class="r-quote">&ldquo;</div>
          <p class="r-text">Finally a database that weighs the viewer's opinion as much as the critics'. My watchlist has never been this full or this accurate to what I actually love.</p>
          <div class="r-user">
            <div class="r-avatar">AN</div>
            <div class="r-user-info">
              <div class="r-name">Alice Nowak</div>
              <div class="r-meta">228 films watched</div>
            </div>
          </div>
        </div>

        <div class="r-card featured">
          <div class="r-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <div class="r-quote">&ldquo;</div>
          <p class="r-text">Movie Core isn't just a database — it's a whole culture. I've met people here with whom I debate Tarantino vs Nolan every single week. Genuinely irreplaceable.</p>
          <div class="r-user">
            <div class="r-avatar">WG</div>
            <div class="r-user-info">
              <div class="r-name">William Grant</div>
              <div class="r-meta">1,041 films watched</div>
            </div>
          </div>
        </div>

        <div class="r-card">
          <div class="r-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <div class="r-quote">&ldquo;</div>
          <p class="r-text">More user-friendly than IMDb, more alive than Letterboxd. The dark design is sleek and comfortable even late at night. Highly recommend to every cinephile.</p>
          <div class="r-user">
            <div class="r-avatar">MS</div>
            <div class="r-user-info">
              <div class="r-name">Mia Stevens</div>
              <div class="r-meta">76 films watched</div>
            </div>
          </div>
        </div>

      </div><!-- /slide 2 -->

    </div><!-- /slider-track -->
  </div>

  <div class="slider-dots" id="dots">
    <div class="dot active" data-idx="0"></div>
    <div class="dot" data-idx="1"></div>
  </div>

</section>


<!-- ══════════════════════════════════════════════
     SECTION 3 — JOIN THE COMMUNITY
═══════════════════════════════════════════════ -->
<section id="join">
  <div class="join-inner">

    <!-- LEFT — IMAGE -->
    <div class="join-image-wrap">
      <img
        src="assets/images/sopranos.jpg"
        alt="Sopranos"
      >
    </div>

    <!-- RIGHT — CONTENT -->
    <div class="join-content">
      <p class="eyebrow" style="margin-bottom:18px;">Join us</p>

      <h2 class="join-title">Become part of<br>the <em>community</em></h2>

      <p class="join-desc">
        Thousands of cinephiles are already reviewing, ranking and discovering films together. Your voice matters here.
      </p>

      <ul class="perks">
        <li>
          <div class="perk-dot"><i class="fa-solid fa-check"></i></div>
          Unlimited personal watchlists &amp; collections
        </li>
        <li>
          <div class="perk-dot"><i class="fa-solid fa-check"></i></div>
          Registration and core features — always free
        </li>
        <li>
          <div class="perk-dot"><i class="fa-solid fa-check"></i></div>
          Smart recommendations tailored to your taste
        </li>
        <li>
          <div class="perk-dot"><i class="fa-solid fa-check"></i></div>
          Critic badge for active &amp; trusted reviewers
        </li>
      </ul>

      <div class="join-actions">
        <a href="pages/register.php" class="btn-primary">Create Free Account</a>
        <a href="#" class="btn-ghost">Learn more →</a>
      </div>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════ -->
<footer>
  <div class="footer-grid">

    <!-- Brand -->
    <div class="footer-brand">
      <a href="#" class="footer-logo">
        <div class="logo-badge">MC</div>
        <span class="logo-name">Movie Core</span>
      </a>
      <p>A community-driven film database for those who watch cinema not just for entertainment, but to feel something.</p>
      <div class="socials">
        <a href="#" class="social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" class="social-btn" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="#" class="social-btn" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
        <a href="#" class="social-btn" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
      </div>
    </div>

    <!-- Films -->
    <div class="f-col">
      <h4>Films</h4>
      <ul class="f-links">
        <li><a href="#">Top 250 of All Time</a></li>
        <li><a href="#">New Releases</a></li>
        <li><a href="#">Coming Soon</a></li>
        <li><a href="#">Browse by Genre</a></li>
        <li><a href="#">Arthouse &amp; Indie</a></li>
      </ul>
    </div>

    <!-- Community -->
    <div class="f-col">
      <h4>Community</h4>
      <ul class="f-links">
        <li><a href="#">Forum</a></li>
        <li><a href="#">Become a Critic</a></li>
        <li><a href="#">Member Rankings</a></li>
        <li><a href="#">Film Clubs</a></li>
        <li><a href="#">Podcasts</a></li>
      </ul>
    </div>

    <!-- Company -->
    <div class="f-col">
      <h4>Company</h4>
      <ul class="f-links">
        <li><a href="#">About Us</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Contact</a></li>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">API for Developers</a></li>
      </ul>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; 2026 Vladyslav Boreiko. All rights reserved.</p>
    <div class="footer-bottom-links">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Use</a>
      <a href="#">Cookies</a>
    </div>
  </div>
</footer>


<script>
  const track   = document.getElementById('sliderTrack');
  const dotEls  = document.querySelectorAll('.dot');
  let current   = 0;
  const total   = 2;

  function goTo(idx) {
    current = (idx + total) % total;
    track.style.transform = `translateX(-${current * 100}%)`;
    dotEls.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  document.getElementById('nextBtn').addEventListener('click', () => goTo(current + 1));
  document.getElementById('prevBtn').addEventListener('click', () => goTo(current - 1));
  dotEls.forEach(d => d.addEventListener('click', () => goTo(+d.dataset.idx)));

  // auto-play every 7s
  let timer = setInterval(() => goTo(current + 1), 7000);
  [document.getElementById('nextBtn'), document.getElementById('prevBtn')].forEach(b => {
    b.addEventListener('click', () => { clearInterval(timer); timer = setInterval(() => goTo(current + 1), 7000); });
  });
  const navbar = document.querySelector('.navbar');
  let lastY = 0;

  window.addEventListener('scroll', () => {
    const currentY = window.scrollY;
    if (currentY > lastY && currentY > 80) {
      navbar.classList.add('hidden');
    } else {
      navbar.classList.remove('hidden');
    }
    lastY = currentY;
  });
</script>

</body>
</html>