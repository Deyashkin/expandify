<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Expandify - Consulting | Design | Marketing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="./assets/styles/main.css">
    <script src="assets/scripts/main.js" type="module" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>


<main>
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__main container">
            <div class="hero__body">
                <p class="hero__subtitle">Expand your business like a <span class="text--color-accent">.pro</span></p>
                <div class="hero__title h1" id="hero-title">
                    <div>
                        <span class="static-text">We do</span>
                        <span class="dynamic-text-container">
                        <span class="dynamic-text"></span>
                        <span class="cursor"></span>
                        </span>
                    </div>
                    <span class="static-text"> that optimizes your business and increases sales</span>
                </div>
                <div class="hero__buttons">
                    <button
                      class="button button-accent modal-zoom-open"
                      type="button"
                    >
                        SCHEDULE YOUR CONSULTATION
                    </button>
                    <button
                      class="button modal-offer-open"
                      type="button"
                    >
                        GET YOUR QUOTE
                    </button>
                </div>
            </div>
            <div class="hero__resources-preview resources-preview">
                <a href="#team" class="resources-preview__team team">
                    <img
                      class="team__person"
                      src="assets/images/team/phil.png"
                      alt=""
                      width="60" height="60" loading="lazy"
                    />
                    <img
                      class="team__person"
                      src="assets/images/team/damon.png"
                      alt=""
                      width="60" height="60" loading="lazy"
                    />
                    <img
                      class="team__person"
                      src="assets/images/team/lizzi.png"
                      alt=""
                      width="60" height="60" loading="lazy"
                    />
                    <img
                      class="team__person"
                      src="assets/images/team/konstantin.png"
                      alt=""
                      width="60" height="60" loading="lazy"
                    />
                </a>
                <div class="resources-preview__description">
                    <p>Focus on what you love doing and we'll grow your business for you.</p>
                </div>


            </div>
            <div class="slider-hero">
                <div class="swiper heroSwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img
                              src="assets/images/slider/web-development.svg"
                              alt="Web development"
                              title="Web development"
                              width="350" height="450" loading="lazy"
                            />
                        </div>
                        <div class="swiper-slide">
                            <img
                              src="assets/images/slider/busines-consulting.svg"
                              alt="Web development"
                              title="Web development"
                              width="350" height="450" loading="lazy"
                            />
                        </div>
                        <div class="swiper-slide">
                            <img
                              src="assets/images/slider/full-cycle-online-marketing.svg"
                              alt="Web development"
                              title="Web development"
                              width="350" height="450" loading="lazy"
                            />
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
        <div class="hero__companies container">
            <div class="companies__wrapper">
                <div class="companies__thanks">
                    Thank you for trusting us!
                </div>
                <div class="companies__brands">
                    <div class="companies__brands-slider">
                        <img
                          src="assets/images/companies/appercut.svg"
                          alt=""
                          width="150" height="50" loading="lazy"
                        />
                        <img
                          src="assets/images/companies/bold-porch.svg"
                          alt=""
                          width="150" height="50" loading="lazy"
                        />
                        <img
                          src="assets/images/companies/loreal.svg"
                          alt=""
                          width="150" height="50" loading="lazy"
                        />
                        <img
                          src="assets/images/companies/rdb-bank.svg"
                          alt=""
                          width="150" height="50" loading="lazy"
                        />
                        <img
                          src="assets/images/companies/cosmic-communication-foundation.svg"
                          alt=""
                          width="295" height="50" loading="lazy"
                        />
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-offer">
            <div class="modal-offer__form cta__form">
                <header class="cta__body">
                    <h2 class="modal-zoom__title">Get Your Quote</h2>
                    <div class="modal-zoom__subtitle">Enough about us,
                        we want to hear your story
                    </div>
                </header>
                <form class="cta-form"
                      action=""
                      method="post">
                    <div class="cta-form__body">
                        <input
                          class="field__input"
                          id="offer-form-name"
                          name="name"
                          type="text"
                          placeholder="Name"
                          required
                        />
                        <input class="field__input"
                               id="offer-form-phone"
                               name="phone"
                               type="text"
                               placeholder="Phone">
                        <input class="field__input"
                               id="offer-form-email"
                               name="email"
                               type="text"
                               placeholder="Email">
                        <textarea class="field__textarea" placeholder="Your message"></textarea>
                    </div>
                    <button
                      class="button button-accent form-button"
                      type="submit"
                    >
                        get a consultation
                    </button>
                    <input type="checkbox" name="add-to-order[]" value="mag-safe" checked/>
                    I accept the terms of the privacy policy and agree to the processing of data
                    </label>
                </form>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="services-title" id="services">
        <header class="section__header">
            <div class="section__header-inner container">
                <div class="section__header-info">
                    <h2 class="section__title" id="services-title">We have expertise in</h2>
                </div>
            </div>
        </header>
        <div class="section__body tabs" data-js-tabs>
            <h3 class="visually-hidden" id="services-category-title">
                Services category
            </h3>
            <header class="tabs__header">
                <div
                  class="tabs__buttons container"
                  role="tablist"
                  aria-labelledby="blog-category-title"
                >
                    <button
                      class="tabs__button is-active"
                      id="tab-1"
                      type="button"
                      role="tab"
                      aria-controls="tabpanel-1"
                      data-js-tabs-button
                      aria-selected="true"
                    >
                        Web Development
                    </button>
                    <button
                      class="tabs__button"
                      id="tab-2"
                      type="button"
                      role="tab"
                      aria-controls="tabpanel-2"
                      data-js-tabs-button
                      aria-selected="false"
                      tabindex="-1"
                    >
                        Business Consulting
                    </button>
                    <button
                      class="tabs__button"
                      id="tab-3"
                      type="button"
                      role="tab"
                      aria-controls="tabpanel-3"
                      data-js-tabs-button
                      aria-selected="false"
                      tabindex="-1"
                    >
                        Online Marketing
                    </button>
                </div>
            </header>
            <div class="tabs__body">
                <div
                  class="tabs__content is-active"
                  id="tabpanel-1"
                  aria-labelledby="tab-1"
                  tabindex="0"
                  data-js-tabs-content
                >
                    <div class="card container content-area">
                        <div class="card__preview">
                            <div class="card__preview-main">
                                <img
                                  class="card__preview-icon"
                                  src="assets/images/services/web-development.svg"
                                  alt=""
                                  width="80" height="80" loading="lazy"
                                />
                                <div class="card__preview-info">
                                    <h3 class="card__preview-title">Web Development</h3>
                                    <div class="card__preview-description">
                                        <p>Whether you have a retail store or run an online business, your Internet
                                            presence defines how success.</p>

                                        <p> We develop, support and
                                            optimize custom websites and apps from scratch for
                                            you. Stand out from your competition and make your business more
                                            profitable!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card__body">
                            <div class="card__grid card__grid--2-cols">
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Websites that sell</h4>
                                    <p class="card__cell-description">You will have a website that
                                        drives sales and gives the best
                                        experience to your customers.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">UX</h4>
                                    <p class="card__cell-description">We build systems and interfaces that optimize
                                        customer journey and make sure that they return to do business with you.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Full-stack Development</h4>
                                    <p class="card__cell-description">From a custom website to an
                                        enterprise-scale application to
                                        serve your needs - we build it all.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Support and Maintenance</h4>
                                    <p class="card__cell-description">We optimize your website’s
                                        performance and constantly
                                        update it while you focus on
                                        what you do best.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                  class="tabs__content"
                  id="tabpanel-2"
                  aria-labelledby="tab-2"
                  tabindex="0"
                  data-js-tabs-content
                >
                    <div class="card container content-area card-mirror">
                        <div class="card__body card__body-mirror">
                            <div class="card__grid card__grid--2-cols">
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Market research</h4>
                                    <p class="card__cell-description">Our comprehensive market analysis helps you
                                        identify the advantages you can capitalize on and positions your business in the
                                        most successful way.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Growth Strategy</h4>
                                    <p class="card__cell-description">What’s stopping you from doubling your revenue?
                                        Each business is unique, so we offer bespoke long-term solutions and make sure
                                        that you implement them.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4"> Mentorship and coaching</h4>
                                    <p class="card__cell-description">We analyze the problems that stop your business
                                        from growing, establish a system to solve them, track your goals and optimize
                                        your progress.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Business Process Optimization</h4>
                                    <p class="card__cell-description">We help you reduce costs, improve efficiency and
                                        focus on what matters. Streamlined processes, automation, resource
                                        allocation - you will save money with us.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card__preview card__preview-mirror">
                            <div class="card__preview-main">
                                <img
                                  class="card__preview-icon"
                                  src="assets/images/services/business-consulting.svg"
                                  alt=""
                                  width="80" height="80" loading="lazy"
                                />
                                <div class="card__preview-info">
                                    <h3 class="card__preview-title">Business Consulting</h3>
                                    <div class="card__preview-description">
                                        <p>Running your business is never easy.</p>
                                        <p> We will thoroughly analyze your
                                            situation, establish custom solutions based on best practices and guide you
                                            on every step - from fundamentals to intricate case-specific details.
                                        </p>
                                        <p>We’re
                                            here to make your business successful!.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                  class="tabs__content"
                  id="tabpanel-3"
                  aria-labelledby="tab-3"
                  tabindex="0"
                  data-js-tabs-content
                >
                    <div class="card container content-area">
                        <div class="card__preview">
                            <div class="card__preview-main">
                                <img
                                  class="card__preview-icon"
                                  src="assets/images/services/web-development.svg"
                                  alt=""
                                  width="80" height="80" loading="lazy"
                                />
                                <div class="card__preview-info">
                                    <h3 class="card__preview-title">Online Marketing</h3>
                                    <div class="card__preview-description">
                                        <p>Having a great product or service is only half the battle - the rest is
                                            promotion.</p>
                                        <p> Delegate full-cycle marketing to us to get new clients,
                                            strengthen your brand and manage your reputation!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card__body">
                            <div class="card__grid card__grid--2-cols">
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Content Marketing</h4>
                                    <p class="card__cell-description">Content that converts - articles, social media
                                        posts, videos and shorts, integrations and even custom apps, all tailored to get
                                        you clients and retain them.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">PR</h4>
                                    <p class="card__cell-description">Reputation Management.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">Advertising Campgains</h4>
                                    <p class="card__cell-description">From traditional pay-per-click.</p>
                                </div>
                                <div class="card__cell tile">
                                    <h4 class="card__cell-title h4">SEO</h4>
                                    <p class="card__cell-description">We optimize your website’s
                                        performance and constantly
                                        update it while you focus on
                                        what you do best.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="case-studies-title" id="cases">
        <header class="section__header">
            <div class="section__header-inner container">
                <div class="section__header-info">
                    <h2 class="section__title" id="cases-title">Case studies</h2>
                </div>
            </div>
        </header>
        <div class="section__body">
            <div class="case-studies container">
                <!-- Swiper -->
                <div class="swiper-cases">
                    <div class="swiper-container-cases">
                        <div class="swiper casesSwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <article class="case-card">
                                        <div class="case-card__image-container">
                                            <img
                                              class="case-card__image"
                                              src="assets/images/case-studies/test.jpg"
                                              alt="test"
                                              width="275" height="340" loading="lazy"
                                            />
                                        </div>
                                        <div class="case-card__body">
                                            <header class="case-cart__header">
                                                <div class="case-card__title h3">
                                                    Commodo justo tortor felis eu a condimentum vulputate sociis.
                                                </div>
                                                <div class="case-card__description">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                                        rutrum
                                                        porta
                                                        enim et
                                                        pellentesque.</p>
                                                </div>
                                            </header>
                                            <a class="case-card__link" href="cases/">View Case</a>
                                        </div>
                                    </article>
                                </div>
                                <div class="swiper-slide">
                                    <article class="case-card">
                                        <div class="case-card__image-container">
                                            <img
                                              class="case-card__image"
                                              src="assets/images/case-studies/test.jpg"
                                              alt="test"
                                              width="275" height="340" loading="lazy"
                                            />
                                        </div>
                                        <div class="case-card__body">
                                            <header class="case-cart__header">
                                                <div class="case-card__title h3">
                                                    Commodo justo tortor felis eu a condimentum vulputate sociis.
                                                </div>
                                                <div class="case-card__description">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                                        rutrum
                                                        porta
                                                        enim et
                                                        pellentesque.</p>
                                                </div>
                                            </header>
                                            <a class="case-card__link" href="cases/">View Case</a>
                                        </div>
                                    </article>
                                </div>
                                <div class="swiper-slide">
                                    <article class="case-card">
                                        <div class="case-card__image-container">
                                            <img
                                              class="case-card__image"
                                              src="assets/images/case-studies/test.jpg"
                                              alt="test"
                                              width="275" height="340" loading="lazy"
                                            />
                                        </div>
                                        <div class="case-card__body">
                                            <header class="case-cart__header">
                                                <div class="case-card__title h3">
                                                    Commodo justo tortor felis eu a condimentum vulputate sociis.
                                                </div>
                                                <div class="case-card__description">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                                        rutrum
                                                        porta
                                                        enim et
                                                        pellentesque.</p>
                                                </div>
                                            </header>
                                            <a class="case-card__link" href="cases/">View Case</a>
                                        </div>
                                    </article>
                                </div>
                                <div class="swiper-slide">
                                    <article class="case-card">
                                        <div class="case-card__image-container">
                                            <img
                                              class="case-card__image"
                                              src="assets/images/case-studies/test.jpg"
                                              alt="test"
                                              width="275" height="340" loading="lazy"
                                            />
                                        </div>
                                        <div class="case-card__body">
                                            <header class="case-cart__header">
                                                <div class="case-card__title h3">
                                                    Commodo justo tortor felis eu a condimentum vulputate sociis.
                                                </div>
                                                <div class="case-card__description">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                                        rutrum
                                                        porta
                                                        enim et
                                                        pellentesque.</p>
                                                </div>
                                            </header>
                                            <a class="case-card__link" href="cases/">View Case</a>
                                        </div>
                                    </article>
                                </div>
                                <div class="swiper-slide">
                                    <article class="case-card">
                                        <div class="case-card__image-container">
                                            <img
                                              class="case-card__image"
                                              src="assets/images/case-studies/test.jpg"
                                              alt="test"
                                              width="275" height="340" loading="lazy"
                                            />
                                        </div>
                                        <div class="case-card__body">
                                            <header class="case-cart__header">
                                                <div class="case-card__title h3">
                                                    Commodo justo tortor felis eu a condimentum vulputate sociis.
                                                </div>
                                                <div class="case-card__description">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                                        rutrum
                                                        porta
                                                        enim et
                                                        pellentesque.</p>
                                                </div>
                                            </header>
                                            <a class="case-card__link" href="cases/">View Case</a>
                                        </div>
                                    </article>
                                </div>
                                <div class="swiper-slide">
                                    <article class="case-card">
                                        <div class="case-card__image-container">
                                            <img
                                              class="case-card__image"
                                              src="assets/images/case-studies/test.jpg"
                                              alt="test"
                                              width="275" height="340" loading="lazy"
                                            />
                                        </div>
                                        <div class="case-card__body">
                                            <header class="case-cart__header">
                                                <div class="case-card__title h3">
                                                    Commodo justo tortor felis eu a condimentum vulputate sociis.
                                                </div>
                                                <div class="case-card__description">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                                        rutrum
                                                        porta
                                                        enim et
                                                        pellentesque.</p>
                                                </div>
                                            </header>
                                            <a class="case-card__link" href="cases/">View Case</a>
                                        </div>
                                    </article>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section__cta" aria-labelledby="call-to-action" id="contacts">
        <div class="cta">
            <div class="grid grid--2">
                <header class="cta__body">
                    <h2 class="cta__title">Let’s talk</h2>
                    <div class="cta__subtitle">Enough about us,
                        we want to hear your story
                    </div>
                </header>
                <div class="cta__form">
                    <form class="cta-form"
                          action=""
                          method="post">
                        <div class="cta-form__body">
                            <input
                              class="field__input"
                              id="name"
                              name="name"
                              type="text"
                              placeholder="Name"
                              required
                            />
                            <input
                              class="field__input"
                              id="email"
                              name="email"
                              type="email"
                              placeholder="Email"
                            />
                            <input class="field__input"
                                   id="phone"
                                   name="phone"
                                   type="text"
                                   placeholder="Phone">
                        </div>
                        <button
                          class="button button-accent form-button"
                          type="submit"
                        >
                            get a consultation
                        </button>
                        <input type="checkbox" name="add-to-order[]" value="mag-safe" checked/>
                        I accept the terms of the privacy policy and agree to the processing of data
                        </label>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="niche">
        <div class="niches container">
            <div class="grid grid--2">
                <div class="niches__info">
                    <h2>Areas we're working in</h2>
                </div>
                <ul class="niches__list">
                    <li class="niches__item">Marketing</li>
                    <li class="niches__item">Consulting</li>
                    <li class="niches__item">Design</li>
                    <li class="niches__item">Branding</li>
                    <li class="niches__item">SEO</li>
                    <li class="niches__item">Web Development</li>
                    <li class="niches__item">Growth Strategy</li>
                    <li class="niches__item">Reputation Management</li>
                    <li class="niches__item">Positioning</li>
                    <li class="niches__item">Advertising</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="reviews" id="reviews">
        <header class="section__header">
            <div class="section__header-inner container">
                <div class="section__header-info">
                    <h2 class="section__title reviews__title" id="reviews-title">Reviews</h2>
                </div>
            </div>
        </header>
        <div class="section__body reviews">
            <!-- Swiper -->
            <div class="swiper-reviews container">
                <div class="swiper reviewsSwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <article class="review-card">
                                <header class="review-card__header">
                                    <img
                                      class="review-card__person-image"
                                      src="assets/images/reviews/daniel.png"
                                      alt=""
                                      width="80" height="80" loading="lazy"
                                    />
                                    <div>
                                        <h4 class="review-card__person-name h4">Daniel</h4>
                                        <div class="review-card__person-position"><p>Appercut CEO, Forbes 30 Before
                                                30</p></div>
                                    </div>
                                </header>
                                <div class="review-card__body">
                                    <p>I had the pleasure of working with Phil from Expandify.Pro on creating courses
                                        for our mobile app. Phil is an excellent professional with a broad perspective.
                                        He has a deep understanding of the nuances of digital products and can even
                                        suggest product ideas beyond his primary expertise.</p>
                                </div>
                                <!--<a href="#">View Case</a>-->
                            </article>
                        </div>
                        <div class="swiper-slide">
                            <article class="review-card">
                                <header class="review-card__header">
                                    <img
                                      class="review-card__person-image"
                                      src="assets/images/reviews/david.png"
                                      alt=""
                                      width="80" height="80" loading="lazy"
                                    />
                                    <div>
                                        <h4 class="review-card__person-name h4">David</h4>
                                        <div class="review-card__person-position"><p>Uniscribe CEO</p></div>
                                    </div>
                                </header>
                                <div class="review-card__body">
                                    <p>I’ve had a fantastic experience working with Expandify.pro. The advice I received
                                        was incredibly professional and insightful, especially in areas like SEO
                                        optimization, pricing strategies, and product feature enhancements. Each
                                        suggestion was tailored to my specific needs and offered practical solutions
                                        that were easy to implement.</p>
                                    <p>
                                        What really stood out to me was their ability to
                                        understand my business and target audience so quickly. They didn’t just offer
                                        generic advice—they provided actionable recommendations that aligned perfectly
                                        with my goals. Whether it’s identifying untapped opportunities or refining
                                        existing strategies, their input has been invaluable.</p>
                                    <p>I’m genuinely impressed
                                        with their expertise and would highly recommend their consulting services to
                                        anyone looking to take their business to the next level.</p>
                                </div>
                                <!--<a href="#">View Case</a>-->
                            </article>
                        </div>
                        <div class="swiper-slide">
                            <article class="review-card">
                                <header class="review-card__header">
                                    <img
                                      class="review-card__person-image"
                                      src="assets/images/reviews/roman.png"
                                      alt=""
                                      width="80" height="80" loading="lazy"
                                    />
                                    <div>
                                        <h4 class="review-card__person-name h4">Roman</h4>
                                        <div class="review-card__person-position"><p>boldporch.com  co-founder</p></div>
                                    </div>
                                </header>
                                <div class="review-card__body">
                                    <p> I've been working with Phil and his team for more than 2 years now and I must
                                        say that I've received exceptional service and very detailed explanations all
                                        the time. His knowledge of the stock market, cryptos and AI is very impressive
                                        and I've learned a lot of new things and he's shown me many tools that I use
                                        almost every day to speed up my work and increase my efficiency. One of the
                                        biggest advantages of working with Phil is that he guides you through the best
                                        optimal path depending on your needs.</p>
                                </div>
                                <!--                                <a href="#">View Case</a>-->
                            </article>
                        </div>
                        <div class="swiper-slide">
                            <article class="review-card">
                                <header class="review-card__header">
                                    <img
                                      class="review-card__person-image"
                                      src="assets/images/reviews/spero.png"
                                      alt=""
                                      width="80" height="80" loading="lazy"
                                    />
                                    <div>
                                        <h4 class="review-card__person-name h4">Spero</h4>
                                        <div class="review-card__person-position"><p>Award-winning artist</p></div>
                                    </div>
                                </header>
                                <div class="review-card__body">
                                    <p>I’ve had a fantastic experience working with Expandify.pro. The advice I received
                                        was
                                        incredibly professional and insightful, especially in areas like SEO
                                        optimization,
                                        pricing strategies, and product feature enhancements. Each suggestion was
                                        tailored
                                        to my specific needs and offered practical solutions that were easy to
                                        implement.

                                        What really stood out to me was their ability to understand my business and
                                        target
                                        audience so quickly....</p>
                                </div>
                                <!--<a href="#">View Case</a>-->
                            </article>
                        </div>
                        <div class="swiper-slide">
                            <article class="review-card">
                                <header class="review-card__header">
                                    <img
                                      class="review-card__person-image"
                                      src="assets/images/reviews/wade.png"
                                      alt=""
                                      width="80" height="80" loading="lazy"
                                    />
                                    <div>
                                        <h4 class="review-card__person-name h4">Wade</h4>
                                        <div class="review-card__person-position">
                                            <p>Weeky Founder</p>
                                        </div>
                                    </div>
                                </header>
                                <div class="review-card__body">
                                    <p>We asked Philippe to help us with our app for the US market. It was critical for
                                        us to provide high-quality translations, correct accents and proper distribution
                                        of information across the screens. Philippe helped us a lot and his work was of
                                        a really high standard.</p>
                                    <p>His input made the app look like it was worked on by an
                                        American netizen team. On top of that, there was a lot of testing work that
                                        revealed a lot of flaws, including some we didn't even realize we had.</p>
                                    <p>Often projects fail when developers, not knowing the culture of the target
                                        audience,
                                        try to create a product. They end up encountering elementary mistakes, such as
                                        incorrect translations made with Google Translate or similar tools. We strongly
                                        recommend not to approach this issue superficially. Such mistakes may cause the
                                        project to fail to resonate with the audience.
                                    </p>
                                </div>
                                <!--<a href="#">View Case</a>-->
                            </article>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>

        </div>
    </section>

    <section class="section" aria-labelledby="our-team" id="team">
        <div class="section__body bg--dark">
            <div class="our-team our-team__grid container">
                <div class="our-team__item">
                    <span class="our-team__subtitle">[ our team ]</span>
                    <h2 class="our-team__title">We’re ready to help!</h2>
                    <div class="our-team__description">
                        <p>We are a boutique agency, so we choose to work on a small number of projects and become a
                            part of your business.</p>
                        <p>It helps our multi-skilled and experienced team to ensure fast response time, analyze your
                            business issues, pay attention to every detail and find a custom solution together.</p>
                        <p>We never outsource our work because we want to ensure the highest quality because we know
                            that deserve the best.</p>
                    </div>
                </div>
                <div class="our-team__item">
                    <div class="person-card">
                        <img
                          class="person-card__image"
                          src="assets/images/team/team-Phil.png"
                          alt="Phil"
                          width="321" height="441" loading="lazy"
                        />
                        <div class="person-card__content">
                            <div class="person-card__info">
                                <div class="person-card__name">Phil</div>
                                <p>СEO, PhD</p>
                            </div>
                            <ul class="person-card__soc1als">
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_264)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M10.2895 25.4577V17.1454H7.70959V13.3252H10.2895V11.6794C10.2895 7.42455 12.2145 5.45441 16.3895 5.45441C17.1797 5.45441 18.5443 5.60927 19.1047 5.76413V9.22455C18.8096 9.19468 18.2943 9.17941 17.6596 9.17941C15.6096 9.17941 14.8193 9.95441 14.8193 11.9745V13.3252H18.9047L18.2047 17.1447H14.8249V25.7348C21.0141 24.9852 25.8096 19.7152 25.8096 13.3252C25.8096 6.42172 20.213 0.825195 13.3096 0.825195C6.4061 0.825195 0.80957 6.42172 0.80957 13.3252C0.80957 19.1875 4.84466 24.1067 10.2895 25.4577Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_264">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_261)">
                                                <path
                                                  d="M20.5635 2.03369H24.3968L15.9802 11.617L25.8135 24.617H18.0968L12.0552 16.717L5.13851 24.617H1.30518L10.2218 14.367L0.805176 2.03369H8.71351L14.1718 9.25036L20.5635 2.03369ZM19.2218 22.367H21.3468L7.59684 4.20036H5.31351L19.2218 22.367Z"
                                                  fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_261">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_187)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M25.644 13.311C25.644 20.131 20.1154 25.6597 13.2954 25.6597C6.47545 25.6597 0.946777 20.131 0.946777 13.311C0.946777 6.49107 6.47545 0.962402 13.2954 0.962402C20.1154 0.962402 25.644 6.49107 25.644 13.311ZM19.6615 11.5737C20.659 11.5399 21.494 12.3165 21.5308 13.311C21.5431 14.0047 21.1532 14.6433 20.533 14.9534C20.5454 15.1345 20.5454 15.3156 20.533 15.4967C20.533 18.2653 17.31 20.5122 13.3351 20.5122C9.36024 20.5122 6.13724 18.2623 6.13724 15.4967C6.12489 15.3156 6.12489 15.1345 6.13724 14.9534C5.95613 14.8735 5.79368 14.7599 5.65235 14.6279C4.92488 13.9465 4.89113 12.8047 5.5725 12.0803C6.25387 11.3528 7.39571 11.319 8.12016 12.0004C9.54437 11.0367 11.2172 10.5087 12.9361 10.481L13.8477 6.19599V6.18995C13.8938 5.98112 14.0996 5.85215 14.3052 5.89825L17.3317 6.50306C17.5249 6.16526 17.8748 5.93804 18.2647 5.89825C18.9431 5.82443 19.5506 6.31563 19.6244 6.99399C19.6982 7.67234 19.207 8.28016 18.5287 8.35371C17.8503 8.42753 17.2425 7.93632 17.169 7.25797L14.5261 6.70228L13.7251 10.5545C15.4226 10.5913 17.074 11.1162 18.4798 12.0739C18.799 11.7702 19.2194 11.589 19.6615 11.5737ZM10.4192 13.311C9.73783 13.311 9.18214 13.8667 9.18214 14.5481C9.18214 15.2294 9.73481 15.7788 10.4192 15.7851C11.1006 15.7851 11.6563 15.2294 11.6563 14.5481C11.6563 13.8667 11.1006 13.311 10.4192 13.311ZM16.3556 17.9428V17.992C16.4906 17.86 16.4936 17.6391 16.3616 17.504C16.2294 17.369 16.0085 17.366 15.8735 17.498C15.1216 18.035 14.213 18.299 13.292 18.2499C12.3714 18.293 11.4658 18.0166 10.723 17.4733C10.597 17.3721 10.4219 17.3721 10.2993 17.4733C10.158 17.5899 10.1366 17.8015 10.2532 17.9428C11.1313 18.6028 12.2054 18.9406 13.3044 18.8945C14.4034 18.9403 15.4777 18.6028 16.3556 17.9428ZM16.1254 15.874H16.1868C16.8682 15.8463 17.3992 15.2725 17.3718 14.5909C17.3718 13.9095 16.8161 13.3538 16.1347 13.3538C15.4533 13.3538 14.8976 13.9095 14.8976 14.5909C14.8976 15.2722 15.4533 15.8279 16.1347 15.8279L16.1254 15.874Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_187">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="our-team__item">
                    <div class="person-card">
                        <img
                          class="person-card__image"
                          src="assets/images/team/team-Damon.png"
                          alt="Phil"
                          width="321" height="441" loading="lazy"
                        />
                        <div class="person-card__content">
                            <div class="person-card__info">
                                <div class="person-card__name">Damon</div>
                                <p>CTO</p>
                            </div>
                            <ul class="person-card__soc1als">
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_264)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M10.2895 25.4577V17.1454H7.70959V13.3252H10.2895V11.6794C10.2895 7.42455 12.2145 5.45441 16.3895 5.45441C17.1797 5.45441 18.5443 5.60927 19.1047 5.76413V9.22455C18.8096 9.19468 18.2943 9.17941 17.6596 9.17941C15.6096 9.17941 14.8193 9.95441 14.8193 11.9745V13.3252H18.9047L18.2047 17.1447H14.8249V25.7348C21.0141 24.9852 25.8096 19.7152 25.8096 13.3252C25.8096 6.42172 20.213 0.825195 13.3096 0.825195C6.4061 0.825195 0.80957 6.42172 0.80957 13.3252C0.80957 19.1875 4.84466 24.1067 10.2895 25.4577Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_264">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_261)">
                                                <path
                                                  d="M20.5635 2.03369H24.3968L15.9802 11.617L25.8135 24.617H18.0968L12.0552 16.717L5.13851 24.617H1.30518L10.2218 14.367L0.805176 2.03369H8.71351L14.1718 9.25036L20.5635 2.03369ZM19.2218 22.367H21.3468L7.59684 4.20036H5.31351L19.2218 22.367Z"
                                                  fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_261">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_187)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M25.644 13.311C25.644 20.131 20.1154 25.6597 13.2954 25.6597C6.47545 25.6597 0.946777 20.131 0.946777 13.311C0.946777 6.49107 6.47545 0.962402 13.2954 0.962402C20.1154 0.962402 25.644 6.49107 25.644 13.311ZM19.6615 11.5737C20.659 11.5399 21.494 12.3165 21.5308 13.311C21.5431 14.0047 21.1532 14.6433 20.533 14.9534C20.5454 15.1345 20.5454 15.3156 20.533 15.4967C20.533 18.2653 17.31 20.5122 13.3351 20.5122C9.36024 20.5122 6.13724 18.2623 6.13724 15.4967C6.12489 15.3156 6.12489 15.1345 6.13724 14.9534C5.95613 14.8735 5.79368 14.7599 5.65235 14.6279C4.92488 13.9465 4.89113 12.8047 5.5725 12.0803C6.25387 11.3528 7.39571 11.319 8.12016 12.0004C9.54437 11.0367 11.2172 10.5087 12.9361 10.481L13.8477 6.19599V6.18995C13.8938 5.98112 14.0996 5.85215 14.3052 5.89825L17.3317 6.50306C17.5249 6.16526 17.8748 5.93804 18.2647 5.89825C18.9431 5.82443 19.5506 6.31563 19.6244 6.99399C19.6982 7.67234 19.207 8.28016 18.5287 8.35371C17.8503 8.42753 17.2425 7.93632 17.169 7.25797L14.5261 6.70228L13.7251 10.5545C15.4226 10.5913 17.074 11.1162 18.4798 12.0739C18.799 11.7702 19.2194 11.589 19.6615 11.5737ZM10.4192 13.311C9.73783 13.311 9.18214 13.8667 9.18214 14.5481C9.18214 15.2294 9.73481 15.7788 10.4192 15.7851C11.1006 15.7851 11.6563 15.2294 11.6563 14.5481C11.6563 13.8667 11.1006 13.311 10.4192 13.311ZM16.3556 17.9428V17.992C16.4906 17.86 16.4936 17.6391 16.3616 17.504C16.2294 17.369 16.0085 17.366 15.8735 17.498C15.1216 18.035 14.213 18.299 13.292 18.2499C12.3714 18.293 11.4658 18.0166 10.723 17.4733C10.597 17.3721 10.4219 17.3721 10.2993 17.4733C10.158 17.5899 10.1366 17.8015 10.2532 17.9428C11.1313 18.6028 12.2054 18.9406 13.3044 18.8945C14.4034 18.9403 15.4777 18.6028 16.3556 17.9428ZM16.1254 15.874H16.1868C16.8682 15.8463 17.3992 15.2725 17.3718 14.5909C17.3718 13.9095 16.8161 13.3538 16.1347 13.3538C15.4533 13.3538 14.8976 13.9095 14.8976 14.5909C14.8976 15.2722 15.4533 15.8279 16.1347 15.8279L16.1254 15.874Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_187">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="our-team__item">
                    <div class="person-card">
                        <img
                          class="person-card__image"
                          src="assets/images/team/team-Konstantin.png"
                          alt="Phil"
                          width="321" height="441" loading="lazy"
                        />
                        <div class="person-card__content">
                            <div class="person-card__info">
                                <div class="person-card__name">Costa</div>
                                <p>Consultant, MBA</p>
                            </div>
                            <ul class="person-card__soc1als">
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_264)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M10.2895 25.4577V17.1454H7.70959V13.3252H10.2895V11.6794C10.2895 7.42455 12.2145 5.45441 16.3895 5.45441C17.1797 5.45441 18.5443 5.60927 19.1047 5.76413V9.22455C18.8096 9.19468 18.2943 9.17941 17.6596 9.17941C15.6096 9.17941 14.8193 9.95441 14.8193 11.9745V13.3252H18.9047L18.2047 17.1447H14.8249V25.7348C21.0141 24.9852 25.8096 19.7152 25.8096 13.3252C25.8096 6.42172 20.213 0.825195 13.3096 0.825195C6.4061 0.825195 0.80957 6.42172 0.80957 13.3252C0.80957 19.1875 4.84466 24.1067 10.2895 25.4577Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_264">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_261)">
                                                <path
                                                  d="M20.5635 2.03369H24.3968L15.9802 11.617L25.8135 24.617H18.0968L12.0552 16.717L5.13851 24.617H1.30518L10.2218 14.367L0.805176 2.03369H8.71351L14.1718 9.25036L20.5635 2.03369ZM19.2218 22.367H21.3468L7.59684 4.20036H5.31351L19.2218 22.367Z"
                                                  fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_261">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_187)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M25.644 13.311C25.644 20.131 20.1154 25.6597 13.2954 25.6597C6.47545 25.6597 0.946777 20.131 0.946777 13.311C0.946777 6.49107 6.47545 0.962402 13.2954 0.962402C20.1154 0.962402 25.644 6.49107 25.644 13.311ZM19.6615 11.5737C20.659 11.5399 21.494 12.3165 21.5308 13.311C21.5431 14.0047 21.1532 14.6433 20.533 14.9534C20.5454 15.1345 20.5454 15.3156 20.533 15.4967C20.533 18.2653 17.31 20.5122 13.3351 20.5122C9.36024 20.5122 6.13724 18.2623 6.13724 15.4967C6.12489 15.3156 6.12489 15.1345 6.13724 14.9534C5.95613 14.8735 5.79368 14.7599 5.65235 14.6279C4.92488 13.9465 4.89113 12.8047 5.5725 12.0803C6.25387 11.3528 7.39571 11.319 8.12016 12.0004C9.54437 11.0367 11.2172 10.5087 12.9361 10.481L13.8477 6.19599V6.18995C13.8938 5.98112 14.0996 5.85215 14.3052 5.89825L17.3317 6.50306C17.5249 6.16526 17.8748 5.93804 18.2647 5.89825C18.9431 5.82443 19.5506 6.31563 19.6244 6.99399C19.6982 7.67234 19.207 8.28016 18.5287 8.35371C17.8503 8.42753 17.2425 7.93632 17.169 7.25797L14.5261 6.70228L13.7251 10.5545C15.4226 10.5913 17.074 11.1162 18.4798 12.0739C18.799 11.7702 19.2194 11.589 19.6615 11.5737ZM10.4192 13.311C9.73783 13.311 9.18214 13.8667 9.18214 14.5481C9.18214 15.2294 9.73481 15.7788 10.4192 15.7851C11.1006 15.7851 11.6563 15.2294 11.6563 14.5481C11.6563 13.8667 11.1006 13.311 10.4192 13.311ZM16.3556 17.9428V17.992C16.4906 17.86 16.4936 17.6391 16.3616 17.504C16.2294 17.369 16.0085 17.366 15.8735 17.498C15.1216 18.035 14.213 18.299 13.292 18.2499C12.3714 18.293 11.4658 18.0166 10.723 17.4733C10.597 17.3721 10.4219 17.3721 10.2993 17.4733C10.158 17.5899 10.1366 17.8015 10.2532 17.9428C11.1313 18.6028 12.2054 18.9406 13.3044 18.8945C14.4034 18.9403 15.4777 18.6028 16.3556 17.9428ZM16.1254 15.874H16.1868C16.8682 15.8463 17.3992 15.2725 17.3718 14.5909C17.3718 13.9095 16.8161 13.3538 16.1347 13.3538C15.4533 13.3538 14.8976 13.9095 14.8976 14.5909C14.8976 15.2722 15.4533 15.8279 16.1347 15.8279L16.1254 15.874Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_187">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="our-team__item">
                    <div class="person-card">
                        <img
                          class="person-card__image"
                          src="assets/images/team/team-Lizzi.png"
                          alt="Phil"
                          width="320" height="441" loading="lazy"
                        />
                        <div class="person-card__content">
                            <div class="person-card__info">
                                <div class="person-card__name">Lizzi</div>
                                <p>CMO</p>
                            </div>
                            <ul class="person-card__soc1als">
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_264)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M10.2895 25.4577V17.1454H7.70959V13.3252H10.2895V11.6794C10.2895 7.42455 12.2145 5.45441 16.3895 5.45441C17.1797 5.45441 18.5443 5.60927 19.1047 5.76413V9.22455C18.8096 9.19468 18.2943 9.17941 17.6596 9.17941C15.6096 9.17941 14.8193 9.95441 14.8193 11.9745V13.3252H18.9047L18.2047 17.1447H14.8249V25.7348C21.0141 24.9852 25.8096 19.7152 25.8096 13.3252C25.8096 6.42172 20.213 0.825195 13.3096 0.825195C6.4061 0.825195 0.80957 6.42172 0.80957 13.3252C0.80957 19.1875 4.84466 24.1067 10.2895 25.4577Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_264">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_261)">
                                                <path
                                                  d="M20.5635 2.03369H24.3968L15.9802 11.617L25.8135 24.617H18.0968L12.0552 16.717L5.13851 24.617H1.30518L10.2218 14.367L0.805176 2.03369H8.71351L14.1718 9.25036L20.5635 2.03369ZM19.2218 22.367H21.3468L7.59684 4.20036H5.31351L19.2218 22.367Z"
                                                  fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_261">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_187)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M25.644 13.311C25.644 20.131 20.1154 25.6597 13.2954 25.6597C6.47545 25.6597 0.946777 20.131 0.946777 13.311C0.946777 6.49107 6.47545 0.962402 13.2954 0.962402C20.1154 0.962402 25.644 6.49107 25.644 13.311ZM19.6615 11.5737C20.659 11.5399 21.494 12.3165 21.5308 13.311C21.5431 14.0047 21.1532 14.6433 20.533 14.9534C20.5454 15.1345 20.5454 15.3156 20.533 15.4967C20.533 18.2653 17.31 20.5122 13.3351 20.5122C9.36024 20.5122 6.13724 18.2623 6.13724 15.4967C6.12489 15.3156 6.12489 15.1345 6.13724 14.9534C5.95613 14.8735 5.79368 14.7599 5.65235 14.6279C4.92488 13.9465 4.89113 12.8047 5.5725 12.0803C6.25387 11.3528 7.39571 11.319 8.12016 12.0004C9.54437 11.0367 11.2172 10.5087 12.9361 10.481L13.8477 6.19599V6.18995C13.8938 5.98112 14.0996 5.85215 14.3052 5.89825L17.3317 6.50306C17.5249 6.16526 17.8748 5.93804 18.2647 5.89825C18.9431 5.82443 19.5506 6.31563 19.6244 6.99399C19.6982 7.67234 19.207 8.28016 18.5287 8.35371C17.8503 8.42753 17.2425 7.93632 17.169 7.25797L14.5261 6.70228L13.7251 10.5545C15.4226 10.5913 17.074 11.1162 18.4798 12.0739C18.799 11.7702 19.2194 11.589 19.6615 11.5737ZM10.4192 13.311C9.73783 13.311 9.18214 13.8667 9.18214 14.5481C9.18214 15.2294 9.73481 15.7788 10.4192 15.7851C11.1006 15.7851 11.6563 15.2294 11.6563 14.5481C11.6563 13.8667 11.1006 13.311 10.4192 13.311ZM16.3556 17.9428V17.992C16.4906 17.86 16.4936 17.6391 16.3616 17.504C16.2294 17.369 16.0085 17.366 15.8735 17.498C15.1216 18.035 14.213 18.299 13.292 18.2499C12.3714 18.293 11.4658 18.0166 10.723 17.4733C10.597 17.3721 10.4219 17.3721 10.2993 17.4733C10.158 17.5899 10.1366 17.8015 10.2532 17.9428C11.1313 18.6028 12.2054 18.9406 13.3044 18.8945C14.4034 18.9403 15.4777 18.6028 16.3556 17.9428ZM16.1254 15.874H16.1868C16.8682 15.8463 17.3992 15.2725 17.3718 14.5909C17.3718 13.9095 16.8161 13.3538 16.1347 13.3538C15.4533 13.3538 14.8976 13.9095 14.8976 14.5909C14.8976 15.2722 15.4533 15.8279 16.1347 15.8279L16.1254 15.874Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_187">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="our-team__item">
                    <div class="person-card">
                        <img
                          class="person-card__image"
                          src="assets/images/team/team-Simon.png"
                          alt="Phil"
                          width="321" height="441" loading="lazy"
                        />
                        <div class="person-card__content">
                            <div class="person-card__info">
                                <div class="person-card__name">Simon</div>
                                <p>CMO</p>
                            </div>
                            <ul class="person-card__soc1als">
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_264)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M10.2895 25.4577V17.1454H7.70959V13.3252H10.2895V11.6794C10.2895 7.42455 12.2145 5.45441 16.3895 5.45441C17.1797 5.45441 18.5443 5.60927 19.1047 5.76413V9.22455C18.8096 9.19468 18.2943 9.17941 17.6596 9.17941C15.6096 9.17941 14.8193 9.95441 14.8193 11.9745V13.3252H18.9047L18.2047 17.1447H14.8249V25.7348C21.0141 24.9852 25.8096 19.7152 25.8096 13.3252C25.8096 6.42172 20.213 0.825195 13.3096 0.825195C6.4061 0.825195 0.80957 6.42172 0.80957 13.3252C0.80957 19.1875 4.84466 24.1067 10.2895 25.4577Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_264">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_261)">
                                                <path
                                                  d="M20.5635 2.03369H24.3968L15.9802 11.617L25.8135 24.617H18.0968L12.0552 16.717L5.13851 24.617H1.30518L10.2218 14.367L0.805176 2.03369H8.71351L14.1718 9.25036L20.5635 2.03369ZM19.2218 22.367H21.3468L7.59684 4.20036H5.31351L19.2218 22.367Z"
                                                  fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_261">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                                <li class="person-card__soc1als-item">
                                    <a class="person-card__soc1als-link" href="#">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1776_187)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M25.644 13.311C25.644 20.131 20.1154 25.6597 13.2954 25.6597C6.47545 25.6597 0.946777 20.131 0.946777 13.311C0.946777 6.49107 6.47545 0.962402 13.2954 0.962402C20.1154 0.962402 25.644 6.49107 25.644 13.311ZM19.6615 11.5737C20.659 11.5399 21.494 12.3165 21.5308 13.311C21.5431 14.0047 21.1532 14.6433 20.533 14.9534C20.5454 15.1345 20.5454 15.3156 20.533 15.4967C20.533 18.2653 17.31 20.5122 13.3351 20.5122C9.36024 20.5122 6.13724 18.2623 6.13724 15.4967C6.12489 15.3156 6.12489 15.1345 6.13724 14.9534C5.95613 14.8735 5.79368 14.7599 5.65235 14.6279C4.92488 13.9465 4.89113 12.8047 5.5725 12.0803C6.25387 11.3528 7.39571 11.319 8.12016 12.0004C9.54437 11.0367 11.2172 10.5087 12.9361 10.481L13.8477 6.19599V6.18995C13.8938 5.98112 14.0996 5.85215 14.3052 5.89825L17.3317 6.50306C17.5249 6.16526 17.8748 5.93804 18.2647 5.89825C18.9431 5.82443 19.5506 6.31563 19.6244 6.99399C19.6982 7.67234 19.207 8.28016 18.5287 8.35371C17.8503 8.42753 17.2425 7.93632 17.169 7.25797L14.5261 6.70228L13.7251 10.5545C15.4226 10.5913 17.074 11.1162 18.4798 12.0739C18.799 11.7702 19.2194 11.589 19.6615 11.5737ZM10.4192 13.311C9.73783 13.311 9.18214 13.8667 9.18214 14.5481C9.18214 15.2294 9.73481 15.7788 10.4192 15.7851C11.1006 15.7851 11.6563 15.2294 11.6563 14.5481C11.6563 13.8667 11.1006 13.311 10.4192 13.311ZM16.3556 17.9428V17.992C16.4906 17.86 16.4936 17.6391 16.3616 17.504C16.2294 17.369 16.0085 17.366 15.8735 17.498C15.1216 18.035 14.213 18.299 13.292 18.2499C12.3714 18.293 11.4658 18.0166 10.723 17.4733C10.597 17.3721 10.4219 17.3721 10.2993 17.4733C10.158 17.5899 10.1366 17.8015 10.2532 17.9428C11.1313 18.6028 12.2054 18.9406 13.3044 18.8945C14.4034 18.9403 15.4777 18.6028 16.3556 17.9428ZM16.1254 15.874H16.1868C16.8682 15.8463 17.3992 15.2725 17.3718 14.5909C17.3718 13.9095 16.8161 13.3538 16.1347 13.3538C15.4533 13.3538 14.8976 13.9095 14.8976 14.5909C14.8976 15.2722 15.4533 15.8279 16.1347 15.8279L16.1254 15.874Z"
                                                      fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1776_187">
                                                    <rect width="25" height="25" fill="white"
                                                          transform="translate(0.80957 0.825195)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section__cta" aria-labelledby="call-to-action" id="contacts">
        <div class="cta cta-newsletter">
            <div class="grid grid--2">
                <header class="cta__body">
                    <img
                      class="cta-newsletter__icon"
                      src="assets/icons/newsletter.svg"
                      alt="Mail newstler icon"
                      width="100" height="100" loading="lazy"
                    />
                    <h2 class="h3 cta__title">GET YOUR FREE VALUE NOW</h2>
                    <div class="cta__subtitle cta-newsletter__subtitle">Actionable business advice delivered to your
                        inbox
                    </div>
                    <div class="talk-to-cmo">
                        <img
                          class="talk-to-cmo__image team__person"
                          src="assets/images/team/phil-cmo.png"
                          alt=""
                          width="80" height="80" loading="lazy"
                        />
                        <div class="talk-to-cmo__content">
                            <p class="talk-to-cmo__text">Talk to Phil, CEO of Expandify</p>
                            <a class="talk-to-cmo__phone-link" href="tel:+12394489636">
                                <svg class="talk-to-cmo__phone-link-icon" width="30" height="31" viewBox="0 0 30 31"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M20.5425 25.3105C19.7831 25.3105 18.8718 25.0901 17.8694 24.7123C15.6824 23.8623 13.2827 22.1623 11.1563 19.9585C9.03001 17.7233 7.3897 15.2676 6.56955 13.0009C5.81015 10.9231 5.81015 9.2545 6.56955 8.46744C6.66068 8.34151 6.78218 8.24706 6.90369 8.12113C7.57196 7.36555 8.33136 6.51553 9.36415 6.57849C10.0628 6.60998 10.7614 7.05073 11.4601 7.96372C13.5257 10.6082 12.584 11.5527 11.5208 12.6546L11.3082 12.8435C11.1563 13.0324 10.8222 13.8824 13.9206 17.0936C14.923 18.1325 15.7735 18.9196 16.4721 19.3918C16.8974 19.6752 17.6872 20.1159 17.9909 19.7696L18.2036 19.5807C19.2667 18.4788 20.178 17.5029 22.7296 19.6437C23.6105 20.3678 24.0358 21.0919 24.0662 21.816C24.1269 22.8549 23.3068 23.6734 22.5777 24.366C22.4562 24.492 22.3347 24.6179 22.2436 24.7123C21.8791 25.0901 21.2716 25.3105 20.5425 25.3105ZM9.30339 7.20814C8.57437 7.20814 7.9061 7.90075 7.32895 8.5304C7.20745 8.65633 7.11632 8.78226 6.99482 8.90819C6.44805 9.47487 6.47842 11.0175 7.1467 12.7805C7.93647 14.9528 9.51603 17.3455 11.5816 19.5178C13.6775 21.6586 15.9861 23.2956 18.0821 24.1142C19.7831 24.8068 21.2716 24.8383 21.8183 24.2716C21.9095 24.1457 22.031 24.0512 22.1525 23.9253C22.7904 23.2956 23.489 22.603 23.4586 21.8474C23.4586 21.3122 23.0637 20.7456 22.3651 20.1474C20.2084 18.3529 19.6313 18.9826 18.6288 20.0215L18.4466 20.2418C17.9606 20.7141 17.2012 20.6196 16.138 19.8955C15.409 19.4233 14.5281 18.6362 13.4953 17.5344C10.9133 14.8898 10.0932 13.2528 10.8829 12.4027L11.0956 12.2138C12.098 11.1749 12.7055 10.5768 10.9741 8.34151C10.3969 7.61741 9.85016 7.20814 9.33377 7.20814H9.30339Z"/>
                                </svg>
                                +1 (239) 448-96-36
                            </a>
                        </div>
                    </div>
                </header>
                <div class="cta__form">
                    <form class="cta-form"
                          action=""
                          method="post">
                        <div class="cta-form__body">
                            <input
                              class="field__input"
                              id="name"
                              name="name"
                              type="text"
                              placeholder="Name"
                              required
                            />
                            <input
                              class="field__input"
                              id="email"
                              name="email"
                              type="email"
                              placeholder="Email"
                            />
                            <input class="field__input"
                                   id="phone"
                                   name="phone"
                                   type="text"
                                   placeholder="Phone">
                        </div>
                        <button
                          class="button button-accent form-button"
                          type="submit"
                        >
                            get a consultation
                        </button>
                        <input type="checkbox" name="add-to-order[]" value="mag-safe" checked/>
                        I accept the terms of the privacy policy and agree to the processing of data
                        </label>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>


<?php include('includes/footer.php'); ?>


<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="assets/scripts/slider-hero.js"></script>
<script src="assets/scripts/slider-cases.js"></script>
<script src="assets/scripts/slider-reviews.js"></script>

<script src="assets/scripts/title-text-animation.js"></script>

<script src="assets/scripts/form.js"></script>
<!-- Form emailjs -->
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

<!--инициализацию EmailJS-->
<script>
    (function () {
        emailjs.init("2wiyJ73-ynL-n0RXI"); // Используем Public Key вместо User ID
    })();
</script>


</body>
</html>