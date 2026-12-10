function setBrowserCookie(name, value, days) {
    let expires = "";
    if (days) {
        let date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value || "") + expires + "; path=/";
}

function getBrowserCookie(name) {
    let nameEQ = name + "=";
    let parts = document.cookie.split(";");
    for (let i = 0; i < parts.length; i++) {
        let c = parts[i].trim();
        if (c.indexOf(nameEQ) === 0) {
            return decodeURIComponent(c.substring(nameEQ.length));
        }
    }
    return "";
}

function deleteBrowserCookie(name) {
    document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/";
}

function matchesCategory(selectedCat, cardCatText) {
    if (selectedCat === "") return true;
    let c = cardCatText.toLowerCase();
    if (selectedCat === "electronics" && c.indexOf("electronics") !== -1) return true;
    if (selectedCat === "accessories" && c.indexOf("bags") !== -1) return true;
    if (selectedCat === "documents" && c.indexOf("documents") !== -1) return true;
    if (selectedCat === "stationery" && c.indexOf("books") !== -1) return true;
    if (selectedCat === "keys" && c.indexOf("keys") !== -1) return true;
    return false;
}

function matchesLocation(selectedLoc, cardLocText) {
    if (selectedLoc === "") return true;
    let l = cardLocText.toLowerCase();
    if (selectedLoc === "building-d" && l.indexOf("building d") !== -1) return true;
    if (selectedLoc === "central-library" && l.indexOf("library") !== -1) return true;
    if (selectedLoc === "cafeteria" && l.indexOf("cafeteria") !== -1) return true;
    if (selectedLoc === "annex" && l.indexOf("annex") !== -1) return true;
    if (selectedLoc === "basement" && l.indexOf("basement") !== -1) return true;
    return false;
}

function matchesDate(selectedDateIso, cardDateText) {
    if (selectedDateIso === "") return true;
    let months = ["jan", "feb", "mar", "apr", "may", "jun", "jul", "aug", "sep", "oct", "nov", "dec"];
    let parts = selectedDateIso.split("-");
    if (parts.length !== 3) return true;

    let year = parts[0];
    let monthIdx = parseInt(parts[1], 10) - 1;
    let day = String(parseInt(parts[2], 10));

    if (monthIdx < 0 || monthIdx > 11) return true;
    let formattedTarget = day + " " + months[monthIdx] + " " + year;

    return cardDateText.trim().toLowerCase() === formattedTarget;
}

function syncSearchInputs(sourceInput) {
    let headerSearch = document.getElementById("search");
    let filterKeyword = document.getElementById("filter_keyword");

    if (sourceInput === headerSearch && filterKeyword) {
        filterKeyword.value = headerSearch.value;
    } else if (sourceInput === filterKeyword && headerSearch) {
        headerSearch.value = filterKeyword.value;
    }
}

