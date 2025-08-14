$(function () {
  "use strict";

  // Switch between Login & Signup
  $(".login-form .d-grid span").click(function () {
    let target = $(this).data("class");

    if (target === "show-signup") {
      $(".login-form .login-card")
        .eq(0)
        .fadeOut(100, function () {
          $(".login-form .login-card").eq(1).fadeIn(100);
        });
    } else if (target === "show-login") {
      $(".login-form .login-card")
        .eq(1)
        .fadeOut(100, function () {
          $(".login-form .login-card").eq(0).fadeIn(100);
        });
    }
  });

  // =======================create new ad effect=======================

  // Handle input/textarea/select (except file)
  $(".preview").on("input change", function () {
    const targetClass = $(this).data("class");
    const value = $(this).val();

    if (targetClass === "live-price") {
      $("." + targetClass).text("$" + (parseFloat(value) || 0).toFixed(2));
    } else if (targetClass === "live-status") {
      const statusMap = {
        1: "New",
        2: "Like New",
        3: "Used",
        4: "Very Old",
      };
      $("." + targetClass).text(statusMap[value] || "Condition");
    } else {
      $("." + targetClass).text(value || "N/A");
    }
  });

  // Handle image input
  $("#image").on("change", function () {
    const targetClass = $(this).data("class");
    if (this.files && this.files[0]) {
      const reader = new FileReader();
      reader.onload = function (e) {
        $("." + targetClass).attr("src", e.target.result);
      };
      reader.readAsDataURL(this.files[0]);
    }
  });
  // =======================create new ad effect=======================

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

  // jquery tag-it
  $("#tags").tagit({
    placeholderText: " Add tags...",
  });
});
