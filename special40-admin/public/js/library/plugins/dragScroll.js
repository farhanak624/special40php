/* documentation for dragScroll.js
    * Purpose : To enable drag scrolling on an element
    * Usages  : Add attribute drag_scroll to the element
    * Example : <div drag_scroll></div>
 */
(function ($) {
    $.fn.dragScroll = function () {
        return this.each(function () {
            let isMouseDown = false;
            let startX;
            let scrollLeft;

            $(this).on('mousedown', function (e) {
                isMouseDown = true;
                startX = e.pageX - $(this).offset().left;
                scrollLeft = $(this).scrollLeft();
                $('body').css('user-select', 'none');
            });

            $(document).on('mouseleave', function () {
                isMouseDown = false;
                $('body').css('user-select', 'auto');
            });

            $(document).on('mouseup', function () {
                isMouseDown = false;
                $('body').css('user-select', 'auto');
            });

            $(this).on('mousemove', function (e) {
                if (!isMouseDown) return;

                e.preventDefault();

                const x = e.pageX - $(this).offset().left;
                const walk = (x - startX) * 2; // You can adjust the multiplier for faster/slower scrolling
                $(this).scrollLeft(scrollLeft - walk);
            });
        });
    };
})(jQuery);

$(document).ready(function (e) {
    if ($('[drag_scroll]').length > 0) {
        $('[drag_scroll]').each(function () {
            $(this).dragScroll();
        });
    }
});
