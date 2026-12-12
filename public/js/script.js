document.addEventListener("DOMContentLoaded", function () {
    const propertyTypeFilter = document.getElementById("propertyTypeFilter");
    const locationFilter = document.getElementById("locationFilter");
    const resetFiltersBtn = document.getElementById("resetFiltersBtn");
    const propertyItems = document.querySelectorAll(".property-item");
    const noPropertiesMessage = document.getElementById("noPropertiesMessage");

    if (
        propertyTypeFilter &&
        locationFilter &&
        resetFiltersBtn &&
        noPropertiesMessage
    ) {
        function filterProperties() {
            const selectedType = propertyTypeFilter.value;
            const selectedLocation = locationFilter.value;
            let visibleCount = 0;

            for (let i = 0; i < propertyItems.length; i++) {
                const card = propertyItems[i];
                const cardType = card.getAttribute("data-type");
                const cardLocation = card.getAttribute("data-location");

                const matchesType =
                    selectedType === "all" || cardType === selectedType;
                const matchesLocation =
                    selectedLocation === "all" ||
                    cardLocation === selectedLocation;

                if (matchesType && matchesLocation) {
                    card.classList.remove("d-none");
                    visibleCount++;
                } else {
                    card.classList.add("d-none");
                }
            }

            if (visibleCount === 0) {
                noPropertiesMessage.classList.remove("d-none");
            } else {
                noPropertiesMessage.classList.add("d-none");
            }
        }

        function resetFilters() {
            propertyTypeFilter.value = "all";
            locationFilter.value = "all";
            filterProperties();
        }

        propertyTypeFilter.addEventListener("change", filterProperties);
        locationFilter.addEventListener("change", filterProperties);
        resetFiltersBtn.addEventListener("click", resetFilters);
    }

    const contactForm = document.getElementById("contactForm");

    if (contactForm) {
        const fullNameInput = document.getElementById("fullName");
        const emailInput = document.getElementById("emailAddress");
        const phoneInput = document.getElementById("phoneNumber");
        const messageInput = document.getElementById("messageText");

        const fullNameError = document.getElementById("fullNameError");
        const emailError = document.getElementById("emailError");
        const phoneError = document.getElementById("phoneError");
        const messageError = document.getElementById("messageError");

        function isValidEmail(email) {
            return email.includes("@") && email.includes(".");
        }

        function clearErrors() {
            fullNameError.textContent = "";
            emailError.textContent = "";
            phoneError.textContent = "";
            messageError.textContent = "";
        }

        function validateContactForm(event) {
            clearErrors();

            const fullNameValue = fullNameInput.value.trim();
            const emailValue = emailInput.value.trim();
            const phoneValue = phoneInput.value.trim();
            const messageValue = messageInput.value.trim();

            let isValid = true;

            if (fullNameValue.length < 2) {
                fullNameError.textContent =
                    "Please enter your full name (at least 2 characters).";
                isValid = false;
            }

            if (!isValidEmail(emailValue)) {
                emailError.textContent =
                    "Please enter a valid email address (for example, name@example.com).";
                isValid = false;
            }

            if (phoneValue.length < 7) {
                phoneError.textContent =
                    "Please enter a valid phone number (at least 7 digits).";
                isValid = false;
            }

            if (messageValue.length < 10) {
                messageError.textContent =
                    "Please enter a message with at least 10 characters.";
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        }

        contactForm.addEventListener("submit", validateContactForm);

        const formSuccessAlert = document.getElementById("formSuccessAlert");
        contactForm.addEventListener("input", function () {
            if (formSuccessAlert) {
                formSuccessAlert.classList.add("d-none");
            }
        });
    }
});
