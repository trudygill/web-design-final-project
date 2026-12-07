<?php
require_once 'includes/auth_check.php';
include 'includes/header.php';
?>

<main>
    <section id="illustrator">
        <p class="eyebrow">03 / ILLUSTRATOR PIECES</p>
        <h2>Adobe Illustrator</h2>
        <p>
            A collection of practical exercises completed using Adobe Illustrator, exploring vector illustration, shapes, drawing and design.
        </p>

        <!-- JAVASCRIPT FILTER & SEARCH BAR -->
        <div class="filter-controls">
            <div class="filter-buttons">
                <button type="button" class="filter-btn active" data-filter="all">All (20)</button>
                <button type="button" class="filter-btn" data-filter="typography">Typography</button>
                <button type="button" class="filter-btn" data-filter="characters">Characters &amp; Portraits</button>
                <button type="button" class="filter-btn" data-filter="logos">Logos &amp; Icons</button>
                <button type="button" class="filter-btn" data-filter="3d">3D &amp; Gradients</button>
            </div>
            <input type="search" id="project-search" class="search-input" placeholder="Search Illustrator projects..." aria-label="Search Illustrator projects">
        </div>

        <div class="project-gallery">

            <article class="project" data-category="typography">
                <img src="images/Illustrator/01-Illustrator.png" alt="Illustrator project 1">
                <h3>Project 01 — Layered Typography Effect</h3>
                <p>
                    A retro 3D text effect created using the Appearance panel, stacking multiple 50 pt strokes with progressive transform offsets beneath an editable script typeface.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Type script text and remove its default fill/stroke in the toolbar.</li>
                        <li>Open the <strong>Appearance</strong> panel, add a new Fill and multiple thick <strong>Strokes</strong> (50 pt+) layered beneath the fill.</li>
                        <li>Apply <strong>Effect &gt; Distort &amp; Transform &gt; Transform</strong> to each stroke with progressive horizontal/vertical offsets.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="characters">
                <img src="images/Illustrator/02-Illustrator.png" alt="Illustrator project 2">
                <h3>Project 02 — Stylized Vector Portrait</h3>
                <p>A bold character illustration featuring vibrant neon-purple hair, sharp geometric shading, and minimalist facial features.</p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Place a reference photo on a locked bottom layer and trace clean outlines using the <strong>Pen Tool (P)</strong>.</li>
                        <li>Block in flat base colors for skin and neon-purple hair on separate layers.</li>
                        <li>Add sharp geometric shadow shapes with darker fills and minimalist facial features.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="characters">
                <img src="images/Illustrator/03-Illustrator.png" alt="Illustrator project 3">
                <h3>Project 03 — Kawaii Soda &amp; Burger</h3>
                <p>A playful mascot illustration built from clean geometric shapes, flat colors, and a soft radial gradient backdrop.</p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Build the burger buns, cup, and straw using basic <strong>Rounded Rectangles</strong> and <strong>Ellipses</strong>.</li>
                        <li>Merge and trim overlapping shapes using the <strong>Shape Builder Tool (Shift + M)</strong>.</li>
                        <li>Add cute dot eyes, a curved smile with the <strong>Curvature Tool</strong>, and a soft radial gradient background.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="3d">
                <img src="images/Illustrator/04-Illustrator.png" alt="Illustrator project 4">
                <h3>Project 04 — 3D Spine &amp; Blend Tool Experiment</h3>
                <p>An exploration of Illustrator's Blend tool, stacking repeated circular paths along a diagonal spine to create tubular depth.</p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Create two circles with vibrant gradient fills at opposite ends of the artboard.</li>
                        <li>Select both and go to <strong>Object &gt; Blend &gt; Make</strong>, then set <strong>Specified Steps</strong> in <strong>Blend Options</strong> for a smooth tube.</li>
                        <li>Draw a curved spine with the <strong>Pen Tool</strong>, select both the blend and path, and click <strong>Object &gt; Blend &gt; Replace Spine</strong>.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="characters">
                <img src="images/Illustrator/05-Illustrator.png" alt="Illustrator project 5">
                <h3>Project 05 — Illustrated Character Avatar</h3>
                <p>
                    A friendly cartoon portrait constructed with smooth pen-tool paths, soft pastel tones, and clean closed shapes.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Sketch or trace closed vector shapes for the head, hair, and shoulders using the <strong>Pen Tool (P)</strong> and <strong>Curvature Tool</strong>.</li>
                        <li>Fill shapes with soft pastel colors and round sharp corners using the <strong>Live Corners</strong> widgets.</li>
                        <li>Group symmetric facial elements and align everything cleanly on the artboard.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="3d">
                <img src="images/Illustrator/06-Illustrator.png" alt="Illustrator project 6">
                <h3>Project 06 — Isometric Cityscape</h3>
                <p>A 3D architectural cluster built on an isometric grid, using a vibrant magenta, purple, and cyan palette to define light and shadow planes.</p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Build flat front, side, and roof facades using the <strong>Rectangle Tool (M)</strong> and <strong>Pen Tool (P)</strong>.</li>
                        <li>Apply <strong>Effect &gt; 3D and Materials &gt; Extrude &amp; Bevel</strong> using the <strong>Isometric Left</strong>, <strong>Isometric Right</strong>, and <strong>Isometric Top</strong> presets.</li>
                        <li>Color each plane in shades of magenta, purple, and cyan to establish directional light and shadow.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="logos">
                <img src="images/Illustrator/07-Illustrator.png" alt="Illustrator project 7">
                <h3>Project 07 — Gradient Logo</h3>
                <p>
                    A continuous geometric loop utilizing smooth linear gradients and overlapping shapes to create a 3D optical illusion.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Create overlapping geometric ribbon shapes using circles and the <strong>Shape Builder Tool (Shift + M)</strong>.</li>
                        <li>Apply smooth <strong>Linear Gradients (G)</strong> to each segment, fading from bright highlights into deep shadows at overlap points to create a 3D loop illusion.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="logos">
                <img src="images/Illustrator/08-Illustrator.png" alt="Illustrator project 8">
                <h3>Project 08 — Vector Traffic Sign Set</h3>
                <p>
                    A collection of standardized road signs demonstrating precision geometry, grids, alignment, and high-contrast warning palettes.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Draw standard diamond, triangle, and circle sign bases using the <strong>Polygon</strong> and <strong>Ellipse</strong> tools, rounding corners evenly.</li>
                        <li>Build inner icons from basic geometric shapes and align them using the <strong>Align</strong> panel.</li>
                        <li>Apply high-contrast yellow, red, black, and white fills with uniform stroke weights.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="characters">
                <img src="images/Illustrator/09-Illustrator.png" alt="Illustrator project 9">
                <h3>Project 09 — Pen Tool Practice (Connect-the-Dots Frog)</h3>
                <p>
                    A foundational exercise mastering anchor points, Bézier handles, and curved paths by tracing a numbered dot-to-dot template.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Lock the numbered dot-to-dot template image on a base layer.</li>
                        <li>Select the <strong>Pen Tool (P)</strong> with no fill and a bright stroke, clicking and dragging Bézier handles at each numbered point to trace smooth curves.</li>
                        <li>Close the path at the starting point and apply final fills.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="logos">
                <img src="images/Illustrator/10-Illustrator.png" alt="Illustrator project 10">
                <h3>Project 10 — Vintage Badge Pattern</h3>
                <p>
                    A repeating circular badge layout combining arched text, geometric lines, and a warm retro color palette.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Create concentric circles using the <strong>Ellipse Tool (L)</strong> and add geometric line accents inside.</li>
                        <li>Select the <strong>Type on a Path Tool</strong> to curve vintage display typography along the upper and lower arcs.</li>
                        <li>Color with a warm retro palette and repeat the badge across a grid.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="3d">
                <img src="images/Illustrator/11-Illustrator.png" alt="Illustrator project 11">
                <h3>Project 11 — Minimalist Mountain Landscape</h3>
                <p>
                    A flat vector landscape layering geometric mountain peaks, crisp shadow splits, and soft rounded clouds.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Draw overlapping triangular mountain peaks using the <strong>Pen Tool (P)</strong>.</li>
                        <li>Split each peak down the ridge with the <strong>Shape Builder Tool (Shift + M)</strong> and fill one side darker for crisp shadow contrast.</li>
                        <li>Build rounded flat clouds by uniting overlapping circles and a flat bottom rectangle.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="logos">
                <img src="images/Illustrator/12-Illustrator.jpg" alt="Illustrator project 12">
                <h3>Project 12 — Club Emblem</h3>
                <p>
                    A classic circular sports crest combining bold varsity typography, curved text on a path, and clean negative-space framing.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Create a circular crest border with thick concentric strokes and negative-space framing.</li>
                        <li>Curve bold varsity typography along the top and bottom arcs using <strong>Type on a Path</strong>.</li>
                        <li>Place the central icon inside the badge and center-align all elements.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="typography">
                <img src="images/Illustrator/13-Illustrator.png" alt="Illustrator project 13">
                <h3>Project 13 — "AIN'T IT" Apparel Design</h3>
                <p>
                    Custom distorted streetwear typography applied onto a bright pink sweatshirt mockup with realistic fabric folds and drop shadows.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Type bold display text and apply <strong>Object &gt; Envelope Distort &gt; Make with Warp</strong> (or <strong>Make with Mesh</strong>) to curve the lettering.</li>
                        <li>Place the vector graphic over a pink sweatshirt mockup and set Blend Mode to <strong>Multiply</strong> so fabric folds show through.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="typography">
                <img src="images/Illustrator/14-Illustrator.jpg" alt="Illustrator project 14">
                <h3>Project 14 — "Grateful" Album Cover</h3>
                <p>
                    An album cover composition combining an AI-generated centerpiece illustration with expressive brush script typography, framing, and a textured gold background in Adobe Illustrator.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Place and mask the AI-generated illustration onto a square album-cover artboard.</li>
                        <li>Create and style expressive brush-script typography for the title using the <strong>Type Tool (T)</strong> and <strong>Brush</strong> presets.</li>
                        <li>Set the composition against a warm gold background with a subtle grain texture overlay.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="characters">
                <img src="images/Illustrator/15-Illustrator.jpg" alt="Illustrator project 15">
                <h3>Project 15 — Minimalist Faceless Vector Portrait</h3>
                <p>
                    A modern flat-style portrait relying on solid color blocking and clean silhouettes to convey form without facial details.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Trace the hair, skin, clothing, and background silhouettes as clean, closed paths with the <strong>Pen Tool (P)</strong>—omitting eyes, nose, and mouth.</li>
                        <li>Fill each region with bold, flat color blocking to define form through contrast alone.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="logos">
                <img src="images/Illustrator/16-Illustrator.jpg" alt="Illustrator project 16">
                <h3>Project 16 — Expressive Monkey Mascot</h3>
                <p>
                    A high-contrast black-and-white character emblem built with bold, symmetrical outlines and cartoon expressions.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Draw one half of the mascot's head and facial features using bold black strokes with variable width (<strong>Width Tool, Shift + W</strong>).</li>
                        <li>Reflect (<code>O</code>) and unite the mirrored halves for clean symmetry, then fill with stark black and white shapes.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="3d">
                <img src="images/Illustrator/17-Illustrator.png" alt="Illustrator project 17">
                <h3>Project 17 — Glossy Chrome &amp; Glass Flower</h3>
                <p>
                    A sculptural five-petal flower rendered with complex lighting and surface effects to simulate reflective, translucent material.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Create a single petal shape with the <strong>Pen Tool (P)</strong> and rotate-duplicate it 5 times (<code>R</code> + <code>Alt/Option</code> click center) around a circle.</li>
                        <li>Open <strong>Effect &gt; 3D and Materials &gt; Inflate</strong>, then adjust <strong>Metallic</strong>, <strong>Roughness</strong>, and <strong>Lighting</strong> settings for a reflective chrome-glass look.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="typography">
                <img src="images/Illustrator/18-Illustrator.png" alt="Illustrator project 18">
                <h3>Project 18 — Coastal Photo-Masked Typography</h3>
                <p>
                    A bold letterform masked with an aerial beach photograph, enhanced with a dynamic pixel-stretch dispersion effect along the edge.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Place an aerial beach photo below a bold single letterform, select both, and press <code>Ctrl/Cmd + 7</code> (<strong>Make Clipping Mask</strong>).</li>
                        <li>Slice a narrow vertical strip along the photo's edge and stretch it horizontally with the <strong>Selection Tool (V)</strong> for a pixel-stretch dispersion effect.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="3d">
                <img src="images/Illustrator/19-Illustrator.png" alt="Illustrator project 19">
                <h3>Project 19 — 3D Inflated "DESIGN" Typography</h3>
                <p>
                    Stacked, bold lettering transformed with 3D inflate, material, and lighting effects to create a glossy, balloon-like tactile finish.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Stack bold rounded letters tightly and convert them to outlines (<code>Ctrl/Cmd + Shift + O</code>).</li>
                        <li>Apply <strong>Effect &gt; 3D and Materials &gt; Inflate</strong> with high volume, smooth lighting, and low roughness for a glossy balloon finish.</li>
                    </ol>
                </details>
            </article>

            <article class="project" data-category="3d">
                <img src="images/Illustrator/20-Illustrator.png" alt="Illustrator project 20">
                <h3>Project 20 — Abstract Freeform Gradient Orb</h3>
                <p>
                    A soft, modern color study blending cyan, mint green, and deep cobalt blue with diffused Gaussian blur edges.
                </p>
                <details class="steps-accordion">
                    <summary>How to Replicate</summary>
                    <ol>
                        <li>Draw a large circle with the <strong>Ellipse Tool (L)</strong> and apply a <strong>Freeform Gradient</strong> in the <strong>Gradient</strong> panel.</li>
                        <li>Place color stops for cyan, mint green, and cobalt blue inside the orb, then soften the outer edge with <strong>Effect &gt; Blur &gt; Gaussian Blur</strong>.</li>
                    </ol>
                </details>
            </article>

        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>