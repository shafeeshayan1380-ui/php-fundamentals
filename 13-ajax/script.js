const form = document.getElementById("applicationForm");

const table = document.getElementById("applicationsTable");

const message = document.getElementById("message");


// Load applications from the database.

function loadApplications() {

    const request = new XMLHttpRequest();

    request.open("GET", "api/applications.php", true);

    request.onload = function () {

        if (request.status === 200) {

            try {

                const applications = JSON.parse(request.responseText);

                table.textContent = "";

                for (const application of applications) {

                    const row = table.insertRow();

                    row.insertCell().innerHTML = application.company;
                    row.insertCell().textContent = application.role;
                    row.insertCell().textContent = application.status;
                    row.insertCell().textContent = application.appliedDate;
                    row.insertCell().textContent = application.link;
                    row.insertCell().textContent = application.salary;
                }

            } catch (error) {
                message.textContent = "Invalid JSON response.";
            }

        } else {
            message.textContent = "Could not load applications.";
        }
    };

    request.onerror = function () {
        message.textContent = "Network error.";
    };

    request.send();
}


// Save a new application.

form.addEventListener("submit", function (event) {

    event.preventDefault();

    const company = document.getElementById("company").value;
    const role = document.getElementById("role").value;
    const status = document.getElementById("status").value;
    const appliedDate = document.getElementById("appliedDate").value;
    const link = document.getElementById("link").value;
    const salary = document.getElementById("salary").value;

    const url = "api/save.php?" +
        "company=" + encodeURIComponent(company) +
        "&role=" + encodeURIComponent(role) +
        "&status=" + encodeURIComponent(status) +
        "&appliedDate=" + encodeURIComponent(appliedDate) +
        "&link=" + encodeURIComponent(link) +
        "&salary=" + encodeURIComponent(salary);

    const request = new XMLHttpRequest();

    request.open("GET", url, true);

    request.onload = function () {

        try {

            const response = JSON.parse(request.responseText);

            if (request.status === 200 && response.success) {

                message.textContent = response.message;

                form.reset();

                loadApplications();

            } else {

                message.textContent = response.message;
            }

        } catch (error) {

            message.textContent = "Could not process the server response.";
        }
    };

    request.onerror = function () {
        message.textContent = "Network error.";
    };

    request.send();
});


// Load applications when the page opens.

loadApplications();