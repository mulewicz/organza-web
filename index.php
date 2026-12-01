<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#681F26" />
  <meta name="description" content="ORGANZA — Fashion Lab. Moda, rzemiosło, eksperyment i technologia w jednym kole kreatywnym." />
  <title>ORGANZA® — Fashion Lab</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet" />
  <?php wp_head(); ?>
</head>
<body id="top">
  <?php wp_body_open(); ?>
  <a class="skip-link" href="#main">Przejdź do treści</a>
  <div class="intro-line" aria-hidden="true"><span>TWÓRCZE KOŁO NAUKOWE</span><span>POLITECHNIKA WARSZAWSKA</span><span>MODA / SZTUKA / NAUKA</span></div>
  <header class="site-header refined-navbar"><a class="wordmark" href="#top" aria-label="Organza — strona główna"><img class="brand-logo" src="<?php echo get_template_directory_uri(); ?>/assets/logo_white.png" alt="Organza" width="44" height="44"></a><nav class="main-nav" id="navigation" aria-label="Menu główne"><a href="#work">Projekty</a><a href="<?php echo esc_url( home_url( '/badania.html' ) ); ?>">Badania</a><a href="<?php echo esc_url( home_url( '/sesje' ) ); ?>">Sesje zdjęciowe</a><a href="<?php echo esc_url( home_url( '/warsztaty.html' ) ); ?>">Warsztaty</a><a href="#people">O nas</a></nav><a class="header-cta" href="#join">Obserwuj nas </a><button class="menu-toggle" type="button" aria-label="Otwórz menu" aria-controls="navigation" aria-expanded="false"><span></span><span></span></button></header>

  <main id="main">
    <section class="hero magazine-hero" aria-labelledby="hero-title">

      <div class="hero-title-wrap"><h1 id="hero-title">ORGANZA</h1></div>
      <div class="issue-line"><span>NR 001 / 2026</span><span>MODA · RZEMIOSŁO · EKSPERYMENT</span><span>WARSZAWA</span></div>
      <div class="magazine-layout">
        <figure class="cover-story">
          <img class="cover-photo" src="<?php echo get_template_directory_uri(); ?>/assets/hero.jpg" alt="Portret osoby w czarnej marynarce, trzymającej słuchawkę telefonu" fetchpriority="high" width="3479" height="3430" />
          <figcaption><span>01 / SESJA ZDJĘCIOWA</span></figcaption>
        </figure>
        <div class="cover-column">
          <div class="cover-heading"><span class="cover-eyebrow">W TYM WYDANIU / FOTOGRAFIA</span><h2>Po drugiej<br>stronie<br><em>słuchawki.</em></h2><p>Portret, gest i stylizacja.<br>Zajrzyj do naszych sesji zdjęciowych.</p><a class="text-link" href="<?php echo esc_url( home_url( '/sesje' ) ); ?>">ZOBACZ SESJE </a></div>
          <nav class="cover-contents" aria-label="Spis treści"><span class="cover-eyebrow">SPIS TREŚCI</span><a href="<?php echo esc_url( home_url( '/sesje' ) ); ?>"><span>01</span> Sesje zdjęciowe </a><a href="<?php echo esc_url( home_url( '/warsztaty.html' ) ); ?>"><span>02</span> Warsztaty </a><a href="#people"><span>03</span> O nas </a></nav>
        </div>
      </div>
    </section>

    <aside class="organza-introduction" aria-label="O kole"><strong>Koło Naukowe Organza · Politechnika Warszawska</strong><p>Łączymy modę, projektowanie i badania nad materiałami.</p><p class="organza-mission">Bliska jest nam odpowiedzialna moda: dbanie o ubrania, naprawianie ich i świadome zakupy. <a href="https://pl.linkedin.com/posts/kn-organza_ko%C5%82o-naukowe-technologii-modowej-organza-activity-7169259067121643520-FK64" target="_blank" rel="noopener noreferrer">Poznaj nasze podejście </a></p></aside>
