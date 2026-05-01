/*Script for Logout*/
document.getElementById("logOut").addEventListener("click", function(e) {
    e.preventDefault();

    fetch("logout.php", {
        method: "POST"
    })
    .then(() => {
        window.location.href = "../login.php";
    })
    .catch(error => console.error("Logout failed:", error));
});
