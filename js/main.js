(function ($) {
    "use strict";

    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });

    // Menu Filtering
    const menuFilters = document.querySelectorAll('#menu-filters li a');
    const menuItems = document.querySelectorAll('.menu-item');

    menuFilters.forEach(filter => {
        filter.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all filters
            menuFilters.forEach(f => f.classList.remove('active'));
            // Add active class to clicked filter
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            menuItems.forEach(item => {
                if (filterValue === 'all' || item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                    item.classList.add('animate-up');
                } else {
                    item.style.display = 'none';
                    item.classList.remove('animate-up');
                }
            });
        });
    });

    // Form Validation logic could be enhanced here if needed (Bootstrap handles basic validation)
    // Custom date validation or interactions can be added here.

})(jQuery);
