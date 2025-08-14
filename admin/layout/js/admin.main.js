$(function () {
  "use strict";

  // Dashboard
  $(".toggle-list").click(function () {
    $(this).toggleClass("selected").parent().next(".list-group").fadeToggle(80);

    if ($(this).hasClass("selected")) {
      $(this).html("<i class='fa fa-plus'></i>");
    } else {
      $(this).html("<i class='fa fa-minus'></i>");
    }
  });

  // Trigger The SelectBoxit
  $("select").selectBoxIt({
    autoWidth: false,
  });

  // Hide Placeholder When Field Focus
  $("[placeholder]")
    .focus(function () {
      $(this).attr("data-text", $(this).attr("placeholder"));
      $(this).attr("placeholder", "");
    })
    .blur(function () {
      $(this).attr("placeholder", $(this).attr("data-text"));
    });

  // Add Asterisk For Required Fields
  $("input[required], textarea[required], select[required]").each(function () {
    const label = $("label[for='" + $(this).attr("name") + "']");
    if (label.length && !label.find(".required-star").length) {
      label.append("<span class='required-star text-danger ms-1'>*</span>");
    }
  });

  // Toggle Password Visibility
  $(".toggle-password").on("click", function () {
    const $input = $(this).closest(".input-group").find("input");
    const isPassword = $input.attr("type") === "password";

    $input.attr("type", isPassword ? "text" : "password");

    $(this).toggleClass("fa-eye").toggleClass("fa-eye-slash");
  });

  // Confirm Message on Delete
  $(".confirm").on("click", function (e) {
    const confirmed = confirm("Are you sure you want to delete this member?");
    if (!confirmed) {
      e.preventDefault();
    }
  });

  // jquery tag-it
  $("#tags").tagit({
    placeholderText: "Add tags...",
  });
});
