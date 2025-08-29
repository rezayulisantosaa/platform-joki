import "./bootstrap";
import Alpine from "alpinejs";
import gsap from "gsap";
import "@fortawesome/fontawesome-free/js/all.js";

import { ScrollTrigger } from "gsap/ScrollTrigger";

window.Alpine = Alpine;
Alpine.start();

// GSAP
gsap.registerPlugin(ScrollTrigger);

document.addEventListener("DOMContentLoaded", () => {
    // Hero Animasi
    gsap.from("h1", { duration: 1, y: 50, autoAlpha: 0, ease: "power3.out" });
    gsap.from("p", {
        duration: 1,
        y: 30,
        autoAlpha: 0,
        delay: 0.3,
        ease: "power3.out",
    });

    // Tombol CTA
    gsap.from(".mt-8 a", {
        duration: 1,
        y: 20,
        autoAlpha: 0,
        stagger: 0.2,
        delay: 0.6,
        ease: "power3.out",
    });

    // Image Hero
    gsap.from("img[alt='Ilustrasi Skripsi']", {
        duration: 1.2,
        x: 100,
        autoAlpha: 0,
        delay: 0.5,
        ease: "power3.out",
    });
    gsap.to("img[alt='Ilustrasi Skripsi']", {
        y: 10,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut",
        duration: 2,
    });

    // Feature Cards Animasi Halus
    gsap.utils.toArray(".feature-card").forEach((card, i) => {
        gsap.fromTo(
            card,
            { y: 20, autoAlpha: 0, scale: 0.97 },
            {
                y: 0,
                autoAlpha: 1,
                scale: 1,
                ease: "power1.out",
                scrollTrigger: {
                    trigger: card,
                    start: "top 95%",
                    end: "top 50%",
                    scrub: 1,
                },
            }
        );
    });

    // CTA Section Animasi
    gsap.from("#cta h2", {
        y: 40,
        autoAlpha: 0,
        duration: 1,
        ease: "power2.out",
        scrollTrigger: {
            trigger: "#cta h2",
            start: "top 90%",
            end: "top 70%",
            scrub: 0.8,
        },
    });
    gsap.from("#cta p", {
        y: 30,
        autoAlpha: 0,
        duration: 1,
        delay: 0.2,
        ease: "power2.out",
        scrollTrigger: {
            trigger: "#cta p",
            start: "top 90%",
            end: "top 70%",
            scrub: 0.8,
        },
    });
    gsap.from("#cta a", {
        y: 20,
        autoAlpha: 0,
        duration: 1,
        delay: 0.4,
        ease: "power2.out",
        scrollTrigger: {
            trigger: "#cta a",
            start: "top 95%",
            end: "top 75%",
            scrub: 0.8,
        },
    });
});
