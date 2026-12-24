function setDashboardCookie(name, value, days) {
    let expires = "";
    if (days) {
        let date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value || "") + expires + "; path=/";
}

function handleDashboardSearch(event) {
    let searchInput = document.getElementById("search");
    let query = searchInput.value.trim();

    if (query === "") {
        event.preventDefault();
        alert("Please enter a keyword to search.");
        searchInput.style.borderColor = "#d93025";
        searchInput.focus();
        return false;
    }

    searchInput.style.borderColor = "#cbd5e1";
    setDashboardCookie("clf_last_search", query, 7);
    // Return true so dashboardController.php saves the keyword in MySQL saved_searches and redirects
    return true;
}

window.onload = function () {
    let inspectButtons = document.querySelectorAll(".btn-inspect-match");
    for (let btn of inspectButtons) {
        btn.addEventListener("click", function (event) {
            let parentLink = btn.closest("a");
            if (parentLink && parentLink.getAttribute("href")) {
                event.preventDefault();
                window.location.href = parentLink.getAttribute("href");
            }
        });
    }

    let savedSearchInspectBtn = document.getElementById("btnSavedSearchMatch");
    if (savedSearchInspectBtn) {
        savedSearchInspectBtn.addEventListener("click", function (event) {
            let itemId = savedSearchInspectBtn.getAttribute("data-item-id");
            if (itemId) {
                event.preventDefault();
                window.location.href = "../../controller/student/claimItemController.php?id=" + encodeURIComponent(itemId);
            }
        });
    }

    let notifLink = document.querySelector("#header_navigation ul li:first-child a");
    if (notifLink) {
        notifLink.addEventListener("click", function (event) {
            event.preventDefault();
            let pcnSection = document.getElementById("PCN");
            if (pcnSection) {
                pcnSection.scrollIntoView({ behavior: "smooth" });
            }
        });
    }
};