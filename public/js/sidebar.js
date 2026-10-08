function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("show");
}

function toggleMenu(id) {
    var menu = document.getElementById(id);
    var btn = document.querySelector('[onclick="toggleMenu(\'' + id + '\')"]');
    
    if (menu.classList.contains("show")) {
        menu.classList.remove("show");
        if(btn) btn.classList.remove("open");
    } else {
        menu.classList.add("show");
        if(btn) btn.classList.add("open");
    }
}

document.addEventListener("DOMContentLoaded", function() {
    var activeLinks = document.querySelectorAll('.submenu a.active');
    activeLinks.forEach(function(link) {
        var submenu = link.closest('.submenu');
        if (submenu) {
            submenu.classList.add('show');
            var id = submenu.id;
            var btn = document.querySelector('[onclick="toggleMenu(\'' + id + '\')"]');
            if(btn) btn.classList.add("open");
        }
    });
});
