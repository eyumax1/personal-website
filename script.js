var form = document.getElementById("contact-form");
var nameField = document.getElementById("name");
var emailField = document.getElementById("email");
var messageField = document.getElementById("message");
var statusText = document.getElementById("form-status");

form.addEventListener("submit", function (event) {
  event.preventDefault();

  var name = nameField.value;
  var email = emailField.value;
  var message = messageField.value;

  document.getElementById("name-error").textContent = "";
  document.getElementById("email-error").textContent = "";
  document.getElementById("message-error").textContent = "";
  statusText.textContent = "";

  nameField.className = "";
  emailField.className = "";
  messageField.className = "";

  var valid = true;

  if (name.length < 2) {
    document.getElementById("name-error").textContent =
      "Please enter at least 2 characters.";
    nameField.className = "invalid";
    valid = false;
  }

  if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
    document.getElementById("email-error").textContent =
      "Please enter a valid email.";
    emailField.className = "invalid";
    valid = false;
  }

  if (message.length < 10) {
    document.getElementById("message-error").textContent =
      "Please enter at least 10 characters.";
    messageField.className = "invalid";
    valid = false;
  }

  if (valid) {
    statusText.textContent = "Your message is ready to send.";
    form.reset();
  }
});
