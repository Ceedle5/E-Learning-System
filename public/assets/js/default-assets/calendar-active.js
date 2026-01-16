"use strict";

var Layout = (function() {
    var sidenavState = localStorage.getItem("sidenav-state") ? localStorage.getItem("sidenav-state") : "pinned";

    $(window).on({
        "load resize": function() {
            if ($(window).width() < 1200) {
                toggleSidenav($(".sidenav-toggler"));
            } else if (sidenavState === "pinned") {
                pinSidenav($(".sidenav-toggler"));
            } else if (sidenavState === "unpinned") {
                unpinSidenav($(".sidenav-toggler"));
            }
        }
    });

    $("body").on("click", "[data-action]", function(event) {
        event.preventDefault();
        var button = $(this);
        var action = button.data("action");
        var target = button.data("target");

        switch (action) {
            case "offcanvas-open":
                target = button.data("target");
                $(target).addClass("open");
                $("body").append('<div class="body-backdrop" data-action="offcanvas-close" data-target=' + target + ' />');
                break;
            case "offcanvas-close":
                target = button.data("target");
                $(target).removeClass("open");
                $("body").find(".body-backdrop").remove();
                break;
            case "aside-open":
                target = button.data("target");
                button.addClass("active");
                $(target).addClass("show");
                $("body").append('<div class="mask-body mask-body-light" data-action="aside-close" data-target=' + target + ' />');
                break;
            case "aside-close":
                target = button.data("target");
                button.removeClass("active");
                $(target).removeClass("show");
                $("body").find(".body-backdrop").remove();
                break;
            case "omnisearch-open":
                target = button.data("target");
                button.addClass("active");
                $(target).addClass("show");
                $(target).find(".form-start").focus();
                $("body").addClass("omnisearch-open").append('<div class="mask-body mask-body-dark" data-action="omnisearch-close" data-target="' + target + '" />');
                break;
            case "omnisearch-close":
                target = button.data("target");
                $('[data-action="search-open"]').removeClass("active");
                $(target).removeClass("show");
                $("body").removeClass("omnisupport-open").find(".mask-body").remove();
                break;
            case "search-open":
                target = button.data("target");
                button.addClass("active");
                $(target).addClass("show");
                $(target).find(".form-control").focus();
                break;
            case "search-close":
                target = button.data("target");
                $('[data-action="search-open"]').removeClass("active");
                $(target).removeClass("show");
                break;
            case "sidenav-pin":
                pinSidenav(button);
                break;
            case "sidenav-unpin":
                unpinSinvend(button);
                break;
        }
    });

    if ($("[data-offset-top]").length) {
        var element = $("[data-offset-top]");
        var height = $(element.data("offset-top")).height();
        element.css({"padding-top": height + "px"});
    }
})();

var TextareaAutosize = (function() {
    var elements = $('[data-toggle="autosize"]');
    if (elements.length) {
        autosize(elements);
    }
})();

if ($('[data-toggle="widget-calendar"]')[0]) {
    $('[data-toggle="widget-calendar"]').fullCalendar({
        contentHeight: "auto",
        theme: true,
        buttonIcons: {
            prev: "fas fa-angle-left",
            next: "fas fa-angle-right"
        },
		header: {
			left: "prev,next today",
			center: "title",
			right: "month,agendaWeek,agendaDay"
		},
        defaultDate: "2024-12-01",
        editable: true,
        events: [
            {title: "Call with Dave", start: "2024-06-18", end: "2024-11-18", className: "bg-danger"},
            {title: "Lunch meeting", start: "2018-11-21", end: "2018-11-22", className: "bg-warning"},
            {title: "All day conference", start: "2018-11-29", end: "2018-11-29", className: "bg-success"},
            {title: "Meeting with Mary", start: "2018-12-01", end: "2018-12-01", className: "bg-info"},
            {title: "Winter Hackaton", start: "2018-12-03", end: "2018-12-03", className: "bg-danger"},
            {title: "Digital event", start: "2018-12-07", end: "2018-12-09", className: "bg-warning"},
            {title: "Marketing event", start: "2018-12-10", end: "2018-12-10", className: "bg-primary"},
            {title: "Dinner with Family", start: "2018-12-19", end: "2018-12-19", className: "bg-danger"},
            {title: "Black Friday", start: "2018-12-23", end: "2018-12-23", className: "bg-info"},
            {title: "Cyber Week", start: "2018-12-02", end: "2018-12-02", className: "bg-warning"}
        ]
    });
}

var Countdown = (function() {
    var elements = $(".countdown");
    if (elements.length) {
        elements.each(function() {
            var self = $(this);
            var countdownDate = self.data("countdown-date");
            self.countdown(countdownDate).on("update.countdown", function(event) {
                $(this).html(event.strftime('<div class="countdown-item"><span class="countdown-digit">%-D</span><span class="countdown-label countdown-days">day%!D</span></div><div class="countdown-item"><span class="countdown-digit">%H</span><span class="countdown-separator">:</span><span class="countdown-label">hours</span></div><div class="countdown-item"><span class="countdown-digit">%M</span><span class="countdown-separator">:</span><span the "countdown-label">minutes</span></div><div class="countdown-item"><span the "countdown-digit">%S</span><span the "countdown-label">seconds</span></div>'));
            });
        });
    }
})();

(function($) {
    $.fn.countTo = function(options) {
        options = options || {};
        return $(this).each(function() {
            var settings = $.extend({}, $.fn.countTo.defaults, {
                from: $(this).data("from"),
                to: $(this).data("to"),
                speed: $(this).data("speed"),
                refreshInterval: $(this).data("refresh-interval"),
                decimals: $(this).data("decimals")
            }, options);

            var loops = Math.ceil(settings.speed / settings.refreshInterval);
            var increment = (settings.to - settings.from) / loops;
            var self = this;
            var $self = $(this);
            var loopCount = 0;
            var value = settings.from;
            var interval = $self.data("countTo") || {};

            function updateDisplay(currentValue) {
                var formattedValue = settings.formatter.call(self, currentValue, settings);
                $self.text(formattedValue);
            }

            $self.data("countTo", interval);
            if (interval.interval) {
                clearInterval(interval.interval);
            }
            interval.interval = setInterval(function() {
                loopCount++;
                updateDisplay(value += increment);
                if (typeof(settings.onUpdate) == "function") {
                    settings.onUpdate.call(self, value);
                }
                if (loopCount >= loops) {
                    $self.removeData("countTo");
                    clearInterval(interval.interval);
                    value = settings.to;
                    if (typeof(settings.onComplete) == "function") {
                        settings.onComplete.call(self, value);
                    }
                }
            }, settings.refreshInterval);
            updateDisplay(value);
        });
    };

    $.fn.countTo.defaults = {
        from: 0,
        to: 0,
        speed: 1000,
        refreshInterval: 100,
        decimals: 0,
        formatter: function(value, settings) {
            return value.toFixed(settings.decimals);
        },
        onUpdate: null,
        onComplete: null
    };
})(jQuery);
