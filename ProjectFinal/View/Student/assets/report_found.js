window.onload = function () {
    setupDescriptionCounter();
    setupFormResetHandler();
};

function validateFoundForm(event) {
    resetFieldBorders();

    let itemNameInput = document.getElementById("item_name");
    let categoryInput = document.getElementById("catagory");
    let descInput     = document.getElementById("description");
    let locationInput = document.getElementById("location");
    let custodyInput  = document.getElementById("custody");
    let dateInput     = document.getElementById("date");
    let timeInput     = document.getElementById("Time");
    let imageInput    = document.getElementById("item_image");

    let itemName = itemNameInput.value.trim();
    let category = categoryInput.value;
    let desc     = descInput.value.trim();
    let location = locationInput.value;
    let custody  = custodyInput.value;
    let dateVal  = dateInput.value;
    let timeVal  = timeInput.value;

    let msg = document.getElementById("msg");

    if (itemName.length < 3) {
        event.preventDefault();
        showError(itemNameInput, msg, "Item Name must be at least 3 characters long.");
        return false;
    }

    if (category === "") {
        event.preventDefault();
        showError(categoryInput, msg, "Please select an item category.");
        return false;
    }

    if (desc.length < 3 || desc.length > 200) {
        event.preventDefault();
        showError(descInput, msg, "Description must be between 3 and 200 characters.");
        return false;
    }

    if (location === "") {
        event.preventDefault();
        showError(locationInput, msg, "Please select where you found the item.");
        return false;
    }

    if (custody === "") {
        event.preventDefault();
        showError(custodyInput, msg, "Please select the current item custody status.");
        return false;
    }

    if (dateVal === "") {
        event.preventDefault();
        showError(dateInput, msg, "Please select the date when the item was found.");
        return false;
    }
    let todayStr = new Date().toISOString().split("T")[0];
    if (dateVal > todayStr) {
        event.preventDefault();
        showError(dateInput, msg, "Found date cannot be in the future.");
        return false;
    }

    if (timeVal === "") {
        event.preventDefault();
        showError(timeInput, msg, "Please enter the approximate time the item was found.");
        return false;
    }

    if (imageInput.files && imageInput.files.length > 0) {
        let file = imageInput.files[0];
        let lowerName = file.name.toLowerCase();
        let validImage =
            lowerName.endsWith(".jpg") ||
            lowerName.endsWith(".jpeg") ||
            lowerName.endsWith(".png");

        if (!validImage) {
            event.preventDefault();
            showError(imageInput, msg, "Only JPG or PNG image formats are supported.");
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            event.preventDefault();
            showError(imageInput, msg, "Image file size must not exceed 5 MB.");
            return false;
        }
    }

    return true;
}

function showError(inputEl, msgEl, errorText) {
    msgEl.style.color = "#d93025";
    msgEl.innerText = errorText;
    if (inputEl) {
        inputEl.style.borderColor = "#d93025";
        inputEl.focus();
    }
}

function resetFieldBorders() {
    let ids = ["item_name", "catagory", "description", "location", "custody", "date", "Time", "item_image"];
    for (let id of ids) {
        let el = document.getElementById(id);
        if (el) {
            el.style.borderColor = "#cbd5e1";
        }
    }
}

function setupDescriptionCounter() {
    let descInput = document.getElementById("description");
    if (!descInput) return;

    let counter = document.createElement("p");
    counter.id = "desc_char_count";
    counter.style.fontSize = "11px";
    counter.style.color = "#64748b";
    counter.style.marginTop = "4px";
    counter.innerText = "0 / 200 characters";
    descInput.parentNode.insertBefore(counter, descInput.nextSibling);

    descInput.addEventListener("input", function () {
        let len = descInput.value.length;
        counter.innerText = len + " / 200 characters";
        if (len >= 3) {
            descInput.style.borderColor = "#cbd5e1";
        }
    });
}

function setupFormResetHandler() {
    let form = document.getElementById("found_form");
    if (!form) return;

    form.addEventListener("reset", function () {
        resetFieldBorders();
        let msg = document.getElementById("msg");
        if (msg) {
            msg.innerText = "";
        }
        let counter = document.getElementById("desc_char_count");
        if (counter) {
            counter.innerText = "0 / 200 characters";
        }
    });
}

function validateSearch(event) {
    event.preventDefault();
    let searchInput = document.getElementById("search");
    let query = searchInput ? searchInput.value.trim() : "";

    if (query === "") {
        alert("Please enter a keyword to search lost or found items.");
        if (searchInput) {
            searchInput.style.borderColor = "#d93025";
            searchInput.focus();
        }
        return false;
    }

    searchInput.style.borderColor = "#cbd5e1";
    window.location.href = "/CampusLostAndFound/ProjectFinal/controller/student/itemsBrowseController.php?q=" + encodeURIComponent(query);
    return false;
}