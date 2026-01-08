    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Ensure modals are always on top */
        .modal {
            z-index: 1050 !important;
        }
        .modal-backdrop {
            z-index: 1040 !important;
        }
    </style>

    <script>
        // Add smooth scrolling only for non-modal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            // Skip if the anchor is inside a modal or relates to modal
            if (!anchor.closest('.modal') && !anchor.getAttribute('href').includes('modal')) {
                anchor.addEventListener('click', function(e) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target && !target.classList.contains('modal')) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            }
        });

        // Add table row hover effects (exclude modal rows)
        document.querySelectorAll('table tbody tr').forEach(row => {
            // Skip if the row is inside a modal
            if (!row.closest('.modal')) {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = '#f0f7ff';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
            }
        });
    </script>
</body>
</html>