<div class="ticker" aria-label="Moda, technologia, rzemiosło, ludzie"><div class="ticker-track"><span>MODA · TECHNOLOGIA · RZEMIOSŁO · LUDZIE · EKSPERYMENT · </span><span aria-hidden="true">MODA · TECHNOLOGIA · RZEMIOSŁO · LUDZIE · EKSPERYMENT · </span></div></div>

    <section class="works section-pad" id="work"><div class="section-label"><span>002 / MODA / NAUKA / WSPÓLNE DZIAŁANIA</span><span>POMYSŁY / REALIZACJE / ARCHIWUM</span></div>
      <div class="section-heading"><h2 class="works-title"><span class="works-title-first">CO</span><br><i>TWORZYMY</i><span class="dot">.</span></h2><p>Sesje. Pokazy. Badania. Publikacje.<br>Wiele form. Jeden twórczy impuls.</p></div>
      <div class="filter-bar" role="group" aria-label="Filtruj projekty"><button class="filter active" data-filter="all" aria-pressed="true">WSZYSTKO <sup>08</sup></button><button class="filter" data-filter="fashion" aria-pressed="false">MODA</button><button class="filter" data-filter="events" aria-pressed="false">WYDARZENIA</button><button class="filter" data-filter="craft" aria-pressed="false">RZEMIOSŁO</button><button class="filter" data-filter="research" aria-pressed="false">NAUKA</button><button class="filter" data-filter="press" aria-pressed="false">PUBLIKACJE</button></div>
      <div class="work-grid">
        <article class="project-card project-card-large" data-category="fashion"><a href="<?php echo esc_url( home_url( '/pokazy.html' ) ); ?>" class="project-image runway-project-photo" aria-label="Zobacz pokazy mody"><img src="<?php echo get_template_directory_uri(); ?>/assets/pokaz_mody_sgh/www/01.jpg" alt="Pokaz mody — modelki w jasnych kreacjach na schodach" loading="lazy"><span class="runway-project-kicker">ORGANZA / POKAZY MODY</span><span class="runway-project-title">MODA,<br>KTÓRA<br>ŁĄCZY<span class="runway-title-period">.</span></span></a><div class="project-meta"><div><span>01 / POKAZY</span><h3><a href="<?php echo esc_url( home_url( '/pokazy.html' ) ); ?>">Pokazy mody</a></h3><p>Moda, współpraca i wspólne działania</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/pokazy.html' ) ); ?>" aria-label="Zobacz: Pokazy mody"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/pokazy.html' ) ); ?>">Zobacz projekt</a></article>
