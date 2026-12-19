// RESERVATION FORM VALIDATION (owner: Philips).
// Checks the form before it is sent and shows friendly messages under each field.
// The PHP backend checks everything again on the server.

const reservationForm = document.getElementById("reservationForm");
const formMessage = document.getElementById("formMessage");
const dateInput = document.getElementById("date");

// Local XAMPP runs PHP too, so keep the relative form action there.
// Anywhere else (like the Vercel copy of the site) send the form to the VM backend.
const isLocalhost = window.location.hostname === "localhost" ||
  window.location.hostname === "127.0.0.1";
if (!isLocalhost) {
  reservationForm.action = "https://ift.20.164.202.119.nip.io/backend/process_reservation.php";
}

// Stop visitors picking a date before today.
const today = new Date();
const localToday = new Date(
  today.getTime() - today.getTimezoneOffset() * 60000
).toISOString().split("T")[0];

dateInput.min = localToday;

// Show or clear the error message under one field.
function setFieldError(fieldId, message) {
  const field = document.getElementById(fieldId);
  const errorBox = document.getElementById(fieldId + "-error");

  if (message) {
    field.setAttribute("aria-invalid", "true");
    errorBox.textContent = message;
  } else {
    field.removeAttribute("aria-invalid");
    errorBox.textContent = "";
  }
}

// Turn "HH:MM" into minutes after midnight.
function timeToMinutes(value) {
  const parts = value.split(":");
  return Number(parts[0]) * 60 + Number(parts[1]);
}

// Opening hours in minutes after midnight for the chosen date's weekday.
function openingHoursFor(dateValue) {
  const parts = dateValue.split("-");
  const chosenDate = new Date(
    Number(parts[0]),
    Number(parts[1]) - 1,
    Number(parts[2])
  );
  const day = chosenDate.getDay(); // 0 = Sunday, 6 = Saturday

  if (day === 0) {
    return { open: 12 * 60, close: 21 * 60 };
  }
  if (day === 5 || day === 6) {
    return { open: 10 * 60, close: 23 * 60 + 30 };
  }
  return { open: 10 * 60, close: 22 * 60 };
}

reservationForm.addEventListener("submit", function (event) {
  // Read the values and trim extra spaces.
  const fullname = document.getElementById("fullname").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const email = document.getElementById("email").value.trim();
  const guests = document.getElementById("guests").value;
  const date = dateInput.value;
  const time = document.getElementById("time").value;
  const requests = document.getElementById("requests").value.trim();

  const errors = {};

  // Name: 2 to 60 characters.
  if (fullname.length < 2) {
    errors.fullname = "Please enter your full name (at least 2 characters).";
  } else if (fullname.length > 60) {
    errors.fullname = "Your name must be 60 characters or less.";
  }

  // Phone: Nigerian number (spaces, dashes and brackets are allowed).
  const cleanPhone = phone.replace(/[\s\-()]/g, "");
  if (phone === "") {
    errors.phone = "Please enter your phone number.";
  } else if (!/^(?:\+234|234|0)[789][01]\d{8}$/.test(cleanPhone)) {
    errors.phone = "Please enter a valid Nigerian phone number, for example 0803 123 4567.";
  }

  // Email: optional, but must look valid when filled in.
  if (email !== "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    errors.email = "Please enter a valid email address, or leave it empty.";
  }

  // Party size: whole number from 1 to 20.
  if (!guests || !/^\d+$/.test(guests) || Number(guests) < 1 || Number(guests) > 20) {
    errors.guests = "Please choose between 1 and 20 guests.";
  }

  // Date: required, today or later.
  if (date === "") {
    errors.date = "Please choose a reservation date.";
  } else if (date < localToday) {
    errors.date = "Please choose today or a later date.";
  }

  // Time: required, inside opening hours for that day.
  if (time === "") {
    errors.time = "Please choose a reservation time.";
  } else if (!/^\d{2}:\d{2}$/.test(time)) {
    errors.time = "Please choose a valid time.";
  } else if (date !== "" && date >= localToday) {
    const hours = openingHoursFor(date);
    const minutes = timeToMinutes(time);

    if (minutes < hours.open || minutes > hours.close) {
      errors.time = "Please choose a time within our opening hours on that day.";
    }
  }

  // Special requests: optional, up to 255 characters.
  if (requests.length > 255) {
    errors.requests = "Special requests must be 255 characters or less.";
  }

  // Show each error under its field and remember the first invalid one.
  const fieldIds = ["fullname", "phone", "email", "guests", "date", "time", "requests"];
  let firstInvalid = null;

  fieldIds.forEach(function (fieldId) {
    const message = errors[fieldId] || "";
    setFieldError(fieldId, message);

    if (message !== "" && firstInvalid === null) {
      firstInvalid = fieldId;
    }
  });

  if (firstInvalid !== null) {
    event.preventDefault();
    formMessage.textContent = "Please fix the highlighted fields and try again.";
    formMessage.className = "error-message";
    document.getElementById(firstInvalid).focus();
  } else {
    formMessage.textContent = "";
    formMessage.className = "";
  }
});

// Clear a field's error as soon as the visitor edits it.
["fullname", "phone", "email", "guests", "date", "time", "requests"].forEach(function (fieldId) {
  const field = document.getElementById(fieldId);

  field.addEventListener("input", function () {
    setFieldError(fieldId, "");
  });

  field.addEventListener("change", function () {
    setFieldError(fieldId, "");
  });
});
