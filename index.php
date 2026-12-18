<?php include 'includes/header.php'; ?>

<main class="home-main">

  <!-- 1. Studio Hero -->
  <section class="hero-section">
    <div class="hero-content">
      <!-- <span class="hero-eyebrow">TRUDY GILL &mdash; GRAPHIC DESIGN STUDIO</span> -->
      <h1 class="hero-title">Visual storytelling through editorial design &amp; digital illustration.</h1>
      <p class="hero-subtitle editorial-copy">
        Creating custom brand identities, poster compositions, and vector artwork tailored for print and digital spaces.
      </p>
      <div class="hero-actions">
      <a href="#disciplines" class="btn-primary">Index of Works &darr;</a>
      <a href="commissions.php" class="btn-secondary">Commission Inquiry &nearr;</a>
    </div>
    </div>
  </section>

  <!-- 2. Discipline Gateway Cards (Replaces Repeated Galleries) -->
  <section id="disciplines" class="disciplines-section">
    <div class="section-header">
      <span class="section-eyebrow">CURATED ARCHIVE</span>
      <h2 class="section-title editorial-heading">Explore by Discipline</h2>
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
 <section class="about-section" id="about">
  <div class="editorial-row">
    <div class="row-label">
      <span class="eyebrow">02 / About</span>
    </div>
    <div class="row-content">
      <h2 class="editorial-heading">Graphic design &amp; digital illustration coursework and commissions.</h2>
      <!-- <p class="editorial-copy">
        I’m Trudy Gill. This archive brings together my Adobe Photoshop composites, Illustrator vector studies, and client commission work—focused on typography, poster layout, and clean visual storytelling.
      </p> -->
      <div class="spec-table">
        <div class="spec-row">
          <span class="spec-key">Tools</span>
          <span class="spec-val">Adobe Photoshop, Adobe Illustrator</span>
        </div>
        <div class="spec-row">
          <span class="spec-key">Focus</span>
          <span class="spec-val">Editorial Layout, Brand Identity, Vector Illustration, Poster Art</span>
        </div>
        <div class="spec-row">
          <span class="spec-key">Availability</span>
          <span class="spec-val">Open for custom commissions &amp; collaborations</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="editorial-section">
  <span class="section-eyebrow">03 / INQUIRIES</span>
  <h2 class="section-headline">Have a poster, branding, or illustration project in mind?</h2>

  <div class="spec-table">
    <div class="spec-row">
      <div class="spec-label">SERVICES</div>
      <div class="spec-value">Bespoke Illustrations, Poster Commissions &amp; Visual Branding</div>
    </div>

    <div class="spec-row">
      <div class="spec-label">PROCESS</div>
      <div class="spec-value">Submit a project brief with your scope, budget, and target deadline</div>
    </div>

    <div class="spec-row">
      <div class="spec-label">ACTION</div>
      <div class="spec-value">
        <a href="commissions.php" class="btn-primary">START A COMMISSION &rarr;</a>
      </div>
    </div>
  </div>
</section>

</main>

<?php include 'includes/footer.php'; ?>