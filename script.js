document.addEventListener("DOMContentLoaded", function () {
    var form = document.getElementById("note-form");
    var titleInput = document.getElementById("title");
    var descInput = document.getElementById("description");
    var errorText = document.getElementById("form-error");
    var countEl = document.getElementById("desc-count");

    if (descInput && countEl) {
        countEl.textContent = descInput.value.length;
        descInput.addEventListener("input", function () {
            if (descInput.value.length > 500) {
                descInput.value = descInput.value.slice(0, 500);
            }
            countEl.textContent = descInput.value.length;
        });
    }

    if (form) {
        form.addEventListener("submit", function (e) {
            var title = titleInput.value.trim();
            var desc = descInput.value.trim();
            errorText.textContent = "";

            if (title === "" || desc === "") {
                e.preventDefault();
                errorText.textContent = "Both fields are required.";
                return;
            }

            if (title.length < 3) {
                e.preventDefault();
                errorText.textContent = "Title must be at least 3 characters.";
                return;
            }
        });
    }

    var loginForm = document.getElementById("login-form");
    var loginError = document.getElementById("login-error");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            var email = document.getElementById("email").value.trim();
            var password = document.getElementById("password").value.trim();
            loginError.textContent = "";

            if (email === "" || password === "") {
                e.preventDefault();
                loginError.textContent = "Email and password are required.";
            }
        });
    }

    var registerForm = document.getElementById("register-form");
    var registerError = document.getElementById("register-error");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            var name = document.getElementById("name").value.trim();
            var email = document.getElementById("email").value.trim();
            var password = document.getElementById("password").value.trim();
            var confirm = document.getElementById("confirm_password").value.trim();
            registerError.textContent = "";

            if (name === "" || email === "" || password === "" || confirm === "") {
                e.preventDefault();
                registerError.textContent = "All fields are required.";
                return;
            }

            if (password.length < 6) {
                e.preventDefault();
                registerError.textContent = "Password must be at least 6 characters.";
                return;
            }

            if (password !== confirm) {
                e.preventDefault();
                registerError.textContent = "Passwords do not match.";
            }
        });
    }

    var deleteLinks = document.querySelectorAll(".delete-link");
    deleteLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            var ok = confirm("Delete this note? This action cannot be undone.");
            if (!ok) {
                e.preventDefault();
            }
        });
    });
});
