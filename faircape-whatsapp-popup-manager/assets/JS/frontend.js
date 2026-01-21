jQuery(document).ready(function ($) {

    const button = $('.fwpm-button');
    const links = $('.fwpm-link');
    let open = false;

    button.on('click', function () {

        if (!open) {
            open = true;

            links.removeClass('exit');

            links.each(function (index) {
                const el = $(this);
                setTimeout(() => {
                    el.addClass('enter');
                }, index * 250); // 250  millisecond delay
            });

        } else {
            open = false;

            [...links].reverse().forEach((el, index) => {
                setTimeout(() => {
                    $(el).removeClass('enter').addClass('exit');
                }, index * 250);
            });
        }
    });
});
