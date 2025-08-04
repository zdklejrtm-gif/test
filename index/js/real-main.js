$(window).load(function() {
    $(".loading").fadeOut();    
    $(".mainVisual").addClass('active_show');
});

(function () {
    const elements = [];

    function updateParallax() {
      elements.forEach(el => {
        const factor = parseFloat(el.dataset.factor || 0.1);
        const type = el.dataset.parallax || 'translateY';
        const offset = parseInt(el.dataset.offset || 0);

        const rect = el.getBoundingClientRect();
        const elCenter = rect.top + rect.height / 2;
        const triggerPoint = window.innerHeight / 2 - offset;

        const progress = (elCenter - triggerPoint) / window.innerHeight;

        let transformValue = '';

        switch (type) {
          case 'translateY':
            transformValue = `translateY(${progress * factor * -100}px)`;
            break;
          case 'translateX':
            transformValue = `translateX(${progress * factor * -100}px)`;
            break;
          case 'scale':
            transformValue = `scale(${1 + progress * factor})`;
            break;
          case 'rotate':
            transformValue = `rotate(${progress * factor * 30}deg)`;
            break;
          default:
            transformValue = '';
        }

        el.style.transform = transformValue;
      });

      requestAnimationFrame(updateParallax);
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.scroll-parallax').forEach(el => {
        elements.push(el);
      });

      requestAnimationFrame(updateParallax);
    });
  })();

$(document).ready(function () {

    gsap.registerPlugin(ScrollTrigger, ScrollSmoother);

    let activeIndex = -1;

    document.querySelectorAll(".premium .listcon").forEach((listcon, index) => {
        ScrollTrigger.create({
            trigger: listcon,
            start: "top 50%",
            onEnter: () => {
                if (activeIndex !== -1) {
                    document.querySelectorAll(".premium .listcon")[activeIndex].classList.remove("active");
                }
                listcon.classList.add("active");
                activeIndex = index;
            },
            onLeaveBack: () => {
                if (activeIndex === index) {
                    listcon.classList.remove("active");
                    activeIndex = -1;
                }
            }
        });
    });

    ScrollTrigger.matchMedia({
      "all": function () {
        const listcons = document.querySelectorAll(".location .listcon");
        let activeIndex = -1;
    
        // active 처리 로직 공통
        ScrollTrigger.create({
          trigger: ".location",
          start: "top top",
          end: "+=200%",
          scrub: 1,
          onUpdate: () => {
            let found = false;
            listcons.forEach((el, index) => {
              const rect = el.getBoundingClientRect();
              const elCenterX = rect.left + rect.width / 2;
              const viewportTargetX = window.innerWidth * (2 / 3);
              if (!found && Math.abs(elCenterX - viewportTargetX) < rect.width / 2) {
                if (activeIndex !== index) {
                  if (activeIndex !== -1) listcons[activeIndex].classList.remove("active");
                  el.classList.add("active");
                  activeIndex = index;
                }
                found = true;
              }
            });
            if (!found && activeIndex !== -1) {
              listcons[activeIndex].classList.remove("active");
              activeIndex = -1;
            }
          }
        });
    
        // 해상도에 따라 목표 xPercent 값만 분기 mb/pc
        const xPercentTarget2 = window.innerWidth <= 1079 ? 75 : 75;
        const xPercentTarget = window.innerWidth <= 1079 ? -42.5 : -5;
    
        const location = gsap.timeline({
          scrollTrigger: {
            trigger: ".location",
            pin: true,
            scrub: 1,
            start: "top top",
            end: "+=200%",
          },
        });
    
        location
          .fromTo(
            ".location .listWrap",
            { xPercent: xPercentTarget2 },
            { xPercent: xPercentTarget, duration: 2.4, ease: "power1.in" },
            "<"
          )
          .to({}, { duration: 1 });
      }
    });


});
