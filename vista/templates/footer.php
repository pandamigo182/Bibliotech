        </div> <!-- Cierre container -->
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>
                    Hecho con <span class="footer-heart">💛</span> por 
                    <strong>Edwin Juárez</strong> — Proyecto Bibliotech
                </p>
                <p style="margin-top: 0.5rem; font-size: 0.875rem;">
                    Sistema de gestión de biblioteca | 
                    <span style="color: var(--umbreon-glow);">Umbreon Shiny Theme</span> | 
                    PHP 7.4.33
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
    
    <!-- Script adicional si se necesita -->
    <?php if (isset($scriptAdicional)): ?>
        <script src="<?php echo $scriptAdicional; ?>"></script>
    <?php endif; ?>
</body>
</html>