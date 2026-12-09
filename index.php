<?php require_once 'includes/auth_check.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="home-main">

  <!-- 1. Studio Hero -->
  <section class="hero-section">
    <div class="hero-content">
      <span class="hero-eyebrow">TRUDY GILL &mdash; GRAPHIC DESIGN STUDIO</span>
      <h1 class="hero-title">Visual storytelling through editorial design &amp; digital illustration.</h1>
      <p class="hero-subtitle">
        Creating custom brand identities, poster compositions, and vector artwork tailored for print and digital spaces.
      </p>
      <div class="hero-actions">
        <a href="#disciplines" class="btn-primary">Explore Selected Works</a>
        <a href="commissions.php" class="btn-secondary">Request a Commission</a>
      </div>
    </div>
  </section>

  <!-- 2. Discipline Gateway Cards (Replaces Repeated Galleries) -->
  <section id="disciplines" class="disciplines-section">
    <div class="section-header">
      <span class="section-eyebrow">CURATED ARCHIVE</span>
      <h2 class="section-title">Explore by Discipline</h2>
    </div>

    <div class="discipline-grid">
      <!-- Photoshop Card -->
      <article class="discipline-card">
        <div class="card-image-wrap">
          <img src="images/Photoshop/07-Photoshop.png" alt="Adobe Photoshop Selected Work">
        </div>
        <div class="card-body">
          <span class="card-tag">ADOBE PHOTOSHOP</span>
          <h3>Photo Manipulation &amp; Poster Design</h3>
          <p>Layered composites, typography-driven event posters, color grading, and editorial visual treatments.</p>
          <a href="photoshop.php" class="card-link">View Photoshop Gallery <span aria-hidden="true">&rarr;</span></a>
        </div>
      </article>

      <!-- Illustrator Card -->
      <article class="discipline-card">
        <div class="card-image-wrap">
          <img src="images/Illustrator/10-Illustrator.png" alt="Adobe Illustrator Selected Work">
        </div>
        <div class="card-body">
          <span class="card-tag">ADOBE ILLUSTRATOR</span>
          <h3>Vector Branding &amp; Custom Illustration</h3>
          <p>Scalable brand marks, geometric layouts, custom iconography, and detailed digital vector illustrations.</p>
          <a href="illustrator.php" class="card-link">View Illustrator Gallery <span aria-hidden="true">&rarr;</span></a>
        </div>
      </article>
    </div>
  </section>

  <!-- 3. Compact About Strip -->
  <section class="about-strip">
    <div class="about-inner">
      <div class="about-text">
        <span class="section-eyebrow">ABOUT THE DESIGNER</span>
        <h2>Thoughtful craft meets clean visual hierarchy.</h2>
        <p>
          I focus on balancing expressive illustration with structured layout design—combining Adobe Photoshop's tonal depth with Illustrator's vector precision to build memorable visual pieces.
        </p>
      </div>
      <div class="about-skills">
        <div class="skill-pill">Adobe Photoshop</div>
        <div class="skill-pill">Adobe Illustrator</div>
        <div class="skill-pill">Brand Identity</div>
        <div class="skill-pill">Editorial Layout</div>
        <div class="skill-pill">Digital Illustration</div>
      </div>
    </div>
  </section>

  <!-- 4. Commission CTA Banner -->
  <section class="cta-banner">
    <div class="cta-inner">
      <div>
        <h2>Have a custom project in mind?</h2>
        <p>Available for bespoke illustrations, poster commissions, and visual branding inquiries.</p>
      </div>
      <a href="commissions.php" class="btn-primary">Start a Commission</a>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>