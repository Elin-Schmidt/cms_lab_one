<footer class="site-footer">
    <div class="footer-inner">

        <!-- Brand / About -->
        <div class="footer-col footer-brand">
            <h4><span aria-hidden="true">🎄</span> Julens Stjärna</h4>
            <p class="footer-desc">
                Här sprider vi julglädje med pyssel, värme och gnistrande inspiration.
                Hos oss är varje dag en chans att skapa lite mer magi.
                <span aria-hidden="true">✨</span>
            </p>
            <p class="footer-mini-message">
                Tack för att du tittade förbi – hoppas att julkänslan följer med dig!
                <span aria-hidden="true">❤️</span>
            </p>
        </div>

        <!-- Address -->
        <div class="footer-col footer-address">
            <h4><span aria-hidden="true">🏠</span> Hitta oss</h4>
            <address>
                Tomtevägen 24B<br>
                123 45 Norrskenstad<br>
                Sverige
            </address>
            <p class="footer-opening">
                Öppet: “När julkänslan knackar på dörren.” <span aria-hidden="true">🕯️</span>
            </p>
        </div>

        <!-- Contact -->
        <div class="footer-col footer-contact">
            <h4><span aria-hidden="true">📬</span> Kontakta oss</h4>
            <ul>
                <li><a href="mailto:info@example.com">info@example.com</a></li>
                <li><a href="tel:+4612345678">+46 12 34 56 78</a></li>
            </ul>

            <div class="footer-social">
                <p>Följ vår julresa:</p>
                <a href="#" aria-label="Facebook" class="footer-social-link">🎅</a>
                <a href="#" aria-label="Instagram" class="footer-social-link">⛄</a>
                <a href="#" aria-label="Pinterest" class="footer-social-link">🧦</a>
                <a href="#" aria-label="Tiktok" class="footer-social-link">🦌</a>
            </div>
        </div>

    </div>

    <!-- Divider snow line -->
    <div class="footer-snow-divider" aria-hidden="true">
        ❄️ ❄️ ❄️ ❄️ ❄️ ❄️ ❄️ ❄️ ❄️ ❄️
    </div>

    <div class="footer-bottom">
        <p>
            © <?php echo date('Y'); ?> <?php bloginfo('name'); ?> –
            Skapat med omtanke, glädje och en nypa vintermagi.
            <span aria-hidden="true">✨</span>
        </p>
    </div>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var sidebarSearch = document.querySelectorAll('.sidebar input[type="text"][name="s"]');
        sidebarSearch.forEach(function (input) {
            if (!input.placeholder) {
                input.placeholder = "Sök...";
            }
        });
    });
</script>
<?php wp_footer(); ?>
