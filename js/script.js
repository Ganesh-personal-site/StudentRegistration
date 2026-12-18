
$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        let name = $("input[name='full_name']").val().trim();
        let phone = $("input[name='phone']").val();
        let email = $("input[name='email']").val().trim();

        if (name.length < 3) {
            alert("Please enter a valid full name.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Phone number must contain exactly 10 digits.");
            event.preventDefault();
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        let photo = $("input[name='photo']")[0].files[0];

        if (photo) {
            let allowed = ["image/jpeg", "image/png", "image/webp"];

            if (!allowed.includes(photo.type) ||
                photo.size > 2 * 1024 * 1024) {

                alert("Upload a JPG, PNG or WEBP image below 2 MB.");
                event.preventDefault();
                return;
            }
        }

    });

});
