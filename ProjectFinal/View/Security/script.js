// Password form
var passwordForm = document.getElementById("password-form");

if (passwordForm) {
    passwordForm.addEventListener("submit", function (event) {
        event.preventDefault();

        var newPassword = document.getElementById("new-password").value;
        var confirmPassword = document.getElementById("confirm-password").value;

        if (newPassword !== confirmPassword) {
            alert("New password and confirm password do not match.");
        } else {
            alert("Password form validated. A real password change requires a backend.");
            passwordForm.reset();
        }
    });
}

// Notification form
var notificationForm = document.getElementById("notification-form");

if (notificationForm) {
    notificationForm.addEventListener("submit", function (event) {
        event.preventDefault();
        alert("Notification settings saved for this demonstration.");
    });
}

// Display the selected profile picture name and pass its name to the controller.
var profilePictureInput = document.getElementById("profile-picture");

if (profilePictureInput) {
    profilePictureInput.addEventListener("change", function () {
        var pictureName = document.getElementById("profile-picture-name");

        if (this.files.length > 0) {
            pictureName.textContent = "Selected picture: " + this.files[0].name;
        } else {
            pictureName.textContent = "Choose a profile picture";
        }
    });
}

var profileForm = document.getElementById("profile-form");

if (profileForm) {
    profileForm.addEventListener("submit", function () {
        var pictureInput = document.getElementById("profile-picture");
        var pictureName = document.getElementById("profile-picture-name-value");
        var pictureValid = document.getElementById("profile-picture-valid");

        pictureName.value = "";
        pictureValid.value = "";

        if (pictureInput.files.length > 0) {
            pictureName.value = pictureInput.files[0].name;

            if (pictureInput.files[0].type.indexOf("image/") === 0) {
                pictureValid.value = "1";
            } else {
                pictureValid.value = "0";
            }
        }
    });
}

// Pass the selected recipient signature image information to the controller.
var handoverForm = document.getElementById("handover-form");

if (handoverForm) {
    handoverForm.addEventListener("submit", function () {
        var signatureInput = document.getElementById("recipient-signature");
        var signatureName = document.getElementById("signature-name");
        var signatureValid = document.getElementById("signature-valid");

        signatureName.value = "";
        signatureValid.value = "";

        if (signatureInput.files.length > 0) {
            signatureName.value = signatureInput.files[0].name;

            if (signatureInput.files[0].type.indexOf("image/") === 0) {
                signatureValid.value = "1";
            } else {
                signatureValid.value = "0";
            }
        }
    });
}


// Confirm report and claim dismissal.
var dismissReportForms = document.querySelectorAll(".dismiss-report-form");

for (var i = 0; i < dismissReportForms.length; i++) {
    dismissReportForms[i].addEventListener("submit", function (event) {
        var answer = confirm("Do you want to dismiss this report?");

        if (answer === false) {
            event.preventDefault();
        }
    });
}

var dismissClaimForms = document.querySelectorAll(".dismiss-claim-form");

for (var j = 0; j < dismissClaimForms.length; j++) {
    dismissClaimForms[j].addEventListener("submit", function (event) {
        var answer = confirm("Are you sure this is a fake claim?");

        if (answer === false) {
            event.preventDefault();
        }
    });
}
