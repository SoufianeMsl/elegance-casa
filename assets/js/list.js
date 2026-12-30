// ===== Category Filter =====
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        // Don't prevent if it's a link
        const link = btn.querySelector('a');
        if(link) return; // Let the link navigate

        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.getAttribute('data-filter');
        document.querySelectorAll('.course-item').forEach(card => {
            if(filter === 'all' || card.getAttribute('data-category') === filter) {
                card.style.display = '';
                card.style.animation = 'fadeInUp 0.4s ease forwards';
            } else {
                card.style.display = 'none';
            }
        });

        // Update count
        const visible = document.querySelectorAll('.course-item:not([style*="display: none"])').length;
        const countEl = document.querySelector('.hero-section p');
        if(countEl && filter !== 'all') {
            countEl.textContent = visible + ' parfum(s) dans "' + filter + '"';
        } else if(countEl) {
            countEl.textContent = 'Explorez notre collection de fragrances d\'exception';
        }
    });
});

// ===== Smooth card appear =====
const style = document.createElement('style');
style.textContent = '@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }';
document.head.appendChild(style);
