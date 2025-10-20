//Import Alpine from 'alpinejs';

import Alpine from 'alpinejs'
 
window.Alpine = Alpine
 
Alpine.start()

//import GSAP from 'gsap';

import { gsap } from "gsap";
    
import { ScrollTrigger } from "gsap/ScrollTrigger";

//import ScrollTrigger from 'gsap/ScrollTrigger';
gsap.registerPlugin(ScrollTrigger);


//GSAP Follower
document.addEventListener("mousemove", (event) => {
    const follower = document.querySelector(".follower");
    const x = event.clientX;
    const y = event.clientY;

    gsap.to(follower, {
      x: x - follower.offsetWidth / 2,
      y: y - follower.offsetHeight / 2,
      duration: 0.3,
      ease: "power2.out"
    });
  });

//GSAP Reveal

function animateFrom(elem, direction) {
  direction = direction || 1;
  let x = 0,
      y = direction * 100;

  if (elem.classList.contains("gs_reveal_fromLeft")) {
    x = -100;
    y = 0;
  } else if (elem.classList.contains("gs_reveal_fromRight")) {
    x = 100;
    y = 0;
  } else if (elem.classList.contains("gs_reveal_fromBottom")) {
    x = 0;
    y = 100; // aparece desde abajo
  } else if (elem.classList.contains("gs_reveal_fromTop")) {
    x = 0;
    y = -100; // opcional: también podrías usar esto si luego quieres "from_top"
  }

  elem.style.transform = `translate(${x}px, ${y}px)`;
  elem.style.opacity = "0";

  gsap.fromTo(
    elem,
    { x: x, y: y, autoAlpha: 0 },
    {
      duration: 1.25,
      x: 0,
      y: 0,
      autoAlpha: 1,
      ease: "expo",
      overwrite: "auto",
    }
  );
}

function hide(elem) {
  gsap.set(elem, { autoAlpha: 0 });
}

document.addEventListener("DOMContentLoaded", function () {
  gsap.registerPlugin(ScrollTrigger);

  gsap.utils.toArray(".gs_reveal").forEach(function (elem) {
    hide(elem); // asegurar que el elemento esté oculto inicialmente

    ScrollTrigger.create({
      trigger: elem,
      // markers: true,
      onEnter: function () {
        animateFrom(elem);
      },
      onEnterBack: function () {
        animateFrom(elem, -1);
      },
      onLeave: function () {
        hide(elem);
      },
    });
  });
});
