function syncSearchInputs(sourceInput) {
    let headerSearch  = document.getElementById("search");
    let filterKeyword = document.getElementById("filter_keyword");

    if (sourceInput === headerSearch && filterKeyword) {
        filterKeyword.value = headerSearch.value;
    } else if (sourceInput === filterKeyword && headerSearch) {
        headerSearch.value = filterKeyword.value;
    }
}

window.onload = function () {
    let headerSearch  = document.getElementById("search");
    let filterKeyword = document.getElementById("filter_keyword");
    let headerForm    = document.querySelector("header form");
    let notifLink     = document.querySelector("#header_navigation ul li:first-child a");

    if (headerSearch) {
        headerSearch.addEventListener("input", function () {
            syncSearchInputs(headerSearch);
        });
    }

    if (filterKeyword) {
        filterKeyword.addEventListener("input", function () {
            syncSearchInputs(filterKeyword);
        });
    }

    if (headerForm && headerSearch) {
        headerForm.addEventListener("submit", function (event) {
            if (headerSearch.value.trim() === "") {
                event.preventDefault();
                alert("Please enter an item keyword to search.");
                headerSearch.style.borderColor = "#d93025";
                headerSearch.focus();
            } else {
                headerSearch.style.borderColor = "#cbd5e1";
            }
        });
    }

    if (notifLink) {
        notifLink.addEventListener("click", function (event) {
            let alertBanner = document.getElementById("alert_banner");
            if (alertBanner) {
                event.preventDefault();
                alertBanner.scrollIntoView({ behavior: "smooth" });
            }
        });
    }
};