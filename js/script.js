gsap.registerPlugin(ScrollTrigger);
function setupMarquee(trackA, trackB, direction, speed) {
    requestAnimationFrame(() => {
        const w = trackA.offsetWidth + 12; // +gap

        if (direction === 1) {
            gsap.set([trackA, trackB], {
                x: -w
            });
        }

        gsap.to([trackA, trackB], {
            x: direction === -1 ? `-=${w}` : `+=${w}`,
            duration: w / speed,
            ease: 'none',
            repeat: -1,
            modifiers: {
                x: gsap.utils.unitize(x => {
                    const val = parseFloat(x);
                    if (direction === -1) {
                        return val % w;
                    } else {
                        return val % w;
                    }
                })
            }
        });
    });
}

setupMarquee(
    document.getElementById('track1a'),
    document.getElementById('track1b'),
    -1, 10
);
setupMarquee(
    document.getElementById('track2a'),
    document.getElementById('track2b'),
    1, 10
);
setupMarquee(
    document.getElementById('track3a'),
    document.getElementById('track3b'),
    -1, 10
);

gsap.to('#galleryBg', {
    yPercent: 18,
    ease: 'none',
    scrollTrigger: {
        trigger: '.hero',
        scrub: 1
    }
});

gsap.set('#eyebrow', {
    opacity: 0,
    y: 16
});
gsap.set("#galleryBg", {
    opacity: 0,
})
gsap.set('#heroSub', {
    opacity: 0,
    y: 24
});
gsap.set('#heroCta', {
    opacity: 0,
    y: 16
});
gsap.set('#heroInfo', {
    opacity: 0
});
gsap.set('.hero-title .line', {
    y: '108%'
});
gsap.set('#galleryBg', {
    opacity: 0
});

const tl = gsap.timeline({
    defaults: {
        ease: 'power3.out'
    }
});

tl
    .to('#galleryBg', {
        opacity: 1,
        duration: 8,
        rotate: "0deg",
        scale: 1.2
    }, 0)

    .to('#eyebrow', {
        opacity: 1,
        y: 0,
        duration: .8
    }, 0.6)

    .to('.hero-title .line', {
        y: '0%',
        duration: 1.1,
        stagger: 0.14,
        ease: 'power4.out'
    }, 0.85)

    .to('#heroSub', {
        opacity: 1,
        y: 0,
        duration: .75
    }, 1.4)

    .to('#heroCta', {
        opacity: 1,
        y: 0,
        duration: .65
    }, 1.65)

    .to('#heroInfo', {
        opacity: 1,
        duration: .6
    }, 1.8);

document.addEventListener('mousemove', e => {
    const rx = (e.clientX / window.innerWidth - .5) * 2;
    const ry = (e.clientY / window.innerHeight - .5) * 2;

    gsap.to('#heroContent', {
        x: rx * 8,
        y: ry * 5,
        duration: 2.5,
        ease: 'power1.out'
    });

    gsap.to('#galleryBg', {
        x: rx * -14,
        duration: 3,
        ease: 'power1.out'
    });
});