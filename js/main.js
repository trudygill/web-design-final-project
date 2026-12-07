document.addEventListener('DOMContentLoaded', () => {
    // =========================================
    // 1. LIVE CATEGORY FILTER & SEARCH
    // =========================================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('project-search');
    const projectCards = document.querySelectorAll('.project');

    let currentCategory = 'all';

    function filterProjects() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        projectCards.forEach(card => {
            const category = card.dataset.category || 'all';
            const text = card.innerText.toLowerCase();

            const matchesCategory = (currentCategory === 'all' || category === currentCategory);
            const matchesSearch = text.includes(query);

            card.style.display = (matchesCategory && matchesSearch) ? 'flex' : 'none';
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentCategory = btn.dataset.filter;
            filterProjects();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterProjects);
    }

    // =========================================
    // 2. UPGRADED LIGHTBOX WITH NEXT/PREV & CAPTION
    // =========================================
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const closeBtn = document.getElementById('lightbox-close');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');

    const galleryImages = Array.from(document.querySelectorAll('.theory-item img, .project img'));
    let currentIndex = 0;

    function openLightbox(index) {
        if (!lightbox || galleryImages.length === 0) return;
        currentIndex = (index + galleryImages.length) % galleryImages.length;
        const img = galleryImages[currentIndex];
        const cardTitle = img.closest('article')?.querySelector('h3')?.innerText || img.alt;

        lightboxImg.src = img.src;
        lightboxImg.alt = img.alt;
        if (lightboxCaption) lightboxCaption.textContent = cardTitle;
        lightbox.classList.add('active');
    }

    galleryImages.forEach((img, index) => {
        img.addEventListener('click', () => openLightbox(index));
    });

    if (closeBtn) closeBtn.addEventListener('click', () => lightbox.classList.remove('active'));
    if (prevBtn) prevBtn.addEventListener('click', (e) => { e.stopPropagation(); openLightbox(currentIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', (e) => { e.stopPropagation(); openLightbox(currentIndex + 1); });

    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) lightbox.classList.remove('active');
        });
    }

    document.addEventListener('keydown', (e) => {
        if (!lightbox || !lightbox.classList.contains('active')) return;
        if (e.key === 'Escape') lightbox.classList.remove('active');
        if (e.key === 'ArrowRight') openLightbox(currentIndex + 1);
        if (e.key === 'ArrowLeft') openLightbox(currentIndex - 1);
    });

    // =========================================
    // 3. CLIENT-SIDE FORM VALIDATION
    // =========================================
    document.querySelectorAll('.styled-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            // Clear old error messages
            form.querySelectorAll('.field-error').forEach(el => el.remove());
            let isValid = true;

            form.querySelectorAll('[required]').forEach(input => {
                const val = input.value.trim();
                let msg = '';

                if (!val) {
                    msg = 'This field is required.';
                } else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    msg = 'Please enter a valid email address.';
                } else if (input.name === 'password' && val.length < 6) {
                    msg = 'Password must be at least 6 characters.';
                }

                if (msg) {
                    isValid = false;
                    const err = document.createElement('span');
                    err.className = 'field-error';
                    err.textContent = msg;
                    input.parentElement.appendChild(err);
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    });
});