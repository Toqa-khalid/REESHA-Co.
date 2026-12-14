function validateOrderForm() {

    var name = document.forms["orderForm"]["customer_name"].value;
    var email = document.forms["orderForm"]["email"].value;
    var phone = document.forms["orderForm"]["phone"].value;
    var product = document.forms["orderForm"]["product"].value;
    var quantity = document.forms["orderForm"]["quantity"].value;
    var address = document.forms["orderForm"]["address"].value;

    if (name == "") {
        alert("Please enter your full name.");
        return false;
    }

    if (email == "") {
        alert("Please enter your email address.");
        return false;
    }

    if (email.indexOf("@") < 1 || email.lastIndexOf(".") < email.indexOf("@") + 2) {
        alert("Please enter a valid email, for example: ali@gmail.com");
        return false;
    }

    if (phone == "") {
        alert("Please enter your phone number.");
        return false;
    }

    if (isNaN(phone) || phone.length != 10) {
        alert("The phone number must be 10 digits.");
        return false;
    }

    if (product == "") {
        alert("Please choose a product.");
        return false;
    }

    if (quantity == "" || isNaN(quantity) || quantity <= 0) {
        alert("The quantity must be a number greater than 0.");
        return false;
    }

    if (address == "") {
        alert("Please enter your delivery address.");
        return false;
    }

    return true;
}
function toggleDetails(boxId, button) {

    var box = document.getElementById(boxId);

    if (box.style.display == "block") {
        box.style.display = "none";
        button.innerHTML = "SHOW DETAILS";
    } else {
        box.style.display = "block";
        button.innerHTML = "HIDE DETAILS";
    }
}


function zoomIn(image) {
    image.style.width = "230px";
    image.style.height = "172px";
}


function zoomOut(image) {
    image.style.width = "212px";
    image.style.height = "158px";
}