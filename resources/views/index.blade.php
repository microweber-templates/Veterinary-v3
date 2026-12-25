<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veterinary Clinic</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/veterinary.css') }}?v=vet1">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/solid/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Veterinary">

    <header class="vet-header edit" rel="global" field="veterinary_header">
        <div class="container">
            <div class="vet-header-inner">
                <module type="logo" id="header-logo" class="vet-logo"/>
                <button class="vet-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="vet-nav">
                    <span></span><span></span><span></span>
                </button>
                <nav id="vet-nav" class="vet-nav" aria-label="Primary">
                    <module type="menu" name="header_menu" id="header_menu" template="navbar"/>
                </nav>
            </div>
        </div>
    </header>

    <main id="top">
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="vet-hero" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="vet-hero-overlay"></div>
                <div class="container vet-hero-copy">
                    <div class="row">
                        <div class="col-12 col-lg-8 mx-auto text-center">
                            <h1 class="vet-hero-title">Describe your company</h1>
                            <p class="vet-hero-lede">Describe your company and services with few words and explain why you are the best choice.</p>
                            <module type="btn" button_style="btn-primary" button_size="btn-lg px-5" text="Call to action"/>
                        </div>
                    </div>
                </div>
            </section>

            <section class="vet-features">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <h4 class="vet-section-title">The Feature Title</h4>
                        </div>
                    </div>
                    <div class="row text-center mt-5">
                        <div class="col-12 col-md-6 col-lg-4 mb-5 vet-feature">
                            <i class="vet-feature-icon mw-micon-Add-User"></i>
                            <p class="mt-4">To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <module type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 mb-5 vet-feature">
                            <i class="vet-feature-icon mw-micon-Add-UserStar"></i>
                            <p class="mt-4">To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <module type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 mb-5 vet-feature">
                            <i class="vet-feature-icon mw-micon-Administrator"></i>
                            <p class="mt-4">To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <module type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                        </div>
                    </div>
                </div>
            </section>

            <section class="vet-video">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h2 class="vet-section-title">Share your story <br> with a video</h2>
                            <p class="vet-section-lede">Authenticity is key. <br> Share your journey, your passion, and the real reason behind your venture. <br> People connect with genuine stories.</p>
                            <module type="video" height="500"/>
                        </div>
                    </div>
                </div>
            </section>

            <section class="vet-gallery">
                <div class="container">
                    <module type="layout_content" colMdCalculate="3" align="center"/>
                </div>
            </section>

            <section class="vet-content">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <i class="vet-content-icon mw-micon-Anchor"></i>
                            <h3 class="vet-section-title">Your Story Should Evolve Over Time</h3>
                            <p class="vet-section-lede">Update your audience on new developments and how <br> you're overcoming challenges.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="vet-blog">
                <div class="container">
                    <module type="posts" template="skin-1" slides-md="2" slides-lg="3" adaptive_height="true"/>
                </div>
            </section>

            <section class="vet-testimonials">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <h5 class="vet-section-title">Pictures In The Sky</h5>
                            <p class="vet-section-lede">The $79 iWork '08 appears to be a good deal for anyone needing an affordable office suite for the Mac. Apple has finally added a spreadsheet application. At first glance, Numbers is an elegant no-brainer for anyone migrating from Microsoft Excel.</p>
                        </div>
                    </div>
                    <module type="testimonials" template="skin-10" project_name="Testimonials 1"/>
                </div>
            </section>

        </div>
    </main>

    <footer class="vet-footer edit" rel="global" field="veterinary_footer">
        <div class="container">
            <div class="row text-md-start text-center">
                <div class="col-lg-5 mb-4">
                    <p class="vet-footer-title">Website Builder and CMS</p>
                    <p class="vet-footer-small">This is a website builder and content management system of new generation.</p>
                    <module type="menu" class="vet-footer-menu" template="simple" name="footer_menu"/>
                </div>
                <div class="col-lg-4 mb-4">
                    <small>Phone</small>
                    <p class="mt-2">123-456-7890</p>
                    <small>Email</small>
                    <p class="mt-2"><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                    <p class="mt-2">Social</p>
                    <module type="social_links" template="skin-4"/>
                </div>
                <div class="col-lg-3 mb-4">
                    <small>California</small>
                    <p class="mt-2">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                    <small>New York</small>
                    <p class="mt-2">74 Howell Islands Suite 834 Rochester, NY</p>
                </div>
            </div>
            <div class="row vet-footer-bottom">
                <div class="col-12 text-center">
                    <small>© All Rights Reserved.</small>
                </div>
            </div>
        </div>
    </footer>

    <button id="vet-to-top" class="btn btn-primary" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up"></i></button>

    <script>
    (function () {
        var toggle = document.querySelector('.vet-nav-toggle');
        var nav = document.getElementById('vet-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
        var toTop = document.getElementById('vet-to-top');
        if (toTop) {
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            window.addEventListener('scroll', function () {
                toTop.classList.toggle('is-visible', window.scrollY > 400);
            });
        }
    })();
    </script>

</body>
</html>
