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