<article class="project-card project-card-offset" data-category="events"><a href="<?php echo esc_url( home_url( '/spotkania.html' ) ); ?>" class="project-image talks-project-photo" aria-label="Zobacz prelekcje i spotkania"><img src="<?php echo get_template_directory_uri(); ?>/assets/spotkanie.png" alt="Spotkanie z Zulu Kukim — prezentacja projektów przed publicznością" loading="lazy"><span class="talks-project-kicker">ORGANZA / WYMIANA POMYSŁÓW</span><span class="talks-project-title">ROZMOWY,<br>KTÓRE<br>INSPIRUJĄ.</span></a><div class="project-meta"><div><span>03 / SPOTKANIA</span><h3><a href="<?php echo esc_url( home_url( '/spotkania.html' ) ); ?>">Prelekcje i spotkania</a></h3><p>Spotkanie z Zulu Kukim</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/spotkania.html' ) ); ?>" aria-label="Zobacz: Prelekcje i spotkania"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/spotkania.html' ) ); ?>">Zobacz projekt</a></article>
<article class="project-card project-card-large" data-category="fashion"><a href="<?php echo esc_url( home_url( '/sesje' ) ); ?>" class="project-image sessions-project-photo" aria-label="Zobacz wszystkie sesje zdjęciowe"><img src="<?php echo get_template_directory_uri(); ?>/assets/sesje/plastik/15-000158020005.jpg" alt="Sesja Plastik — stylizacja na szezlongu wśród roślin" loading="lazy"><span class="sessions-project-kicker">ORGANZA / FOTOGRAFIA</span><span class="sessions-project-label">SESJE<br>ZDJĘCIOWE </span></a><div class="project-meta"><div><span>02 / FOTOGRAFIA</span><h3><a href="<?php echo esc_url( home_url( '/sesje' ) ); ?>">Sesje zdjęciowe</a></h3><p>Stylizacje, fotografia, koncepcja</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/sesje' ) ); ?>" aria-label="Zobacz: Sesje zdjęciowe"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/sesje' ) ); ?>">Zobacz projekt</a></article>
<article class="project-card project-card-offset" data-category="craft"><a href="<?php echo esc_url( home_url( '/warsztaty.html' ) ); ?>" class="project-image image-thread"><span class="thread-circle"></span><span class="poster-small">ORGANZA /<br>WARSZTATY</span><span class="thread-photo-inset"><img src="<?php echo get_template_directory_uri(); ?>/assets/wyszywanie.jpg" alt="Detal pracy ręcznej podczas warsztatów" loading="lazy"><span>RĘKODZIEŁO / Z PRACOWNI</span></span><span class="poster-big">TWÓRZ<br>Z NAMI.</span><span class="photo-corner">ARCHIWUM / 004</span></a><div class="project-meta"><div><span>04 / RZEMIOSŁO</span><h3><a href="<?php echo esc_url( home_url( '/warsztaty.html' ) ); ?>">Warsztaty</a></h3><p>Szycie, haft, linoryt i inne techniki rzemieślnicze</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/warsztaty.html' ) ); ?>" aria-label="Zobacz: Warsztaty"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/warsztaty.html' ) ); ?>">Zobacz warsztaty</a></article>
<article class="project-card project-card-large" data-category="press"><a href="<?php echo esc_url( home_url( '/publikacje.html' ) ); ?>" class="project-image press-project-poster press-project-selin" aria-label="Otwórz galerię publikacji"><span class="press-project-kicker">ORGANZA / NA ŁAMACH</span><div class="press-selin-image"><img src="<?php echo get_template_directory_uri(); ?>/assets/selin/office_siren/selin.jpg" alt="Publikacja w magazynie Selin — stylizacja w srebrnym topie i czarnych spodniach" loading="lazy"></div><span class="press-project-note">SELIN / MODA I FOTOGRAFIA</span></a><div class="project-meta"><div><span>06 / PUBLIKACJE</span><h3><a href="<?php echo esc_url( home_url( '/publikacje.html' ) ); ?>">W magazynach modowych</a></h3><p>Nasze prace na łamach magazynów</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/publikacje.html' ) ); ?>" aria-label="Zobacz: W magazynach modowych"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/publikacje.html' ) ); ?>">Zobacz projekt</a></article>
<article class="project-card project-card-offset" data-category="research"><a href="<?php echo esc_url( home_url( '/badania.html' ) ); ?>" class="project-image research-project-photo"><img src="<?php echo get_template_directory_uri(); ?>/assets/konferencja.jpg" alt="Rozmowa przy posterze naukowym o sensorach tekstylnych podczas konferencji" loading="lazy"><span class="research-project-kicker">ORGANZA / BADANIA</span><span class="research-project-title">OD POMYSŁU<br>DO ODKRYĆ.</span></a><div class="project-meta"><div><span>05 / NAUKA</span><h3><a href="<?php echo esc_url( home_url( '/badania.html' ) ); ?>">Badania naukowe</a></h3><p>Materiały, eksperymenty i konferencje</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/badania.html' ) ); ?>" aria-label="Zobacz: Badania naukowe"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/badania.html' ) ); ?>">Zobacz projekt</a></article>
<article class="project-card" data-category="events">
          <a class="project-image research-project-photo" href="<?php echo esc_url( home_url( '/badania-jutrospekcje.html' ) ); ?>" aria-label="Zobacz projekt Jutro-spekcje">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/sesje/akademik%20-%20babilon/web/11.jpg" alt="Portret w futrze i okularach w pralni" loading="lazy">
            <span class="research-project-title">JUTRO-SPEKCJE.</span>
          </a>
          <div class="project-meta"><div><span>07 / EDUKACJA</span><h3><a href="<?php echo esc_url( home_url( '/badania-jutrospekcje.html' ) ); ?>">Jutro-spekcje</a></h3><p>Trendy, warsztaty i interdyscyplinarny hackathon</p></div></div>
          <a class="project-more-link" href="<?php echo esc_url( home_url( '/badania-jutrospekcje.html' ) ); ?>">Zobacz projekt</a>
        </article>
        <article class="project-card" data-category="events press research"><a class="project-image bdw-cover" href="<?php echo esc_url( home_url( '/organza-w-terenie.html' ) ); ?>" aria-label="Zobacz, gdzie byliśmy"><img src="<?php echo get_template_directory_uri(); ?>/assets/czw%C3%B3rka.jpg" alt="Rozmowa w studiu radiowej Czwórki" loading="lazy"><span>WYSTAWY / WYSTĄPIENIA / MEDIA</span><strong class="cover-editorial-title">ORGANZA<br>W TERENIE.</strong></a><div class="project-meta"><div><span>08 / W TERENIE</span><h3><a href="<?php echo esc_url( home_url( '/organza-w-terenie.html' ) ); ?>">Organza w terenie</a></h3><p>Wystawy, wystąpienia i media</p></div><a class="project-arrow" href="<?php echo esc_url( home_url( '/organza-w-terenie.html' ) ); ?>" aria-label="Zobacz: Organza w terenie"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></a></div><a class="project-more-link" href="<?php echo esc_url( home_url( '/organza-w-terenie.html' ) ); ?>">Zobacz, gdzie byliśmy</a></article>


      </div>
      <p class="image-disclaimer">Kolejne projekty i publikacje uzupełniamy na bieżąco.</p>
    </section>



    <section class="team-section section-pad" id="people"><div class="section-label"><span>005 / O NAS</span><span>WIELE POMYSŁÓW / JEDEN ZESPÓŁ</span></div><div class="team-intro"><h2>POZNAJ <em>NAS.</em></h2><p>Organza to przede wszystkim ludzie. Poznaj osoby i sekcje, które stoją za naszymi projektami.</p></div><div class="team-slider" role="region" aria-roledescription="karuzela" aria-label="Osoby w Organzy"><div class="team-slider-toolbar"><span class="team-slider-hint">POZNAJ KOLEJNE OSOBY </span><div class="team-slider-controls"><span class="team-slider-count" aria-live="polite" aria-atomic="true">01 / 07</span><button type="button" class="team-prev" aria-label="Poprzednia osoba" aria-controls="team-track" disabled>←</button><button type="button" class="team-next" aria-label="Następna osoba" aria-controls="team-track">→</button></div></div><div class="team-track" id="team-track" tabindex="0" aria-label="Przewijaj osoby strzałkami w lewo i prawo"><article class="team-slide" role="group" aria-roledescription="slajd" aria-label="1 z 7: Julia Domagała"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/Julia_domagala.JPG" alt="Julia Domagała — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Julia Domagała</h3><span>Prezeska koła</span></figcaption></figure></div><div class="team-description"><span class="team-index">01 / ZESPÓŁ ORGANZY</span><h3>Prezeska koła</h3><p>Julia koordynuje działalność Koła Naukowego Organza i wspiera współpracę między sekcjami.</p></div></article>
