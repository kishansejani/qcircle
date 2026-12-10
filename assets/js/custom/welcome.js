function qcHomeTop() {
    if ($(".topnav .navbar-collapse").hasClass("show")) {
        return;
    }
    var nav = document.querySelector(".topnav");
    var top = nav ? Math.round(nav.getBoundingClientRect().bottom) : 0;
    document.documentElement.style.setProperty("--qc-home-top", top + "px");
}

$(qcHomeTop);
$(window).on("load resize", qcHomeTop);

$(document).on("click", ".qc-home-logo", function () {
    $("body").toggleClass("qc-home-menu-open");
});
