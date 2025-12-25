<footer class="py-4 bg-light mt-auto" role="contentinfo">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-muted small mb-2 mb-md-0">
                &copy; <span id="currentYear"></span> Website quan ly diem thi sinh vien
                <span class="ms-2">- Phien ban <small class="text-muted">1.0.0</small></span>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end justify-content-start">
                <nav aria-label="Footer links">
                    <a class="me-3 text-decoration-none" href="#" aria-label="Chinh sach bao mat">Chinh sach bao mat</a>
                    <a class="me-3 text-decoration-none" href="#" aria-label="Dieu khoan su dung">Dieu khoan su dung</a>
                    <a class="me-3 text-decoration-none" href="#" aria-label="Lien he">Lien he</a>
                    <a class="text-decoration-none" href="mailto:support@example.com"
                        aria-label="Email ho tro">support@example.com</a>
                </nav>
            </div>
        </div>
    </div>
</footer>

<script>
    (function() {
        const el = document.getElementById('currentYear');
        if (el) el.textContent = new Date().getFullYear();
    })();
</script>
