// ============================================================
//  JS.js — CampusConnect Client-Side Scripts
//  Phase 3 Update: filterEvents() now works dynamically with
//  PHP-generated table rows (no longer hardcoded to event1–4)
// ============================================================

// ── Registration form validation ─────────────────────────────
function validateRegister() {
    var name        = document.getElementById("fullName").value;
    var id          = document.getElementById("studentId").value;
    var email       = document.getElementById("email").value;
    var eventSelect = document.getElementById("event").value;

    if (name === "" || id === "") {
        window.alert("Please enter your Full Name and Student ID.");
        return false;
    }

    var hasAt = false;
    var i;
    for (i = 0; i < email.length; i++) {
        if (email.charAt(i) === "@") {
            hasAt = true;
        }
    }

    if (hasAt === false) {
        window.alert("Please enter a valid email address.");
        return false;
    }

    if (eventSelect === "") {
        window.alert("Please select a training session.");
        return false;
    }

    // Validation passed — allow the form to POST to the server
    return true;
}

// ── Contact form validation ───────────────────────────────────
function validateContact() {
    var name    = document.getElementById("cname").value;
    var email   = document.getElementById("cemail").value;
    var message = document.getElementById("message").value;

    if (name === "" || email === "" || message === "") {
        window.alert("Please fill out all contact fields.");
        return false;
    }
    window.alert("Thank you, " + name + "! Your message has been sent to our instructors.");
    return false;
}

// ── Toggle session details paragraph ─────────────────────────
function showDetails(id) {
    var element = document.getElementById(id);
    if (element.style.display === "block") {
        element.style.display = "none";
    } else {
        element.style.display = "block";
    }
}

function hideDetails(id) {
    var element = document.getElementById(id);
    element.style.display = "none";
}

// ── Like / un-like a session ──────────────────────────────────
function likeEvent(id) {
    var element = document.getElementById(id);
    if (element.style.color === "yellow") {
        element.style.color = "";
    } else {
        element.style.color = "yellow";
    }
}

// ── Search / filter sessions table ───────────────────────────
//  Phase 3 change: instead of referencing hardcoded IDs
//  (event1, event2 …), we collect ALL rows by class "event-row"
//  so the function works however many events the DB returns.
function filterEvents() {
    var searchVal = document.getElementById("searchInput").value;
    searchVal = searchVal.toLowerCase();

    // Get every dynamically generated table row
    var rows = document.getElementsByClassName("event-row");

    var i;
    for (i = 0; i < rows.length; i++) {
        var text  = rows[i].innerHTML.toLowerCase();
        var found = false;

        // Manual substring search — same approach as the original code
        var j;
        for (j = 0; j <= text.length - searchVal.length; j++) {
            if (text.substring(j, j + searchVal.length) === searchVal) {
                found = true;
            }
        }

        if (found === true) {
            rows[i].style.display = "";    // show row
        } else {
            rows[i].style.display = "none"; // hide row
        }
    }
}
