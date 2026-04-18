<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Oishi Sushi – Hero</title

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Cinzel:wght@400;600&family=Zen+Kaku+Gothic+New:wght@300;400&display=swap" rel="stylesheet" />
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <link rel="stylesheet" href="styles/base.css">
    <link rel="stylesheet" href="styles/hero.css">

</head>

<body>
    <section class="hero">
        <div class="gallery-bg" id="galleryBg">
            <div class="marquee-row" id="row1">
                <div class="marquee-track" id="track1a">
                    <img src="https://picsum.photos/800/800?random=1" alt="" />
                    <img src="https://picsum.photos/800/800?random=2" alt="" />
                    <img src="https://picsum.photos/800/800?random=3" alt="" />
                    <img src="https://picsum.photos/800/800?random=4" alt="" />
                    <img src="https://picsum.photos/800/800?random=5" alt="" />
                    <img src="https://picsum.photos/800/800?random=6" alt="" />
                </div>
                <div class="marquee-track" id="track1b" aria-hidden="true">
                    <img src="https://picsum.photos/800/800?random=7" alt="" />
                    <img src="https://picsum.photos/800/800?random=8" alt="" />
                    <img src="https://picsum.photos/800/800?random=9" alt="" />
                    <img src="https://picsum.photos/800/800?random=10" alt="" />
                    <img src="https://picsum.photos/800/800?random=11" alt="" />
                    <img src="https://picsum.photos/800/800?random=12" alt="" />
                </div>
            </div>

            <div class="marquee-row" id="row2">
                <div class="marquee-track" id="track2a">
                    <img src="https://picsum.photos/800/800?random=13" alt="" />
                    <img src="https://picsum.photos/800/800?random=14" alt="" />
                    <img src="https://picsum.photos/800/800?random=15" alt="" />
                    <img src="https://picsum.photos/800/800?random=16" alt="" />
                    <img src="https://picsum.photos/800/800?random=17" alt="" />
                    <img src="https://picsum.photos/800/800?random=18" alt="" />
                </div>
                <div class="marquee-track" id="track2b" aria-hidden="true">
                    <img src="https://picsum.photos/800/800?random=19" alt="" />
                    <img src="https://picsum.photos/800/800?random=20" alt="" />
                    <img src="https://picsum.photos/800/800?random=21" alt="" />
                    <img src="https://picsum.photos/800/800?random=22" alt="" />
                    <img src="https://picsum.photos/800/800?random=23" alt="" />
                    <img src="https://picsum.photos/800/800?random=24" alt="" />
                </div>
            </div>
            <div class="marquee-row" id="row3">
                <div class="marquee-track" id="track3a">
                    <img src="https://picsum.photos/800/800?random=25" alt="" />
                    <img src="https://picsum.photos/800/800?random=26" alt="" />
                    <img src="https://picsum.photos/800/800?random=27" alt="" />
                    <img src="https://picsum.photos/800/800?random=28" alt="" />
                    <img src="https://picsum.photos/800/800?random=29" alt="" />
                    <img src="https://picsum.photos/800/800?random=30" alt="" />
                </div>
                <div class="marquee-track" id="track3b" aria-hidden="true">
                    <img src="https://picsum.photos/800/800?random=31" alt="" />
                    <img src="https://picsum.photos/800/800?random=32" alt="" />
                    <img src="https://picsum.photos/800/800?random=33" alt="" />
                    <img src="https://picsum.photos/800/800?random=34" alt="" />
                    <img src="https://picsum.photos/800/800?random=35" alt="" />
                    <img src="https://picsum.photos/800/800?random=36" alt="" />
                </div>
            </div>
        </div>

        <div class="gallery-overlay"></div>
        <div class="container hero-content" id="heroContent">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">

                    <div class="hero-eyebrow" id="eyebrow">Authentic Japanese Cuisine</div>

                    <h1 class="hero-title" id="heroTitle">
                        <span class="line-wrap t1"><span class="line">Authentic</span></span>
                        <span class="line-wrap t2"><span class="line">OISHI</span></span>
                        <span class="line-wrap t3"><span class="line">Sushi</span></span>
                    </h1>

                    <p class="hero-sub" id="heroSub">
                        Experience the art of sushi — fresh, authentic, and exquisitely crafted
                        by master chefs using the finest ingredients sourced daily.
                    </p>

                    <div class="hero-cta" id="heroCta">
                        <a href="#" class="btn-primary-hero">Book a Table</a>
                        <a href="#" class="btn-outline-hero">View Menu</a>
                    </div>

                </div>
            </div>
        </div>

        <div class="hero-info-bar" id="heroInfo">
            <div class="info-block">
                <span class="info-label">Hours</span>
                <span class="info-value">Mon – Sun · 9:00 AM – 8:00 PM</span>
            </div>
            <div class="info-block text-end">
                <span class="info-label">Location</span>
                <span class="info-value">36 Market St, New York NY</span>
            </div>
        </div>

    </section>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>

</html>