<section id="navbar2">
    <div>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid" id="navbar2-container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <span class="navbar-text">Thể loại truyện</span>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <!-- Nút Hiện tất cả -->
                        <li class="nav-item">
                            <a class="nav-link genre-link active" href="#" data-genre="all">Hiện tất cả</a>
                        </li>
                        <?php foreach ($genres as $genre): ?>
                            <li class="nav-item">
                            <a class="nav-link genre-link" href="#" data-genre="<?= esc($genre['name']) ?>">
                                    <?= esc($genre['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const genreLinks = document.querySelectorAll(".genre-link");

    genreLinks.forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();

            // Tô sáng mục đang chọn
            genreLinks.forEach(l => l.classList.remove("active"));
            this.classList.add("active");

            const selectedGenre = this.getAttribute("data-genre");

            // Lọc truyện theo thể loại
            document.querySelectorAll(".manga-card").forEach(card => {
                const genres = card.getAttribute("data-genres").split(",");
                if (selectedGenre === "all" || genres.includes(selectedGenre)) {
                    card.parentElement.style.display = "block";
                } else {
                    card.parentElement.style.display = "none";
                }
            });
        });
    });
});
</script>
