<?php
require_once 'includes/auth_check.php';
include 'includes/header.php';
?>

<main class="gallery-main">
  <section id="photoshop">
    <div class="gallery-header">
      <span class="section-eyebrow">02 / ADOBE PHOTOSHOP</span>
      <h1 class="gallery-title">Photo Manipulation &amp; Poster Design</h1>
      <p class="gallery-subtitle">
        A curated archive of layered composites, typography-driven posters, portrait retouching, and optical lighting studies.
      </p>

      <!-- Category Filter Pills (Search bar removed) -->
      <div class="filter-controls">
        <div class="filter-buttons" role="group" aria-label="Filter Photoshop projects">
          <button type="button" class="filter-btn active" data-filter="all">All (20)</button>
          <button type="button" class="filter-btn" data-filter="posters">Posters &amp; Mockups</button>
          <button type="button" class="filter-btn" data-filter="portraits">Portraits</button>
          <button type="button" class="filter-btn" data-filter="typography">Typography</button>
          <button type="button" class="filter-btn" data-filter="effects">Lighting &amp; Glass</button>
        </div>
      </div>
    </div>

    <div class="project-gallery">

      <article class="project" data-category="posters">
        <div class="project-img-wrap">
          <img src="images/Photoshop/01-Photoshop.png" alt="Movie Poster Recreation">
        </div>
        <div class="project-body">
          <span class="project-tag">POSTERS &amp; MOCKUPS</span>
          <h3>01 — Movie Poster Recreation</h3>
          <p>
            A recreation of the Mickey 17 movie poster created in Adobe Photoshop, based on a tutorial by <a href="https://youtu.be/oeWAviGQ76s" target="_blank" rel="noopener noreferrer">Rikard Rodin</a>. The composition combines layered photo cutouts, repeating graphic effects, color grading, custom typography, and distressed paper textures to achieve a bold, vintage print aesthetic.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Isolate the main subject using <strong>Select &gt; Subject</strong> and refine edges in <strong>Select and Mask</strong>.</li>
              <li>Duplicate the cutout layer repeatedly, scaling and offsetting copies along a diagonal path.</li>
              <li>Add a <strong>Threshold</strong> adjustment and a <strong>Gradient Map</strong> for high-contrast color grading.</li>
              <li>Place condensed display text at the top and blend a distressed paper texture on <strong>Multiply</strong>.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="posters">
        <div class="project-img-wrap">
          <img src="images/Photoshop/02-Photoshop.png" alt="Product Poster Design">
        </div>
        <div class="project-body">
          <span class="project-tag">POSTERS &amp; MOCKUPS</span>
          <h3>02 — Product Poster Design</h3>
          <p>
            A promotional sneaker poster created in Adobe Photoshop by following a tutorial from <a href="https://youtu.be/k0p05C8Vljc" target="_blank" rel="noopener noreferrer">YouTube</a>. The design features vertically stretched typography with clean product masking and vibrant color overlays to create a bold, modern sports advertisement.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Remove the sneaker background with the <strong>Pen Tool</strong> or <strong>Object Selection Tool</strong>.</li>
              <li>Type bold display text behind the product and stretch it vertically with <strong>Free Transform (Ctrl/Cmd + T)</strong>.</li>
              <li>Apply vibrant <strong>Color Overlay</strong> and <strong>Gradient</strong> layers for depth.</li>
              <li>Add subtle drop shadows beneath the sneaker to ground it.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="effects">
        <div class="project-img-wrap">
          <img src="images/Photoshop/03-Photoshop.png" alt="Realistic Tattoo Overlay">
        </div>
        <div class="project-body">
          <span class="project-tag">LIGHTING &amp; GLASS</span>
          <h3>03 — Realistic Tattoo Overlay</h3>
          <p>
            A photo manipulation composite blending a tribal tattoo design onto skin using Multiply blend modes, Warp/Liquify tools to follow natural muscle contours, and subtle opacity adjustments for realism.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Place the tattoo graphic on a new layer above the skin and set the Blend Mode to <strong>Multiply</strong>.</li>
              <li>Use <strong>Edit &gt; Transform &gt; Warp</strong> (or <strong>Filter &gt; Liquify</strong>) to curve the design around muscle contours.</li>
              <li>Lower layer <strong>Opacity</strong> slightly and apply a 0.5–1 px <strong>Gaussian Blur</strong> so ink blends into skin pores.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="portraits">
        <div class="project-img-wrap">
          <img src="images/Photoshop/04-Photoshop.png" alt="Botanical Collage Portrait">
        </div>
        <div class="project-body">
          <span class="project-tag">PORTRAITS</span>
          <h3>04 — Botanical Collage Portrait</h3>
          <p>
            A surreal digital collage combining layered subject cutouts, floral elements, butterflies, a geometric backdrop, and soft color grading with grain texture.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Cut out the main portrait subject and place it over a solid or geometric background layer.</li>
              <li>Layer floral and butterfly cutouts both behind and overlapping the subject using <strong>Layer Masks</strong>.</li>
              <li>Unify colors with a soft <strong>Color Lookup</strong> or <strong>Photo Filter</strong> adjustment, then finish with subtle <strong>Add Noise</strong> grain.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="posters">
        <div class="project-img-wrap">
          <img src="images/Photoshop/05-Photoshop.jpg" alt="Vintage Album Cover Mockup">
        </div>
        <div class="project-body">
          <span class="project-tag">POSTERS &amp; MOCKUPS</span>
          <h3>05 — Vintage Album Cover Mockup</h3>
          <p>
            A retro print design utilizing duotone purple color grading, halftone/noise textures, drop shadows, and classic serif typography mounted on a textured card.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Convert the base photo to grayscale and apply a purple <strong>Gradient Map</strong> for a duotone effect.</li>
              <li>Add <strong>Filter &gt; Noise &gt; Add Noise</strong> and a halftone pattern overlay for a retro print texture.</li>
              <li>Add classic serif typography and frame the artwork on a textured card with a soft <strong>Drop Shadow</strong>.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="posters">
        <div class="project-img-wrap">
          <img src="images/Photoshop/06-Photoshop.jpg" alt="Athlete Sports Poster">
        </div>
        <div class="project-body">
          <span class="project-tag">POSTERS &amp; MOCKUPS</span>
          <h3>06 — Athlete Sports Poster (Lindon Victor)</h3>
          <p>
            A bold athletic poster pairing a black-and-white subject cutout with vertically stretched condensed typography and high-contrast green framing.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Isolate the athlete cutout and convert it to high-contrast <strong>Black &amp; White</strong>.</li>
              <li>Create a bold green geometric frame behind the subject.</li>
              <li>Add condensed sans-serif typography behind the athlete and stretch it vertically with <strong>Free Transform</strong>.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="portraits">
        <div class="project-img-wrap">
          <img src="images/Photoshop/07-Photoshop.png" alt="Floral Double Exposure Portrait">
        </div>
        <div class="project-body">
          <span class="project-tag">PORTRAITS</span>
          <h3>07 — Floral Double Exposure Portrait</h3>
          <p>
            A composite portrait blending vibrant purple blossoms seamlessly into facial shadows and highlights using layer masks and screen/lighten blend modes.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Desaturate the portrait and boost contrast using <strong>Levels</strong> or <strong>Curves</strong>.</li>
              <li>Clip a flower layer directly above the portrait (<code>Alt/Option + Click</code> between layers).</li>
              <li>Set the floral layer to <strong>Screen</strong> or <strong>Lighten</strong> and paint on a <strong>Layer Mask</strong> to blend blossoms into shadows.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="posters">
        <div class="project-img-wrap">
          <img src="images/Photoshop/08-Photoshop.png" alt="SELAH Apparel Mockup">
        </div>
        <div class="project-body">
          <span class="project-tag">POSTERS &amp; MOCKUPS</span>
          <h3>08 — "SELAH." Apparel Mockup</h3>
          <p>
            A realistic t-shirt mockup applying serif typography onto fabric folds using Displacement Maps and Multiply blending, paired with dramatic Venetian blind shadow lighting.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Save a desaturated, slightly blurred copy of the t-shirt folds as a <code>.psd</code> displacement file.</li>
              <li>Place the serif text over the shirt, set Blend Mode to <strong>Multiply</strong>, and apply <strong>Filter &gt; Distort &gt; Displace</strong> using that <code>.psd</code> file.</li>
              <li>Overlay Venetian blind shadow stripes using a soft blurred dark layer on <strong>Multiply</strong>.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="portraits">
        <div class="project-img-wrap">
          <img src="images/Photoshop/09-Photoshop.png" alt="Textured Urban Portrait">
        </div>
        <div class="project-body">
          <span class="project-tag">PORTRAITS</span>
          <h3>09 — Textured Urban Portrait</h3>
          <p>
            A gritty editorial portrait combining a cutout subject with vertical brush-stroke masking, distressed grunge textures, and cool blue color grading.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Isolate the portrait subject and add a black <strong>Layer Mask</strong>.</li>
              <li>Paint vertical strokes onto the mask using textured dry-media brushes to reveal the subject.</li>
              <li>Layer distressed grunge textures over the background and apply a cool blue <strong>Color Balance</strong> adjustment.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="portraits">
        <div class="project-img-wrap">
          <img src="images/Photoshop/10-Photoshop.png" alt="Portrait Reshaping with Liquify">
        </div>
        <div class="project-body">
          <span class="project-tag">PORTRAITS</span>
          <h3>10 — Portrait Reshaping with Liquify</h3>
          <p>
            A before-and-after photo manipulation study utilizing Photoshop's Liquify filter (Face-Aware Liquify and Forward Warp tools) to make subtle, natural-looking adjustments to facial proportions and contours.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Convert the portrait layer to a <strong>Smart Object</strong> for non-destructive editing.</li>
              <li>Open <strong>Filter &gt; Liquify</strong> and use <strong>Face-Aware Liquify</strong> sliders for subtle facial proportion adjustments.</li>
              <li>Refine jawline or hair contours gently using the <strong>Forward Warp Tool (W)</strong> with low pressure.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="effects">
        <div class="project-img-wrap">
          <img src="images/Photoshop/11-Photoshop.png" alt="Lightbulb Glow and Illumination Effect">
        </div>
        <div class="project-body">
          <span class="project-tag">LIGHTING &amp; GLASS</span>
          <h3>11 — Lightbulb Glow &amp; Illumination Effect</h3>
          <p>
            A lighting manipulation study enhancing an unlit filament bulb with warm radial gradients, Outer Glow layer styles, and Screen-blended light flares.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Darken the background environment using a <strong>Curves</strong> or <strong>Exposure</strong> adjustment layer.</li>
              <li>Paint a soft warm yellow-orange radial glow behind the filament on a layer set to <strong>Linear Dodge (Add)</strong> or <strong>Screen</strong>.</li>
              <li>Apply an <strong>Outer Glow</strong> layer style to the filament and add a subtle lens flare overlay.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="typography">
        <div class="project-img-wrap">
          <img src="images/Photoshop/12-Photoshop.png" alt="Realistic Fire Typography">
        </div>
        <div class="project-body">
          <span class="project-tag">TYPOGRAPHY</span>
          <h3>12 — Realistic Fire Typography</h3>
          <p>
            A dramatic text effect created by blending real flame stocks onto glowing, ember-textured lettering using Screen blend modes, layer masks, and gradient overlays.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Type bold text on a black background and style it with warm orange/red <strong>Inner Glow</strong> and <strong>Gradient Overlay</strong>.</li>
              <li>Place stock flame images over the letters and set their Blend Mode to <strong>Screen</strong> to hide black backgrounds.</li>
              <li>Use <strong>Warp</strong> and <strong>Layer Masks</strong> to shape the flames naturally along the letter edges.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="typography">
        <div class="project-img-wrap">
          <img src="images/Photoshop/13-Photoshop.png" alt="Perspective Ground Text Integration">
        </div>
        <div class="project-body">
          <span class="project-tag">TYPOGRAPHY</span>
          <h3>13 — Perspective Ground Text Integration</h3>
          <p>
            A perspective compositing study aligning typography onto asphalt using the Vanishing Point filter and Blend If sliders to let surface texture show through.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Copy the text layer (<code>Ctrl/Cmd + C</code>), then open <strong>Filter &gt; Vanishing Point</strong> on a new blank layer.</li>
              <li>Draw a perspective grid matching the asphalt surface and paste (<code>Ctrl/Cmd + V</code>) the text into the plane.</li>
              <li>Double-click the layer and drag the <strong>Blend If (Underlying Layer)</strong> sliders (<code>Alt/Option</code>-split) so pavement texture shows through.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="effects">
        <div class="project-img-wrap">
          <img src="images/Photoshop/14-Photoshop.png" alt="Frosted Glass Distortion Effect">
        </div>
        <div class="project-body">
          <span class="project-tag">LIGHTING &amp; GLASS</span>
          <h3>14 — Frosted Glass Distortion Effect</h3>
          <p>
            An abstract texture experiment applying Photoshop's Glass filter and custom displacement maps over vibrant emerald and gold tones to simulate textured privacy glass.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Create a colorful emerald and gold blurred gradient background layer.</li>
              <li>Convert the layer to a <strong>Smart Object</strong> and open <strong>Filter &gt; Filter Gallery &gt; Distort &gt; Glass</strong>.</li>
              <li>Increase <strong>Distortion</strong> and <strong>Smoothness</strong> using a frosted texture preset to simulate privacy glass.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="effects">
        <div class="project-img-wrap">
          <img src="images/Photoshop/15-Photoshop.png" alt="Ribbed Glass Refraction Effect">
        </div>
        <div class="project-body">
          <span class="project-tag">LIGHTING &amp; GLASS</span>
          <h3>15 — Ribbed Glass Refraction Effect</h3>
          <p>
            A modern optical distortion effect using vertical wave/displacement filters and specular highlights to mimic light refracting through fluted magenta glass.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Duplicate the magenta base artwork and convert it to a <strong>Smart Object</strong>.</li>
              <li>Apply <strong>Filter &gt; Distort &gt; Wave</strong> (using Square or Sine wave settings) to create vertical fluted ribs.</li>
              <li>Overlay thin vertical white-to-transparent gradient strips on <strong>Overlay</strong> or <strong>Soft Light</strong> for glass highlights.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="portraits">
        <div class="project-img-wrap">
          <img src="images/Photoshop/16-Photoshop.png" alt="Duotone Motion Blur Portrait">
        </div>
        <div class="project-body">
          <span class="project-tag">PORTRAITS</span>
          <h3>16 — Duotone Motion Blur Portrait</h3>
          <p>
            An atmospheric portrait combining a vibrant purple-and-crimson Gradient Map with directional Motion Blur and layer masking to create dynamic movement.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Apply a purple-and-crimson <strong>Gradient Map</strong> adjustment layer over the portrait.</li>
              <li>Duplicate the portrait layer and apply <strong>Filter &gt; Blur &gt; Motion Blur</strong> at an angle.</li>
              <li>Add a <strong>Layer Mask</strong> to the blurred layer and paint with a soft black brush to keep the face sharp while trails blur outward.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="posters">
        <div class="project-img-wrap">
          <img src="images/Photoshop/17-Photoshop.png" alt="Threshold and Halftone Poster Art">
        </div>
        <div class="project-body">
          <span class="project-tag">POSTERS &amp; MOCKUPS</span>
          <h3>17 — Threshold &amp; Halftone Poster Art</h3>
          <p>
            A graphic poster design utilizing Threshold adjustments, vivid purple-and-orange color mapping, and bold overlapping serif typography.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Add an <strong>Image &gt; Adjustments &gt; Threshold</strong> layer to reduce the subject to stark black and white.</li>
              <li>Map the black and white tones to vivid purple and orange using a <strong>Gradient Map</strong>.</li>
              <li>Layer bold serif typography overlapping the subject to complete the poster layout.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="typography">
        <div class="project-img-wrap">
          <img src="images/Photoshop/18-Photoshop.png" alt="Sliced Metallic Typography">
        </div>
        <div class="project-body">
          <span class="project-tag">TYPOGRAPHY</span>
          <h3>18 — Sliced Metallic Typography</h3>
          <p>
            A sleek typographic effect splitting bold lettering along a diagonal path with offset positioning, soft drop shadows, and a smooth metallic gradient.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Type bold lettering, right-click the layer, and select <strong>Rasterize Type</strong> (or <strong>Convert to Shape</strong>).</li>
              <li>Use the <strong>Polygonal Lasso Tool (L)</strong> to select the top half along a diagonal angle and press <code>Ctrl/Cmd + Shift + J</code> (<strong>Layer via Cut</strong>).</li>
              <li>Nudge the sliced half upward and sideways, then add a metallic <strong>Gradient Overlay</strong> and soft <strong>Drop Shadow</strong>.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="typography">
        <div class="project-img-wrap">
          <img src="images/Photoshop/19-Photoshop.png" alt="RGB Chromatic Aberration Glitch Text">
        </div>
        <div class="project-body">
          <span class="project-tag">TYPOGRAPHY</span>
          <h3>19 — RGB Chromatic Aberration Glitch Text</h3>
          <p>
            A digital distortion effect achieved by separating Red, Green, and Blue color channels and offsetting them horizontally with Wave/Shear filters.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Duplicate the white text layer twice so you have three identical layers.</li>
              <li>Open <strong>Layer Style (Blending Options)</strong> on each layer and uncheck <strong>G/B</strong> on the first (Red), <strong>R/B</strong> on the second (Green), and <strong>R/G</strong> on the third (Blue).</li>
              <li>Nudge the layers horizontally apart and apply <strong>Filter &gt; Distort &gt; Wave</strong> or <strong>Shear</strong> for horizontal glitch slices.</li>
            </ol>
          </details>
        </div>
      </article>

      <article class="project" data-category="typography">
        <div class="project-img-wrap">
          <img src="images/Photoshop/20-Photoshop.png" alt="LUXE BRAIDS Outline Overlap Typography">
        </div>
        <div class="project-body">
          <span class="project-tag">TYPOGRAPHY</span>
          <h3>20 — "LUXE BRAIDS" Outline Overlap Typography</h3>
          <p>
            A modern editorial layout layering solid white text behind a subject cutout while keeping a matching stroked outline version in front for depth.
          </p>
          <details class="steps-accordion">
            <summary>How to Replicate</summary>
            <ol>
              <li>Place solid white display typography behind the isolated portrait cutout.</li>
              <li>Duplicate the text layer, move it above the subject layer, set <strong>Fill</strong> to <code>0%</code>, and add a thin white <strong>Stroke</strong> layer style so the outline overlaps the subject.</li>
            </ol>
          </details>
        </div>
      </article>

    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>