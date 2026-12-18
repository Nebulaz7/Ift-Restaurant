// RESERVATION FORM VALIDATION (owner: Philips).
// TODO: check name, phone, date, time and party size before the form is sent,
// and show friendly error messages under each field.
// PHP validates again on the server, so this is only for a nicer experience.

const reservationForm = document.getElementById("reservationForm");
const formMessage = document.getElementById("formMessage");
const dateInput = document.getElementById("date");

// Prevent users from selecting a past date
const today = new Date();
const localToday = new Date(
    today.getTime() - today.getTimezoneOffset() * 60000
).toISOString().split("T")[0];

dateInput.min = localToday;

// Form validation
reservationForm.addEventListener("submit", function(event) {

    formMessage.textContent = "";
    formMessage.className = "";

    const fullname = document.getElementById("fullname").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const guests = document.getElementById("guests").value;
    const date = dateInput.value;
    const time = document.getElementById("time").value;

    let errors = [];

    if (fullname.length < 2) {
        errors.push("Please enter your full name.");
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        errors.push("Please enter a valid email address.");
    }

    if (!/^[+0-9()\s-]{7,20}$/.test(phone)) {
        errors.push("Please enter a valid phone number.");
    }

    if (!guests) {
        errors.push("Please select the number of guests.");
    }

    if (!date || date < localToday) {
        errors.push("Please select a valid reservation date to procced.");
    }

    if (!time) {
        errors.push("Please select a reservation time to procced.");
    }

    if (errors.length > 0) {

        event.preventDefault();

        formMessage.innerHTML = errors
            .map(error => `<div>${error}</div>`)
            .join("");

        formMessage.className = "error-message";

    }

});
