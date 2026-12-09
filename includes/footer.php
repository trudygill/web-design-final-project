<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-top">
      <div class="footer-brand">
        <span class="footer-logo">TRUDY GILL</span>
        <p class="footer-tagline">Visual Identity, Digital Illustration &amp; Editorial Design</p>
      </div>

      <div class="footer-actions">
        <a href="https://instagram.com/goldenmorningstudios" target="_blank" rel="noopener" class="footer-link">
          Instagram<span aria-hidden="true">↗</span>
        </a>
        <a href="commissions.php" class="footer-link">Commissions</a>
        <a href="contact.php" class="footer-link">Contact</a>
        <a href="#" class="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">
          Back to Top <span aria-hidden="true">↑</span>
        </a>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?php echo date('Y'); ?> Trudy Gill. All Rights Reserved.</span>
      <span class="footer-note">Selected Graphic Design Works</span>
    </div>
  </div>
</footer>

    <!-- LIGHTBOX WITH PREV/NEXT & CAPTION -->
    <div id="lightbox" role="dialog" aria-modal="true" aria-label="Image Preview">
        <button id="lightbox-close" aria-label="Close preview">&times;</button>
        <button id="lightbox-prev" aria-label="Previous image">&#8592;</button>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Full view">
            <p id="lightbox-caption"></p>
        </div>
        <button id="lightbox-next" aria-label="Next image">&#8594;</button>
    </div>

    <script src="js/main.js"></script>
</body>
</html>