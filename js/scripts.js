(function ($) {
    $(window).on('load', function () {
        // Select menu items with children in the mobile navigation
        const menuItems = $('.mobile_nav .menu-item-has-children > a');

        // Loop through each menu item
        menuItems.each(function () {
            const link = $(this);

            // Create a span element with class 'mobile_menu_toggler'
            const toggler = $('<a href="#" class="mobile_menu_toggler"></a>');
            // Insert the span element after the link
            link.after(toggler);

            // Select the associated submenu
            const $subMenu = link.nextAll('.sub-menu').first();

            if ($subMenu.length) {
                // Create a new div with class 'dina_sub_menu'
                const $newSubMenu = $('<ol>').addClass('dina_sub_menu');

                // Move children of the submenu to the new div
                $subMenu.children().appendTo($newSubMenu);

                // Replace the <ul> with the new <div>
                $subMenu.replaceWith($newSubMenu);
            }
        });

        // Add click event listener to toggle submenu visibility
        const togglers = $(
            '.mobile_nav .menu-item-has-children > a + .mobile_menu_toggler'
        );

        togglers.each(function () {
            const toggle = $(this);
            toggle.on('click', function (e) {
                e.preventDefault();
                // Toggle the class 'menu-open' on the span
                toggle.toggleClass('menu-open');
                // Find the associated submenu and toggle the class 'hide' on it
                const submenu = toggle.next('.dina_sub_menu');
                if (submenu.length) {
                    submenu.slideToggle(300);
                }
            });
        });
    });
})(jQuery);
