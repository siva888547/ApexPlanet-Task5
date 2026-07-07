function validateRegister() {

    let username = document.getElementsByName("username")[0].value.trim();
    let password = document.getElementsByName("password")[0].value;

    if (username == "") {
        alert("Username is required!");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters!");
        return false;
    }

    return true;
}

function validateLogin() {

    let username = document.getElementsByName("username")[0].value.trim();
    let password = document.getElementsByName("password")[0].value;

    if (username == "" || password == "") {
        alert("Please fill all fields!");
        return false;
    }

    return true;
}