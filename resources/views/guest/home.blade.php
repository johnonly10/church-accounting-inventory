@extends('layouts.guest')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400..800&display=swap">

    <style>
        /* ==========================================================
                       HOME PAGE
                       1. Tokens and base          4. Desktop and tablet sections
                       2. Shared components        5. Mobile sections (up to 767px)
                       3. Hero                     6. Motion
                       ========================================================== */

        /* ---------- 1. Tokens and base ---------- */
        .ewmc-home {
            --ew-indigo: #6366f1;
            --ew-indigo-dark: #4338ca;
            --ew-indigo-light: #eef2ff;
            --ew-indigo-line: #c7d2fe;
            --ew-night: #1e1b4b;
            --ew-amber: #f59e0b;
            --ew-amber-dark: #92400e;
            --ew-amber-light: #fef3c7;
            --ew-text: #111827;
            --ew-muted: #6b7280;
            --ew-surface: #f9fafb;
            --ew-border: #e5e7eb;
            --ew-radius-lg: 24px;
            --ew-radius: 16px;
            --ew-radius-sm: 12px;
            --ew-font: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
            --ew-gable: polygon(0 24%, 49% 0, 100% 24%, 100% 100%, 0 100%);

            width: 100%;
            overflow-x: clip;
            background: #fff;
            color: var(--ew-text);
            font-family: var(--ew-font);
            font-size: 16px;
            line-height: 1.65;
        }

        /* :where() keeps these resets easy to override: any class below wins */
        .ewmc-home :where(h1, h2, h3, p, ul) {
            margin: 0;
            padding: 0;
            font-family: inherit;
        }

        .ewmc-home :where(h1, h2, h3) {
            color: var(--ew-text);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -.025em;
            text-wrap: balance;
        }

        .ewmc-home :where(p) {
            color: inherit;
            font-size: inherit;
            font-weight: 400;
            line-height: inherit;
        }

        .ewmc-home :where(img) {
            display: block;
            max-width: 100%;
        }

        .ewmc-home :where(button) {
            font-family: inherit;
        }

        .ewmc-home :where(a, button, summary):focus-visible {
            outline: 3px solid var(--ew-indigo);
            outline-offset: 3px;
        }

        .ewmc-home img.is-broken {
            visibility: hidden;
        }

        /* The closed menu sits off screen but its shadow would tint the page edge */
        .mobile-menu:not(.active) {
            box-shadow: none;
        }

        /* Keeps the open menu's own header and close button above the navbar */
        body.menu-open .navbar {
            z-index: 997;
        }

        .home-mobile-layout {
            display: none;
        }

        .ew-wrap {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* ---------- 2. Shared components ---------- */
        .ew-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            background: var(--ew-indigo-light);
            color: var(--ew-indigo-dark);
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
        }

        .ew-badge--amber {
            background: var(--ew-amber-light);
            color: var(--ew-amber-dark);
        }

        .ew-badge--night {
            background: rgba(165, 180, 252, .16);
            color: #c7d2fe;
        }

        .ew-title {
            font-size: clamp(32px, 3.6vw, 46px);
        }

        .ew-lead {
            color: var(--ew-muted);
            font-size: 18px;
        }

        .ew-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 52px;
            padding: 12px 26px;
            border: 2px solid transparent;
            border-radius: var(--ew-radius-sm);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .ew-btn[hidden] {
            display: none;
        }

        .ew-btn:active {
            transform: scale(.98);
        }

        .ew-btn--primary {
            background: var(--ew-indigo-dark);
            color: #fff;
            box-shadow: 0 10px 24px -10px rgba(67, 56, 202, .7);
        }

        .ew-btn--outline {
            border-color: var(--ew-indigo-line);
            background: #fff;
            color: var(--ew-indigo-dark);
        }

        .ew-btn--light {
            background: #fff;
            color: var(--ew-indigo-dark);
        }

        .ew-btn--amber {
            background: var(--ew-amber);
            color: #3b1d04;
        }

        /* Touch screens get :active feedback above instead of sticky hover states */
        @media (hover: hover) {
            .ew-btn:hover {
                transform: translateY(-2px);
            }

            .ew-btn--primary:hover {
                background: #3730a3;
                color: #fff;
                box-shadow: 0 16px 30px -12px rgba(67, 56, 202, .8);
            }

            .ew-btn--outline:hover {
                border-color: var(--ew-indigo);
                background: var(--ew-indigo-light);
                color: var(--ew-indigo-dark);
            }

            .ew-btn--light:hover {
                background: var(--ew-indigo-light);
                color: var(--ew-indigo-dark);
            }

            .ew-btn--amber:hover {
                background: #fbbf24;
                color: #3b1d04;
            }
        }

        .ew-benefits {
            display: grid;
            gap: 20px;
            list-style: none;
        }

        .ew-benefits li {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .ew-benefits__icon {
            display: grid;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            place-items: center;
            border-radius: var(--ew-radius-sm);
            background: var(--ew-indigo-light);
            color: var(--ew-indigo-dark);
            font-size: 18px;
        }

        .ew-benefits--amber .ew-benefits__icon {
            background: var(--ew-amber-light);
            color: var(--ew-amber-dark);
        }

        .ew-benefits strong {
            display: block;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
        }

        .ew-benefits li>span:last-child {
            color: var(--ew-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .ew-benefits li>span:last-child strong {
            color: var(--ew-text);
        }

        .ew-empty {
            padding: 48px 24px;
            border: 2px dashed var(--ew-indigo-line);
            border-radius: var(--ew-radius);
            color: var(--ew-muted);
            text-align: center;
        }

        /* ---------- 3. Hero ---------- */
        /* The photo is cut to the gable of the church's own ceiling line. */
        .ew-house {
            position: relative;
        }

        .ew-house__roof,
        .ew-house__photo {
            clip-path: var(--ew-gable);
        }

        .ew-house__roof {
            position: absolute;
            inset: -26px -26px 0 26px;
            background: linear-gradient(120deg, #6366f1, #8b5cf6, #4338ca, #6366f1);
            background-size: 300% 300%;
        }

        .ew-house__photo {
            position: relative;
            height: 100%;
            overflow: hidden;
            background: var(--ew-indigo-line);
        }

        .ew-house__photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 40% 50%;
        }

        .ew-house__photo::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(67, 56, 202, .28) 0%, rgba(67, 56, 202, 0) 42%, rgba(30, 27, 75, 0) 78%, rgba(30, 27, 75, .35) 100%);
        }

        .ew-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: linear-gradient(180deg, #fff 0%, var(--ew-indigo-light) 100%);
        }

        .ew-hero__glow {
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }

        .ew-hero__glow--a {
            top: -180px;
            right: -120px;
            width: 680px;
            height: 680px;
            background: radial-gradient(circle, rgba(139, 92, 246, .26), rgba(139, 92, 246, 0) 68%);
        }

        .ew-hero__glow--b {
            bottom: -260px;
            left: -160px;
            width: 640px;
            height: 640px;
            background: radial-gradient(circle, rgba(99, 102, 241, .24), rgba(99, 102, 241, 0) 68%);
        }

        .ew-hero__grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.12fr);
            align-items: end;
            gap: 64px;
            max-width: 1360px;
            min-height: min(780px, calc(100vh - 84px));
            padding-top: 56px;
        }

        .ew-hero__copy {
            align-self: center;
            padding-bottom: 56px;
        }

        .ew-hero__title {
            margin: 22px 0 20px;
            font-size: clamp(38px, 4.5vw, 66px);
            line-height: 1.04;
            letter-spacing: -.035em;
        }

        .ew-hero__text {
            max-width: 56ch;
            color: #4b5563;
            font-size: 18px;
        }

        .ew-hero__actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 32px;
        }

        .ew-hero .ew-house {
            height: clamp(420px, 47vw, 660px);
            margin-right: 26px;
        }

        /* ---------- 4. Desktop and tablet sections ---------- */
        .ew-section {
            padding: 104px 0;
        }

        .ew-section--surface {
            background: var(--ew-surface);
        }

        .ew-section--joined {
            padding-top: 0;
        }

        .ew-head {
            max-width: 660px;
            margin-bottom: 44px;
        }

        .ew-head .ew-title {
            margin: 16px 0 14px;
        }

        .ew-head--row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 40px;
            max-width: none;
        }

        .ew-head--row>div {
            max-width: 660px;
        }

        .ew-head--row .ew-btn {
            flex: 0 0 auto;
        }

        /* Events showcase */
        .tour-hero {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 640px;
            overflow: hidden;
            border-radius: var(--ew-radius-lg);
            background: var(--ew-night);
            touch-action: pan-y;
        }

        .tour-hero__img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity .4s ease;
        }

        .tour-hero__img.loading {
            opacity: 0;
        }

        .tour-hero__overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(0deg, rgba(15, 13, 48, .88) 0%, rgba(15, 13, 48, .25) 62%, rgba(15, 13, 48, .1) 100%),
                linear-gradient(90deg, rgba(15, 13, 48, .6) 0%, rgba(15, 13, 48, 0) 60%);
        }

        .skeleton-loader {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
        }

        .skeleton-loader.is-done {
            display: none;
        }

        .skeleton-loader__spinner {
            width: 44px;
            height: 44px;
            border: 4px solid rgba(255, 255, 255, .15);
            border-top-color: #a5b4fc;
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }

        .tour-bottom {
            position: relative;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 40px;
            width: 100%;
            padding: 40px;
        }

        .tour-hero__body {
            flex: 1 1 0;
            min-width: 0;
            max-width: 520px;
            color: #fff;
            transition: opacity .25s ease;
        }

        .tour-hero__body.is-swapping {
            opacity: 0;
        }

        .tour-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 600;
        }

        .tour-title {
            margin: 12px 0;
            color: #fff;
            font-size: clamp(34px, 3.8vw, 52px);
            overflow-wrap: anywhere;
        }

        .tour-desc {
            margin-bottom: 24px;
            color: rgba(255, 255, 255, .86);
        }

        .tour-panel {
            flex: 0 0 auto;
            min-width: 0;
        }

        .tour-cards {
            display: flex;
            gap: 14px;
        }

        .tour-card {
            position: relative;
            display: block;
            flex: 0 0 auto;
            width: 188px;
            height: 208px;
            overflow: hidden;
            padding: 0;
            border: 2px solid rgba(255, 255, 255, .28);
            border-radius: var(--ew-radius);
            background: var(--ew-night);
            color: #fff;
            text-align: left;
            cursor: pointer;
            transition: border-color .25s ease, transform .25s ease;
        }

        .tour-card[hidden] {
            display: none;
        }

        .tour-card.is-active {
            border-color: #fff;
            transform: translateY(-8px);
        }

        .ewmc-home .tour-hero :where(a, button):focus-visible {
            outline-color: #fff;
        }

        .tour-card__img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tour-card__overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 13, 48, 0) 30%, rgba(15, 13, 48, .88) 100%);
        }

        .tour-card__content {
            position: absolute;
            right: 14px;
            bottom: 14px;
            left: 14px;
        }

        .tour-card__place {
            display: block;
            overflow: hidden;
            font-size: 13px;
            line-height: 1.5;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .tour-card__name {
            display: -webkit-box;
            overflow: hidden;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.25;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .tour-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 18px;
        }

        .tour-dots {
            display: flex;
            flex-wrap: wrap;
            margin-left: -8px;
        }

        /* 24px hit area around an 8px dot */
        .tour-dot {
            display: grid;
            height: 28px;
            place-items: center;
            padding: 0 8px;
            border: 0;
            background: none;
            cursor: pointer;
        }

        .tour-dot::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 4px;
            background: rgba(255, 255, 255, .5);
            transition: width .25s ease, background-color .25s ease;
        }

        .tour-dot.is-active::before {
            width: 26px;
            background: #fff;
        }

        .tour-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 0;
            border-radius: var(--ew-radius-sm);
            background: rgba(255, 255, 255, .18);
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            transition: background-color .2s ease;
        }

        /* PEPSOL modules */
        .ew-modules {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
        }

        .ew-module {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--ew-border);
            border-radius: var(--ew-radius);
            background: #fff;
            color: var(--ew-text);
            text-decoration: none;
            transition: border-color .25s ease, box-shadow .25s ease;
        }

        .ew-module__image {
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: var(--ew-indigo-light);
        }

        .ew-module__image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .ew-module__copy {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 6px;
            padding: 22px 24px 24px;
        }

        .ew-module__count {
            color: var(--ew-muted);
            font-size: 15px;
        }

        .ew-module__name {
            font-size: 20px;
            letter-spacing: -.015em;
            line-height: 1.3;
        }

        .ew-module__link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            padding-top: 14px;
            color: var(--ew-indigo-dark);
            font-size: 15px;
            font-weight: 700;
        }

        .ew-module__link i {
            font-size: 12px;
            transition: transform .25s ease;
        }

        /* About */
        .ew-about {
            padding: 112px 0;
            background: radial-gradient(900px 500px at 88% 0%, rgba(99, 102, 241, .42), rgba(99, 102, 241, 0) 70%), var(--ew-night);
            color: #e0e7ff;
        }

        .ew-about__grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
            align-items: end;
            gap: 72px;
        }

        .ew-about__title {
            margin-top: 20px;
            color: #fff;
            font-size: clamp(40px, 5.2vw, 68px);
            line-height: 1.04;
            letter-spacing: -.035em;
        }

        .ew-about__text {
            margin-bottom: 30px;
            font-size: 18px;
        }

        /* Cellgroup and Posterity */
        .ew-split {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: center;
            gap: 80px;
        }

        .ew-split .ew-title {
            margin: 18px 0 16px;
        }

        .ew-split .ew-lead {
            font-size: 17px;
        }

        .ew-split .ew-benefits {
            margin: 30px 0 34px;
        }

        .ew-split__intro {
            margin-bottom: 28px;
        }

        .ew-split__subtitle {
            margin-bottom: 14px;
            font-size: 28px;
        }

        .ew-photo {
            position: relative;
            padding-bottom: 32px;
        }

        .ew-photo>img {
            width: 100%;
            aspect-ratio: 5 / 5.2;
            border-radius: var(--ew-radius-lg);
            background: var(--ew-indigo-light);
            object-fit: cover;
        }

        .ew-photo--kids>img {
            background: var(--ew-amber-light);
        }

        .ew-photo__note {
            position: absolute;
            right: 28px;
            bottom: 0;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 22px;
            border-radius: var(--ew-radius);
            background: #fff;
            box-shadow: 0 18px 40px -16px rgba(30, 27, 75, .35);
            font-size: 15px;
            line-height: 1.4;
        }

        .ew-photo--kids .ew-photo__note {
            right: auto;
            left: 28px;
        }

        .ew-photo__note i {
            color: var(--ew-indigo);
            font-size: 22px;
        }

        .ew-photo--kids .ew-photo__note i {
            color: #d97706;
        }

        .ew-photo__note strong {
            display: block;
            font-weight: 700;
        }

        .ew-photo__note span span {
            color: var(--ew-muted);
        }

        /* FAQ */
        .ew-faq {
            display: grid;
            grid-template-columns: minmax(0, .82fr) minmax(0, 1fr);
            align-items: start;
            gap: 80px;
        }

        .ew-faq__intro {
            position: sticky;
            top: 120px;
        }

        .ew-faq__intro .ew-title {
            margin: 18px 0 16px;
        }

        .ew-faq__more {
            margin: 28px 0 16px;
            color: var(--ew-text);
            font-weight: 600;
        }

        .faq-card {
            border-bottom: 1px solid #d1d5db;
        }

        .faq-card:first-child {
            border-top: 1px solid #d1d5db;
        }

        .faq-card__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            width: 100%;
            padding: 24px 4px;
            border: 0;
            background: none;
            color: var(--ew-text);
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
            text-align: left;
            cursor: pointer;
            transition: color .2s ease;
        }

        .faq-card__icon {
            display: grid;
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 50%;
            background: var(--ew-indigo-light);
            color: var(--ew-indigo-dark);
            font-size: 14px;
            transition: transform .3s ease, background-color .3s ease, color .3s ease;
        }

        .faq-card.is-open .faq-card__icon {
            background: var(--ew-indigo-dark);
            color: #fff;
            transform: rotate(45deg);
        }

        .faq-card__body {
            display: grid;
            grid-template-rows: 0fr;
            visibility: hidden;
            transition: grid-template-rows .35s ease, visibility .35s;
        }

        .faq-card.is-open .faq-card__body {
            grid-template-rows: 1fr;
            visibility: visible;
        }

        .faq-card__body-inner {
            min-height: 0;
            overflow: hidden;
            color: #4b5563;
        }

        .faq-card__body-inner p {
            padding: 0 56px 26px 4px;
        }

        /* Contact */
        .ew-contact {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 56px;
            padding: 64px;
            border-radius: var(--ew-radius-lg);
            background: linear-gradient(120deg, var(--ew-indigo-light), #e0e7ff);
        }

        .ew-contact>div {
            max-width: 640px;
        }

        .ew-contact .ew-title {
            margin: 14px 0 12px;
        }

        .ew-contact .ew-lead {
            color: #4b5563;
        }

        .ew-contact .ew-badge {
            background: #fff;
        }

        .ew-contact .ew-btn {
            flex: 0 0 auto;
        }

        @media (hover: hover) {
            .tour-card:not(.is-active):hover {
                border-color: rgba(255, 255, 255, .7);
                transform: translateY(-4px);
            }

            .btn-icon:hover {
                background: rgba(255, 255, 255, .32);
            }

            .ew-module:hover {
                border-color: var(--ew-indigo-line);
                box-shadow: 0 20px 40px -24px rgba(67, 56, 202, .45);
                color: var(--ew-text);
            }

            .ew-module:hover img {
                transform: scale(1.04);
            }

            .ew-module:hover .ew-module__link i {
                transform: translateX(4px);
            }

            .faq-card__header:hover {
                color: var(--ew-indigo-dark);
            }
        }

        /* Tablet: 768px to 1024px */
        @media (max-width: 1024px) {
            .ew-section {
                padding: 80px 0;
            }

            .ew-section--joined {
                padding-top: 0;
            }

            .ew-hero__grid {
                gap: 40px;
                min-height: 0;
                padding-top: 64px;
            }

            .ew-hero__title {
                font-size: clamp(36px, 5vw, 48px);
            }

            .ew-hero__text {
                font-size: 16px;
            }

            .ew-hero .ew-house {
                height: 500px;
                margin-right: 18px;
            }

            .ew-hero .ew-house__roof {
                inset: -18px -18px 0 18px;
            }

            .tour-bottom {
                flex-direction: column;
                align-items: stretch;
                gap: 32px;
                padding: 32px;
            }

            .tour-hero {
                min-height: 720px;
            }

            .tour-hero__body {
                flex: none;
                max-width: 600px;
            }

            .tour-card {
                flex: 1 1 0;
                width: auto;
                height: 176px;
            }

            .ew-modules {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
            }

            .ew-about {
                padding: 88px 0;
            }

            .ew-about__grid,
            .ew-split {
                gap: 44px;
            }

            .ew-photo>img {
                aspect-ratio: 4 / 5;
            }

            .ew-photo__note,
            .ew-photo--kids .ew-photo__note {
                right: 14px;
                left: 14px;
                padding: 14px 16px;
            }

            .ew-faq {
                grid-template-columns: minmax(0, 1fr);
                gap: 40px;
            }

            .ew-faq__intro {
                position: static;
                max-width: 640px;
            }

            .ew-contact {
                gap: 32px;
                padding: 48px 40px;
            }
        }

        /* ---------- 5. Mobile sections (320px to 767px) ---------- */
        @media (max-width: 767px) {
            .home-desktop-layout {
                display: none;
            }

            .home-mobile-layout {
                display: block;
            }

            .hm-container {
                width: 100%;
                max-width: 560px;
                margin: 0 auto;
                padding: 0 20px;
            }

            .hm-section {
                padding: 60px 0;
            }

            .hm-section--surface {
                background: var(--ew-surface);
            }

            .hm-heading {
                margin-bottom: 26px;
            }

            .hm-heading .ew-title,
            .hm-contact-card .ew-title {
                margin: 14px 0 10px;
                font-size: clamp(27px, 7.8vw, 34px);
            }

            .hm-heading p {
                color: var(--ew-muted);
            }

            .hm-section .ew-btn,
            .hm-hero .ew-btn {
                width: 100%;
            }

            .hm-section .ew-benefits {
                margin: 26px 0 30px;
            }

            /* Hero: the photo leads, the welcome sits right under it */
            .hm-hero {
                padding: 30px 0 52px;
                background: linear-gradient(180deg, var(--ew-indigo-light) 0%, #fff 62%);
            }

            .hm-hero .ew-house {
                --ew-gable: polygon(0 21%, 50% 0, 100% 21%, 100% 100%, 0 100%);
                aspect-ratio: 10 / 8.4;
                max-height: 420px;
                margin-right: 12px;
            }

            .hm-hero .ew-house__roof {
                inset: -12px -12px 0 12px;
            }

            .hm-hero__copy {
                position: relative;
                margin-top: -18px;
            }

            .hm-hero .ew-badge {
                margin-left: 14px;
                background: #fff;
                box-shadow: 0 8px 22px -8px rgba(30, 27, 75, .4);
            }

            .hm-hero__title {
                margin: 18px 0 12px;
                font-size: clamp(32px, 9.4vw, 44px);
                line-height: 1.06;
                letter-spacing: -.035em;
            }

            .hm-hero__text {
                color: #4b5563;
            }

            .hm-hero__actions {
                display: grid;
                gap: 12px;
                margin-top: 24px;
            }

            /* Events: one feature, then a swipe rail */
            .hm-feature {
                overflow: hidden;
                border: 1px solid var(--ew-border);
                border-radius: var(--ew-radius-lg);
                background: #fff;
            }

            .hm-feature__image {
                aspect-ratio: 16 / 11;
                background: var(--ew-indigo-line);
            }

            .hm-feature__image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .hm-feature__copy {
                padding: 20px;
            }

            .hm-place {
                display: flex;
                align-items: center;
                gap: 8px;
                color: var(--ew-indigo-dark);
                font-size: 14px;
                font-weight: 600;
            }

            .hm-feature__name {
                margin: 8px 0;
                font-size: 24px;
                overflow-wrap: anywhere;
            }

            .hm-feature__copy p {
                color: var(--ew-muted);
            }

            .hm-feature__copy .ew-btn {
                margin-top: 18px;
            }

            .hm-rail-title {
                margin: 32px 0 14px;
                font-size: 19px;
            }

            /* The last card is cut by the screen edge, which signals the swipe */
            .hm-rail {
                display: flex;
                gap: 12px;
                margin: 0 -20px;
                padding: 4px 20px;
                overflow-x: auto;
                scroll-padding: 0 20px;
                scroll-snap-type: x mandatory;
                scrollbar-width: none;
            }

            .hm-rail::-webkit-scrollbar {
                display: none;
            }

            .hm-rail__card {
                position: relative;
                display: block;
                flex: 0 0 min(70%, 280px);
                height: 184px;
                overflow: hidden;
                border-radius: var(--ew-radius);
                background: var(--ew-night);
                color: #fff;
                scroll-snap-align: start;
                text-decoration: none;
            }

            .hm-rail__card img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .hm-rail__copy {
                position: absolute;
                inset: 0;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                padding: 14px 16px;
                background: linear-gradient(180deg, rgba(15, 13, 48, 0) 25%, rgba(15, 13, 48, .9) 100%);
                font-size: 14px;
                line-height: 1.4;
            }

            .hm-rail__copy strong {
                font-size: 17px;
                line-height: 1.25;
            }

            /* Modules: compact rows instead of tall cards */
            .hm-modules {
                display: grid;
                gap: 12px;
                margin-bottom: 24px;
            }

            .hm-module {
                display: grid;
                grid-template-columns: 104px minmax(0, 1fr) 20px;
                align-items: center;
                gap: 16px;
                min-height: 104px;
                overflow: hidden;
                padding-right: 16px;
                border: 1px solid var(--ew-border);
                border-radius: var(--ew-radius);
                background: #fff;
                color: var(--ew-text);
                text-decoration: none;
            }

            .hm-module:active {
                border-color: var(--ew-indigo);
                background: var(--ew-indigo-light);
            }

            .hm-module__image {
                position: relative;
                align-self: stretch;
                background: var(--ew-indigo-light);
            }

            .hm-module__image img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .hm-module strong {
                display: block;
                font-size: 16px;
                line-height: 1.35;
            }

            .hm-module span span {
                color: var(--ew-muted);
                font-size: 14px;
            }

            .hm-module>i {
                color: var(--ew-indigo);
                font-size: 14px;
            }

            .hm-about {
                padding: 68px 0;
            }

            .hm-about .ew-about__title {
                margin: 18px 0 16px;
                font-size: clamp(36px, 11vw, 48px);
            }

            .hm-about .ew-about__text {
                margin-bottom: 26px;
                font-size: 16px;
            }

            /* Photos run edge to edge on phones */
            .hm-photo {
                margin: -60px 0 32px;
                background: var(--ew-indigo-line);
            }

            .hm-photo--kids {
                background: var(--ew-amber-light);
            }

            .hm-photo img {
                width: 100%;
                height: clamp(230px, 68vw, 400px);
                object-fit: cover;
            }

            .hm-subtitle {
                margin-bottom: 10px;
                font-size: 21px;
            }

            .hm-copy {
                color: var(--ew-muted);
            }

            .hm-faq-list {
                border-top: 1px solid #d1d5db;
            }

            .hm-faq-list details {
                border-bottom: 1px solid #d1d5db;
            }

            .hm-faq-list summary {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                min-height: 64px;
                padding: 16px 0;
                font-weight: 700;
                line-height: 1.4;
                list-style: none;
                cursor: pointer;
            }

            .hm-faq-list summary::-webkit-details-marker {
                display: none;
            }

            .hm-faq-list details[open] .faq-card__icon {
                background: var(--ew-indigo-dark);
                color: #fff;
                transform: rotate(45deg);
            }

            .hm-faq-list p {
                padding-bottom: 20px;
                color: #4b5563;
            }

            .hm-faq-foot {
                margin: 28px 0 16px;
                font-weight: 600;
            }

            .hm-contact-card {
                padding: 32px 22px;
                border-radius: var(--ew-radius-lg);
                background: linear-gradient(120deg, var(--ew-indigo-light), #e0e7ff);
            }

            .hm-contact-card .ew-badge {
                background: #fff;
            }

            .hm-contact-card p {
                margin-bottom: 22px;
                color: #4b5563;
            }
        }

        @media (max-width: 359px) {
            .hm-container {
                padding: 0 16px;
            }

            .hm-module {
                grid-template-columns: 84px minmax(0, 1fr) 16px;
                gap: 12px;
            }
        }

        /* ---------- 6. Motion (only when the visitor allows it) ---------- */
        @media (prefers-reduced-motion: no-preference) {
            .ew-enter {
                animation: ewRise .7s cubic-bezier(.2, .7, .2, 1) both;
                animation-delay: calc(var(--step, 0) * 110ms);
            }

            .ew-house__photo img {
                animation: ewZoom 16s ease-out both;
            }

            .ew-house__roof {
                animation: ewGradient 18s ease-in-out infinite alternate;
            }

            .ew-hero__glow {
                animation: ewDrift 14s ease-in-out infinite alternate;
            }

            .ew-hero__glow--b {
                animation-duration: 18s;
                animation-direction: alternate-reverse;
            }

            .ew-reveal {
                transition: opacity .6s ease, transform .6s cubic-bezier(.2, .7, .2, 1);
            }

            .ew-reveal.is-waiting {
                opacity: 0;
                transform: translateY(24px);
            }
        }

        @keyframes ewRise {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
        }

        @keyframes ewZoom {
            from {
                transform: scale(1.07);
            }
        }

        @keyframes ewGradient {
            to {
                background-position: 100% 100%;
            }
        }

        @keyframes ewDrift {
            to {
                transform: translate(-40px, 46px);
            }
        }
    </style>
@endpush

@section('content')
    @php
        // Static page copy, written once and used by both the desktop and the mobile layout.
        $homeAbout = Str::limit(
            $aboutExcerpt ??
                "Founded in 1987, we are a Christ-centered church family committed to loving God, loving people, and making disciples. We gather to worship Jesus, grow through God's Word, and encourage one another.",
            240,
        );

        $homeHeroText =
            "A Christ-centered church family committed to loving God, loving people, and making disciples. Join us as we worship Jesus, grow through God's Word, and build meaningful relationships.";

        $homeCellText =
            "A cellgroup is more than just a Bible study — it's a family where you can listen, share, and have fun while diving deep into God's Word. Experience meaningful discussions, and genuine encouragement as we grow in faith together.";

        $homeKidsText =
            'Posterity is a vibrant Bible study program designed specifically for children aged 12 and below. Through age-appropriate lessons, creative activities, and interactive storytelling, we help kids build a strong foundation of faith in a safe, nurturing environment.';

        $homeCellBenefits = [
            [
                'icon' => 'fa-book-open',
                'title' => 'Interactive Bible Study',
                'text' => "Engage in lively discussions where everyone's voice is heard and valued.",
            ],
            [
                'icon' => 'fa-users',
                'title' => 'Authentic Fellowship',
                'text' => 'Build lasting friendships in a warm, welcoming environment.',
            ],
            [
                'icon' => 'fa-face-smile',
                'title' => 'Fun & Encouraging Atmosphere',
                'text' => "Learn God's Word while enjoying games, activities, and shared meals together.",
            ],
        ];

        $homeKidsBenefits = [
            [
                'icon' => 'fa-lightbulb',
                'title' => 'Engaging Bible Stories',
                'text' => 'Bringing Scripture to life through creative storytelling and visuals.',
            ],
            [
                'icon' => 'fa-palette',
                'title' => 'Fun Activities & Games',
                'text' => 'Learning through play with crafts, songs, and interactive games.',
            ],
            [
                'icon' => 'fa-heart',
                'title' => 'Safe & Nurturing Environment',
                'text' => 'A loving space where children feel valued, supported, and encouraged.',
            ],
        ];

        $homeFaqs = [
            [
                'question' => 'What does it mean to have a personal relationship with God?',
                'answer' =>
                    "Having a personal relationship with God means knowing Him not just as a distant Creator, but as a loving Father who desires intimate connection with you. It's about talking to Him through prayer, listening to His voice through Scripture, and experiencing His presence in your daily life. Just like any relationship, it grows through time, trust, and communication. God doesn't want religious performance — He wants your heart.",
            ],
            [
                'question' => 'Why is relationship with God more important than religious rituals?',
                'answer' =>
                    'Religious rituals can become empty when done without heart connection. Jesus often challenged religious leaders who followed rules but missed the heart of God. God desires mercy, love, and genuine relationship — not empty religious performance. When you focus on relationship, obedience flows naturally out of love, not obligation. The goal is to know God intimately, not just follow a set of rules.',
            ],
            [
                'question' => 'How can I start building a relationship with God today?',
                'answer' =>
                    "Start by simply talking to God — He's listening. Share your thoughts, fears, joys, and questions with Him honestly. Begin reading the Gospel of John in the Bible to discover who Jesus is. Join a community of believers who can encourage and support your journey. Remember, it's not about being perfect — it's about being present. God meets you right where you are, not where you think you should be.",
            ],
            [
                'question' => "What's the difference between knowing about God and knowing God?",
                'answer' =>
                    "Knowing about God is like reading a biography about someone — you learn facts but don't truly know the person. Knowing God is like having a close friendship where you experience their presence, understand their heart, and share life together. Many people know about God intellectually, but He invites you into an experiential, transformative relationship where you encounter His love, grace, and power personally.",
            ],
            [
                'question' => 'Does God really love me despite my mistakes and failures?',
                'answer' =>
                    "Absolutely. God's love for you is not based on your performance — it's based on His character. The Bible tells us that God demonstrated His love for us in this: while we were still sinners, Christ died for us. Your mistakes don't surprise God, and they don't diminish His love for you. He doesn't love a future, perfect version of you — He loves you right now, completely and unconditionally. That's the beauty of grace.",
            ],
        ];

        $hasModules =
            isset($pepsolNames) &&
            $pepsolNames->contains(function ($p) {
                return $p->lessons_count > 0;
            });

        $homeFaqSchema = [
            '@' . 'context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(
                fn($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                ],
                $homeFaqs,
            ),
        ];
    @endphp

    @push('styles')
        <script type="application/ld+json">{!! App\Support\SiteSeo::encode($homeFaqSchema) !!}</script>
    @endpush

    <div class="ewmc-home" id="ewmcHome">

        {{-- ==================== DESKTOP AND TABLET (768px and up) ==================== --}}
        <div class="home-desktop-layout">

            {{-- Hero --}}
            <section class="ew-hero" aria-labelledby="hero-heading">
                <span class="ew-hero__glow ew-hero__glow--a" aria-hidden="true"></span>
                <span class="ew-hero__glow ew-hero__glow--b" aria-hidden="true"></span>

                <div class="ew-wrap ew-hero__grid">
                    <div class="ew-hero__copy">
                        <span class="ew-badge ew-enter">Welcome to the Friendly Church</span>
                        <h1 id="hero-heading" class="ew-hero__title ew-enter" style="--step: 1">
                            Welcome to Emmanuel World Mission Church
                        </h1>
                        <p class="ew-hero__text ew-enter" style="--step: 2">{{ $homeHeroText }}</p>
                        <div class="ew-hero__actions ew-enter" style="--step: 3">
                            <a class="ew-btn ew-btn--primary" href="{{ route('about') }}">Discover Our Church</a>
                            <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Get in Touch</a>
                        </div>
                    </div>

                    <div class="ew-house ew-enter" style="--step: 2">
                        <div class="ew-house__roof" aria-hidden="true"></div>
                        <div class="ew-house__photo">
                            {{-- Both layouts list the same sources, so each device downloads one hero file only --}}
                            <picture>
                                <source media="(max-width: 767px)"
                                    srcset="{{ asset('Images/Home/hero-church-mobile.webp') }}">
                                <img src="{{ asset('Images/Home/hero-church.webp') }}" width="1500" height="1137"
                                    alt="The Emmanuel World Mission Church family gathered in front of the cross after a service"
                                    fetchpriority="high">
                            </picture>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Events and gatherings --}}
            @if ($events->isNotEmpty())
                @php $first = $events->first(); @endphp
                <section class="ew-section" aria-labelledby="events-heading">
                    <div class="ew-wrap">
                        <div class="ew-head ew-reveal">
                            <h2 id="events-heading" class="ew-title">Events &amp; Gatherings</h2>
                            <p class="ew-lead">Find a place to worship, connect, and grow with our church family.</p>
                        </div>

                        <div class="tour-hero" id="tourHero" role="region" aria-roledescription="carousel"
                            aria-label="Featured events">
                            <div class="skeleton-loader" id="heroSkeleton" aria-hidden="true">
                                <div class="skeleton-loader__spinner"></div>
                            </div>

                            <img id="heroMainImage" class="tour-hero__img" src="{{ asset($first->image_path) }}"
                                alt="{{ $first->name }}" loading="lazy" decoding="async">

                            <div class="tour-hero__overlay" aria-hidden="true"></div>

                            <div class="tour-bottom">
                                <div class="tour-hero__body" id="heroBody">
                                    <div class="tour-meta" id="heroLocation">
                                        <i class="fas fa-location-dot" aria-hidden="true"></i>
                                        <span>{{ $first->location }}</span>
                                    </div>
                                    <h3 class="tour-title" id="heroTitle">{{ $first->name }}</h3>
                                    <p class="tour-desc" id="heroDesc">{{ Str::limit($first->short_description, 120) }}</p>
                                    <a class="ew-btn ew-btn--light" id="heroExploreBtn"
                                        @if (!empty($first->slug)) href="{{ $first->slug }}" @else hidden @endif
                                        aria-label="Explore {{ $first->name }}">Explore</a>
                                </div>

                                <div class="tour-panel">
                                    <div class="tour-cards" id="tourCards" role="group" aria-label="Choose an event">
                                        @foreach ($events as $event)
                                            <button type="button" class="tour-card {{ $loop->first ? 'is-active' : '' }}"
                                                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                                data-image="{{ asset($event->image_path) }}"
                                                data-location="{{ $event->location }}" data-title="{{ $event->name }}"
                                                data-desc="{{ Str::limit($event->short_description, 120) }}"
                                                data-slug="{{ $event->slug ?? '' }}"
                                                @if ($loop->index >= 3) hidden @endif>
                                                <img class="tour-card__img" src="{{ asset($event->image_path) }}"
                                                    alt="" loading="lazy" decoding="async">
                                                <span class="tour-card__overlay" aria-hidden="true"></span>
                                                <span class="tour-card__content">
                                                    <span class="tour-card__place">{{ $event->location }}</span>
                                                    <span class="tour-card__name">{{ $event->name }}</span>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>

                                    @if ($events->count() > 1)
                                        <div class="tour-controls">
                                            <div class="tour-dots" id="tourDots" role="group"
                                                aria-label="Event slides">
                                                @foreach ($events as $event)
                                                    <button type="button"
                                                        class="tour-dot {{ $loop->first ? 'is-active' : '' }}"
                                                        aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                                        aria-label="Go to slide {{ $loop->iteration }}: {{ $event->name }}"
                                                        data-index="{{ $loop->index }}"></button>
                                                @endforeach
                                            </div>
                                            <div class="tour-buttons">
                                                <button id="cardPause" type="button" class="btn-icon"
                                                    aria-label="Pause slideshow">
                                                    <i class="fas fa-pause" aria-hidden="true"></i>
                                                </button>
                                                <button id="cardPrev" type="button" class="btn-icon"
                                                    aria-label="Previous event">
                                                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                                                </button>
                                                <button id="cardNext" type="button" class="btn-icon"
                                                    aria-label="Next event">
                                                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Discipleship / PEPSOL modules --}}
            <section class="ew-section ew-section--surface" aria-labelledby="modules-heading">
                <div class="ew-wrap">
                    <div class="ew-head ew-head--row ew-reveal">
                        <div>
                            <span class="ew-badge">Discipleship modules</span>
                            <h2 id="modules-heading" class="ew-title">Explore Our Pepsol Modules</h2>
                            <p class="ew-lead">
                                Structured lessons designed to help you grow deeper in faith, one step at a time.
                            </p>
                        </div>
                        @if ($hasModules)
                            <a class="ew-btn ew-btn--primary" href="{{ route('pepsol.index') }}">Browse All Modules</a>
                        @endif
                    </div>

                    @if ($hasModules)
                        <div class="ew-modules">
                            @foreach ($pepsolNames as $pepsol)
                                @if ($pepsol->lessons_count > 0)
                                    <a class="ew-module" href="{{ route('pepsol.lessons', $pepsol) }}">
                                        <div class="ew-module__image">
                                            <img src="{{ asset('Images/Pepsol/Name/' . $pepsol->image) }}" alt=""
                                                loading="lazy" decoding="async">
                                        </div>
                                        <div class="ew-module__copy">
                                            <h3 class="ew-module__name">{{ $pepsol->name }}</h3>
                                            <span class="ew-module__count">
                                                {{ $pepsol->lessons_count }}
                                                {{ Str::plural('Lesson', $pepsol->lessons_count) }}
                                            </span>
                                            <span class="ew-module__link">
                                                View Module <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="ew-empty">No modules available yet. Check back soon.</p>
                    @endif
                </div>
            </section>

            {{-- About --}}
            <section class="ew-about" aria-labelledby="about-heading">
                <div class="ew-wrap ew-about__grid">
                    <div class="ew-reveal">
                        <span class="ew-badge ew-badge--night">Our story</span>
                        <h2 id="about-heading" class="ew-about__title">Growing in Faith, Together</h2>
                    </div>
                    <div class="ew-reveal">
                        <p class="ew-about__text">{{ $homeAbout }}</p>
                        <a class="ew-btn ew-btn--light" href="{{ route('about') }}">Learn More About Us</a>
                    </div>
                </div>
            </section>

            {{-- Cellgroup --}}
            <section class="ew-section" aria-labelledby="cellgroup-heading">
                <div class="ew-wrap ew-split">
                    <div class="ew-photo ew-reveal">
                        <img src="{{ asset('Images/Home/cell.jpg') }}" width="2048" height="1356"
                            alt="Cellgroup members smiling together outdoors" loading="lazy" decoding="async">
                        <div class="ew-photo__note">
                            <i class="fas fa-users" aria-hidden="true"></i>
                            <span>
                                <strong>Find Your Group</strong>
                                <span>Small, authentic community awaits</span>
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="ew-badge">Join our cellgroup</span>
                        <h2 id="cellgroup-heading" class="ew-title">Grow Together in Small Groups</h2>
                        <p class="ew-lead">{{ $homeCellText }}</p>
                        <ul class="ew-benefits">
                            @foreach ($homeCellBenefits as $benefit)
                                <li>
                                    <span class="ew-benefits__icon" aria-hidden="true"><i
                                            class="fas {{ $benefit['icon'] }}"></i></span>
                                    <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Join a Cellgroup</a>
                    </div>
                </div>
            </section>

            {{-- Posterity --}}
            <section class="ew-section ew-section--joined" aria-labelledby="posterity-heading">
                <div class="ew-wrap ew-split">
                    <div>
                        <span class="ew-badge ew-badge--amber">Posterity</span>
                        <h2 id="posterity-heading" class="ew-title">Bible Study for Kids</h2>
                        <p class="ew-lead ew-split__intro">
                            Helping children ages 12 and below discover God's love through fun, engaging Bible lessons.
                        </p>
                        <h3 class="ew-split__subtitle">Plant Seeds of Faith Early</h3>
                        <p class="ew-lead">{{ $homeKidsText }}</p>
                        <ul class="ew-benefits ew-benefits--amber">
                            @foreach ($homeKidsBenefits as $benefit)
                                <li>
                                    <span class="ew-benefits__icon" aria-hidden="true"><i
                                            class="fas {{ $benefit['icon'] }}"></i></span>
                                    <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a class="ew-btn ew-btn--amber" href="{{ route('contact.index') }}">Enroll Your Child</a>
                    </div>

                    <div class="ew-photo ew-photo--kids ew-reveal">
                        <img src="{{ asset('Images/Home/posterity_2.jpg') }}" width="2040" height="1536"
                            alt="Children sitting together during a Posterity Bible study" loading="lazy"
                            decoding="async">
                        <div class="ew-photo__note">
                            <i class="fas fa-child-reaching" aria-hidden="true"></i>
                            <span>
                                <strong>Ages 12 &amp; Below</strong>
                                <span>Age-appropriate lessons &amp; activities</span>
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section class="ew-section ew-section--surface" aria-labelledby="faq-heading">
                <div class="ew-wrap ew-faq">
                    <div class="ew-faq__intro">
                        <span class="ew-badge">Common questions</span>
                        <h2 id="faq-heading" class="ew-title">It's About Relationship, Not Religion</h2>
                        <p class="ew-lead">
                            Christianity isn't about rules and rituals — it's about knowing God personally. Here are
                            some common questions about faith and relationship with God.
                        </p>
                        <p class="ew-faq__more">Have more questions? We'd love to walk this journey with you.</p>
                        <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Reach Out to Us</a>
                    </div>

                    <div>
                        @foreach ($homeFaqs as $faq)
                            <div class="faq-card">
                                <button type="button" class="faq-card__header" id="faq-q-{{ $loop->iteration }}"
                                    aria-expanded="false" aria-controls="faq-a-{{ $loop->iteration }}">
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="faq-card__icon" aria-hidden="true"><i class="fas fa-plus"></i></span>
                                </button>
                                <div class="faq-card__body" id="faq-a-{{ $loop->iteration }}" role="region"
                                    aria-labelledby="faq-q-{{ $loop->iteration }}">
                                    <div class="faq-card__body-inner">
                                        <p>{{ $faq['answer'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Contact --}}
            <section class="ew-section" aria-labelledby="contact-heading">
                <div class="ew-wrap">
                    <div class="ew-contact ew-reveal">
                        <div>
                            <span class="ew-badge">Get in touch</span>
                            <h2 id="contact-heading" class="ew-title">We'd Love to Hear From You</h2>
                            <p class="ew-lead">
                                Have a question, prayer request, or just want to connect? Reach out and our team will get
                                back to you soon.
                            </p>
                        </div>
                        <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Contact Us</a>
                    </div>
                </div>
            </section>
        </div>

        {{-- ==================== MOBILE (320px to 767px) ==================== --}}
        <div class="home-mobile-layout">

            {{-- Hero --}}
            <section class="hm-hero" aria-labelledby="hm-hero-title">
                <div class="hm-container">
                    <div class="ew-house ew-enter">
                        <div class="ew-house__roof" aria-hidden="true"></div>
                        <div class="ew-house__photo">
                            <picture>
                                <source media="(max-width: 767px)"
                                    srcset="{{ asset('Images/Home/hero-church-mobile.webp') }}">
                                <img src="{{ asset('Images/Home/hero-church.webp') }}" width="900" height="831"
                                    alt="The Emmanuel World Mission Church family gathered in front of the cross after a service"
                                    fetchpriority="high">
                            </picture>
                        </div>
                    </div>
                    <div class="hm-hero__copy">
                        <span class="ew-badge ew-enter" style="--step: 1">Welcome to the Friendly Church</span>
                        <h1 id="hm-hero-title" class="hm-hero__title ew-enter" style="--step: 2">
                            Welcome to Emmanuel World Mission Church
                        </h1>
                        <p class="hm-hero__text ew-enter" style="--step: 3">{{ $homeHeroText }}</p>
                        <div class="hm-hero__actions ew-enter" style="--step: 4">
                            <a class="ew-btn ew-btn--primary" href="{{ route('about') }}">Discover Our Church</a>
                            <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Get in Touch</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Events and gatherings --}}
            @if ($events->isNotEmpty())
                @php $mobileFirst = $events->first(); @endphp
                <section class="hm-section hm-section--surface" aria-labelledby="hm-events-title">
                    <div class="hm-container">
                        <div class="hm-heading">
                            <h2 id="hm-events-title" class="ew-title">Events &amp; Gatherings</h2>
                            <p>Find a place to worship, connect, and grow with our church family.</p>
                        </div>

                        <article class="hm-feature ew-reveal">
                            <div class="hm-feature__image">
                                <img src="{{ asset($mobileFirst->image_path) }}" alt="{{ $mobileFirst->name }}"
                                    loading="lazy" decoding="async">
                            </div>
                            <div class="hm-feature__copy">
                                <span class="hm-place">
                                    <i class="fas fa-location-dot" aria-hidden="true"></i>
                                    {{ $mobileFirst->location }}
                                </span>
                                <h3 class="hm-feature__name">{{ $mobileFirst->name }}</h3>
                                <p>{{ Str::limit($mobileFirst->short_description, 150) }}</p>
                                @if (!empty($mobileFirst->slug))
                                    <a class="ew-btn ew-btn--primary" href="{{ $mobileFirst->slug }}">Explore Event</a>
                                @endif
                            </div>
                        </article>

                        @if ($events->count() > 1)
                            <h3 class="hm-rail-title" id="hm-rail-title">More to explore</h3>
                            <div class="hm-rail" role="group" aria-labelledby="hm-rail-title" tabindex="0">
                                @foreach ($events->skip(1) as $event)
                                    <a class="hm-rail__card"
                                        @if (!empty($event->slug)) href="{{ $event->slug }}" @endif>
                                        <img src="{{ asset($event->image_path) }}" alt="" loading="lazy"
                                            decoding="async">
                                        <span class="hm-rail__copy">
                                            <span>{{ $event->location }}</span>
                                            <strong>{{ $event->name }}</strong>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- Discipleship / PEPSOL modules --}}
            <section class="hm-section" aria-labelledby="hm-modules-title">
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge">Discipleship modules</span>
                        <h2 id="hm-modules-title" class="ew-title">Explore Our Pepsol Modules</h2>
                        <p>Structured lessons designed to help you grow deeper in faith, one step at a time.</p>
                    </div>

                    @if ($hasModules)
                        <div class="hm-modules">
                            @foreach ($pepsolNames as $pepsol)
                                @if ($pepsol->lessons_count > 0)
                                    <a class="hm-module" href="{{ route('pepsol.lessons', $pepsol) }}">
                                        <span class="hm-module__image">
                                            <img src="{{ asset('Images/Pepsol/Name/' . $pepsol->image) }}" alt=""
                                                loading="lazy" decoding="async">
                                        </span>
                                        <span>
                                            <strong>{{ $pepsol->name }}</strong>
                                            <span>{{ $pepsol->lessons_count }}
                                                {{ Str::plural('Lesson', $pepsol->lessons_count) }}</span>
                                        </span>
                                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                        <a class="ew-btn ew-btn--primary" href="{{ route('pepsol.index') }}">Browse All Modules</a>
                    @else
                        <p class="ew-empty">No modules available yet. Check back soon.</p>
                    @endif
                </div>
            </section>

            {{-- About --}}
            <section class="ew-about hm-about" aria-labelledby="hm-about-title">
                <div class="hm-container">
                    <span class="ew-badge ew-badge--night">Our story</span>
                    <h2 id="hm-about-title" class="ew-about__title">Growing in Faith, Together</h2>
                    <p class="ew-about__text">{{ $homeAbout }}</p>
                    <a class="ew-btn ew-btn--light" href="{{ route('about') }}">Learn More About Us</a>
                </div>
            </section>

            {{-- Cellgroup --}}
            <section class="hm-section" aria-labelledby="hm-cellgroup-title">
                <div class="hm-photo">
                    <img src="{{ asset('Images/Home/cell.jpg') }}" width="2048" height="1356"
                        alt="Cellgroup members smiling together outdoors" loading="lazy" decoding="async">
                </div>
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge">Join our cellgroup</span>
                        <h2 id="hm-cellgroup-title" class="ew-title">Grow Together in Small Groups</h2>
                        <p>{{ $homeCellText }}</p>
                    </div>
                    <ul class="ew-benefits">
                        @foreach ($homeCellBenefits as $benefit)
                            <li>
                                <span class="ew-benefits__icon" aria-hidden="true"><i
                                        class="fas {{ $benefit['icon'] }}"></i></span>
                                <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Join a Cellgroup</a>
                </div>
            </section>

            {{-- Posterity --}}
            <section class="hm-section" aria-labelledby="hm-posterity-title">
                <div class="hm-photo hm-photo--kids">
                    <img src="{{ asset('Images/Home/posterity_2.jpg') }}" width="2040" height="1536"
                        alt="Children sitting together during a Posterity Bible study" loading="lazy" decoding="async">
                </div>
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge ew-badge--amber">Posterity</span>
                        <h2 id="hm-posterity-title" class="ew-title">Bible Study for Kids</h2>
                        <p>Helping children ages 12 and below discover God's love through fun, engaging Bible lessons.</p>
                    </div>
                    <h3 class="hm-subtitle">Plant Seeds of Faith Early</h3>
                    <p class="hm-copy">{{ $homeKidsText }}</p>
                    <ul class="ew-benefits ew-benefits--amber">
                        @foreach ($homeKidsBenefits as $benefit)
                            <li>
                                <span class="ew-benefits__icon" aria-hidden="true"><i
                                        class="fas {{ $benefit['icon'] }}"></i></span>
                                <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a class="ew-btn ew-btn--amber" href="{{ route('contact.index') }}">Enroll Your Child</a>
                </div>
            </section>

            {{-- FAQ --}}
            <section class="hm-section hm-section--surface" aria-labelledby="hm-faq-title">
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge">Common questions</span>
                        <h2 id="hm-faq-title" class="ew-title">It's About Relationship, Not Religion</h2>
                        <p>Here are some common questions about faith and relationship with God.</p>
                    </div>
                    <div class="hm-faq-list">
                        @foreach ($homeFaqs as $faq)
                            <details>
                                <summary>
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="faq-card__icon" aria-hidden="true"><i class="fas fa-plus"></i></span>
                                </summary>
                                <p>{{ $faq['answer'] }}</p>
                            </details>
                        @endforeach
                    </div>
                    <p class="hm-faq-foot">Have more questions? We'd love to walk this journey with you.</p>
                    <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Reach Out to Us</a>
                </div>
            </section>

            {{-- Contact --}}
            <section class="hm-section" aria-labelledby="hm-contact-title">
                <div class="hm-container">
                    <div class="hm-contact-card">
                        <span class="ew-badge">Get in touch</span>
                        <h2 id="hm-contact-title" class="ew-title">We'd Love to Hear From You</h2>
                        <p>Have a question, prayer request, or just want to connect? Reach out and our team will get back
                            to you soon.</p>
                        <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Contact Us</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Broken images: hide the icon and let the container's brand color show
        (function() {
            const home = document.getElementById('ewmcHome');
            if (!home) return;

            home.addEventListener('error', (e) => {
                if (e.target.tagName === 'IMG') e.target.classList.add('is-broken');
            }, true);

            home.querySelectorAll('img').forEach((img) => {
                if (img.complete && img.currentSrc && img.naturalWidth === 0) img.classList.add('is-broken');
            });
        })();

        // Events showcase (desktop and tablet)
        (function() {
            const hero = document.getElementById('tourHero');
            if (!hero) return;

            const mainImg = document.getElementById('heroMainImage');
            const skeleton = document.getElementById('heroSkeleton');
            const body = document.getElementById('heroBody');
            const locationText = document.getElementById('heroLocation').querySelector('span');
            const title = document.getElementById('heroTitle');
            const desc = document.getElementById('heroDesc');
            const exploreBtn = document.getElementById('heroExploreBtn');
            const cardsWrap = document.getElementById('tourCards');
            const dotsWrap = document.getElementById('tourDots');
            const prevBtn = document.getElementById('cardPrev');
            const nextBtn = document.getElementById('cardNext');
            const pauseBtn = document.getElementById('cardPause');

            const cards = Array.from(cardsWrap.querySelectorAll('.tour-card'));
            const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('.tour-dot')) : [];
            const perPage = 3;
            const wideScreen = window.matchMedia('(min-width: 768px)');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

            let current = 0;
            let request = 0;
            let timer = null;
            let hovering = false;
            let focused = false;
            let touching = false;
            let paused = reducedMotion.matches;

            function hideSkeleton() {
                skeleton.classList.add('is-done');
            }

            function markActive() {
                const lastStart = Math.max(0, cards.length - perPage);
                const start = Math.min(Math.floor(current / perPage) * perPage, lastStart);

                cards.forEach((card, i) => {
                    card.hidden = i < start || i >= start + perPage;
                    card.classList.toggle('is-active', i === current);
                    card.setAttribute('aria-current', i === current ? 'true' : 'false');
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('is-active', i === current);
                    dot.setAttribute('aria-current', i === current ? 'true' : 'false');
                });
            }

            function showDetails(card) {
                const slug = card.dataset.slug;

                mainImg.classList.remove('is-broken');
                mainImg.src = card.dataset.image;
                mainImg.alt = card.dataset.title || 'Featured event';
                locationText.textContent = card.dataset.location || '';
                title.textContent = card.dataset.title || '';
                desc.textContent = card.dataset.desc || '';
                exploreBtn.hidden = !slug;
                exploreBtn.setAttribute('aria-label', 'Explore ' + (card.dataset.title || 'event'));
                if (slug) exploreBtn.setAttribute('href', slug);

                mainImg.classList.remove('loading');
                body.classList.remove('is-swapping');
                hideSkeleton();
            }

            function goToSlide(index) {
                const next = (index + cards.length) % cards.length;
                if (next === current) return;

                const hadCardFocus = cardsWrap.contains(document.activeElement);
                current = next;
                markActive();
                if (hadCardFocus) cards[current].focus({
                    preventScroll: true
                });

                // Fade out, load the next photo, then swap. A newer click cancels an older load.
                const id = ++request;
                const card = cards[current];
                mainImg.classList.add('loading');
                body.classList.add('is-swapping');

                const loader = new Image();
                const loaded = new Promise((done) => {
                    loader.onload = done;
                    loader.onerror = done;
                    loader.src = card.dataset.image;
                });
                const faded = new Promise((done) => setTimeout(done, 250));

                Promise.all([loaded, faded]).then(() => {
                    if (id === request) showDetails(card);
                });

                syncAutoplay();
            }

            function syncAutoplay() {
                clearInterval(timer);
                timer = null;

                const blocked = paused || hovering || focused || touching || document.hidden || !wideScreen.matches;
                if (!blocked && cards.length > 1) {
                    timer = setInterval(() => goToSlide(current + 1), 5000);
                }
            }

            function showPauseState() {
                if (!pauseBtn) return;
                pauseBtn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
                pauseBtn.querySelector('i').className = paused ? 'fas fa-play' : 'fas fa-pause';
                body.setAttribute('aria-live', paused ? 'polite' : 'off');
            }

            if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(current - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(current + 1));
            if (pauseBtn) pauseBtn.addEventListener('click', () => {
                paused = !paused;
                showPauseState();
                syncAutoplay();
            });

            cards.forEach((card, i) => card.addEventListener('click', () => goToSlide(i)));
            dots.forEach((dot, i) => dot.addEventListener('click', () => goToSlide(i)));

            hero.addEventListener('keydown', (e) => {
                if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
                e.preventDefault();
                goToSlide(current + (e.key === 'ArrowLeft' ? -1 : 1));
            });

            hero.addEventListener('mouseenter', () => {
                hovering = true;
                syncAutoplay();
            });
            hero.addEventListener('mouseleave', () => {
                hovering = false;
                syncAutoplay();
            });
            hero.addEventListener('focusin', (e) => {
                focused = e.target.matches(':focus-visible');
                syncAutoplay();
            });
            hero.addEventListener('focusout', () => {
                focused = false;
                syncAutoplay();
            });

            // Swipe left or right; vertical scrolling stays with the page
            let startX = 0;
            let startY = 0;
            hero.addEventListener('touchstart', (e) => {
                startX = e.changedTouches[0].clientX;
                startY = e.changedTouches[0].clientY;
                touching = true;
                syncAutoplay();
            }, {
                passive: true
            });
            hero.addEventListener('touchend', (e) => {
                const dx = startX - e.changedTouches[0].clientX;
                const dy = startY - e.changedTouches[0].clientY;
                touching = false;
                if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
                    goToSlide(current + (dx > 0 ? 1 : -1));
                }
                syncAutoplay();
            }, {
                passive: true
            });
            hero.addEventListener('touchcancel', () => {
                touching = false;
                syncAutoplay();
            }, {
                passive: true
            });

            document.addEventListener('visibilitychange', syncAutoplay);
            wideScreen.addEventListener('change', syncAutoplay);

            if (mainImg.complete) hideSkeleton();
            mainImg.addEventListener('load', hideSkeleton);
            mainImg.addEventListener('error', hideSkeleton);

            markActive();
            showPauseState();
            syncAutoplay();
        })();

        // FAQ accordion (desktop and tablet): one answer open at a time
        (function() {
            const faqCards = document.querySelectorAll('.faq-card');

            faqCards.forEach((card) => {
                card.querySelector('.faq-card__header').addEventListener('click', () => {
                    const willOpen = !card.classList.contains('is-open');

                    faqCards.forEach((other) => {
                        const open = other === card && willOpen;
                        other.classList.toggle('is-open', open);
                        other.querySelector('.faq-card__header').setAttribute('aria-expanded',
                            open);
                    });
                });
            });
        })();

        // FAQ accordion (mobile): one answer open at a time
        (function() {
            const items = document.querySelectorAll('.hm-faq-list details');

            items.forEach((item) => {
                item.addEventListener('toggle', () => {
                    if (!item.open) return;
                    items.forEach((other) => {
                        if (other !== item) other.open = false;
                    });
                });
            });
        })();

        // Scroll reveal: only hides elements still below the screen, so nothing flashes
        (function() {
            if (!('IntersectionObserver' in window)) return;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.remove('is-waiting');
                    observer.unobserve(entry.target);
                });
            }, {
                rootMargin: '0px 0px -8% 0px'
            });

            document.querySelectorAll('.ew-reveal').forEach((el) => {
                if (el.getBoundingClientRect().top > window.innerHeight) el.classList.add('is-waiting');
                observer.observe(el);
            });
        })();
    </script>
@endpush
