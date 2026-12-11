import './bootstrap';


//FOOTER

document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    if (menuToggle && navLinks) {
        // Toggle mobile menu
        menuToggle.addEventListener('click', function (e) {
            e.stopPropagation(); // Prevent click event from bubbling up
            navLinks.classList.toggle('show');
        });


        // Close menu if clicked outside
        document.addEventListener('click', function (e) {
            if (!navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
                navLinks.classList.remove('show');
            }
        });
    }


    // Toggle dropdowns
    if (dropdownToggles.length > 0) {
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function (e) {
                e.preventDefault(); // Prevent default link behavior
                const dropdown = this.nextElementSibling;
                if (dropdown) {
                    dropdown.classList.toggle('show');
                }
            });

            // Close dropdown if clicked outside
            document.addEventListener('click', function (e) {
                dropdownToggles.forEach(toggle => {
                    const dropdown = toggle.nextElementSibling;
                    if (dropdown && !toggle.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }

                });
            });
        });
    }
});

// Day counter
const targetDate = new Date("2025-07-22T09:00:00").getTime();

const countdownElement = document.querySelector('.countdown');
if (countdownElement) {
    const countdown = () => {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance <= 0) {
            countdownElement.innerHTML = "The event has started!";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const d = document.getElementById("days");
        const h = document.getElementById("hours");
        const m = document.getElementById("minutes");
        const s = document.getElementById("seconds");

        if (d) d.textContent = String(days).padStart(2, '0');
        if (h) h.textContent = String(hours).padStart(2, '0');
        if (m) m.textContent = String(minutes).padStart(2, '0');
        if (s) s.textContent = String(seconds).padStart(2, '0');
    };

    setInterval(countdown, 1000);
    countdown();
}

//Pop up effect 
//Pop up effect 
window.onload = function () {
    const popup = document.getElementById("popup");
    if (popup) {
        popup.style.visibility = "visible";
        popup.style.opacity = "1";
    }
};

// Close popup function
// Close popup function
window.closePopup = function () {
    document.getElementById("popup").style.opacity = "0";
    setTimeout(() => {
        document.getElementById("popup").style.visibility = "hidden";
    }, 300);
}


// Counter 
const counters = document.querySelectorAll('.counter-number');
let started = false;

function animateCounter(counter) {
    const target = +counter.getAttribute('data-target');
    const increment = target / 200;

    function update() {
        const current = +counter.innerText;
        if (current < target) {
            counter.innerText = Math.ceil(current + increment);
            requestAnimationFrame(update);
        } else {
            counter.innerText = target;
        }
    }

    update();
}

function handleScroll() {
    const sectionTop = document.querySelector('.counters').getBoundingClientRect().top;
    const triggerPoint = window.innerHeight;

    if (sectionTop < triggerPoint && !started) {
        counters.forEach(animateCounter);
        started = true;
    }
}
if (document.querySelector('.counters')) {
    window.addEventListener('scroll', handleScroll);
}

//Admin Qr-code functionality (moblie and desktop).

function scanTicket() {
   const html5QrCode = new Html5Qrcode("qr-reader");
    const cameraSelect = document.getElementById("camera-select");
    const startBtn = document.getElementById("start-btn");
    const stopBtn = document.getElementById("stop-btn");
    const resultDiv = document.getElementById("result");

    const config = { 
        fps: 10, 
        qrbox: { width: 250, height: 250 } 
    };

    // 1. Fetch available cameras when the page loads
    Html5Qrcode.getCameras().then(cameras => {
        cameraSelect.innerHTML = ""; // Clear loader text
        
        if (cameras && cameras.length > 0) {
            cameras.forEach((camera, index) => {
                const option = document.createElement("option");
                option.value = camera.id;
                
                // Attempt to auto-select the back/rear camera based on label keywords
                const label = camera.label.toLowerCase();
                if (label.includes("back") || label.includes("environment") || label.includes("rear")) {
                    option.selected = true;
                }
                
                option.text = camera.label || `Camera ${index + 1}`;
                cameraSelect.appendChild(option);
            });
        } else {
            cameraSelect.innerHTML = "<option>No cameras found</option>";
        }
    }).catch(err => {
        console.error("Error getting cameras", err);
        cameraSelect.innerHTML = "<option>Permission denied or no camera</option>";
    });

    // 2. Start the scanner using the user's selected camera ID
    startBtn.addEventListener("click", () => {
        const selectedCameraId = cameraSelect.value;
        if (!selectedCameraId) return alert("Please select a camera first.");

        html5QrCode.start(
            selectedCameraId, // Directly targets the precise camera selected by the user
            config,
            (decodedText, decodedResult) => {
                resultDiv.innerText = `Scanned Output: ${decodedText}`;
            },
            (errorMessage) => { /* Silent frame failures */ }
        ).then(() => {
            startBtn.style.display = "none";
            stopBtn.style.display = "inline-block";
        }).catch(err => {
            console.error("Failed to start camera:", err);
            alert("Could not start camera. Make sure you are using HTTPS.");
        });
    });

    // 3. Stop scanning execution
    stopBtn.addEventListener("click", () => {
        html5QrCode.stop().then(() => {
            startBtn.style.display = "inline-block";
            stopBtn.style.display = "none";
            resultDiv.innerText = "";
        }).catch(err => console.error("Failed to stop scanner:", err));
    });
}
