let initialPhoneValue = "";

window.onload = function () {
    let phoneInput = document.getElementById("contact_phone");
    if (phoneInput) {
        initialPhoneValue = phoneInput.value.trim();
    }

    setupLiveCharacterCounter();
    setupCancelConfirmation();
    setupSearchValidation();
};

function validateClaimForm(event) {
    resetInputBorders();

    let nameInput  = document.getElementById("claimant_name");
    let idInput    = document.getElementById("student_id");
    let phoneInput = document.getElementById("contact_phone");
    let descInput  = document.getElementById("ownership_proof_desc");
    let fileInput  = document.getElementById("proof_file");
    let slotInput  = document.getElementById("collection_time");
    let termsInput = document.getElementById("verify_declaration");
    let msg        = document.getElementById("msg");

    let nameVal  = nameInput.value.trim();
    let idVal    = idInput.value.trim();
    let phoneVal = phoneInput.value.trim();
    let descVal  = descInput.value.trim();
    let slotVal  = slotInput.value;
    let isAgreed = termsInput.checked;

    msg.style.color = "#d93025";
    msg.innerText = "";

    if (nameVal.length < 3) {
        event.preventDefault();
        showError(nameInput, msg, "Claimant name must be at least 3 characters long.");
        return false;
    }

    // Accepts AIUB Student ID (e.g., 24-57838-2) or Staff/Employee ID (e.g., FAC-1001)
    let aiubIdPattern = /^(\d{2}-\d{5}-\d|[A-Z]{3}-\d{4})$/i;
    if (!aiubIdPattern.test(idVal)) {
        event.preventDefault();
        showError(idInput, msg, "ID must follow a valid AIUB Student or Employee format (e.g., 24-57838-2).");
        return false;
    }

    let cleanPhone = phoneVal.replace(/[\s-]/g, "");
    let bdPhonePattern = /^(?:\+8801|01)[3-9]\d{8}$/;
    if (cleanPhone === "") {
        event.preventDefault();
        showError(phoneInput, msg, "Contact phone number is required.");
        return false;
    }
    if (!bdPhonePattern.test(cleanPhone)) {
        event.preventDefault();
        showError(phoneInput, msg, "Enter a valid Bangladesh phone number (e.g., +880 17XXXXXXXX or 017XXXXXXXX).");
        return false;
    }

    if (descVal.length < 10) {
        event.preventDefault();
        showError(descInput, msg, "Please provide at least 10 characters of specific identifying details.");
        return false;
    }

    if (!fileInput.files || fileInput.files.length === 0) {
        event.preventDefault();
        showError(fileInput, msg, "Please upload a proof photo, receipt, or reference document.");
        return false;
    }

    let uploadedFile = fileInput.files[0];
    let fileNameLower = uploadedFile.name.toLowerCase();
    let isValidExt =
        fileNameLower.endsWith(".jpg") ||
        fileNameLower.endsWith(".jpeg") ||
        fileNameLower.endsWith(".png") ||
        fileNameLower.endsWith(".pdf");

    if (!isValidExt) {
        event.preventDefault();
        showError(fileInput, msg, "Invalid file format. Only JPG, PNG, or PDF files are accepted.");
        return false;
    }

    let maxSize = 5 * 1024 * 1024;
    if (uploadedFile.size > maxSize) {
        event.preventDefault();
        showError(fileInput, msg, "File exceeds the 5 MB limit. Please upload a smaller file.");
        return false;
    }

    if (slotVal === "") {
        event.preventDefault();
        showError(slotInput, msg, "Please select a preferred verification visit time slot.");
        return false;
    }

    if (!isAgreed) {
        event.preventDefault();
        showError(termsInput, msg, "You must tick the ownership declaration checkbox before submitting.");
        return false;
    }

    // All client-side checks passed: prevent double-click and allow POST to PHP/MySQL
    let submitBtn = document.getElementById("btn_submit_claim");
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerText = "Submitting...";
    }

    return true;
}

function showError(inputEl, msgEl, errorText) {
    msgEl.style.color = "#d93025";
    msgEl.innerText = errorText;
    if (inputEl && inputEl.type !== "checkbox") {
        inputEl.style.borderColor = "#d93025";
        inputEl.focus();
    }
}

function resetInputBorders() {
    let ids = [
        "claimant_name",
        "student_id",
        "contact_phone",
        "ownership_proof_desc",
        "proof_file",
        "collection_time"
    ];
    for (let id of ids) {
        let el = document.getElementById(id);
        if (el) {
            el.style.borderColor = "#cbd5e1";
        }
    }
}

function setupLiveCharacterCounter() {
    let descInput = document.getElementById("ownership_proof_desc");
    if (!descInput) return;

    let counter = document.createElement("p");
    counter.id = "desc_counter";
    counter.style.fontSize = "12px";
    counter.style.marginTop = "4px";
    descInput.parentNode.appendChild(counter);

    function updateCounter() {
        let len = descInput.value.trim().length;
        counter.innerText = "Characters typed: " + len + " / 10 minimum";
        if (len >= 10) {
            counter.style.color = "#137333";
            descInput.style.borderColor = "#cbd5e1";
        } else {
            counter.style.color = "#64748b";
        }
    }

    updateCounter();
    descInput.addEventListener("input", updateCounter);
}

function setupCancelConfirmation() {
    let cancelBtn = document.querySelector(".btn_cancel");
    if (!cancelBtn) return;

    cancelBtn.addEventListener("click", function (event) {
        let phoneInput = document.getElementById("contact_phone");
        let descInput  = document.getElementById("ownership_proof_desc");
        let fileInput  = document.getElementById("proof_file");

        let phoneChanged = phoneInput && phoneInput.value.trim() !== initialPhoneValue;
        let hasDesc      = descInput && descInput.value.trim() !== "";
        let hasFile      = fileInput && fileInput.files && fileInput.files.length > 0;

        if (phoneChanged || hasDesc || hasFile) {
            let leavePage = confirm("You have unsaved claim details. Are you sure you want to cancel?");
            if (!leavePage) {
                event.preventDefault();
            }
        }
    });
}

function setupSearchValidation() {
    let searchForm = document.querySelector("header form");
    if (!searchForm) return;

    searchForm.addEventListener("submit", function (event) {
        let searchInput = document.getElementById("search");
        if (searchInput && searchInput.value.trim() === "") {
            event.preventDefault();
            alert("Please enter an item keyword to search.");
            searchInput.style.borderColor = "#d93025";
            searchInput.focus();
        }
    });
}