function filterListings(event, shouldSaveCookies) {
    if (event) {
        event.preventDefault();
    }

    let headerSearch = document.getElementById("search");
    let filterKeyword = document.getElementById("filter_keyword");
    let rawQuery = filterKeyword ? filterKeyword.value.trim() : (headerSearch ? headerSearch.value.trim() : "");
    let searchQuery = rawQuery.toLowerCase();

    let categoryVal = document.getElementById("filter_category") ? document.getElementById("filter_category").value : "";
    let locationVal = document.getElementById("filter_location") ? document.getElementById("filter_location").value : "";
    let typeVal = document.getElementById("filter-type") ? document.getElementById("filter-type").value : "";
    let dateVal = document.getElementById("filter_date") ? document.getElementById("filter_date").value : "";

    let cards = document.querySelectorAll(".item-card");
    let visibleCount = 0;

    for (let card of cards) {
        let title = card.querySelector(".item-title").innerText.toLowerCase();
        let desc = card.querySelector(".item-description").innerText.toLowerCase();
        let badge = card.querySelector(".status-badge").innerText.trim().toLowerCase();
        let metaSpans = card.querySelectorAll(".item-meta span");
        let cardCategory = metaSpans[0] ? metaSpans[0].innerText : "";
        let cardLocation = metaSpans[1] ? metaSpans[1].innerText : "";
        let cardDate = metaSpans[2] ? metaSpans[2].innerText : "";

        let matchKeyword =
            searchQuery === "" ||
            title.indexOf(searchQuery) !== -1 ||
            desc.indexOf(searchQuery) !== -1 ||
            cardLocation.toLowerCase().indexOf(searchQuery) !== -1;
        let matchCat = matchesCategory(categoryVal, cardCategory);
        let matchLoc = matchesLocation(locationVal, cardLocation);
        let matchType = typeVal === "" || badge === typeVal;
        let matchDt = matchesDate(dateVal, cardDate);

        if (matchKeyword && matchCat && matchLoc && matchType && matchDt) {
            card.style.display = "flex";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    }

    let statsCount = document.querySelector(".catalog-stats strong");
    if (statsCount) {
        statsCount.innerText = visibleCount;
    }

    let gridContainer = document.querySelector("#main_body > div:last-of-type");
    let emptyMsg = document.getElementById("no_results_msg");

    if (visibleCount === 0 && gridContainer) {
        if (!emptyMsg) {
            emptyMsg = document.createElement("p");
            emptyMsg.id = "no_results_msg";
            emptyMsg.style.gridColumn = "1 / -1";
            emptyMsg.style.textAlign = "center";
            emptyMsg.style.padding = "24px";
            emptyMsg.style.backgroundColor = "#ffffff";
            emptyMsg.style.border = "1px solid #e2e8f0";
            emptyMsg.style.borderRadius = "10px";
            emptyMsg.style.color = "#64748b";
            emptyMsg.style.fontWeight = "600";
            emptyMsg.innerText = "No matching items found. Try refining your search or filter selections.";
            gridContainer.appendChild(emptyMsg);
        }
    } else if (emptyMsg) {
        emptyMsg.remove();
    }

    if (shouldSaveCookies) {
        let filterObj = {
            q: rawQuery,
            category: categoryVal,
            location: locationVal,
            type: typeVal,
            date: dateVal
        };
        setBrowserCookie("clf_saved_filters", JSON.stringify(filterObj), 7);

        if (rawQuery !== "") {
            setBrowserCookie("clf_last_search", rawQuery, 7);
        }

        checkLastSearchFoundAlerts();
    }

    return false;
}

function checkLastSearchFoundAlerts() {
    let lastSearch = getBrowserCookie("clf_last_search").trim();
    let mainBody = document.getElementById("main_body");
    let notifLink = document.querySelector("#header_navigation ul li:first-child a");
    let existingBanner = document.getElementById("alert_banner");

    if (lastSearch === "") {
        if (existingBanner) existingBanner.remove();
        if (notifLink) notifLink.innerText = "Notifications(0)";
        return;
    }

    let keywords = lastSearch.toLowerCase().split(/\s+/).filter(function (w) {
        return w.length >= 2;
    });

    let cards = document.querySelectorAll(".item-card");
    let matchedFoundItems = [];

    for (let card of cards) {
        let badge = card.querySelector(".status-badge").innerText.trim().toLowerCase();
        if (badge !== "found") continue;

        let title = card.querySelector(".item-title").innerText;
        let desc = card.querySelector(".item-description").innerText;
        let metaSpans = card.querySelectorAll(".item-meta span");
        let cat = metaSpans[0] ? metaSpans[0].innerText : "";
        let loc = metaSpans[1] ? metaSpans[1].innerText : "";
        let date = metaSpans[2] ? metaSpans[2].innerText : "";
        let claimAnchor = card.querySelector(".card-actions a");
        let claimHref = claimAnchor ? claimAnchor.getAttribute("href") : "#";

        let haystack = (title + " " + desc + " " + cat).toLowerCase();

        for (let word of keywords) {
            if (haystack.indexOf(word) !== -1) {
                matchedFoundItems.push({
                    title: title,
                    location: loc,
                    date: date,
                    claimUrl: claimHref
                });
                break;
            }
        }
    }

    if (notifLink) {
        notifLink.innerText = "Notifications(" + matchedFoundItems.length + ")";
    }

    if (!mainBody) return;

    if (!existingBanner) {
        existingBanner = document.createElement("div");
        existingBanner.id = "alert_banner";
        let pageHeader = mainBody.querySelector(".page-header");
        if (pageHeader && pageHeader.nextSibling) {
            mainBody.insertBefore(existingBanner, pageHeader.nextSibling);
        } else {
            mainBody.prepend(existingBanner);
        }
    }

    if (matchedFoundItems.length > 0) {
        existingBanner.style.backgroundColor = "#ecfdf5";
        existingBanner.style.border = "1px solid #10b981";
        existingBanner.style.borderRadius = "10px";
        existingBanner.style.padding = "14px 18px";
        existingBanner.style.marginBottom = "18px";
        existingBanner.style.color = "#065f46";
        existingBanner.style.display = "block";

        let listHtml = "<ul style='margin: 8px 0 8px 20px;'>";
        for (let item of matchedFoundItems) {
            listHtml +=
                "<li><strong>" + item.title + "</strong> (" + item.location + ", " + item.date + ") - " +
                "<a href='" + item.claimUrl + "'>Claim Item</a></li>";
        }
        listHtml += "</ul>";

        existingBanner.innerHTML =
            "<strong>Item Alert Match (" + matchedFoundItems.length + " Found):</strong> " +
            "A found item matches your last search query <strong>\"" + lastSearch + "\"</strong>:" +
            listHtml +
            "<a href='#' onclick='return clearSavedAlert(event)' style='color: #b91c1c; font-size: 13px; font-weight: 600;'>Dismiss &amp; Delete Saved Alert</a>";
    } else {
        existingBanner.style.backgroundColor = "#eff6ff";
        existingBanner.style.border = "1px solid #93c5fd";
        existingBanner.style.borderRadius = "10px";
        existingBanner.style.padding = "12px 18px";
        existingBanner.style.marginBottom = "18px";
        existingBanner.style.color = "#1e40af";
        existingBanner.style.display = "flex";
        existingBanner.style.justifyContent = "space-between";
        existingBanner.style.alignItems = "center";

        existingBanner.innerHTML =
            "<span>Active Item Alert Subscription (Saved in Cookie): <strong>\"" + lastSearch + "\"</strong> — You will be notified when a matching Found post appears.</span>" +
            "<a href='#' onclick='return clearSavedAlert(event)' style='color: #b91c1c; font-size: 13px; font-weight: 600;'>Remove Alert</a>";
    }
}

function clearSavedAlert(event) {
    if (event) {
        event.preventDefault();
    }
    deleteBrowserCookie("clf_last_search");
    checkLastSearchFoundAlerts();
    return false;
}

function resetFilters(event) {
    if (event) {
        event.preventDefault();
    }

    deleteBrowserCookie("clf_saved_filters");
    deleteBrowserCookie("clf_last_search");

    if (document.getElementById("search")) document.getElementById("search").value = "";
    if (document.getElementById("filter_keyword")) document.getElementById("filter_keyword").value = "";
    if (document.getElementById("filter_category")) document.getElementById("filter_category").value = "";
    if (document.getElementById("filter_location")) document.getElementById("filter_location").value = "";
    if (document.getElementById("filter-type")) document.getElementById("filter-type").value = "";
    if (document.getElementById("filter_date")) document.getElementById("filter_date").value = "";

    filterListings(null, false);
    checkLastSearchFoundAlerts();
    return false;
}

window.onload = function () {
    let headerSearch = document.getElementById("search");
    let filterKeyword = document.getElementById("filter_keyword");
    let headerForm = document.querySelector("header form");
    let filterForm = document.querySelector(".filter_form");
    let resetBtn = document.querySelector(".btn_reset");

    if (headerSearch) {
        headerSearch.addEventListener("input", function () {
            syncSearchInputs(headerSearch);
            filterListings(null, false);
        });
    }

    if (filterKeyword) {
        filterKeyword.addEventListener("input", function () {
            syncSearchInputs(filterKeyword);
            filterListings(null, false);
        });
    }

    if (headerForm) {
        headerForm.addEventListener("submit", function (event) {
            filterListings(event, true);
        });
    }

    if (filterForm) {
        filterForm.addEventListener("submit", function (event) {
            filterListings(event, true);
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", function (event) {
            resetFilters(event);
        });
    }

    let savedCookie = getBrowserCookie("clf_saved_filters");
    if (savedCookie !== "") {
        try {
            let parsed = JSON.parse(savedCookie);
            if (headerSearch && headerSearch.value === "" && parsed.q) headerSearch.value = parsed.q;
            if (filterKeyword && filterKeyword.value === "" && parsed.q) filterKeyword.value = parsed.q;
            if (document.getElementById("filter_category") && parsed.category) {
                document.getElementById("filter_category").value = parsed.category;
            }
            if (document.getElementById("filter_location") && parsed.location) {
                document.getElementById("filter_location").value = parsed.location;
            }
            if (document.getElementById("filter-type") && parsed.type) {
                document.getElementById("filter-type").value = parsed.type;
            }
            if (document.getElementById("filter_date") && parsed.date) {
                document.getElementById("filter_date").value = parsed.date;
            }
        } catch (e) {
            deleteBrowserCookie("clf_saved_filters");
        }
    }

    let params = new URLSearchParams(window.location.search);
    let qParam = params.get("q");
    if (qParam) {
        if (headerSearch) headerSearch.value = qParam;
        if (filterKeyword) filterKeyword.value = qParam;
        setBrowserCookie("clf_last_search", qParam.trim(), 7);
    }

    filterListings(null, false);
    checkLastSearchFoundAlerts();
};