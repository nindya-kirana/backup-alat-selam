<style>
    .site-footer {
        background-color: #032c16; /* Warna hijau tua Seacrest */
        color: #ffffff;
        padding: 50px 50px 30px;
        font-family: 'Segoe UI', Roboto, sans-serif;
        margin-top: 80px;
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 1.5fr 1.2fr;
        gap: 40px;
    }

    .footer-column h3 {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .footer-brand {
        display: flex;
        align-items: flex-start;
        gap: 20px;
    }

    .footer-logo img {
        width: 75px;
        height: auto;
    }

    .footer-brand-info h3 {
        margin-bottom: 15px;
    }

    .footer-links {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .footer-link-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ffffff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        transition: opacity 0.3s;
    }

    .footer-link-item:hover {
        opacity: 0.8;
    }

    .footer-link-item svg {
        width: 18px;
        height: 18px;
        fill: currentColor;
    }

    .address-text {
        font-size: 14px;
        font-weight: 700;
        line-height: 1.6;
        text-transform: uppercase;
    }

    .footer-divider {
        max-width: 1400px;
        margin: 40px auto 0;
        border: none;
        border-top: 1px solid rgba(255, 255, 255, 0.4);
    }

    /* Responsif untuk Tablet & HP */
    @media (max-width: 992px) {
        .footer-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        .site-footer {
            padding: 40px 20px 20px;
        }
    }
</style>

<footer class="site-footer">
    <div class="footer-container">
        
        <div class="footer-column footer-brand">
            <div class="footer-logo">
                <img src="/images/logoputih.png" alt="Seacrest Logo">
            </div>
            <div class="footer-brand-info">
                <h3>Seacrest Indonesia</h3>
                <div class="footer-links">
                    <a href="#" class="footer-link-item" target="_blank">
                        <svg viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c4.56-.93 8-4.96 8-9.8z"/></svg>
                        Seacrest Indonesia
                    </a>
                    <a href="https://instagram.com/seacrestindonesia" class="footer-link-item" target="_blank">
                        <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        @seacrestindonesia
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-column">
            <h3>Locate Us</h3>
            <p class="address-text">
                Jl. Taman Puri II No.16 Blok B1, Padangsari, Kec. Banyumanik, Semarang.
            </p>
        </div>

        <div class="footer-column">
            <h3>Contact Us</h3>
            <div class="footer-links">
                <a href="#" class="footer-link-item" target="_blank">
                    <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    Seacrest Indonesia
                </a>
                <a href="mailto:seacrest.indo@gmail.com" class="footer-link-item">
                    <svg viewBox="0 0 24 24"><path d="M0 3v18h24v-18h-24zm6.623 7.929l-4.623 4.712v-9.458l4.623 4.746zm1.09 1.124l4.287 4.404 4.287-4.404 4.856 4.947h-18.286l4.856-4.947zm1.064-1.124l4.623-4.746 4.623 4.746-4.623 4.712-4.623-4.712zm10.60 3.588l-4.623-4.712 4.623-4.746v9.458z"/></svg>
                    seacrest.indo@gmail.com
                </a>
                <a href="tel:+6281315606093" class="footer-link-item">
                    <svg viewBox="0 0 24 24"><path d="M20 22.621l-3.521-6.795c-.008.004-1.974.97-2.064 1.011-2.24 1.086-6.753-7.859-4.506-8.944l2.071-1.016-3.521-6.795-2.054 1.012c-2.32 1.123-4.57 4.848-1.554 11.025 3.393 6.95 8.942 11.233 11.639 9.897l3.51-1.415z"/></svg>
                    +62 813-1560-6093
                </a>
            </div>
        </div>
    </div>
    
    <hr class="footer-divider">
</footer>