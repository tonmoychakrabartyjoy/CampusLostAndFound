let currentTab = "reports";

window.onload = function () {
    let tabControls = document.getElementById("tab_controls");
    if (tabControls && tabControls.getAttribute("data-initial-tab") === "claims") {
        currentTab = "claims";
    }

    let params = new URLSearchParams(window.location.search);
    if (params.get("tab") === "claims") {
        currentTab = "claims";
    }

    updateTabUI();
    renderActiveTab();
};

function switchHistoryTab(tabName) {
    currentTab = tabName;

    let filterSelect = document.getElementById("filter_status");
    if (filterSelect) {
        filterSelect.value = "";
    }

    let actionMsg = document.getElementById("action_msg");
    if (actionMsg) {
        actionMsg.innerText = "";
    }

    updateTabUI();
    renderActiveTab();
}

function updateTabUI() {
    let btnReports   = document.getElementById("tab_reports");
    let btnClaims    = document.getElementById("tab_claims");
    let reportsPanel = document.getElementById("reports_panel");
    let claimsPanel  = document.getElementById("claims_panel");
    let sectionTitle = document.getElementById("table_section_title");

    if (currentTab === "reports") {
        if (btnReports) btnReports.classList.add("active_tab");
        if (btnClaims) btnClaims.classList.remove("active_tab");
        if (reportsPanel) reportsPanel.style.display = "block";
        if (claimsPanel) claimsPanel.style.display = "none";
        if (sectionTitle) sectionTitle.innerText = "Submitted Lost & Found Property Reports";
    } else {
        if (btnClaims) btnClaims.classList.add("active_tab");
        if (btnReports) btnReports.classList.remove("active_tab");
        if (claimsPanel) claimsPanel.style.display = "block";
        if (reportsPanel) reportsPanel.style.display = "none";
        if (sectionTitle) sectionTitle.innerText = "Submitted Ownership Verification Claims";
    }
}

function renderActiveTab() {
    let filterSelect = document.getElementById("filter_status");
    let selectedStatus = filterSelect ? filterSelect.value : "";

    let tableId   = (currentTab === "reports") ? "reports_table" : "claims_table";
    let emptyId   = (currentTab === "reports") ? "reports_empty_filter" : "claims_empty_filter";
    let table     = document.getElementById(tableId);
    let emptyNote = document.getElementById(emptyId);

    if (!table) {
        return;
    }

    let rows = table.querySelectorAll("tr.history_row");
    let visibleCount = 0;

    for (let row of rows) {
        let rowStatus = row.getAttribute("data-status") || "";
        if (selectedStatus === "" || rowStatus === selectedStatus) {
            row.style.display = "";
            visibleCount++;
        } else {
            row.style.display = "none";
        }
    }

    if (visibleCount === 0) {
        table.style.display = "none";
        if (emptyNote) emptyNote.style.display = "block";
    } else {
        table.style.display = "";
        if (emptyNote) emptyNote.style.display = "none";
    }
}

function confirmReportRemoval(reportCode) {
    return confirm("Are you sure you want to permanently remove report " + reportCode + "?");
}

function confirmClaimWithdraw(claimCode) {
    return confirm("Withdraw ownership claim " + claimCode + "?");
}

function validateSearch(event) {
    let searchInput = document.getElementById("search");
    if (searchInput && searchInput.value.trim() === "") {
        event.preventDefault();
        alert("Please enter an item keyword to search.");
        searchInput.style.borderColor = "#d93025";
        searchInput.focus();
        return false;
    }
    return true;
}