var recoveryForm = document.getElementById("recovery-form");
var requestTokenBtn = document.getElementById("request-token-button");

function showRecoveryMessage(message, isError) {
    var feedback = document.getElementById("recovery-feedback");
    if (!feedback) {
        feedback = document.createElement("p");
        feedback.id = "recovery-feedback";
        feedback.style.fontWeight = "bold";
        recoveryForm.parentNode.insertBefore(feedback, recoveryForm);
    }
    feedback.style.color = isError ? "#d93025" : "#137333";
    feedback.innerText = message;
}

if (requestTokenBtn) {
    requestTokenBtn.addEventListener("click", function (event) {
        var emailInput = document.getElementById("recovery-email");
        var emailVal = emailInput.value.trim();

        if (emailVal === "" || emailVal.indexOf("@") === -1 || emailVal.indexOf(".") === -1) {
            event.preventDefault();
            emailInput.style.borderColor = "#d93025";
            emailInput.focus();
            showRecoveryMessage("Please enter a valid institutional email address first.", true);
            return false;
        }

        emailInput.style.borderColor = "#bbbbbb";
        return true;
    });
}

if (recoveryForm) {
    recoveryForm.addEventListener("submit", function (event) {
        var activeBtn = event.submitter || document.activeElement;
        if (activeBtn && activeBtn.id === "request-token-button") {
            return true;
        }

        var emailInput = document.getElementById("recovery-email");
        var tokenInput = document.getElementById("security-token");
        var newPassInput = document.getElementById("new-password");
        var confirmPassInput = document.getElementById("confirm-new-password");

        var emailVal = emailInput.value.trim();
        var tokenVal = tokenInput.value.trim();
        var newPass = newPassInput.value;
        var confirmPass = confirmPassInput.value;

        emailInput.style.borderColor = "#bbbbbb";
        tokenInput.style.borderColor = "#bbbbbb";
        newPassInput.style.borderColor = "#bbbbbb";
        confirmPassInput.style.borderColor = "#bbbbbb";

        if (emailVal === "" || emailVal.indexOf("@") === -1 || emailVal.indexOf(".") === -1) {
            event.preventDefault();
            emailInput.style.borderColor = "#d93025";
            emailInput.focus();
            showRecoveryMessage("Please enter a valid institutional email address.", true);
            return false;
        }

        if (tokenVal === "") {
            event.preventDefault();
            tokenInput.style.borderColor = "#d93025";
            tokenInput.focus();
            showRecoveryMessage("Security token is required.", true);
            return false;
        }

        if (newPass.length < 6) {
            event.preventDefault();
            newPassInput.style.borderColor = "#d93025";
            newPassInput.focus();
            showRecoveryMessage("New password must be at least 6 characters long.", true);
            return false;
        }

        if (newPass !== confirmPass) {
            event.preventDefault();
            confirmPassInput.style.borderColor = "#d93025";
            confirmPassInput.focus();
            showRecoveryMessage("New password and confirm password do not match.", true);
            return false;
        }

        return true;
    });
}