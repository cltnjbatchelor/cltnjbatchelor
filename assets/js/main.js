"use strict";

document.addEventListener("DOMContentLoaded", function () {

    console.log("CLTNJBATCHELOR initialized successfully.");

    const menuToggle = document.getElementById("menu-toggle");

    const navigation = document.getElementById("site-navigation");

    if (menuToggle && navigation) {

        document.documentElement.classList.add("js-enabled");

        menuToggle.hidden = false;

        function setMenuState(isOpen) {

            navigation.classList.toggle("is-open", isOpen);

            menuToggle.setAttribute(
                "aria-expanded",
                String(isOpen)
            );

            menuToggle.setAttribute(
                "aria-label",
                isOpen
                    ? "Close navigation menu"
                    : "Open navigation menu"
            );

            menuToggle.querySelector("span").textContent =
                isOpen ? "✕" : "☰";
        }

        menuToggle.addEventListener("click", function () {

            const isOpen =
                navigation.classList.contains("is-open");

            setMenuState(!isOpen);

        });

        navigation.querySelectorAll("a").forEach(function (link) {

            link.addEventListener("click", function () {
                setMenuState(false);
            });

        });

        document.addEventListener("keydown", function (event) {

            if (
                event.key === "Escape" &&
                navigation.classList.contains("is-open")
            ) {
                setMenuState(false);
                menuToggle.focus();
            }

        });

    }

});

// Back-to-top button

const backToTop = document.getElementById("back-to-top");

if (backToTop) {

    function updateBackToTop() {

        backToTop.hidden = window.scrollY <= 300;

    }

    window.addEventListener(
        "scroll",
        updateBackToTop,
        { passive: true }
    );

    updateBackToTop();

    backToTop.addEventListener("click", function () {

        const reduceMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        window.scrollTo({
            top: 0,
            behavior: reduceMotion ? "instant" : "smooth"
        });

    });

}

// Time-based visitor greeting

const greeting = document.getElementById("visitor-greeting");

if (greeting) {

    const currentHour = new Date().getHours();

    let greetingMessage;

    if (currentHour < 12) {

        greetingMessage = "Good morning!";

    } else if (currentHour < 18) {

        greetingMessage = "Good afternoon!";
        
    } else {

        greetingMessage = "Good evening!";
    }

    greeting.textContent =
        greetingMessage + " Welcome to my website";
        
}