<article class="team-slide" role="group" aria-roledescription="slajd" aria-label="2 z 7: Agnieszka Konopacka"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/Agnieszka_konopacka.JPG" alt="Agnieszka Konopacka — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Agnieszka Konopacka</h3><span>Sekcja sesji</span></figcaption></figure></div><div class="team-description"><span class="team-index">02 / ZESPÓŁ ORGANZY</span><h3>Sekcja sesji</h3><p>Ta sekcja zajmuje się kompleksowym planowaniem i realizacją sesji zdjęciowych, dbając o każdy detal od wstępnej koncepcji po set design, stylizacje czy modelki. To właśnie tutaj nasze pomysły nabierają kształtów, tworząc portfolio całego koła.</p></div></article>
<article class="team-slide" role="group" aria-roledescription="slajd" aria-label="3 z 7: Ewa Zielińska"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/IMG_3664.jpg" alt="Ewa Zielińska — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Ewa Zielińska</h3><span>Sekcja finansów</span></figcaption></figure></div><div class="team-description"><span class="team-index">03 / ZESPÓŁ ORGANZY</span><h3>Sekcja finansów</h3><p>Zespół ten czuwa nad budżetem naszego koła, skrupulatnie zarządzając bieżącymi wydatkami i aktywnie poszukując nowych źródeł finansowania.</p></div></article>
<article class="team-slide" role="group" aria-roledescription="slajd" aria-label="4 z 7: Wiktoria Dąbrowska"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/IMG_3665.jpg" alt="Wiktoria Dąbrowska — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Wiktoria Dąbrowska</h3><span>Sekcja finansów</span></figcaption></figure></div><div class="team-description"><span class="team-index">04 / ZESPÓŁ ORGANZY</span><h3>Sekcja finansów</h3><p>Zespół ten czuwa nad budżetem naszego koła, skrupulatnie zarządzając bieżącymi wydatkami i aktywnie poszukując nowych źródeł finansowania.</p></div></article>
<article class="team-slide" role="group" aria-roledescription="slajd" aria-label="5 z 7: Zofia Nowicka"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/zofia_nowicka.JPG" alt="Zofia Nowicka — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Zofia Nowicka</h3><span>Sekcja badań</span></figcaption></figure></div><div class="team-description"><span class="team-index">05 / ZESPÓŁ ORGANZY</span><h3>Sekcja badań</h3><p>Sekcja badawcza to centrum naukowe koła, które zajmuje się gromadzeniem danych, śledzeniem trendów i zgłębianiem istotnych dla nas tematów. W aktualnych pracach skupiamy się nad badaniami wearables, nowoczesnych materiałów oraz recyklingu tekstyliów.</p></div></article>
<article class="team-slide" role="group" aria-roledescription="slajd" aria-label="6 z 7: Nadia Ratowska"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/IMG_3670.jpg" alt="Nadia Ratowska — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Nadia Ratowska</h3><span>Sekcja social mediów</span></figcaption></figure></div><div class="team-description"><span class="team-index">06 / ZESPÓŁ ORGANZY</span><h3>Sekcja social mediów</h3><p>Osoby w tej sekcji są głosem naszego koła w internecie, dbając o regularną i angażującą komunikację na wszystkich platformach. To dzięki nim widzicie ten post.</p></div></article>
<article class="team-slide" role="group" aria-roledescription="slajd" aria-label="7 z 7: Karolina Rudnicka"><div class="team-slide-photo"><figure class="team-person"><img class="team-photo-current" src="<?php echo get_template_directory_uri(); ?>/assets/zespol/karolina_rudnicka.JPG" alt="Karolina Rudnicka — zespół Organzy" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:contain;background:#681F26"><figcaption><h3>Karolina Rudnicka</h3><span>Sekcja współprac</span></figcaption></figure></div><div class="team-description"><span class="team-index">07 / ZESPÓŁ ORGANZY</span><h3>Sekcja współprac</h3><span class="team-subtitle">Wysłannik do spraw RKN</span><p>Ten dział skupia się na nawiązywaniu i długofalowym pielęgnowaniu relacji z partnerami zewnętrznymi, sponsorami oraz innymi organizacjami. Ich działania otwierają przed nami nowe możliwości rozwoju i pozwalają na realizację kolejnych przedsięwzięć.</p></div></article></div></div></section>


  </main>
  <footer class="orbit-footer" id="join">
    <div class="orbit-footer-stage">
      <div class="orbit-track" aria-hidden="true">
        <div class="orbit-photo" style="--x: 1.00000; --y: 0.00000; --tilt: -5deg; --mobile-x: 1.00000; --mobile-y: 0.00000">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-01.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: 0.86603; --y: 0.50000; --tilt: 6deg; --mobile-x: 0.70711; --mobile-y: 0.70711">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-02.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: 0.50000; --y: 0.86603; --tilt: -4deg; --mobile-x: 0.00000; --mobile-y: 1.00000">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-03.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: 0.00000; --y: 1.00000; --tilt: 5deg; --mobile-x: -0.70711; --mobile-y: 0.70711">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-04.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: -0.50000; --y: 0.86603; --tilt: -6deg; --mobile-x: -1.00000; --mobile-y: 0.00000">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-05.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: -0.86603; --y: 0.50000; --tilt: 3deg; --mobile-x: -0.70711; --mobile-y: -0.70711">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-06.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: -1.00000; --y: 0.00000; --tilt: -5deg; --mobile-x: -0.00000; --mobile-y: -1.00000">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-07.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: -0.86603; --y: -0.50000; --tilt: 6deg; --mobile-x: 0.70711; --mobile-y: -0.70711">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-08.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: -0.50000; --y: -0.86603; --tilt: -4deg">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-09.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: -0.00000; --y: -1.00000; --tilt: 5deg">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-10.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: 0.50000; --y: -0.86603; --tilt: -6deg">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-11.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
        <div class="orbit-photo" style="--x: 0.86603; --y: -0.50000; --tilt: 4deg">
          <div class="orbit-photo-upright"><img src="<?php echo get_template_directory_uri(); ?>/assets/footer-orbit/foto-12.jpg" alt="" width="120" height="154" loading="eager"></div>
        </div>
      </div>
      <div class="orbit-footer-identity">
        <p class="orbit-footer-name">ORGANZA<sup>®</sup></p>
        <p>Koło Naukowe Politechniki Warszawskiej</p>
      </div>
      <div class="orbit-footer-links">
        <nav class="orbit-footer-socials" aria-label="Obserwuj Organzę">
          <a href="https://www.instagram.com/kn_organza/" target="_blank" rel="noopener noreferrer">
            <strong>Instagram</strong>
            <span>Kadry i kulisy</span>
          </a>
          <a href="https://www.facebook.com/p/KN-Organza-61556000137810/" target="_blank" rel="noopener noreferrer">
            <strong>Facebook</strong>
            <span>Wydarzenia i aktualności</span>
          </a>
        </nav>
        <nav aria-label="Linki w stopce"><a href="<?php echo esc_url( home_url( '/badania.html' ) ); ?>">BADANIA NAUKOWE </a><a href="mailto:kn.organza@pw.edu.pl">E-MAIL </a><a href="#top">DO GÓRY <span aria-hidden="true">↑</span></a></nav>
        <a class="site-author" href="https://www.linkedin.com/in/aleksandra-mulewicz-3003a722b/" target="_blank" rel="noopener noreferrer">Projekt i realizacja: Aleksandra Mulewicz <span aria-hidden="true"><svg class="arrow-up-right" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 21 21 3M13 3h8v8"/></svg></span></a>
      </div>
    </div>
    <p class="orbit-footer-recruitment"><strong>Chcesz dołączyć?</strong> Terminy naboru ogłaszamy w naszych mediach społecznościowych.</p>
  </footer>
  <?php wp_footer(); ?>
</body>
</html>
