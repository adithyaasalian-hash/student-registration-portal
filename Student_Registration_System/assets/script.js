$(document).ready(function () {
  // jQuery interaction: highlight fields when the user focuses on them.
  $("input, select, textarea").on("focus", function () {
    $(this).css("border-color", "#285ac4");
  }).on("blur", function () {
    $(this).css("border-color", "");
  });

  // Check the phone number before sending the form to PHP.
  $("#registration-form").on("submit", function () {
    const phone = $("#phone").val().trim();
    if (!/^[0-9]{10}$/.test(phone)) {
      alert("Please enter a valid 10-digit phone number.");
      $("#phone").focus();
      return false;
    }
    return true;
  });

  $(".year").text(new Date().getFullYear());
});