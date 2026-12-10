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
    event.preventDefault();
    let searchInput = document.getElementById("search");
    let query = searchInput.value.trim();

    if (query === "") {
        alert("Please enter a keyword to search.");
        searchInput.style.borderColor = "#d93025";
        searchInput.focus();
        return false;
    }

    searchInput.style.borderColor = "#cbd5e1";
    setDashboardCookie("clf_last_search", query, 7);
    window.location.href = "../../controller/student/itemsBrowseController.php?q=" + encodeURIComponent(query);
    return false;
}

window.onload = function () {
    let inspectBtn = document.getElementById("btnItemBrowse");
    if (inspectBtn) {
        inspectBtn.addEventListener("click", function (event) {
            event.preventDefault();
            let parentLink = inspectBtn.closest("a");
            let targetUrl = parentLink ? parentLink.getAttribute("href") : "../../controller/student/claimItemController.php?id=101";
            window.location.href = targetUrl;
        });
    }

    let savedSearchInspectBtn = document.getElementById("btnSavedSearchMatch");
    if (savedSearchInspectBtn) {
        savedSearchInspectBtn.addEventListener("click", function (event) {
            event.preventDefault();
            let itemId = savedSearchInspectBtn.getAttribute("data-item-id") || "101";
            window.location.href = "../../controller/student/claimItemController.php?id=" + encodeURIComponent(itemId);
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