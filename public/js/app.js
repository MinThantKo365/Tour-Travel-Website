const fileInput = document.getElementById("adminFileInput");
const preview = document.getElementById("admin_preview");
const profileCancel = document.getElementById("profile-cancel"); // ✅ fix name

const originalSrc = preview.src; // ✅ save original

fileInput.addEventListener("change", (event) => {
    console.log("File input changed");
    const file = event.target.files[0];
    if (file) {
        console.log("File selected:", file.name);
        const reader = new FileReader();
        reader.onload = function (e) {
            console.log("FileReader loaded");
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

profileCancel.addEventListener("click", () => {
    console.log("Cancel clicked");
    preview.src = originalSrc;
    fileInput.value = ""; // ✅ clear input
});

