// ============================================================
// CV PORTFOLIO - RADITYA REZA PRATAMA
// JavaScript Tugas Praktikum
// ============================================================


// ============================================================
// 1. DOM SELECTION
// ============================================================

const body = document.body;

const navbar = document.querySelector(".navbar");

const hamburger = document.getElementById("hamburger");

const themeToggle = document.getElementById("themeToggle");

const navLinks = document.querySelectorAll(".navbar nav a");

const skillItems = document.querySelectorAll(".skill-item");

const accordionTriggers =
    document.querySelectorAll(".accordion-trigger");

const formKontak =
    document.getElementById("formKontak");

const namaInput =
    document.getElementById("nama");

const emailInput =
    document.getElementById("email");

const pesanInput =
    document.getElementById("pesan");

const errorNama =
    document.getElementById("errorNama");

const errorEmail =
    document.getElementById("errorEmail");

const errorPesan =
    document.getElementById("errorPesan");

const formStatus =
    document.getElementById("formStatus");


// ============================================================
// 2. FUNCTION BUATAN SENDIRI
// ============================================================

function updateThemeButton() {

    if (body.classList.contains("light-mode")) {

        themeToggle.textContent = "🌙 Dark Mode";

    } else {

        themeToggle.textContent = "☀️ Light Mode";
    }
}


// ============================================================
// 3. DARK MODE / LIGHT MODE
// ============================================================

const savedTheme =
    localStorage.getItem("theme");

if (savedTheme === "light") {

    body.classList.add("light-mode");
}

updateThemeButton();


themeToggle.addEventListener("click", function () {

    body.classList.toggle("light-mode");

    updateThemeButton();

    if (body.classList.contains("light-mode")) {

        localStorage.setItem("theme", "light");

    } else {

        localStorage.setItem("theme", "dark");
    }

});


// ============================================================
// 4. HAMBURGER MENU
// ============================================================

hamburger.addEventListener("click", function () {

    navbar.classList.toggle("nav-open");

    const menuTerbuka =
        navbar.classList.contains("nav-open");

    hamburger.setAttribute(
        "aria-expanded",
        menuTerbuka
    );

});


navLinks.forEach(function (link) {

    link.addEventListener("click", function () {

        navbar.classList.remove("nav-open");

        hamburger.setAttribute(
            "aria-expanded",
            "false"
        );

    });

});


// ============================================================
// 5. HIGHLIGHT SKILL
// ============================================================

skillItems.forEach(function (skill) {

    skill.addEventListener("click", function () {

        const sedangAktif =
            this.classList.contains("skill-active");


        // Hapus highlight dari semua skill
        skillItems.forEach(function (item) {

            item.classList.remove("skill-active");

        });


        // Jika sebelumnya belum aktif, aktifkan
        if (!sedangAktif) {

            this.classList.add("skill-active");

        }

    });

});


// ============================================================
// 6. ACCORDION EDUCATION & EXPERIENCE
// ============================================================

accordionTriggers.forEach(function (trigger) {

    trigger.addEventListener("click", function () {

        const card =
            this.closest(".accordion-card");

        const sedangTerbuka =
            card.classList.contains("open");


        // Tutup accordion lainnya
        document
            .querySelectorAll(".accordion-card.open")
            .forEach(function (openCard) {

                openCard.classList.remove("open");

                const openTrigger =
                    openCard.querySelector(".accordion-trigger");

                openTrigger.setAttribute(
                    "aria-expanded",
                    "false"
                );

            });


        // Jika belum terbuka, buka accordion yang diklik
        if (!sedangTerbuka) {

            card.classList.add("open");

            this.setAttribute(
                "aria-expanded",
                "true"
            );

        }

    });

});


// ============================================================
// 7. VALIDASI FORM KONTAK
// ============================================================

formKontak.addEventListener("submit", function (event) {

    event.preventDefault();

    const nama =
        namaInput.value.trim();

    const email =
        emailInput.value.trim();

    const pesan =
        pesanInput.value.trim();


    errorNama.textContent = "";
    errorEmail.textContent = "";
    errorPesan.textContent = "";

    namaInput.classList.remove("input-error");
    emailInput.classList.remove("input-error");
    pesanInput.classList.remove("input-error");

    formStatus.classList.remove("success");
    formStatus.textContent = "";


    let formValid = true;


    if (nama === "") {

        errorNama.textContent =
            "Nama tidak boleh kosong.";

        namaInput.classList.add("input-error");

        formValid = false;
    }



    if (email === "") {

        errorEmail.textContent =
            "Email tidak boleh kosong.";

        emailInput.classList.add("input-error");

        formValid = false;

    } else if (!email.includes("@")) {

        errorEmail.textContent =
            "Format email harus mengandung karakter @.";

        emailInput.classList.add("input-error");

        formValid = false;
    }


    if (pesan === "") {

        errorPesan.textContent =
            "Pesan tidak boleh kosong.";

        pesanInput.classList.add("input-error");

        formValid = false;
    }

    if (formValid) {

        formStatus.textContent =
            "Pesan berhasil dikirim!";

        formStatus.classList.add("success");

        formKontak.reset();

    }

});