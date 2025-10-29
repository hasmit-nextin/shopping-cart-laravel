$(document).ready(function () {

    console.log("Auth.js loaded");


    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });


    function showAlertAndRedirect(msg, icon, redirectUrl) {
        const scrollPos = $(window).scrollTop();
        Swal.fire({
            title: msg,
            icon: icon,
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then(() => {
            window.location.href = redirectUrl;
        });
        $(window).scrollTop(scrollPos);
    }


    $(document).on("submit", "#Login-Form", function (e) {
        e.preventDefault();
        let formData = $(this).serialize();

        $.ajax({
            method: "POST",
            url: "/Login",
            data: formData,
            dataType: "json",
            success: function (data) {
                if (data.status === 200) {
                    showAlertAndRedirect(data.msg, "success", data.redirect);
                } else {
                    Swal.fire({ title: data.msg, icon: "error" });
                }
            },

            error: function (xhr) {
                console.error("Login AJAX error:", xhr.responseText);
            }
        });
    });


    $(document).on("submit", "#Register-Form", function (e) {
        e.preventDefault();
        let formData = $(this).serialize();

        $.ajax({
            method: "POST",
            url: "/Register",
            data: formData,
            dataType: "json",
            success: function (data) {
                if ($.isEmptyObject(data.error)) {
                    showAlertAndRedirect(
                        "Registered Successfully! Check your OTP",
                        "success",
                        `/VerifyOtpPage/${data.user_id}`
                    );
                } else {

                    $.each(data.error, function (key, value) {
                        $("#" + key + "_error").text(value);
                    });
                }
            },
            error: function (xhr) {
                console.error("Register AJAX error:", xhr.responseText);
            }
        });
    });


    $('.otp-inputs input').on('input', function () {
        if (this.value.length === 1) {
            $(this).next('input').focus();
        }
    });
    $('.otp-inputs input').on('keydown', function (e) {
        if (e.key === "Backspace" && !this.value) {
            $(this).prev('input').focus();
        }
    });

    $(document).on("submit", "#Otp-Form", function (e) {
        e.preventDefault();


        let otp = '';
        $('.otp-inputs input').each(function () {
            otp += $(this).val();
        });
        $('<input>').attr({ type: 'hidden', name: 'otp', value: otp }).appendTo(this);

        let formData = $(this).serialize();

        $.ajax({
            method: "POST",
            url: "/VerifyOtp",
            data: formData,
            dataType: "json",
            success: function (data) {
                if (data.status === 200) {
                    showAlertAndRedirect(data.msg, "success", '/Dashboard');
                } else {
                    $("#otp_error").text(data.msg);
                }
            },
            error: function (xhr) {
                console.error("OTP AJAX error:", xhr.responseText);
            }
        });
    });


      $("#forgot-form").on("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "/Forgot-password", 
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire({
                        icon: "success",
                        title: "OTP Sent!",
                        text: res.msg,
                        confirmButtonColor: "#f9a825"
                    }).then(() => {
                        window.location.href = "/Reset-password/" + res.user_id;
                    });
                } else {
                    Swal.fire("Error", res.msg, "error");
                }
            },
            error: function (xhr) {
                Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
            }
        });
    });


    // ================= RESET PASSWORD =================
    $("#reset-form").on("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "/Reset-password",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire({
                        icon: "success",
                        title: "Password Reset!",
                        text: res.msg,
                        confirmButtonColor: "#f9a825"
                    }).then(() => {
                        window.location.href = "/Login"; 
                    });
                } else {
                    Swal.fire("Error", res.msg, "error");
                }
            },
            error: function (xhr) {
                Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
            }
        });
    });

    if ($('#particles-js').length) {
        particlesJS("particles-js", {
            "particles": {
                "number": {
                         "value": 200, 
                         "density": { "enable": true, "value_area": 800 } 
                        },
                "color": {
                     "value": "#ffffff" 
                    },
                "opacity": { 
                    "value": 0.7, 
                    "random": true 
                },
                "size": { 
                    "value": 2, 
                    "random": true 
                },
                "line_linked": { 
                    "enable": false 
                },
                "move": { 
                    "direction": "bottom",
                     "speed": 1, "out_mode": "out" 
                    }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": { "onhover": { "enable": false }, "onclick": { "enable": false } }
            },
            "retina_detect": true
        });
    }

});


